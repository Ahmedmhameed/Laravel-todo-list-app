<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/**
 * P2-15 (F26, G25): the team reports page and its CSV export.
 */
beforeEach(fn () => $this->travelTo('2026-12-15 12:00:00'));

/**
 * One user per role and a project with: two tasks completed in the last 30 days, one completed
 * long ago, one overdue (assigned to the member), one open and unassigned, one subtask.
 *
 * @return array{team: Team, project: Project, owner: User, admin: User, member: User, member2: User, viewer: User}
 */
function reportWorld(): array
{
    $roster = roster();
    $project = Project::factory()->create(['team_id' => $roster['team']->id, 'created_by' => $roster['owner']->id, 'name' => 'Apollo']);
    $world = [...$roster, 'project' => $project];

    reportTask($world, ['title' => 'Shipped one', 'status' => 'completed', 'completed_at' => '2026-12-10 09:00']);
    reportTask($world, ['title' => 'Shipped two', 'status' => 'completed', 'completed_at' => '2026-11-16 09:00']);
    reportTask($world, ['title' => 'Shipped long ago', 'status' => 'completed', 'completed_at' => '2026-01-05 09:00']);
    $late = reportTask($world, ['title' => 'Late one', 'status' => 'in_progress', 'due_date' => '2026-12-01']);
    $late->assignees()->attach($roster['member']->id, ['assigned_by' => $roster['owner']->id]);
    $open = reportTask($world, ['title' => 'Open one', 'status' => 'backlog', 'due_date' => '2027-01-20']);
    reportTask($world, ['title' => 'A subtask', 'status' => 'backlog', 'parent_task_id' => $open->id]);

    return $world;
}

/**
 * @param  array<string, mixed>  $world
 * @param  array<string, mixed>  $state
 */
function reportTask(array $world, array $state): Task
{
    return Task::factory()->create([
        'project_id' => $world['project']->id,
        'user_id' => $world['owner']->id,
        'parent_task_id' => null,
        'due_date' => null,
        'completed_at' => null,
        ...$state,
    ]);
}

/**
 * The numbers on the page.
 *
 * @return array{completed: int, overdue: int, status: array<string, int>, assignees: array<string, int>}
 */
function pageFigures(string $html): array
{
    preg_match('/data-completed-count="(\d+)"/', $html, $completed);
    preg_match('/data-overdue-count="(\d+)"/', $html, $overdue);
    preg_match_all('/data-status="([a-z_]+)" data-count="(\d+)"/', $html, $statuses);
    preg_match_all('/data-assignee="([^"]+)" data-count="(\d+)"/', $html, $assignees);

    return [
        'completed' => (int) $completed[1],
        'overdue' => (int) $overdue[1],
        'status' => array_map('intval', array_combine($statuses[1], $statuses[2])),
        'assignees' => array_map('intval', array_combine($assignees[1], $assignees[2])),
    ];
}

/**
 * The CSV rows of each section, keyed by the section's first cell.
 *
 * @return array<string, list<list<string>>>
 */
function csvSections(string $csv): array
{
    $sections = [];

    foreach (preg_split('/\n\n/', trim($csv)) as $block) {
        $rows = array_map(fn (string $row): array => str_getcsv($row, ',', '"', ''), explode("\n", $block));
        $sections[$rows[0][0]] = $rows;
    }

    return $sections;
}

function reportFor(User $user, Team $team, array $query = []): string
{
    return test()->actingAs($user)->get(route('teams.reports', [$team, ...$query]))->assertOk()->getContent();
}

