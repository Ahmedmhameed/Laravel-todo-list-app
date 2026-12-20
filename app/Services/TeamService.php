<?php

namespace App\Services;

use App\Enums\MemberRole;
use App\Exceptions\LastOwnerException;
use App\Models\Invitation;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssignmentsCancelled;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function delete(Team $team): void
    {
        $team->delete();
    }

    public function addMember(Team $team, User $user, string $role = 'member'): void
    {
        if ($team->members()->where('users.id', $user->id)->exists()) {
            $team->members()->updateExistingPivot($user->id, [
                'role' => $role,
                'joined_at' => now(),
            ]);

            return;
        }

        $team->members()->attach($user->id, [
            'role' => $role,
            'joined_at' => now(),
        ]);
    }

    /**
     * Remove a member from the team (Q18). See detachMember() for the cascade.
     */
    public function removeMember(Team $team, User $user): void
    {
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
        });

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
     * Change a member's role. Demoting the last owner is refused.
     *
     * @throws LastOwnerException
     */
    public function updateMemberRole(Team $team, User $user, string $role): void
    {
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
     * `plainToken`, so it can be emailed.
     */
    public function invite(Team $team, string $email, ?User $invitedBy = null, string $role = 'member'): Invitation
    {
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
