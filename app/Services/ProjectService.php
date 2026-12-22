<?php

namespace App\Services;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Exceptions\UnconfirmedDeletionException;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProjectService
{
    /**
     * Base query for every project the user can access: created by them,
     * belonging to a team they are in, or where they are a direct member.
     *
     * @return Builder<Project>
     */
    public function queryForUser(User $user): Builder
    {
        return Project::query()
            ->where(function (Builder $query) use ($user) {
                $query->where('created_by', $user->id)
                    ->orWhereHas('team.members', fn (Builder $q) => $q->where('users.id', $user->id))
                    ->orWhereHas('team', fn (Builder $q) => $q->where('owner_id', $user->id))
                    ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $user->id));
            });
    }

    /**
     * The projects a task form offers (G41): every project the user can access in a team they
     * belong to, so the Q29 floor, whoever created it.
     *
     * @return EloquentCollection<int, Project>
     */
    public function choicesFor(User $user): EloquentCollection
    {
        return $this->queryForUser($user)
            ->whereIn('team_id', app(TeamService::class)->queryForUser($user)->select('teams.id'))
            ->with('team')
            ->orderBy('name')
            ->get();
    }

    /**
     * Everyone with access to the project and their effective role (Q3, Q29): the project role
     * where there is one ("project"), otherwise the team role ("team"). Every team member is
     * listed, so the viewer floor shows. The creator stands in as owner when nothing else resolves.
     *
     * @return Collection<int, array{user: User, role: MemberRole, source: string}>
     */
    public function membersWithRoles(Project $project): Collection
    {
        $project->loadMissing(['team.members', 'team.owner', 'members', 'creator']);

        $overrides = $project->members->keyBy('id');

        $people = collect($project->team->members ?? [])
            ->when($project->team?->owner, fn (Collection $all, User $owner) => $all->push($owner))
            ->merge($project->members)
            ->when($project->creator, fn (Collection $all, User $creator) => $all->push($creator))
            ->unique('id');

        return $people
            ->map(function (User $user) use ($project, $overrides): ?array {
                $role = $project->roleFor($user);

                return $role === null ? null : [
                    'user' => $user,
                    'role' => $role,
                    'source' => $overrides->has($user->id) ? 'project' : 'team',
                ];
            })
            ->filter()
            ->sortBy(fn (array $row): array => [array_search($row['role'], MemberRole::cases(), true), mb_strtolower($row['user']->name)])
            ->values();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = $this->queryForUser($user);

        if (! empty($filters['team_id'])) {
            $query->where('team_id', $filters['team_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            LikeSearch::apply($query, ['name', 'description'], (string) $filters['search']);
        }

        return $query
            ->withTaskProgress()
            ->with(['team', 'creator', 'members'])
            ->orderByDesc('created_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findForUser(User $user, int $id): Project
    {
        return $this->queryForUser($user)
            ->with(['team', 'creator', 'members', 'tasks.assignees', 'activityLogs'])
            ->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, Team $team, array $data): Project
    {
        $data['team_id'] = $team->id;
        $data['created_by'] = $user->id;
        $data['slug'] = $this->uniqueSlug($data['name'] ?? null);

        $project = Project::create($data);

        $this->addMember($project, $user, 'owner');
        app(ActivityRecorder::class)->project('project.created', $project, [], $user);

        return $project;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Project $project, array $data): Project
    {
        if (array_key_exists('name', $data) && ($data['name'] ?? null) && $data['name'] !== $project->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $project->id);
        }

        $project->update($data);

        $fields = collect(array_keys($project->getChanges()))->diff(['slug', 'updated_at'])->values()->all();

        if ($fields !== []) {
            app(ActivityRecorder::class)->project('project.updated', $project, ['fields' => $fields]);
        }

        return $project->fresh();
    }

    /**
     * Archive the project: read-only for everyone until restored (Q24, Q27). Its tasks
     * stay where they are. With an actor, `ProjectPolicy::archive` applies.
     *
     * @throws AuthorizationException
     */
    public function archive(Project $project, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'archive', $project);

        if (! $project->isArchivedItself()) {
            $project->forceFill(['archived_at' => now()])->save();
            app(ActivityRecorder::class)->project('project.archived', $project, [], $actor);
        }
    }

    /**
     * Bring an archived project back. With an actor, `ProjectPolicy::restore` applies, so
     * a project inside an archived team cannot be restored on its own.
     *
     * @throws AuthorizationException
     */
    public function restore(Project $project, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'restore', $project);

        $wasArchived = $project->isArchivedItself();
        $project->forceFill(['archived_at' => null])->save();

        if ($wasArchived) {
            app(ActivityRecorder::class)->project('project.restored', $project, [], $actor);
        }
    }

    /**
     * @throws AuthorizationException
     */
    private function authorizeActor(?User $actor, string $ability, Project $project): void
    {
        if ($actor !== null) {
            Gate::forUser($actor)->authorize($ability, $project);
        }
    }

    /**
     * What a hard delete of the project removes, trashed tasks and subtasks included.
     */
    public function deletionImpact(Project $project): DeletionImpact
    {
        return app(TaskService::class)->deletionImpactForProjects([$project->id]);
    }

    /**
     * Hard delete (Q24). Archive first, then confirm the exact counts of tasks and subtasks
     * (trashed ones included). Without the counts, or with wrong ones, nothing is deleted.
     * The project's tasks are deleted first because the database refuses to orphan them.
     * With an actor, `ProjectPolicy::delete` applies.
     *
     * @param  array<string, mixed>  $confirmation  `tasks` and `subtasks`, as shown by deletionImpact()
     *
     * @throws AuthorizationException
     * @throws UnconfirmedDeletionException
     * @throws DomainException when the project is not archived
     */
    public function delete(Project $project, array $confirmation, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'delete', $project);

        if (! $project->isArchivedItself()) {
            throw new DomainException('Archive the project before deleting it.');
        }

        DB::transaction(function () use ($project, $confirmation): void {
            Project::query()->whereKey($project->id)->lockForUpdate()->first();

            $impact = $this->deletionImpact($project);

            if (! $impact->matches($confirmation)) {
                throw new UnconfirmedDeletionException($impact, 'project', $project->name);
            }

            app(TaskService::class)->purgeTasksOfProjects([$project->id]);

            $project->delete();
        });

        // The project's own entries went with it; this one stays in the team (G19).
        app(ActivityRecorder::class)->project('project.deleted', $project, [], $actor, gone: true);
    }

    /**
     * Only team members (and the creator, at creation) can be project members (G12).
     *
     * @throws ValidationException
     */
    public function addMember(Project $project, User $user, string $role = 'member'): void
    {
        $this->assertTeamMember($project, $user);

        if ($project->members()->where('users.id', $user->id)->exists()) {
            $project->members()->updateExistingPivot($user->id, ['role' => $role]);

            return;
        }

        $project->members()->attach($user->id, ['role' => $role]);
    }

    public function removeMember(Project $project, User $user): void
    {
        $project->members()->detach($user->id);
        $project->refresh();
    }

    /**
     * Set a project role override on the team default (Q3, G12). Authorized through
     * ProjectPolicy::setMemberRole when an actor is given.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function setMemberRole(Project $project, User $target, string $role, ?User $actor = null): void
    {
        if ($actor !== null) {
            Gate::forUser($actor)->authorize('setMemberRole', [$project, $target, $role]);
        }

        $this->addMember($project, $target, $role);
        $project->refresh();
        app(ActivityRecorder::class)->project('member.role_changed', $project, ['member' => $target->name, 'role' => $role], $actor);
    }

    /**
     * Remove the override: the person goes back to the team default (Q3).
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function removeMemberOverride(Project $project, User $target, ?User $actor = null): void
    {
        if ($actor !== null) {
            Gate::forUser($actor)->authorize('removeMemberOverride', [$project, $target]);
        }

        if (! $project->members()->where('users.id', $target->id)->exists()) {
            throw ValidationException::withMessages(['member' => "{$target->name} already has the team role on this project."]);
        }

        $this->removeMember($project, $target);
        app(ActivityRecorder::class)->project('member.role_changed', $project, [
            'member' => $target->name,
            'role' => $project->team?->roleFor($target)?->value,
            'override_removed' => true,
        ], $actor);
    }

    private function assertTeamMember(Project $project, User $user): void
    {
        if ($project->created_by !== $user->id && $project->team?->roleFor($user) === null) {
            throw ValidationException::withMessages(['member' => DenialReason::NotTeamMember->message()]);
        }
    }

    public function updateMemberRole(Project $project, User $user, string $role): void
    {
        if (! $project->members()->where('users.id', $user->id)->exists()) {
            return;
        }

        $project->members()->updateExistingPivot($user->id, ['role' => $role]);
    }

    public function uniqueSlug(?string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name ?: 'project') ?: 'project';
        $slug = $base;
        $count = 1;

        while (Project::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '<>', $ignoreId))
            ->exists()) {
            $slug = "{$base}-".$count++;
        }

        return $slug;
    }
}
