<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProgressService;
use Illuminate\Support\Facades\DB;

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(fn () => $this->travelTo('2026-06-17 12:00:00'));

/**
 * P2-17 (F24, G11, G17): the dashboard counts top-level tasks of the visibility scope with a
 * fixed number of aggregated queries, and its numbers match /tasks.
 */

/**
 * A user with an own task, an assigned task, a project task, a subtask, a trashed task and a stranger's task.
 *
 * @return array{user: User, other: User, project: Project, team: Team}
 */
function dashboardMix(): array
{
    $user = User::factory()->create();
    $other = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $other->id]);
    $team->members()->attach($user->id, ['role' => 'member', 'joined_at' => now()]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $other->id]);

    Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'in_progress', 'due_date' => null]);
    $assigned = Task::factory()->create(['user_id' => $other->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now(), 'due_date' => null]);
    $assigned->assignees()->attach($user->id, ['assigned_by' => $other->id]);
    $inProject = Task::factory()->create(['user_id' => $other->id, 'project_id' => $project->id, 'parent_task_id' => null, 'status' => 'backlog', 'due_date' => now()->subDay()]);
    Task::factory()->create(['user_id' => $other->id, 'project_id' => $project->id, 'parent_task_id' => $inProject->id, 'status' => 'completed', 'completed_at' => now(), 'title' => 'A subtask of the project task']);
    Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now()])->delete();
    Task::factory()->create(['user_id' => User::factory(), 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now()]);

    return compact('user', 'other', 'project', 'team');
}

function dashboardNumber($response, string $label): string
{
    return collect($response->viewData('stats'))->firstWhere('label', $label)['value'];
}

function dashboardQueries(User $user): int
{
    DB::flushQueryLog();
    DB::enableQueryLog();
    test()->actingAs($user)->get(route('dashboard.index'))->assertOk();
    $count = count(DB::getQueryLog());
    DB::disableQueryLog();

    return $count;
}

describe('the numbers', function () {
    it('count top-level tasks of the scope only: no subtasks, no trashed, no strangers', function () {
        $w = dashboardMix();

        $response = $this->actingAs($w['user'])->get(route('dashboard.index'))->assertOk();

        expect(dashboardNumber($response, 'Total Tasks'))->toBe('3')
            ->and(dashboardNumber($response, 'Completed'))->toBe('1')
            ->and(dashboardNumber($response, 'In Progress'))->toBe('1')
            ->and(dashboardNumber($response, 'Overdue'))->toBe('1');
    });

    it('match what /tasks shows for the same user', function () {
        $w = dashboardMix();

        $dashboard = $this->actingAs($w['user'])->get(route('dashboard.index'));
        $tasks = $this->actingAs($w['user'])->get(route('tasks.index', ['view' => 'table']));

        expect((int) dashboardNumber($dashboard, 'Total Tasks'))->toBe($tasks->viewData('tableTasks')->total())
            ->and((int) dashboardNumber($dashboard, 'Total Tasks'))->toBe($tasks->viewData('listTasks')->flatten(1)->count());
    });

    it('follow ProgressService for productivity, like the project list', function () {
        $w = dashboardMix();

        $response = $this->actingAs($w['user'])->get(route('dashboard.index'));

        expect(dashboardNumber($response, 'Productivity'))->toBe(app(ProgressService::class)->percent(1, 3).'%');
    });

    it('show zero without tasks', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard.index'))->assertOk();

        expect(dashboardNumber($response, 'Total Tasks'))->toBe('0')->and(dashboardNumber($response, 'Productivity'))->toBe('0%');
    });

    it('count an overdue task only while it is not completed', function () {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'review', 'due_date' => now()->subDays(2)]);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now(), 'due_date' => now()->subDays(2)]);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog', 'due_date' => now()->addDays(2)]);

        expect(dashboardNumber($this->actingAs($user)->get(route('dashboard.index')), 'Overdue'))->toBe('1');
    });
});

describe('recent tasks', function () {
    it('are top-level tasks of the scope, newest first, with a formatted date and a human status', function () {
        $w = dashboardMix();
        Task::factory()->create(['user_id' => $w['user']->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'in_progress', 'due_date' => '2027-02-03', 'title' => 'Latest by me', 'created_at' => now()->addMinute()]);

        $response = $this->actingAs($w['user'])->get(route('dashboard.index'))->assertOk();
        $recent = $response->viewData('recentTasks');
        $html = $response->getContent();

        expect($recent->pluck('title')->first())->toBe('Latest by me')
            ->and($recent->whereNotNull('parent_task_id'))->toBeEmpty()
            ->and($html)->not->toContain('A subtask of the project task')
            ->and($html)->toContain('Due Feb 3, 2027')->toContain('In Progress')->not->toContain('in_progress');
    });

    it('show at most five', function () {
        $user = User::factory()->create();
        Task::factory()->count(8)->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null]);

        expect($this->actingAs($user)->get(route('dashboard.index'))->viewData('recentTasks'))->toHaveCount(5);
    });
});

