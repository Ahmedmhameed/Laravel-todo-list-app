<?php

namespace App\Services;

use App\Exceptions\UnconfirmedDeletionException;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ProjectService
{
    /**
     * Base query for every project the user can access: created by them,
     * belonging to a team they are in, or where they are a direct member.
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
            $search = $filters['search'];
            $query->where(fn (Builder $q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        return $query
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

        $project->forceFill(['archived_at' => null])->save();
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
    }

    public function addMember(Project $project, User $user, string $role = 'member'): void
    {
        if ($project->members()->where('users.id', $user->id)->exists()) {
            $project->members()->updateExistingPivot($user->id, ['role' => $role]);

            return;
        }

        $project->members()->attach($user->id, ['role' => $role]);
    }

    public function removeMember(Project $project, User $user): void
    {
        $project->members()->detach($user->id);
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
