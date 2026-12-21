<?php

namespace App\Services;

use App\Notifications\TaskAssignmentsCancelled;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Turns a stored notification into its sentence and its kind, so old and new rows read the same.
 */
class NotificationPresenter
{
    public static function kind(DatabaseNotification $notification): ?string
    {
        $data = $notification->data;

        return $data['kind'] ?? match (true) {
            isset($data['task_id']) => 'task',
            isset($data['team_id']) => 'team',
            default => null,
        };
    }

    public static function message(DatabaseNotification $notification): string
    {
        $data = $notification->data;

        if (isset($data['message'])) {
            return $data['message'];
        }

        if ($notification->type === TaskAssignmentsCancelled::class) {
            $did = ($data['reason'] ?? '') === TaskAssignmentsCancelled::REASON_LEFT ? 'left' : 'was removed from';
            $count = count($data['tasks'] ?? []);

            return "{$data['member_name']} {$did} {$data['team_name']}: {$count} ".($count === 1 ? 'assignment' : 'assignments').' cancelled.';
        }

        return 'You have a new notification.';
    }
}
