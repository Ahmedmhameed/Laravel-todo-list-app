<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * An existing account was invited to a team (G20). In-app only: the invitation mail already
 * carries the email side. It points to the invitation banner on the dashboard (P2-04).
 */
class TeamInvitationReceived extends Notification
{
    public function __construct(
        public int $teamId,
        public string $teamName,
        public string $inviterName,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{kind: string, team_id: int, message: string}
     */
    public function toArray(object $notifiable): array
    {
        return ['kind' => 'invitation', 'team_id' => $this->teamId, 'message' => "{$this->inviterName} invited you to join {$this->teamName}."];
    }
}
