<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskCommented;
use App\Notifications\TaskStatusChanged;
use App\Notifications\TeamInvitationReceived;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Decides who is told about what (P2-11, G20). Nobody is told about their own action. A task
 * notification goes only to people who can see the task at this moment, and nothing is sent
 * while the task's project or team is archived. Called from the services.
 */
class NotificationDispatcher
{
    public function __construct(private readonly TaskService $tasks) {}

    public function taskAssigned(Task $task, User $assignee, ?User $actor = null): void
    {
        $actor ??= Auth::user();

        if ($actor?->is($assignee) || $this->isFrozen($task) || ! $this->canSee($assignee, $task)) {
            return;
        }

        $assignee->notify(new TaskAssigned($task->id, $task->title, $actor?->name ?? 'Someone'));
    }

    public function taskCommented(Task $task, ?User $actor = null): void
    {
        $actor ??= Auth::user();

        foreach ($this->followers($task, $actor) as $user) {
            $user->notify(new TaskCommented($task->id, $task->title, $actor?->name ?? 'Someone'));
        }
    }

    public function taskStatusChanged(Task $task, string $from, string $to, ?User $actor = null): void
    {
        $actor ??= Auth::user();

        foreach ($this->followers($task, $actor) as $user) {
            $user->notify(new TaskStatusChanged($task->id, $task->title, $actor?->name ?? 'Someone', $to));
        }
    }

    public function invitationSent(string $email, int $teamId, string $teamName, ?User $inviter): void
    {
        $user = User::query()->whereRaw('lower(email) = ?', [mb_strtolower($email)])->first();

        if ($user === null || $inviter?->is($user)) {
            return;
        }

        $user->notify(new TeamInvitationReceived($teamId, $teamName, $inviter?->name ?? 'A team admin'));
    }

    /**
     * Assignees and watchers, each once, without the actor, who can see the task now.
     *
     * @return Collection<int, User>
     */
    private function followers(Task $task, ?User $actor): Collection
    {
        if ($this->isFrozen($task)) {
            return collect();
        }

        return $task->assignees()->get()->merge($task->watchers()->get())
            ->unique('id')
            ->reject(fn (User $user): bool => $actor?->is($user) ?? false)
            ->filter(fn (User $user): bool => $this->canSee($user, $task))
            ->values();
    }

    private function canSee(User $user, Task $task): bool
    {
        return $this->tasks->queryForUser($user)->whereKey($task->id)->exists();
    }

    private function isFrozen(Task $task): bool
    {
        $project = $task->project_id === null ? null : $task->project()->with('team')->first();

        return $project?->isArchived() ?? false;
    }
}
