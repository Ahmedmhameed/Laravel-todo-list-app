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
