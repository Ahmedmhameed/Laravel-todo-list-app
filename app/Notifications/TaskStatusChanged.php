<?php

namespace App\Notifications;

use App\Enums\TaskStatus;

/** The status of a task you are assigned to or watch changed (G20). */
class TaskStatusChanged extends TaskNotification
{
    public function __construct(int $taskId, string $title, string $actorName, public string $toStatus)
    {
        parent::__construct($taskId, $title, $actorName);
    }

    public function message(): string
    {
        $label = TaskStatus::tryFrom($this->toStatus)?->label() ?? $this->toStatus;

        return "{$this->actorName} moved {$this->title} to {$label}.";
    }
}