describe('the four blocks', function () {
    it('counts completed, status, overdue and open per assignee for every role', function (string $role) {
        $w = reportWorld();

        $html = reportFor($w[$role], $w['team']);

        expect(pageFigures($html))->toBe([
            'completed' => 2,
            'overdue' => 1,
            'status' => ['backlog' => 1, 'in_progress' => 1, 'review' => 0, 'completed' => 3],
            'assignees' => [(string) $w['member']->id => 1, 'unassigned' => 1],
        ])->and($html)->toContain('Shipped one')->toContain('Late one')->not->toContain('A subtask');
    })->with('roles');

    it('counts a task with two assignees for both', function () {
        $w = reportWorld();
        Task::query()->where('title', 'Late one')->sole()->assignees()->attach($w['admin']->id, ['assigned_by' => $w['owner']->id]);

        expect(pageFigures(reportFor($w['owner'], $w['team']))['assignees'])
            ->toEqual([$w['admin']->id => 1, $w['member']->id => 1, 'unassigned' => 1]);
    });

    it('leaves out other teams, independent tasks and trashed tasks', function () {
        $w = reportWorld();
        reportWorld();
        Task::factory()->create(['project_id' => null, 'user_id' => $w['owner']->id, 'status' => 'backlog', 'parent_task_id' => null]);
        reportTask($w, ['title' => 'Binned', 'status' => 'backlog'])->delete();

        expect(pageFigures(reportFor($w['owner'], $w['team']))['status']['backlog'])->toBe(1);
    });

    it('narrows to a project and answers 404 for a project outside the team', function () {
        $w = reportWorld();
        $second = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);
        reportTask([...$w, 'project' => $second], ['status' => 'review']);
        $other = reportWorld();

        expect(pageFigures(reportFor($w['owner'], $w['team'], ['project_id' => $second->id]))['status'])
            ->toBe(['backlog' => 0, 'in_progress' => 0, 'review' => 1, 'completed' => 0]);

        foreach (['teams.reports', 'teams.reports.export'] as $route) {
            $this->actingAs($w['owner'])->get(route($route, [$w['team'], 'project_id' => $other['project']->id]))->assertNotFound();
        }
    });

    it('draws a bar beside each number, with no chart library', function () {
        $w = reportWorld();

        $html = reportFor($w['member'], $w['team']);

        expect($html)->toContain('data-bar')->not->toContain('<canvas')->not->toMatch('/chart(\.min)?\.js|apexcharts|echarts/i');
    });
});

describe('range', function () {
    it('defaults to the last 30 days, today included', function () {
        $w = reportWorld();

        $this->actingAs($w['owner'])->get(route('teams.reports', $w['team']))->assertOk()
            ->assertSee('value="2026-11-16"', false)
            ->assertSee('value="2026-12-15"', false);
    });

    it('counts completions from the first day to the end of the last', function () {
        $w = reportWorld();

        expect(pageFigures(reportFor($w['owner'], $w['team'], ['from' => '2026-12-10', 'to' => '2026-12-10']))['completed'])->toBe(1)
            ->and(pageFigures(reportFor($w['owner'], $w['team'], ['from' => '2026-01-01', 'to' => '2026-01-04']))['completed'])->toBe(0);
    });

    it('accepts exactly 366 days and refuses more', function () {
        $w = reportWorld();

        expect(pageFigures(reportFor($w['owner'], $w['team'], ['from' => '2025-12-15', 'to' => '2026-12-15']))['completed'])->toBe(3);

        foreach (['teams.reports', 'teams.reports.export'] as $route) {
            $this->actingAs($w['owner'])->get(route($route, [$w['team'], 'from' => '2025-12-14', 'to' => '2026-12-15']))
                ->assertRedirect(route('teams.reports', $w['team']))
                ->assertSessionHasErrors(['to' => 'The range cannot be longer than 366 days.']);
        }
    });

    it('rejects a reversed or malformed range', function (array $query, string $field) {
        $w = reportWorld();

        $this->actingAs($w['owner'])->get(route('teams.reports', [$w['team'], ...$query]))->assertSessionHasErrors($field);
    })->with([
        'reversed' => [['from' => '2026-12-10', 'to' => '2026-12-09'], 'to'],
        'malformed from' => [['from' => 'last week'], 'from'],
        'malformed to' => [['to' => '2026-13-40'], 'to'],
    ]);
});

describe('access', function () {
    it('answers 404 to a non-member on the page and the export', function () {
        $w = reportWorld();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('teams.reports', $w['team']))->assertNotFound();
        $this->actingAs($stranger)->get(route('teams.reports.export', $w['team']))->assertNotFound();
        $this->actingAs($stranger)->get(route('teams.reports.export', [$w['team'], 'from' => 'nonsense']))->assertNotFound();
    });

    it('offers an enabled export control to every role', function (string $role) {
        $w = reportWorld();

        expectEnabled(controlFor(reportFor($w[$role], $w['team']), 'viewReports', 'team:'.$w['team']->id));
    })->with('roles');

    it('shows the reason when the export is denied', function () {
        $w = reportWorld();
        $this->actingAs(User::factory()->create());

        $html = Blade::render('<x-ability-button ability="viewReports" :model="$team" href="#">Export CSV</x-ability-button>', ['team' => $w['team']]);

        expectDisabledWith(controlFor($html, 'viewReports', 'team:'.$w['team']->id), DenialReason::NotAMember);
    });

    it('allows the report of an archived team', function () {
        $w = reportWorld();
        $w['team']->forceFill(['archived_at' => now()])->save();

        expect(pageFigures(reportFor($w['viewer'], $w['team']))['completed'])->toBe(2);
        $this->actingAs($w['viewer'])->get(route('teams.reports.export', $w['team']))->assertOk();
    });

    it('is linked from the team page', function () {
        $w = reportWorld();

        $this->actingAs($w['viewer'])->get(route('teams.show', $w['team']))->assertSee('href="'.route('teams.reports', $w['team']).'"', false);
    });
});

