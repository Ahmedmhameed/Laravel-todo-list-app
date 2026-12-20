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

    /**
     * Every write below is false for every role while the team is archived (Q27).
     * Only view, restore and delete (of an archived team) work then.
     */
    public function update(User $user, Team $team): bool
    {
        return ! $team->isArchived() && ($team->roleFor($user)?->canManage() ?? false);
    }

    public function archive(User $user, Team $team): bool
    {
        return $this->update($user, $team);
    }

    /**
     * Owners and admins bring an archived team back.
     */
    public function restore(User $user, Team $team): bool
    {
        return $team->isArchived() && ($team->roleFor($user)?->canManage() ?? false);
    }

    /**
     * Hard delete is archive-first and owner-only (Q24, P1-15).
     */
    public function delete(User $user, Team $team): bool
    {
        return $team->isArchived() && $team->roleFor($user) === MemberRole::Owner;
    }

    /**
     * Without a role: may this user invite anyone at all (owner, admin)? With a role:
     * only the owner invites admins, admins invite members and viewers, and nobody
     * invites an owner (ownership changes by transfer only, Q22).
     */
    public function invite(User $user, Team $team, MemberRole|string|null $role = null): bool
    {
        $actorRole = $team->roleFor($user);

        if ($team->isArchived() || ! $actorRole?->canManage()) {
            return false;
        }

        if ($role === null) {
            return true;
        }

        return match ($this->asRole($role)) {
            MemberRole::Admin => $actorRole === MemberRole::Owner,
            MemberRole::Member, MemberRole::Viewer => true,
            default => false,
        };
    }

    public function manageMembers(User $user, Team $team): bool
    {
        return $this->update($user, $team);
    }

    public function createProject(User $user, Team $team): bool
    {
        return ! $team->isArchived() && ($team->roleFor($user)?->atLeast(MemberRole::Member) ?? false);
    }

    /**
     * Only an owner hands the team over, and only to someone who already belongs to it.
     * Without a target this asks whether the user may transfer at all.
     */
    public function transferOwnership(User $user, Team $team, ?User $target = null): bool
    {
        if ($team->isArchived() || $team->roleFor($user) !== MemberRole::Owner) {
            return false;
        }

        return $target === null || (! $user->is($target) && $team->roleFor($target) !== null);
    }

    /**
     * Any non-owner member may leave. An owner must transfer ownership or delete the team first.
     */
    public function leave(User $user, Team $team): bool
    {
        $role = $team->roleFor($user);

        return ! $team->isArchived() && $role !== null && $role !== MemberRole::Owner;
    }

    public function removeMember(User $user, Team $team, User $target): bool
    {
        return $this->canActOnMember($user, $team, $target);
    }

    /**
     * Change a member's role. With a new role the result also depends on it: nobody
     * sets the owner role this way (use a transfer) and an admin cannot make admins.
     */
    public function changeRole(User $user, Team $team, User $target, MemberRole|string|null $newRole = null): bool
    {
        if (! $this->canActOnMember($user, $team, $target)) {
            return false;
        }

        if ($newRole === null) {
            return true;
        }

        return match ($this->asRole($newRole)) {
            MemberRole::Admin => $team->roleFor($user) === MemberRole::Owner,
            MemberRole::Member, MemberRole::Viewer => true,
            default => false,
        };
    }

    /**
     * Owners act on any other member. Admins act on members and viewers only, never on
     * admins or owners (Q22). Nobody acts on themself, so the last owner stays in place
     * (they must transfer ownership instead).
     */
    private function canActOnMember(User $user, Team $team, User $target): bool
    {
        $actorRole = $team->roleFor($user);
        $targetRole = $team->roleFor($target);

        if ($team->isArchived() || $actorRole === null || $targetRole === null || $user->is($target)) {
            return false;
        }

        return match ($actorRole) {
            MemberRole::Owner => true,
            MemberRole::Admin => in_array($targetRole, [MemberRole::Member, MemberRole::Viewer], true),
            default => false,
        };
    }

    private function asRole(MemberRole|string $role): ?MemberRole
    {
        return $role instanceof MemberRole ? $role : MemberRole::tryFrom($role);
    }
}
