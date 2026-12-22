<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * G26: overdue means an open task due before today. The dashboard and the team report share it.
 */
beforeEach(fn () => $this->travelTo('2026-12-15 12:00:00'));

/**
 * @return array{team: Team, project: Project}
 */
function overdueWorld(): array
{
    $team = Team::factory()->create();

    return ['team' => $team, 'project' => Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id])];
}

/**
 * @param  array{team: Team, project: Project}  $world
 */
function overdueTask(array $world, ?string $due, string $status = 'backlog'): Task
{
    return Task::factory()->create([
        'project_id' => $world['project']->id,
        'user_id' => $world['team']->owner_id,
        'parent_task_id' => null,
        'due_date' => $due,
        'status' => $status,
    ]);
}

/**
 * @return array{dashboard: int, report: int}
 */
function overdueFigures(User $user, Team $team): array
{
    $dashboard = test()->actingAs($user)->get(route('dashboard.index'))->assertOk();
    $report = test()->actingAs($user)->get(route('teams.reports', $team))->assertOk()->getContent();
    preg_match('/data-overdue-count="(\d+)"/', $report, $matches);

    return ['dashboard' => $dashboard->viewData('overdueTasks'), 'report' => (int) $matches[1]];
}

it('counts a task only when it is open and due before today', function (?string $due, string $status, int $expected) {
    $world = overdueWorld();
    $task = overdueTask($world, $due, $status);

    expect(overdueFigures($world['team']->owner, $world['team']))->toBe(['dashboard' => $expected, 'report' => $expected])
        ->and($task->isOverdue())->toBe($expected === 1)
        ->and(Task::query()->overdue()->count())->toBe($expected);
})->with([
    'due today' => ['2026-12-15', 'backlog', 0],
    'due late today' => ['2026-12-15 23:00:00', 'in_progress', 0],
    'due yesterday' => ['2026-12-14', 'backlog', 1],
    'late last night' => ['2026-12-14 23:59:59', 'review', 1],
    'due tomorrow' => ['2026-12-16', 'backlog', 0],
    'no due date' => [null, 'backlog', 0],
    'completed and long due' => ['2026-01-01', 'completed', 0],
]);

it('shows the same number on the dashboard and the report', function () {
    $world = overdueWorld();
    foreach (['2026-12-01', '2026-12-13', '2026-12-14', '2026-12-15', '2026-12-20', null] as $due) {
        overdueTask($world, $due);
        overdueTask($world, $due, 'completed');
    }

    expect(overdueFigures($world['team']->owner, $world['team']))->toBe(['dashboard' => 3, 'report' => 3]);
});

it('shows no banner for a task due today', function () {
    $world = overdueWorld();
    overdueTask($world, '2026-12-15');

    $this->actingAs($world['team']->owner)->get(route('dashboard.index'))->assertDontSee('data-overdue-banner', false);
});