describe('the charts', function () {
    it('count a completed task on its completed_at day, or on its updated_at day when that is missing', function () {
        $user = User::factory()->create();
        $make = fn (array $state) => Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', ...$state]);
        $make(['completed_at' => now(), 'updated_at' => now()->subDays(5)]);
        $make(['completed_at' => now(), 'updated_at' => now()->subDays(5)]);
        $make(['completed_at' => null, 'updated_at' => now()->subDay()]);
        $make(['completed_at' => now()->subDays(20), 'updated_at' => now()]);

        $weekly = $this->actingAs($user)->get(route('dashboard.index'))->viewData('weeklyCompletion');

        expect($weekly)->toHaveCount(7)
            ->and($weekly[6]['day'])->toBe(now()->format('D'))->and($weekly[6]['percentage'])->toEqual(100)
            ->and($weekly[5]['percentage'])->toEqual(50)
            ->and(collect($weekly)->slice(0, 5)->pluck('percentage')->sum())->toEqual(0);
    });

    it('count subtasks and trashed tasks on no day', function () {
        $user = User::factory()->create();
        $parent = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog']);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => $parent->id, 'status' => 'completed', 'completed_at' => now()]);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now()])->delete();

        $response = $this->actingAs($user)->get(route('dashboard.index'));

        expect(collect($response->viewData('weeklyCompletion'))->pluck('percentage')->sum())->toEqual(0)
            ->and(collect($response->viewData('monthlyProductivity'))->sum('completed'))->toBe(0)
            ->and(collect($response->viewData('monthlyProductivity'))->sum('total'))->toBe(1);
    });

    it('give six months with created and completed counts and a rate', function () {
        $user = User::factory()->create();
        Task::factory()->count(3)->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog', 'created_at' => now()->subMonthsNoOverflow(2)]);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now()->subMonthsNoOverflow(2), 'created_at' => now()->subMonthsNoOverflow(2)]);

        $months = $this->actingAs($user)->get(route('dashboard.index'))->viewData('monthlyProductivity');

        expect($months)->toHaveCount(6)->and($months[3])->toMatchArray(['month' => now()->subMonthsNoOverflow(2)->format('M'), 'total' => 4, 'completed' => 1, 'rate' => 25.0])
            ->and($months[5]['total'])->toBe(0);
    });

    it('draw the trend from the monthly rates', function () {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now()]);

        expect($this->actingAs($user)->get(route('dashboard.index'))->viewData('monthlySvgPath'))->toStartWith('M0.00,');
    });
});

describe('queries', function () {
    it('stay the same however many tasks there are', function () {
        $w = dashboardMix();
        $small = dashboardQueries($w['user']->fresh());

        foreach (range(0, 40) as $i) {
            $task = Task::factory()->create([
                'user_id' => $w['user']->id, 'project_id' => $i % 2 ? $w['project']->id : null, 'parent_task_id' => null,
                'status' => ['backlog', 'in_progress', 'review', 'completed'][$i % 4],
                'completed_at' => $i % 4 === 3 ? now()->subDays($i % 7) : null,
                'created_at' => now()->subMonthsNoOverflow($i % 6), 'due_date' => now()->subDays($i % 3),
            ]);
            Task::factory()->create(['user_id' => $w['user']->id, 'project_id' => $task->project_id, 'parent_task_id' => $task->id, 'status' => 'completed', 'completed_at' => now()]);
            $task->assignees()->attach($w['user']->id, ['assigned_by' => $w['other']->id]);
        }
        $large = dashboardQueries($w['user']->fresh());

        expect($large)->toBe($small)->and($large)->toBeLessThanOrEqual(12);
    });
});

describe('the Completed card trend (G18)', function () {
    function completedTrend(User $user): string
    {
        return collect(test()->actingAs($user)->get(route('dashboard.index'))->viewData('stats'))->firstWhere('label', 'Completed')['trend'];
    }

    function completedOn(User $user, $at, array $state = []): Task
    {
        return Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => $at, 'updated_at' => $at, ...$state]);
    }

    it('shows no change for a week with no completions on either side', function () {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog']);

        expect(completedTrend($user))->toBe('No change vs last week');
    });

    it('shows the gain against the previous 7 days', function () {
        $user = User::factory()->create();
        foreach ([0, 1, 6] as $days) {
            completedOn($user, now()->subDays($days));
        }
        completedOn($user, now()->subDays(8));

        expect(completedTrend($user))->toBe('+2 completed vs last week');
    });

    it('shows a drop with a minus sign', function () {
        $user = User::factory()->create();
        completedOn($user, now()->subDay());
        foreach ([7, 9, 12] as $days) {
            completedOn($user, now()->subDays($days));
        }

        expect(completedTrend($user))->toBe('-2 completed vs last week');
    });

    it('shows no change when both weeks match, and ignores older completions', function () {
        $user = User::factory()->create();
        completedOn($user, now()->subDays(2));
        completedOn($user, now()->subDays(10));
        completedOn($user, now()->subDays(30));

        expect(completedTrend($user))->toBe('No change vs last week');
    });

    it('counts like the chart: updated_at when completed_at is missing, no subtasks, no trashed', function () {
        $user = User::factory()->create();
        completedOn($user, null, ['updated_at' => now()->subDay()]);
        $parent = completedOn($user, now());
        completedOn($user, now(), ['parent_task_id' => $parent->id]);
        completedOn($user, now())->delete();

        expect(completedTrend($user))->toBe('+2 completed vs last week');
    });

    it('still shows the completion ratio in the productivity figure', function () {
        $user = User::factory()->create();
        completedOn($user, now());
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog']);

        $stats = $this->actingAs($user)->get(route('dashboard.index'))->viewData('stats');

        expect(collect($stats)->firstWhere('label', 'Productivity')['value'])->toBe('50%');
    });
});
