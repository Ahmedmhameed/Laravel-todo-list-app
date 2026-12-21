<?php

namespace App\Policies;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        return $project->roleFor($user) !== null;
    }

    /**
     * Every write is false for every role while the project, or its team, is archived
     * (Q27). Only view, restore and delete (of an archived project) work then.
     */
    public function update(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    public function archive(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    /**
     * Owners and admins bring an archived project back. A project inside an archived
     * team stays frozen until the team is restored.
     */
    public function restore(User $user, Project $project): Response
    {
        if ($project->team?->isArchived()) {
            return DenialReason::ProjectTeamArchived->deny();
        }

        if (! $project->isArchivedItself()) {
            return DenialReason::NotArchived->deny();
        }

        return $this->requireManager($project->roleFor($user));
    }

    /**
     * Hard delete is archive-first (Q24, P1-15): only owners and admins are told to archive, and only for a
     * project that was archived and whose team is not archived.
     */
    public function delete(User $user, Project $project): Response
    {
        $role = $project->roleFor($user);

        if ($role === null) {
            return DenialReason::NotAMember->deny();
        }

        if (! $role->canManage()) {
            return DenialReason::NeedsManager->deny();
        }

        if (! $project->isArchivedItself()) {
            return DenialReason::ArchiveFirst->deny();
        }

        return $this->restore($user, $project);
    }

    public function manageMembers(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    /**
     * Set a project role override (G12): admin, member or viewer, for a team member. Owner and
     * admin of the project manage; only the project owner sets or changes an admin. Nobody
     * changes their own role or the owner's. Pass `$role` to check the role being set.
     */
    public function setMemberRole(User $user, Project $project, User $target, MemberRole|string|null $role = null): Response
    {
        return $this->manageOverride($user, $project, $target, $role === null ? null : ($role instanceof MemberRole ? $role : MemberRole::tryFrom($role)), $role !== null);
    }

    public function removeMemberOverride(User $user, Project $project, User $target): Response
    {
        return $this->manageOverride($user, $project, $target, null, false);
    }

    private function manageOverride(User $user, Project $project, User $target, ?MemberRole $role, bool $roleGiven): Response
    {
        $manage = $this->manage($user, $project);

        if ($manage->denied()) {
            return $manage;
        }

        $actorRole = $project->roleFor($user);
        $targetRole = $project->roleFor($target);

        return match (true) {
            $user->is($target) => DenialReason::OwnProjectRole->deny(),
            $targetRole === MemberRole::Owner => DenialReason::ProjectOwnerKeepsRole->deny(),
            $project->team?->roleFor($target) === null => DenialReason::NotTeamMember->deny(),
            $roleGiven && ($role === null || $role === MemberRole::Owner) => DenialReason::ProjectOwnerKeepsRole->deny(),
            ($role === MemberRole::Admin || $targetRole === MemberRole::Admin) && $actorRole !== MemberRole::Owner => DenialReason::OnlyProjectOwnerSetsAdmins->deny(),
            default => Response::allow(),
        };
    }

    public function createTask(User $user, Project $project): Response
    {
        if ($reason = $this->archivedReason($project)) {
            return $reason->deny();
        }

        return match (true) {
            ($role = $project->roleFor($user)) === null => DenialReason::NotAMember->deny(),
            $role->atLeast(MemberRole::Member) => Response::allow(),
            default => DenialReason::ViewerReadOnly->deny(),
        };
    }

    /**
     * Owners and admins, on a project that is not archived and whose team is not archived.
     * The archive reason comes first so it shows for every role (Q27).
     */
    private function manage(User $user, Project $project): Response
    {
        if ($reason = $this->archivedReason($project)) {
            return $reason->deny();
        }

        return $this->requireManager($project->roleFor($user));
    }

    private function archivedReason(Project $project): ?DenialReason
    {
        return match (true) {
            $project->isArchivedItself() => DenialReason::ProjectArchived,
            $project->team?->isArchived() ?? false => DenialReason::ProjectTeamArchived,
            default => null,
        };
    }

    private function requireManager(?MemberRole $role): Response
    {
        return match (true) {
            $role === null => DenialReason::NotAMember->deny(),
            $role->canManage() => Response::allow(),
            default => DenialReason::NeedsManager->deny(),
        };
    }
}
