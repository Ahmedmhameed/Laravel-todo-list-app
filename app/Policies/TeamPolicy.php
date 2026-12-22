<?php

namespace App\Policies;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\Response;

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
    public function update(User $user, Team $team): Response
    {
        return $this->manage($user, $team);
    }

    public function archive(User $user, Team $team): Response
    {
        return $this->manage($user, $team);
    }

    /**
     * Owners and admins bring an archived team back.
     */
    public function restore(User $user, Team $team): Response
    {
        if (! $team->isArchived()) {
            return DenialReason::NotArchived->deny();
        }

        return $this->requireManager($team->roleFor($user));
    }

    /**
     * Hard delete is owner-only and archive-first (Q24, P1-15). Anyone else is told it is the owner's, only the owner is told to archive first.
     */
    public function delete(User $user, Team $team): Response
    {
        $role = $team->roleFor($user);

        if ($role === null) {
            return DenialReason::NotAMember->deny();
        }

        if ($role !== MemberRole::Owner) {
            return DenialReason::OwnerOnlyDeletes->deny();
        }

        return $team->isArchived() ? Response::allow() : DenialReason::ArchiveFirst->deny();
    }

    /**
     * Without a role: may this user invite anyone at all (owner, admin)? With a role:
     * only the owner invites admins, admins invite members and viewers, and nobody
     * invites an owner (ownership changes by transfer only, Q22).
     */
    public function invite(User $user, Team $team, MemberRole|string|null $role = null): Response
    {
        $actorRole = $team->roleFor($user);

        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        if ($actorRole === null) {
            return DenialReason::NotAMember->deny();
        }

        if (! $actorRole->canManage()) {
            return DenialReason::NeedsManager->deny();
        }

        if ($role === null) {
            return Response::allow();
        }

        return match ($this->asRole($role)) {
            MemberRole::Admin => $actorRole === MemberRole::Owner ? Response::allow() : DenialReason::OnlyOwnerMakesAdmins->deny(),
            MemberRole::Member, MemberRole::Viewer => Response::allow(),
            default => DenialReason::OwnerRoleByTransfer->deny(),
        };
    }

    /**
     * Resend a pending invitation (Q28, G4): the same people who may invite it. An admin
     * cannot touch an admin invitation (Q22).
     */
    public function resendInvitation(User $user, Team $team, Invitation $invitation): Response
    {
        return $this->manageInvitation($user, $team, $invitation);
    }

    public function revokeInvitation(User $user, Team $team, Invitation $invitation): Response
    {
        return $this->manageInvitation($user, $team, $invitation);
    }

    private function manageInvitation(User $user, Team $team, Invitation $invitation): Response
    {
        $role = $team->roleFor($user);

        return match (true) {
            $team->isArchived() => DenialReason::TeamArchived->deny(),
            $role === null => DenialReason::NotAMember->deny(),
            ! $role->canManage() => DenialReason::NeedsManager->deny(),
            $invitation->role === MemberRole::Admin && $role !== MemberRole::Owner => DenialReason::AdminsManagedByOwner->deny(),
            default => Response::allow(),
        };
    }

    /**
     * The reports page and its CSV export (G25): everyone in the team, on an archived team too,
     * because reading writes nothing. Which tasks are counted is the task visibility scope.
     */
    public function viewReports(User $user, Team $team): Response
    {
        return $team->roleFor($user) === null ? DenialReason::NotAMember->deny() : Response::allow();
    }

    public function manageMembers(User $user, Team $team): Response
    {
        return $this->manage($user, $team);
    }

    /**
     * Create, rename, recolour and delete the team's labels and categories (G15).
     */
    public function manageTags(User $user, Team $team): Response
    {
        return $this->manage($user, $team);
    }

    public function createProject(User $user, Team $team): Response
    {
        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        return $this->requireMember($team->roleFor($user));
    }

    /**
     * Only an owner hands the team over, and only to someone who already belongs to it.
     * Without a target this asks whether the user may transfer at all.
     */
    public function transferOwnership(User $user, Team $team, ?User $target = null): Response
    {
        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        $role = $team->roleFor($user);

        if ($role === null) {
            return DenialReason::NotAMember->deny();
        }

        if ($role !== MemberRole::Owner) {
            return DenialReason::OwnerOnly->deny();
        }

        return match (true) {
            $target === null => Response::allow(),
            $user->is($target) => DenialReason::TransferToSelf->deny(),
            $team->roleFor($target) === null => DenialReason::TransferNeedsMember->deny(),
            default => Response::allow(),
        };
    }

    /**
     * Any non-owner member may leave. An owner must transfer ownership or delete the team first.
     */
    public function leave(User $user, Team $team): Response
    {
        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        return match ($team->roleFor($user)) {
            null => DenialReason::NotAMember->deny(),
            MemberRole::Owner => DenialReason::OwnerMustTransfer->deny(),
            default => Response::allow(),
        };
    }

    public function removeMember(User $user, Team $team, User $target): Response
    {
        return $this->actOnMember($user, $team, $target);
    }

    /**
     * Change a member's role. With a new role the result also depends on it: nobody
     * sets the owner role this way (use a transfer) and an admin cannot make admins.
     */
    public function changeRole(User $user, Team $team, User $target, MemberRole|string|null $newRole = null): Response
    {
        $response = $this->actOnMember($user, $team, $target);

        if ($response->denied() || $newRole === null) {
            return $response;
        }

        return match ($this->asRole($newRole)) {
            MemberRole::Admin => $team->roleFor($user) === MemberRole::Owner ? Response::allow() : DenialReason::OnlyOwnerMakesAdmins->deny(),
            MemberRole::Member, MemberRole::Viewer => Response::allow(),
            default => DenialReason::OwnerRoleByTransfer->deny(),
        };
    }

    /**
     * Owners act on any other member. Admins act on members and viewers only, never on
     * admins or owners (Q22). Nobody acts on themself, so the last owner stays in place
     * (they must transfer ownership instead).
     */
    private function actOnMember(User $user, Team $team, User $target): Response
    {
        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        $actorRole = $team->roleFor($user);
        $targetRole = $team->roleFor($target);

        return match (true) {
            $actorRole === null => DenialReason::NotAMember->deny(),
            ! $actorRole->canManage() => DenialReason::NeedsManager->deny(),
            $targetRole === null => DenialReason::TargetNotMember->deny(),
            $user->is($target) => DenialReason::CannotActOnSelf->deny(),
            $actorRole === MemberRole::Owner => Response::allow(),
            in_array($targetRole, [MemberRole::Member, MemberRole::Viewer], true) => Response::allow(),
            $targetRole === MemberRole::Owner => DenialReason::OwnerIsProtected->deny(),
            default => DenialReason::AdminsManagedByOwner->deny(),
        };
    }

    private function asRole(MemberRole|string $role): ?MemberRole
    {
        return $role instanceof MemberRole ? $role : MemberRole::tryFrom($role);
    }

    /**
     * Owners and admins, on a team that is not archived. The archive reason comes first so
     * it shows for every role (Q27).
     */
    private function manage(User $user, Team $team): Response
    {
        if ($team->isArchived()) {
            return DenialReason::TeamArchived->deny();
        }

        return $this->requireManager($team->roleFor($user));
    }

    private function requireManager(?MemberRole $role): Response
    {
        return match (true) {
            $role === null => DenialReason::NotAMember->deny(),
            $role->canManage() => Response::allow(),
            default => DenialReason::NeedsManager->deny(),
        };
    }

    private function requireMember(?MemberRole $role): Response
    {
        return match (true) {
            $role === null => DenialReason::NotAMember->deny(),
            $role->atLeast(MemberRole::Member) => Response::allow(),
            default => DenialReason::ViewerReadOnly->deny(),
        };
    }
}
