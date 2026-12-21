<?php

namespace App\Notifications;

/** A new comment on a task you are assigned to or watch (G20). */
class TaskCommented extends TaskNotification
{
    public function message(): string
    {
        return "{$this->actorName} commented on {$this->title}.";
    }
}
