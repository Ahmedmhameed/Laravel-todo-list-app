<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Services\ProgressService;

/**
 * G11: progress is the share of completed live top-level tasks. Subtasks, trashed tasks
 * and the tasks of archived projects (in a team's figure) are left out. No tasks is 0%.
 */
function topLevel(Project $project, string $status, int $count = 1): void
{
    Task::factory()->count($count)->create(['project_id' => $project->id, 'parent_task_id' => null, 'status' => $status]);
}

it('rounds the share to a whole percent and never divides by zero', function (int $done, int $total, int $expected) {
    expect(app(ProgressService::class)->percent($done, $total))->toBe($expected);
})->with([
    'no tasks is 0%' => [0, 0, 0],
    'none done' => [0, 4, 0],
    'one of three' => [1, 3, 33],
    'two of three' => [2, 3, 67],
    'half' => [1, 2, 50],
    'all done' => [5, 5, 100],
]);

describe('project', function () {
    it('counts completed live top-level tasks over all live top-level tasks', function () {
        $project = Project::factory()->create();
        topLevel($project, 'completed', 2);
        topLevel($project, 'in_progress');
        topLevel($project, 'backlog');

        expect(app(ProgressService::class)->forProject($project))->toBe(['completed' => 2, 'total' => 4, 'percent' => 50]);
    });

    it('leaves subtasks out, completed or not', function () {
        $project = Project::factory()->create();
        $parent = Task::factory()->create(['project_id' => $project->id, 'status' => 'in_progress', 'parent_task_id' => null]);
        Task::factory()->count(3)->create(['project_id' => $project->id, 'parent_task_id' => $parent->id, 'status' => 'completed']);

        expect(app(ProgressService::class)->forProject($project))->toBe(['completed' => 0, 'total' => 1, 'percent' => 0]);
    });

    it('leaves trashed tasks out', function () {
        $project = Project::factory()->create();
        topLevel($project, 'completed');
        $trashed = Task::factory()->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => null]);
        $trashed->delete();
        $trashedOpen = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
        $trashedOpen->delete();

        expect(app(ProgressService::class)->forProject($project))->toBe(['completed' => 1, 'total' => 1, 'percent' => 100]);
    });

    it('shows 0% for a project without tasks', function () {
        expect(app(ProgressService::class)->forProject(Project::factory()->create()))->toBe(['completed' => 0, 'total' => 0, 'percent' => 0]);
    });

    it('still reports its own progress when it is archived', function () {
        $project = Project::factory()->archived()->create();
        topLevel($project, 'completed');
        topLevel($project, 'backlog');

        expect(app(ProgressService::class)->forProject($project)['percent'])->toBe(50);
    });

    it('reports the same numbers through the list scope', function () {
        $project = Project::factory()->create();
        topLevel($project, 'completed');
        topLevel($project, 'backlog', 2);
        $parent = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null, 'status' => 'backlog']);
        Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $parent->id, 'status' => 'completed']);
        Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null, 'status' => 'completed'])->delete();

        $listed = Project::query()->withTaskProgress()->findOrFail($project->id);

        expect(app(ProgressService::class)->forListedProject($listed))->toBe(app(ProgressService::class)->forProject($project));
    });
});

describe('team', function () {
    it('adds up the live top-level tasks of its projects', function () {
        $team = Team::factory()->create();
        $a = Project::factory()->create(['team_id' => $team->id]);
        $b = Project::factory()->create(['team_id' => $team->id]);
        topLevel($a, 'completed');
        topLevel($a, 'backlog');
        topLevel($b, 'completed', 2);

        expect(app(ProgressService::class)->forTeam($team))->toBe(['completed' => 3, 'total' => 4, 'percent' => 75]);
    });

    it('leaves subtasks and trashed tasks out', function () {
        $team = Team::factory()->create();
        $project = Project::factory()->create(['team_id' => $team->id]);
        $parent = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null, 'status' => 'completed']);
        Task::factory()->count(2)->create(['project_id' => $project->id, 'parent_task_id' => $parent->id, 'status' => 'backlog']);
        Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null, 'status' => 'backlog'])->delete();

        expect(app(ProgressService::class)->forTeam($team))->toBe(['completed' => 1, 'total' => 1, 'percent' => 100]);
    });

    it('leaves the tasks of archived projects out', function () {
        $team = Team::factory()->create();
        $live = Project::factory()->create(['team_id' => $team->id]);
        $archived = Project::factory()->archived()->create(['team_id' => $team->id]);
        topLevel($live, 'completed');
        topLevel($live, 'backlog');
        topLevel($archived, 'backlog', 5);

        expect(app(ProgressService::class)->forTeam($team))->toBe(['completed' => 1, 'total' => 2, 'percent' => 50]);
    });

    it('ignores tasks of other teams', function () {
        $team = Team::factory()->create();
        topLevel(Project::factory()->create(), 'completed', 3);

        expect(app(ProgressService::class)->forTeam($team))->toBe(['completed' => 0, 'total' => 0, 'percent' => 0]);
    });

    it('shows 0% for a team with no projects or no tasks, not an error', function () {
        $team = Team::factory()->create();
        expect(app(ProgressService::class)->forTeam($team)['percent'])->toBe(0);

        Project::factory()->create(['team_id' => $team->id]);
        expect(app(ProgressService::class)->forTeam($team)['percent'])->toBe(0);
    });
});
