<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Base of the task notifications (P2-11, G20): stored in the database for the bell and sent by
 * mail unless the person turned email notifications off. The mail links to the open route, which
 * checks visibility before it shows the task.
 */
abstract class TaskNotification extends Notification
{
    public function __construct(
        public int $taskId,
        public string $title,
        public string $actorName,
    ) {}

    abstract public function message(): string;

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        $mailOff = $notifiable->settings?->email_notifications === false;

        return $mailOff ? ['database'] : ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->message())
            ->line($this->message())
            ->action('Open task', route('notifications.open', $this->id));
    }

    /**
     * @return array{kind: string, task_id: int, title: string, message: string}
     */
    public function toArray(object $notifiable): array
    {
        return ['kind' => 'task', 'task_id' => $this->taskId, 'title' => $this->title, 'message' => $this->message()];
    }
}
