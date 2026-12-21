<?php

namespace App\Services;

use App\Enums\MemberRole;
use App\Exceptions\LastOwnerException;
use App\Exceptions\OwnershipTransferException;
use App\Exceptions\UnconfirmedDeletionException;
use App\Models\Invitation;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssignmentsCancelled;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TeamService
{
    /**
     * Base query for every team the user owns or belongs to.
     */
    public function queryForUser(User $user): Builder
    {
        return Team::query()
            ->where(function (Builder $query) use ($user) {
                $query->where('owner_id', $user->id)
                    ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $user->id));
            });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = $this->queryForUser($user);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(fn (Builder $q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        return $query
            ->with(['owner', 'members'])
            ->orderByDesc('created_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findForUser(User $user, int $id): Team
    {
        return $this->queryForUser($user)
            ->with(['owner', 'members', 'projects', 'invitations.inviter', 'activityLogs'])
            ->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): Team
    {
        $data['owner_id'] = $user->id;
        $data['slug'] = ! empty($data['slug'])
            ? $this->uniqueSlug($data['slug'])
            : $this->uniqueSlug($data['name'] ?? null);

        $team = Team::create($data);

        $this->addMember($team, $user, 'owner');

        return $team;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Team $team, array $data): Team
    {
        if (array_key_exists('slug', $data) && ($data['slug'] ?? null)) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $team->id);
        } elseif (array_key_exists('name', $data) && ($data['name'] ?? null) && $data['name'] !== $team->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $team->id);
        }

        $team->update($data);

        return $team->fresh();
    }

    /**
     * Archive the team: read-only for everyone until restored (Q24, Q27). Its projects
     * and tasks are frozen with it and keep their own archive state. With an actor,
     * `TeamPolicy::archive` applies (owner and admin). Archiving twice changes nothing.
     *
     * @throws AuthorizationException
     */
    public function archive(Team $team, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'archive', [$team]);

        if (! $team->isArchived()) {
            $team->forceFill(['archived_at' => now()])->save();
        }
    }

    /**
     * Bring an archived team back. With an actor, `TeamPolicy::restore` applies.
     *
     * @throws AuthorizationException
     */
    public function restore(Team $team, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'restore', [$team]);

        $team->forceFill(['archived_at' => null])->save();
    }

    /**
     * What a hard delete of the team removes across all its projects, trashed tasks and
     * subtasks included.
     */
    public function deletionImpact(Team $team): DeletionImpact
    {
        return app(TaskService::class)->deletionImpactForProjects($team->projects()->pluck('id')->all());
    }

    /**
     * Hard delete (Q24). Owner only, archive first, and the exact task and subtask counts
     * (trashed ones included) must be confirmed. Without them, or with wrong ones, nothing
     * is deleted. All tasks of the team's projects are deleted first, then the team with its
     * projects, memberships and invitations. With an actor, `TeamPolicy::delete` applies.
     *
     * @param  array<string, mixed>  $confirmation  `tasks` and `subtasks`, as shown by deletionImpact()
     *
     * @throws AuthorizationException
     * @throws UnconfirmedDeletionException
     * @throws DomainException when the team is not archived
     */
    public function delete(Team $team, array $confirmation, ?User $actor = null): void
    {
        $this->authorizeActor($actor, 'delete', [$team]);

        if (! $team->isArchived()) {
            throw new DomainException('Archive the team before deleting it.');
        }

        DB::transaction(function () use ($team, $confirmation): void {
            Team::query()->whereKey($team->id)->lockForUpdate()->first();

            $impact = $this->deletionImpact($team);

            if (! $impact->matches($confirmation)) {
                throw new UnconfirmedDeletionException($impact, 'team', $team->name);
            }

            app(TaskService::class)->purgeTasksOfProjects($team->projects()->pluck('id')->all());

            $team->delete();
        });
    }

    /**
     * Add someone to the team. When `$addedBy` is given the same rules as an invitation
     * apply: only the owner adds admins, admins add members and viewers, nobody adds
     * an owner (Q22). Without an actor (team creation, seeders) nothing is checked.
     * Adding an existing member changes their role instead.
     *
     * @throws AuthorizationException
     */
    public function addMember(Team $team, User $user, string $role = 'member', ?User $addedBy = null): void
    {
        if ($team->members()->where('users.id', $user->id)->exists()) {
            $this->updateMemberRole($team, $user, $role, $addedBy);

            return;
        }

        $this->authorizeActor($addedBy, 'invite', [$team, $role]);

        $team->members()->attach($user->id, [
            'role' => $role,
            'joined_at' => now(),
        ]);

        $team->forgetRoleCache();
    }

    /**
     * Remove a member from the team (Q18). See detachMember() for the cascade. When
     * `$removedBy` is given, only an owner may remove an admin (Q22).
     *
     * @throws AuthorizationException
     * @throws LastOwnerException
     */
    public function removeMember(Team $team, User $user, ?User $removedBy = null): void
    {
        $this->authorizeActor($removedBy, 'removeMember', [$team, $user]);

        $this->detachMember($team, $user, TaskAssignmentsCancelled::REASON_REMOVED);
    }

    /**
     * A member leaves the team. Same cascade as removal, different notification reason.
     */
    public function leave(Team $team, User $user): void
    {
        $this->detachMember($team, $user, TaskAssignmentsCancelled::REASON_LEFT);
    }

    /**
     * Take a user out of the team because their account is being deleted (Q23). Unlike
     * leave() this works on an archived team too, because the account deletion is not a
     * write by a member and must not be blocked by the read-only rule (Q27, G8). Same
     * cascade as leave(), without notifications, and the recorded owner is handed to
     * another owner first. Callers must have dealt with a sole owner already.
     *
     * @throws LastOwnerException when the user is the only owner
     */
    public function detachForAccountDeletion(Team $team, User $user): void
    {
        DB::transaction(function () use ($team, $user): void {
            Team::query()->whereKey($team->id)->lockForUpdate()->first();

            $this->assertNotLastOwner($team, $user);
            $this->handOverRecordedOwner($team, $user);
            $this->removeFromTeamScope($team, $user);
        });

        $team->forgetRoleCache();
    }

    /**
     * Whether the user is the only owner of the team and somebody else is still a member.
     */
    public function isSoleOwnerWithOtherMembers(Team $team, User $user): bool
    {
        $owners = $this->ownerIds($team);

        return $owners->contains($user->id)
            && $owners->diff([$user->id])->isEmpty()
            && $team->memberships()->where('user_id', '<>', $user->id)->exists();
    }

    /**
     * Whether the user is the only owner of the team and nobody else is a member (G3).
     */
    public function isSoleOwnerAlone(Team $team, User $user): bool
    {
        $owners = $this->ownerIds($team);

        return $owners->contains($user->id)
            && $owners->diff([$user->id])->isEmpty()
            && ! $team->memberships()->where('user_id', '<>', $user->id)->exists();
    }

    /**
     * Take the person out of the team and out of everything it grants (Q18): their
     * project memberships in this team's projects and their task assignments there
     * (soft-deleted tasks included) are removed, in one transaction. Tasks, creators
     * and other teams are untouched. The last owner cannot be removed. Each creator of an affected live task gets one
     * notification listing those tasks, unless they are the person leaving.
     *
     * @param  TaskAssignmentsCancelled::REASON_*  $reason
     *
     * @throws LastOwnerException
     */
    private function detachMember(Team $team, User $user, string $reason): void
    {
        $affectedTasks = DB::transaction(function () use ($team, $user): Collection {
            // Serialize concurrent removals of owners.
            Team::query()->whereKey($team->id)->lockForUpdate()->first();

            $this->assertNotLastOwner($team, $user);
            $this->handOverRecordedOwner($team, $user);

            return $this->removeFromTeamScope($team, $user);
        });

        $team->forgetRoleCache();

        $affectedTasks
            ->reject(fn (Task $task): bool => $task->user_id === $user->id)
            ->groupBy('user_id')
            ->each(function (Collection $tasks, int $creatorId) use ($team, $user, $reason): void {
                User::query()->find($creatorId)?->notify(new TaskAssignmentsCancelled(
                    teamId: $team->id,
                    teamName: $team->name,
                    memberId: $user->id,
                    memberName: $user->name,
                    reason: $reason,
                    tasks: $tasks->map(fn (Task $task): array => ['id' => $task->id, 'title' => $task->title])->values()->all(),
                ));
            });
    }

    /**
     * Remove the user's project memberships and task assignments inside the team's projects
     * (soft-deleted tasks included) and their team membership. Returns the live tasks that
     * lost an assignment.
     *
     * @return Collection<int, Task>
     */
    private function removeFromTeamScope(Team $team, User $user): Collection
    {
        $projectIds = $team->projects()->pluck('projects.id');

        ProjectMember::query()
            ->where('user_id', $user->id)
            ->whereIn('project_id', $projectIds)
            ->delete();

        $assignedTaskIds = TaskAssignment::query()
            ->where('user_id', $user->id)
            ->whereIn('task_id', Task::withTrashed()->whereIn('project_id', $projectIds)->select('id'))
            ->pluck('task_id');

        $liveTasks = Task::query()->whereIn('id', $assignedTaskIds)->get(['id', 'title', 'user_id']);

        TaskAssignment::query()
            ->where('user_id', $user->id)
            ->whereIn('task_id', $assignedTaskIds)
            ->delete();

        $team->members()->detach($user->id);

        return $liveTasks;
    }

    /**
     * Change a member's role. Demoting the last owner is refused. When `$changedBy` is
     * given the policy applies: admins are managed by the owner only and the owner
     * role is only ever handed over by transferOwnership() (Q22).
     *
     * @throws AuthorizationException
     * @throws LastOwnerException
     */
    public function updateMemberRole(Team $team, User $user, string $role, ?User $changedBy = null): void
    {
        $this->authorizeActor($changedBy, 'changeRole', [$team, $user, $role]);

        DB::transaction(function () use ($team, $user, $role): void {
            if (! $team->members()->where('users.id', $user->id)->exists()) {
                return;
            }

            if ($role !== MemberRole::Owner->value) {
                $this->assertNotLastOwner($team, $user);
                $this->handOverRecordedOwner($team, $user);
            }

            $team->members()->updateExistingPivot($user->id, ['role' => $role]);
        });

        $team->forgetRoleCache();
    }

    /**
     * Hand the team to an existing member (Q22). The new owner gets the owner role and
     * becomes `teams.owner_id`, the person handing over (`$from`, default the recorded
     * owner) becomes an admin. Other owners stay owners, so a team always keeps one.
     *
     * @throws OwnershipTransferException
     */
    public function transferOwnership(Team $team, User $newOwner, ?User $from = null): void
    {
        DB::transaction(function () use ($team, $newOwner, $from): void {
            Team::query()->whereKey($team->id)->lockForUpdate()->first();

            $from ??= User::query()->findOrFail($team->owner_id);

            if (! $this->ownerIds($team)->contains($from->id)) {
                throw new OwnershipTransferException('Only an owner can transfer ownership.');
            }

            if ($from->is($newOwner)) {
                throw new OwnershipTransferException('Ownership must go to someone else.');
            }

            if (! $team->members()->where('users.id', $newOwner->id)->exists()) {
                throw new OwnershipTransferException('Ownership can only be transferred to an existing member.');
            }

            $team->members()->updateExistingPivot($newOwner->id, ['role' => MemberRole::Owner->value]);

            if ($team->members()->where('users.id', $from->id)->exists()) {
                $team->members()->updateExistingPivot($from->id, ['role' => MemberRole::Admin->value]);
            } else {
                $team->members()->attach($from->id, ['role' => MemberRole::Admin->value, 'joined_at' => now()]);
            }

            $team->forceFill(['owner_id' => $newOwner->id])->save();
        });

        $team->forgetRoleCache();
    }

    /**
     * Enforce a policy ability inside the service when the acting user is known.
     *
     * @param  array<int, mixed>  $arguments
     *
     * @throws AuthorizationException
     */
    private function authorizeActor(?User $actor, string $ability, array $arguments): void
    {
        if ($actor !== null) {
            Gate::forUser($actor)->authorize($ability, $arguments);
        }
    }

    /**
     * Ids of everyone who counts as an owner: owner-role members plus the recorded owner.
     *
     * @return Collection<int, int>
     */
    private function ownerIds(Team $team): Collection
    {
        return $team->memberships()
            ->where('role', MemberRole::Owner->value)
            ->pluck('user_id')
            ->push($team->owner_id)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();
    }

    /**
     * @throws LastOwnerException when the user is an owner and nobody else is
     */
    private function assertNotLastOwner(Team $team, User $user): void
    {
        $owners = $this->ownerIds($team);

        if ($owners->contains($user->id) && $owners->diff([$user->id])->isEmpty()) {
            throw new LastOwnerException;
        }
    }

    /**
     * `teams.owner_id` outranks the pivot role in Team::roleFor(), so when the
     * recorded owner stops being an owner it must point at one who still is.
     */
    private function handOverRecordedOwner(Team $team, User $user): void
    {
        if ($team->owner_id !== $user->id) {
            return;
        }

        $successor = $this->ownerIds($team)->first(fn (int $id): bool => $id !== $user->id);

        if ($successor !== null) {
            $team->forceFill(['owner_id' => $successor])->save();
        }
    }

    /**
     * Issue an invitation that expires after seven days. Only the token hash is
     * stored: the plain token is available once, on the returned model's
     * `plainToken`, so it can be emailed. When `$invitedBy` is given only the owner
     * may invite an admin, and nobody invites an owner (Q22).
     *
     * @throws AuthorizationException
     */
    public function invite(Team $team, string $email, ?User $invitedBy = null, string $role = 'member'): Invitation
    {
        $this->authorizeActor($invitedBy, 'invite', [$team, $role]);

        if ($role === MemberRole::Owner->value || MemberRole::tryFrom($role) === null) {
            throw new InvalidArgumentException('Invitations can grant member, viewer or admin only.');
        }

        $plainToken = Str::random(40);

        $invitation = Invitation::create([
            'team_id' => $team->id,
            'email' => $email,
            'role' => $role,
            'invited_by' => $invitedBy?->id ?? $team->owner_id,
            'token' => Invitation::hashToken($plainToken),
            'expires_at' => now()->addDays(7),
        ]);

        $invitation->plainToken = $plainToken;

        return $invitation;
    }

    public function uniqueSlug(?string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name ?: 'team') ?: 'team';
        $slug = $base;
        $count = 1;

        while (Team::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '<>', $ignoreId))
            ->exists()) {
            $slug = "{$base}-".$count++;
        }

        return $slug;
    }
}
