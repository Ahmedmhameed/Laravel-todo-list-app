<?php

namespace App\Policies;

use App\Enums\MemberRole;
use App\Models\Task;
use App\Models\User;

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
    public function update(User $user, Task $task): bool
    {
        if ($this->isFrozen($task)) {
            return false;
        }

        if ($task->project_id === null) {
            return $task->user_id === $user->id;
        }

        return $this->roleFor($user, $task)?->atLeast(MemberRole::Member) ?? false;
    }

    /**
     * Change status and progress only.
     */
    public function updateProgress(User $user, Task $task): bool
    {
        return ! $this->isFrozen($task) && ($this->update($user, $task) || $this->isAssignee($user, $task));
    }

    public function assign(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }

    /**
     * Owners and admins delete any task, members delete their own, viewers none.
     */
    public function delete(User $user, Task $task): bool
    {
        if ($this->isFrozen($task)) {
            return false;
        }

        if ($task->project_id === null) {
            return $task->user_id === $user->id;
        }

        return match ($this->roleFor($user, $task)) {
            MemberRole::Owner, MemberRole::Admin => true,
            MemberRole::Member => $task->user_id === $user->id,
            default => false,
        };
    }

    public function comment(User $user, Task $task): bool
    {
        return ! $this->isFrozen($task) && $this->view($user, $task);
    }

    public function watch(User $user, Task $task): bool
    {
        return ! $this->isFrozen($task) && $this->view($user, $task);
    }

    /**
     * Tasks of an archived project or team are read-only for everyone (Q27).
     */
    private function isFrozen(Task $task): bool
    {
        return $task->project_id !== null && ($task->project?->isArchived() ?? false);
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
