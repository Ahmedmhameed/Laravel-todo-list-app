<?php

namespace App\Notifications;

/** You were assigned to a task (G20). */
class TaskAssigned extends TaskNotification
{
    public function message(): string
    {
        return "{$this->actorName} assigned you to {$this->title}.";
    }
}
