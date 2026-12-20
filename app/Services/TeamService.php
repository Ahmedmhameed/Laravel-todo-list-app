<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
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

    public function removeMember(Team $team, User $user): void
    {
        $team->members()->detach($user->id);
    }

    public function updateMemberRole(Team $team, User $user, string $role): void
    {
        if (! $team->members()->where('users.id', $user->id)->exists()) {
            return;
        }

        $team->members()->updateExistingPivot($user->id, ['role' => $role]);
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
