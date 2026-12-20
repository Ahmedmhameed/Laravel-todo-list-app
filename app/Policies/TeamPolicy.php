<?php

namespace App\Policies;

use App\Enums\MemberRole;
use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Team $team): bool
    {
        return $team->roleFor($user) !== null;
    }

    public function update(User $user, Team $team): bool
    {
        return $team->roleFor($user)?->canManage() ?? false;
    }

    public function archive(User $user, Team $team): bool
    {
        return $this->update($user, $team);
    }

    public function delete(User $user, Team $team): bool
    {
        return $team->roleFor($user) === MemberRole::Owner;
    }

    public function invite(User $user, Team $team): bool
    {
        return $this->update($user, $team);
    }

    public function manageMembers(User $user, Team $team): bool
    {
        return $this->update($user, $team);
    }

    public function createProject(User $user, Team $team): bool
    {
        return $team->roleFor($user)?->atLeast(MemberRole::Member) ?? false;
    }

    public function transferOwnership(User $user, Team $team): bool
    {
        return $this->delete($user, $team);
    }

    /**
     * Any non-owner member may leave. An owner must transfer ownership or delete the team first.
     */
    public function leave(User $user, Team $team): bool
    {
        $role = $team->roleFor($user);

        return $role !== null && $role !== MemberRole::Owner;
    }

    public function removeMember(User $user, Team $team, User $target): bool
    {
        return $this->canActOnMember($user, $team, $target);
    }

    public function changeRole(User $user, Team $team, User $target): bool
    {
        return $this->canActOnMember($user, $team, $target);
    }

    /**
     * Owners act on any other member, admins on any non-owner. Nobody acts on themself,
     * which keeps the last owner in place (they must transfer ownership instead).
     */
    private function canActOnMember(User $user, Team $team, User $target): bool
    {
        $actorRole = $team->roleFor($user);
        $targetRole = $team->roleFor($target);

        if ($actorRole === null || $targetRole === null || $user->is($target)) {
            return false;
        }

        return match ($actorRole) {
            MemberRole::Owner => true,
            MemberRole::Admin => $targetRole !== MemberRole::Owner,
            default => false,
        };
    }
}
