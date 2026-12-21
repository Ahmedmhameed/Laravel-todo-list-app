<?php

namespace App\Policies;

use App\Enums\DenialReason;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Edit and delete comments (G13). The author edits and deletes their own. Owner and admin of
 * the project delete any comment on a project task; on an independent task the creator does.
 * Nobody edits someone else's comment. Archived projects and teams are read-only (Q27): that
 * answer comes from TaskPolicy::comment, so it stays in one place.
 */
class TaskCommentPolicy
{
    public function update(User $user, TaskComment $comment): Response
    {
        $base = app(TaskPolicy::class)->comment($user, $comment->task);

        if ($base->denied()) {
            return $base;
        }

        return $comment->user_id === $user->id ? Response::allow() : DenialReason::CommentAuthorOnly->deny();
    }

    public function delete(User $user, TaskComment $comment): Response
    {
        $task = $comment->task;
        $base = app(TaskPolicy::class)->comment($user, $task);

        if ($base->denied()) {
            return $base;
        }

        $mayModerate = $task->project_id === null
            ? $task->user_id === $user->id
            : ($task->project?->roleFor($user)?->canManage() ?? false);

        return $comment->user_id === $user->id || $mayModerate
            ? Response::allow()
            : DenialReason::CommentAuthorOrManager->deny();
    }
}
