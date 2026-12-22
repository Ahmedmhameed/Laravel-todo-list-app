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

    /**
     * A project task is seen with a role on its project; an independent one by its creator
     * and assignees (G42).
     */
    public function view(User $user, Task $task): bool
    {
        return $task->project_id === null
            ? $task->user_id === $user->id || $this->isAssignee($user, $task)
            : $this->roleFor($user, $task) !== null;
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
    public function updateProgress(User $user, Task $task): Response
    {
        if ($reason = $this->frozenReason($task)) {
            return $reason->deny();
        }

        $update = $this->update($user, $task);

        return $update->allowed() || ($this->view($user, $task) && $this->isAssignee($user, $task)) ? Response::allow() : $update;
    }

    /**
     * Add a subtask (G17): the field-edit rule on the parent, and the parent must be at most at
     * level two, so the tree stays three levels deep.
     */
    public function addSubtask(User $user, Task $task): Response
    {
        $update = $this->update($user, $task);

        if ($update->denied()) {
            return $update;
        }

        return $task->depth() >= Task::MAX_DEPTH ? DenialReason::SubtaskDepthLimit->deny() : Response::allow();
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

    /**
     * Bring a task back from the trash (Q20). The delete rules apply, so owners and admins
     * restore any task, members their own, and an independent task only its creator. A
     * task of an archived project or team stays in the trash (Q27), and so does a subtask
     * whose parent is still there: restore the parent first.
     */
    public function restore(User $user, Task $task): Response
    {
        if (! $task->trashed()) {
            return DenialReason::NotInTrash->deny();
        }

        if ($reason = $this->frozenReason($task)) {
            return $reason->deny();
        }

        if ($task->parent_task_id !== null && Task::onlyTrashed()->whereKey($task->parent_task_id)->exists()) {
            return DenialReason::ParentInTrash->deny();
        }

        return $this->delete($user, $task);
    }

    /**
     * Post or reply (Q10, G13): everyone who can see the task, viewers included, unless the
     * project or its team is archived (Q27).
     */
    public function comment(User $user, Task $task): Response
    {
        if (! $this->view($user, $task)) {
            return DenialReason::NotAMember->deny();
        }

        return ($reason = $this->frozenReason($task)) ? $reason->deny() : Response::allow();
    }

    /**
     * Watch and unwatch (G21): the same right as viewing, unless the project or its team is
     * archived (Q27).
     */
    public function watch(User $user, Task $task): Response
    {
        return $this->comment($user, $task);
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
