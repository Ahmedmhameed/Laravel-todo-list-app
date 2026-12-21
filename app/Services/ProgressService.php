<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;

/**
 * The one calculation of progress for projects and teams (G11): the share of completed
 * live top-level tasks. Subtasks and trashed tasks never count. A team's figure also leaves
 * out the tasks of archived projects. Nothing to count is 0%, not an error.
 */
class ProgressService
{
    /**
     * @return array{completed: int, total: int, percent: int}
     */
    public function forProject(Project $project): array
    {
        $total = $project->tasks()->whereNull('parent_task_id')->count();
        $completed = $project->tasks()->whereNull('parent_task_id')->where('status', TaskStatus::Completed)->count();

        return $this->summary($completed, $total);
    }

    /**
     * For a project loaded with `Project::withTaskProgress()`, so lists need no extra queries.
     *
     * @return array{completed: int, total: int, percent: int}
     */
    public function forListedProject(Project $project): array
    {
        return $this->summary(
            (int) $project->completed_top_level_tasks_count,
            (int) $project->top_level_tasks_count
        );
    }

    /**
     * @return array{completed: int, total: int, percent: int}
     */
    public function forTeam(Team $team): array
    {
        $tasks = fn () => Task::query()
            ->whereNull('parent_task_id')
            ->whereHas('project', fn ($project) => $project->where('team_id', $team->id)->whereNull('archived_at'));

        return $this->summary(
            $tasks()->where('status', TaskStatus::Completed)->count(),
            $tasks()->count()
        );
    }

    /**
     * One task: live direct subtasks decide when there are any (G17), else checklist items (G14), else the manual value.
     *
     * @return array{completed: int, total: int, percent: int, source: string}
     */
    public function forTask(Task $task, ?int $manual = null): array
    {
        $manual ??= (int) $task->getRawOriginal('progress_percentage');
        $attributes = $task->getAttributes();

        // G17: live direct subtasks come first.
        if (array_key_exists('subtasks_count', $attributes) && array_key_exists('subtasks_done_count', $attributes)) {
            $subtasks = (int) $attributes['subtasks_count'];
            $subtasksDone = (int) $attributes['subtasks_done_count'];
        } elseif ($task->exists) {
            $subtasks = $task->subtasks()->count();
            $subtasksDone = $subtasks > 0 ? $task->subtasks()->where('status', TaskStatus::Completed)->count() : 0;
        } else {
            $subtasks = $subtasksDone = 0;
        }

        if ($subtasks > 0) {
            return ['completed' => $subtasksDone, 'total' => $subtasks, 'percent' => $this->percent($subtasksDone, $subtasks), 'source' => 'subtasks'];
        }

        if (array_key_exists('checklist_count', $attributes)) {
            $total = (int) $attributes['checklist_count'];
            $completed = (int) ($attributes['checklist_done_count'] ?? 0);
        } elseif ($task->exists) {
            $total = $task->checklist()->count();
            $completed = $total > 0 ? $task->checklist()->where('completed', true)->count() : 0;
        } else {
            $total = $completed = 0;
        }

        return $total > 0
            ? ['completed' => $completed, 'total' => $total, 'percent' => $this->percent($completed, $total), 'source' => 'checklist']
            : ['completed' => 0, 'total' => 0, 'percent' => max(0, min(100, $manual)), 'source' => 'manual'];
    }

    public function percent(int $completed, int $total): int
    {
        return $total > 0 ? (int) round($completed / $total * 100) : 0;
    }

    /**
     * @return array{completed: int, total: int, percent: int}
     */
    private function summary(int $completed, int $total): array
    {
        return ['completed' => $completed, 'total' => $total, 'percent' => $this->percent($completed, $total)];
    }
}