describe('archived projects', function () {
    it('includes them, marked, with their numbers', function () {
        $w = reportWorld();
        $w['project']->forceFill(['archived_at' => now()])->save();

        $html = reportFor($w['member'], $w['team']);

        expect($html)->toContain('data-archived-label')->toContain('Apollo (Archived)')
            ->and(pageFigures($html)['completed'])->toBe(2)
            ->and($this->actingAs($w['member'])->get(route('teams.reports.export', $w['team']))->streamedContent())->toContain('Apollo,Archived');
    });

    it('shows no mark on an active project', function () {
        $w = reportWorld();

        expect(reportFor($w['member'], $w['team']))->not->toContain('data-archived-label');
    });
});

describe('csv export', function () {
    it('has the same numbers as the page for the same filter', function (string $role) {
        $w = reportWorld();
        $second = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);
        reportTask([...$w, 'project' => $second], ['status' => 'review']);
        $query = ['from' => '2026-12-01', 'to' => '2026-12-15', 'project_id' => $w['project']->id];

        $figures = pageFigures(reportFor($w[$role], $w['team'], $query));
        $response = $this->actingAs($w[$role])->get(route('teams.reports.export', [$w['team'], ...$query]))->assertOk()
            ->assertDownload()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = csvSections($response->streamedContent());

        expect((int) $csv['Completed in the period'][0][1])->toBe($figures['completed'])->toBe(1)
            ->and(count($csv['Completed in the period']) - 2)->toBe($figures['completed'])
            ->and((int) $csv['Overdue open tasks'][0][1])->toBe($figures['overdue'])
            ->and(collect($csv['Status'])->skip(1)->mapWithKeys(fn (array $row): array => [$row[0] => (int) $row[1]])->all())
            ->toBe(['Backlog' => 1, 'In Progress' => 1, 'Review' => 0, 'Completed' => 3])
            ->and(collect($csv['Assignee'])->skip(1)->mapWithKeys(fn (array $row): array => [$row[0] => (int) $row[1]])->all())
            ->toEqual([$w['member']->name => 1, 'Unassigned' => 1]);
    })->with('roles');

    it('neutralises text that a spreadsheet would run as a formula', function () {
        $w = reportWorld();
        reportTask($w, ['title' => '=HYPERLINK("http://evil.test")', 'status' => 'completed', 'completed_at' => '2026-12-11']);

        $csv = $this->actingAs($w['owner'])->get(route('teams.reports.export', $w['team']))->streamedContent();

        expect($csv)->toContain("'=HYPERLINK")->not->toContain(',=HYPERLINK')->not->toContain("\n=HYPERLINK");
    });

    it('writes no record', function () {
        $w = reportWorld();
        $writes = [];
        DB::listen(function ($executed) use (&$writes) {
            if (preg_match('/^\s*(insert|update|delete)/i', $executed->sql)) {
                $writes[] = $executed->sql;
            }
        });

        $this->actingAs($w['owner'])->get(route('teams.reports.export', $w['team']))->streamedContent();

        expect($writes)->toBe([]);
    });
});

describe('the old mockup', function () {
    it('is gone', function () {
        expect(Route::has('dashboard.reports'))->toBeFalse()
            ->and(file_exists(resource_path('views/dashboard/reports.blade.php')))->toBeFalse();
        $this->actingAs(User::factory()->create())->get('/dashboard/reports')->assertNotFound();
    });

    it('has a titled page with the csrf meta in its place', function () {
        $w = reportWorld();

        expect(reportFor($w['owner'], $w['team']))->toContain('<title>Reports | Apex Task</title>')->toContain('name="csrf-token"');
    });
});
