<?php

namespace Database\Seeders;

use App\Models\Label;
use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskLabelSeeder extends Seeder
{
    /**
     * Tag existing project tasks with labels from the same team.
     */
    public function run(): void
    {
        Task::query()
            ->whereNotNull('project_id')
            ->with('project')
            ->inRandomOrder()
            ->limit(20)
            ->get()
            ->each(function (Task $task): void {
                $labelIds = Label::query()
                    ->where('team_id', $task->project->team_id)
                    ->inRandomOrder()
                    ->limit(2)
                    ->pluck('id');

                $task->labels()->syncWithoutDetaching($labelIds);
            });
    }
}
