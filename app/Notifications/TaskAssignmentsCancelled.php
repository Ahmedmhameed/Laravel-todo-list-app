<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Tells a task creator that someone's assignment on their tasks was cancelled
 * because that person left, or was removed from, the team (Q18).
 */
class TaskAssignmentsCancelled extends Notification
{
    public const REASON_LEFT = 'left';

    public const REASON_REMOVED = 'removed';

    /**
     * @param  self::REASON_*  $reason
     * @param  list<array{id: int, title: string}>  $tasks
     */
    public function __construct(
        public int $teamId,
        public string $teamName,
        public int $memberId,
        public string $memberName,
        public string $reason,
        public array $tasks,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{team_id: int, team_name: string, member_id: int, member_name: string, reason: string, tasks: list<array{id: int, title: string}>}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'team_id' => $this->teamId,
            'team_name' => $this->teamName,
            'member_id' => $this->memberId,
            'member_name' => $this->memberName,
            'reason' => $this->reason,
            'tasks' => $this->tasks,
        ];
    }
}
