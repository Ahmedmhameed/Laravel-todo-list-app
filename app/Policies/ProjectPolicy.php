<?php

namespace App\Policies;

use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\User;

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
    public function update(User $user, Project $project): bool
    {
        return ! $project->isArchived() && ($project->roleFor($user)?->canManage() ?? false);
    }

    public function archive(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    /**
     * Owners and admins bring an archived project back. A project inside an archived
     * team stays frozen until the team is restored.
     */
    public function restore(User $user, Project $project): bool
    {
        return $project->isArchivedItself()
            && ! $project->team?->isArchived()
            && ($project->roleFor($user)?->canManage() ?? false);
    }

    /**
     * Hard delete is archive-first (Q24, P1-15): owners and admins, and only for a
     * project that was archived and whose team is not archived.
     */
    public function delete(User $user, Project $project): bool
    {
        return $this->restore($user, $project);
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    public function createTask(User $user, Project $project): bool
    {
        return ! $project->isArchived() && ($project->roleFor($user)?->atLeast(MemberRole::Member) ?? false);
    }
}
