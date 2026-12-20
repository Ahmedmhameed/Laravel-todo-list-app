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

    public function update(User $user, Project $project): bool
    {
        return $project->roleFor($user)?->canManage() ?? false;
    }

    public function archive(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    public function delete(User $user, Project $project): bool
    {
        return $project->roleFor($user) === MemberRole::Owner;
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    public function createTask(User $user, Project $project): bool
    {
        return $project->roleFor($user)?->atLeast(MemberRole::Member) ?? false;
    }
}
