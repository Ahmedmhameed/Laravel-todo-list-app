<?php

namespace App\Observers;

use App\Models\TaskComment;
use App\Services\ActivityRecorder;
use App\Services\NotificationDispatcher;

/**
 * A comment is written straight on the model, so an observer records it (P2-10, G19). The
 * author is the actor. Edits and deletes of comments are small changes and are not recorded.
 */
class TaskCommentObserver
{
    public function __construct(private readonly ActivityRecorder $activity) {}

    public function created(TaskComment $comment): void
    {
        if ($comment->task !== null) {
            $this->activity->task('comment.created', $comment->task, [], $comment->user);
            app(NotificationDispatcher::class)->taskCommented($comment->task, $comment->user);
        }
    }
}
