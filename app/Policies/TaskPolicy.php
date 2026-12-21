<?php

namespace App\Policies;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Independent tasks are created freely. Creating inside a project is checked
     * by ProjectPolicy::createTask.
     */
    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $task->user_id === $user->id
            || $this->isAssignee($user, $task)
            || $this->roleFor($user, $task) !== null;
    }

    /**
     * Edit fields. Independent tasks belong to their creator. Project tasks follow the
     * effective project role (Member and above), so assignees alone cannot edit.
     */
    public function update(User $user, Task $task): Response
    {
        if ($reason = $this->frozenReason($task)) {
            return $reason->deny();
        }

        if ($task->project_id === null) {
            return $task->user_id === $user->id ? Response::allow() : DenialReason::CreatorOnly->deny();
        }

        return match (true) {
            ($role = $this->roleFor($user, $task)) === null => DenialReason::NotAMember->deny(),
            $role->atLeast(MemberRole::Member) => Response::allow(),
            default => DenialReason::ViewerReadOnly->deny(),
        };
    }

    /**
     * Change status and progress only.
     */
    public function updateProgress(User $user, Task $task): bool
    {
        return $this->frozenReason($task) === null && ($this->update($user, $task)->allowed() || $this->isAssignee($user, $task));
    }

    public function assign(User $user, Task $task): Response
    {
        return $this->update($user, $task);
    }

    /**
     * Owners and admins delete any task, members delete their own, viewers none.
     */
    public function delete(User $user, Task $task): Response
    {
        if ($reason = $this->frozenReason($task)) {
            return $reason->deny();
        }

        if ($task->project_id === null) {
            return $task->user_id === $user->id ? Response::allow() : DenialReason::CreatorOnly->deny();
        }

        return match ($this->roleFor($user, $task)) {
            MemberRole::Owner, MemberRole::Admin => Response::allow(),
            MemberRole::Member => $task->user_id === $user->id ? Response::allow() : DenialReason::MemberOwnTasksOnly->deny(),
            MemberRole::Viewer => DenialReason::ViewerReadOnly->deny(),
            null => DenialReason::NotAMember->deny(),
        };
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->frozenReason($task) === null && $this->view($user, $task);
    }

    public function watch(User $user, Task $task): bool
    {
        return $this->frozenReason($task) === null && $this->view($user, $task);
    }

    /**
     * Tasks of an archived project or team are read-only for everyone (Q27).
     */
    private function frozenReason(Task $task): ?DenialReason
    {
        $project = $task->project_id === null ? null : $task->project;

        return match (true) {
            $project === null => null,
            $project->isArchivedItself() => DenialReason::ProjectArchived,
            $project->team?->isArchived() ?? false => DenialReason::ProjectTeamArchived,
            default => null,
        };
    }

    private function roleFor(User $user, Task $task): ?MemberRole
    {
        return $task->project?->roleFor($user);
    }

    private function isAssignee(User $user, Task $task): bool
    {
        if ($task->relationLoaded('assignees')) {
            return $task->assignees->contains('id', $user->id);
        }

        return $task->assignees()->where('users.id', $user->id)->exists();
    }
}
