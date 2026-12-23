<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TaskService;

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(fn () => $this->travelTo('2026-06-17 12:00:00'));

/**
 * Walkthrough bug 6: the dashboard counts what the user can see (the same scope as /tasks),
 * formats dates and status labels, and draws the charts from real completion dates.
 */
function dashboardWorld(): array
{
    $user = User::factory()->create();
    $other = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $other->id]);
    $team->members()->attach($user->id, ['role' => 'member', 'joined_at' => now()]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $other->id]);

    Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'in_progress', 'due_date' => null]);
    $assigned = Task::factory()->create(['user_id' => $other->id, 'project_id' => null, 'status' => 'completed', 'completed_at' => now()]);
    $assigned->assignees()->attach($user->id, ['assigned_by' => $other->id]);
    Task::factory()->create(['user_id' => $other->id, 'project_id' => $project->id, 'status' => 'backlog', 'due_date' => now()->subDay()]);
    Task::factory()->create(['user_id' => $other->id, 'project_id' => null, 'status' => 'backlog', 'due_date' => null]);

    return [$user, $other, $project];
}

function dashboardStat($response, string $label): string
{
    return collect($response->viewData('stats'))->firstWhere('label', $label)['value'];
}

it('counts every task the user can see, matching the /tasks scope', function () {
    [$user] = dashboardWorld();

    $visible = app(TaskService::class)->queryForUser($user)->count();
    $response = $this->actingAs($user)->get(route('dashboard.index'))->assertOk();

    expect($visible)->toBe(3)
        ->and(dashboardStat($response, 'Total Tasks'))->toBe('3')
        ->and(dashboardStat($response, 'Completed'))->toBe('1')
        ->and(dashboardStat($response, 'In Progress'))->toBe('1')
        ->and(dashboardStat($response, 'Overdue'))->toBe('1');
});

it('does not count tasks of strangers', function () {
    [$user] = dashboardWorld();
    Task::factory()->count(3)->create(['user_id' => User::factory(), 'project_id' => null]);

    expect(dashboardStat($this->actingAs($user)->get(route('dashboard.index')), 'Total Tasks'))->toBe('3');
});

it('lists recent tasks from the visible scope with a formatted date and a human status', function () {
    [$user] = dashboardWorld();

    $html = $this->actingAs($user)->get(route('dashboard.index'))->assertOk()->getContent();

    expect($html)->toContain('Due '.now()->subDay()->format('M j, Y'))
        ->and($html)->toContain('No due date')
        ->and($html)->toContain('In Progress')
        ->and($html)->not->toContain('in_progress')
        ->and($html)->not->toContain('IN_PROGRESS');
});

it('has a label for every status', function () {
    expect(collect(TaskStatus::cases())->map->label()->all())->toBe(['Backlog', 'In Progress', 'Review', 'Completed']);
});

it('draws the weekly chart from completions of visible tasks, falling back to the update time', function () {
    [$user] = dashboardWorld();
    $noDate = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'completed', 'completed_at' => null]);
    $noDate->forceFill(['updated_at' => now()->subDays(2)])->saveQuietly();

    $week = $this->actingAs($user)->get(route('dashboard.index'))->viewData('weeklyCompletion');

    expect($week)->toHaveCount(7)
        ->and($week[6]['percentage'])->toBe(100.0)
        ->and($week[4]['percentage'])->toBe(100.0)
        ->and($week[5]['percentage'])->toBe(0.0);
});

it('draws the monthly chart from visible tasks', function () {
    [$user] = dashboardWorld();

    $months = $this->actingAs($user)->get(route('dashboard.index'))->viewData('monthlyProductivity');

    expect($months)->toHaveCount(6)
        ->and($months[5]['total'])->toBe(3)
        ->and($months[5]['completed'])->toBe(1)
        ->and($months[5]['rate'])->toBe(33.0);
});

it('shows zeros for a user with nothing', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('dashboard.index'))->assertOk();

    expect(dashboardStat($response, 'Total Tasks'))->toBe('0')->and(dashboardStat($response, 'Productivity'))->toBe('0%');
});
