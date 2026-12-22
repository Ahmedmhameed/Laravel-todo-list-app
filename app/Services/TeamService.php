<?php

namespace App\Services;

use App\Enums\MemberRole;
use App\Exceptions\InvitationException;
use App\Exceptions\LastOwnerException;
use App\Exceptions\OwnershipTransferException;
use App\Exceptions\UnconfirmedDeletionException;
use App\Models\Invitation;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskWatcher;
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
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class TeamService
{
    /**
     * Base query for every team the user owns or belongs to.
     *
     * @return Builder<Team>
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
            LikeSearch::apply($query, ['name', 'description'], (string) $filters['search']);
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

        $recorder = app(ActivityRecorder::class);
        $recorder->muted(fn () => $this->addMember($team, $user, 'owner'));
        $recorder->team('team.created', $team, [], $user);
        $team->seedDefaultCategories();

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

        // An emptied slug field keeps the current one: a team always has a slug.
        if (array_key_exists('slug', $data) && blank($data['slug'])) {
            unset($data['slug']);
        }

        $team->update($data);

        $fields = collect(array_keys($team->getChanges()))->diff(['slug', 'updated_at'])->values()->all();

        if ($fields !== []) {
            app(ActivityRecorder::class)->team('team.updated', $team, ['fields' => $fields]);
        }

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
            app(ActivityRecorder::class)->team('team.archived', $team, [], $actor);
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

        $wasArchived = $team->isArchived();
        $team->forceFill(['archived_at' => null])->save();

        if ($wasArchived) {
            app(ActivityRecorder::class)->team('team.restored', $team, [], $actor);
        }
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

        // Everything of the team went with it, including its entries; this one is the actor's own (G19).
        app(ActivityRecorder::class)->team('team.deleted', $team, [], $actor, gone: true);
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
        app(ActivityRecorder::class)->team('member.added', $team, ['member' => $user->name, 'role' => $role], $addedBy);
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
        app(ActivityRecorder::class)->team('member.removed', $team, ['member' => $user->name], $removedBy);
    }

    /**
     * A member leaves the team. Same cascade as removal, different notification reason.
     */
    public function leave(Team $team, User $user): void
    {
        $this->detachMember($team, $user, TaskAssignmentsCancelled::REASON_LEFT);
        app(ActivityRecorder::class)->team('member.left', $team, ['member' => $user->name], $user);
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
     * project memberships in this team's projects and their task assignments and watches
     * there (soft-deleted tasks included) are removed, in one transaction. Tasks, creators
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
     * Remove the user's project memberships, task assignments and watches inside the team's
     * projects (soft-deleted tasks included) and their team membership. Returns the live tasks that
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

        TaskWatcher::query()
            ->where('user_id', $user->id)
            ->whereIn('task_id', Task::withTrashed()->whereIn('project_id', $projectIds)->select('id'))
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

        $recorded = false;

        DB::transaction(function () use ($team, $user, $role, &$recorded): void {
            if (! $team->members()->where('users.id', $user->id)->exists()) {
                return;
            }

            $recorded = true;

            if ($role !== MemberRole::Owner->value) {
                $this->assertNotLastOwner($team, $user);
                $this->handOverRecordedOwner($team, $user);
            }

            $team->members()->updateExistingPivot($user->id, ['role' => $role]);
        });

        $team->forgetRoleCache();

        if ($recorded) {
            app(ActivityRecorder::class)->team('member.role_changed', $team, ['member' => $user->name, 'role' => $role], $changedBy);
        }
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
        DB::transaction(function () use ($team, $newOwner, &$from): void {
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
        app(ActivityRecorder::class)->team('ownership.transferred', $team, ['from' => $from?->name, 'to' => $newOwner->name], $from);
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

        $email = Str::lower(trim($email));

        if (User::query()->whereRaw('lower(email) = ?', [$email])->whereHas('teams', fn (Builder $q) => $q->where('teams.id', $team->id))->exists()
            || User::query()->whereRaw('lower(email) = ?', [$email])->where('id', $team->owner_id)->exists()) {
            throw ValidationException::withMessages(['email' => "{$email} is already a member of this team."]);
        }

        if ($team->invitations()->pending()->where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => "There is already a pending invitation for {$email}."]);
        }

        $plainToken = Str::random(40);

        $invitation = Invitation::create([
            'team_id' => $team->id,
            'email' => $email,
            'role' => $role,
            'invited_by' => $invitedBy->id ?? $team->owner_id,
            'token' => Invitation::hashToken($plainToken),
            'expires_at' => now()->addDays(7),
        ]);

        $invitation->plainToken = $plainToken;
        app(ActivityRecorder::class)->team('invitation.sent', $team, ['email' => $email, 'role' => $role], $invitedBy);
        app(NotificationDispatcher::class)->invitationSent($email, $team->id, $team->name, $invitedBy);

        return $invitation;
    }

    /**
     * Resend (Q28, G4): a new token and a fresh seven days. The old link stops working
     * because only the new hash is stored. Accepted, declined and revoked invitations
     * cannot be resent; an expired one can.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function resendInvitation(Invitation $invitation, ?User $by = null): Invitation
    {
        $this->authorizeActor($by, 'resendInvitation', [$invitation->team, $invitation]);
        $this->assertOpen($invitation, 'resent');

        $plainToken = Str::random(40);
        $invitation->forceFill([
            'token' => Invitation::hashToken($plainToken),
            'expires_at' => now()->addDays(7),
        ])->save();
        $invitation->plainToken = $plainToken;
        app(ActivityRecorder::class)->team('invitation.resent', $invitation->team, ['email' => $invitation->email], $by);

        return $invitation;
    }

    /**
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function revokeInvitation(Invitation $invitation, ?User $by = null): void
    {
        $this->authorizeActor($by, 'revokeInvitation', [$invitation->team, $invitation]);
        $this->assertOpen($invitation, 'revoked');

        $invitation->forceFill(['revoked_at' => now()])->save();
        app(ActivityRecorder::class)->team('invitation.revoked', $invitation->team, ['email' => $invitation->email], $by);
    }

    private function assertOpen(Invitation $invitation, string $action): void
    {
        if ($invitation->isClosed()) {
            throw ValidationException::withMessages([
                'invitation' => "This invitation is {$invitation->status()} and cannot be {$action}.",
            ]);
        }
    }

    /**
     * Accept an invitation (Q6, Q7). The account email must equal the invited email, the
     * invitation must be pending and the team must not be archived. The membership gets the
     * invited role through the normal role rules and never replaces a higher existing role.
     *
     * @throws InvitationException
     */
    public function acceptInvitation(Invitation $invitation, User $user): Team
    {
        return DB::transaction(function () use ($invitation, $user): Team {
            $invitation = Invitation::query()->whereKey($invitation->id)->lockForUpdate()->firstOrFail();
            $this->assertUsableBy($invitation, $user);

            $team = $invitation->team;
            $current = $team->roleFor($user);

            app(ActivityRecorder::class)->muted(function () use ($current, $team, $user, $invitation): void {
                if ($current === null) {
                    $this->addMember($team, $user, $invitation->role->value);
                } elseif ($invitation->role->atLeast($current) && $invitation->role !== $current) {
                    $this->updateMemberRole($team, $user, $invitation->role->value);
                }
            });

            $invitation->forceFill(['accepted_at' => now()])->save();
            app(ActivityRecorder::class)->team('invitation.accepted', $team, ['email' => $invitation->email, 'role' => $invitation->role->value], $user);
            $team->forgetRoleCache();

            return $team;
        });
    }

    /**
     * @throws InvitationException
     */
    public function declineInvitation(Invitation $invitation, User $user): void
    {
        $this->assertUsableBy($invitation, $user);

        $invitation->forceFill(['declined_at' => now()])->save();
        app(ActivityRecorder::class)->team('invitation.declined', $invitation->team, ['email' => $invitation->email], $user);
    }

    /**
     * @throws InvitationException
     */
    public function assertUsableBy(Invitation $invitation, User $user): void
    {
        if (Str::lower($user->email) !== Str::lower($invitation->email)) {
            throw new InvitationException("This invitation was sent to {$invitation->email}. Log in or register with that address to accept it.");
        }

        match ($invitation->status()) {
            'accepted' => throw new InvitationException('This invitation was already used.'),
            'declined' => throw new InvitationException('This invitation was declined.'),
            'revoked' => throw new InvitationException('This invitation was withdrawn.'),
            'expired' => throw new InvitationException('This invitation has expired. Ask for a new one.'),
            default => null,
        };

        if ($invitation->team->isArchived()) {
            throw new InvitationException('This team is archived. Ask an owner to restore it first.');
        }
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
