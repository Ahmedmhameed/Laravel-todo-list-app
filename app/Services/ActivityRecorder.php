<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * The one place that writes the activity log (P2-10, G19). The services call it, never the
 * controllers. An entry stores the action, the actor (the given user, else the signed-in one),
 * the team, the project, the task when there is one, and a small properties array. Personal
 * tasks have no team and no project (D2). Small changes (checklist order, ticks, labels) are
 * simply never passed here.
 */
class ActivityRecorder
{
    private static int $muted = 0;

    /**
     * Run something without recording, for a step that is part of a bigger recorded action
     * (the owner joining a new team, the member joining by invitation).
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function muted(Closure $callback): mixed
    {
        self::$muted++;

        try {
            return $callback();
        } finally {
            self::$muted--;
        }
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    public function task(string $action, Task $task, array $properties = [], ?User $actor = null): void
    {
        $teamId = $task->project_id === null ? null : Project::query()->whereKey($task->project_id)->value('team_id');

        $this->write($action, $teamId, $task->project_id, $task->id, ['title' => $task->title] + $properties, $actor);
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    public function project(string $action, Project $project, array $properties = [], ?User $actor = null, bool $gone = false): void
    {
        $this->write($action, $project->team_id, $gone ? null : $project->id, null, ['name' => $project->name] + $properties, $actor);
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    public function team(string $action, Team $team, array $properties = [], ?User $actor = null, bool $gone = false): void
    {
        $this->write($action, $gone ? null : $team->id, null, null, ['name' => $team->name] + $properties, $actor);
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    private function write(string $action, ?int $teamId, ?int $projectId, ?int $taskId, array $properties, ?User $actor): void
    {
        if (self::$muted > 0) {
            return;
        }

        ActivityLog::query()->create([
            'user_id' => ($actor ?? Auth::user())?->id,
            'team_id' => $teamId,
            'project_id' => $projectId,
            'task_id' => $taskId,
            'action' => $action,
            'properties' => $properties,
        ]);
    }
}
