<?php

use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * P2-14 (F29): the top-bar search over the tasks, projects, teams and events the user can see.
 */

/**
 * One user per role in a team that holds one item of each type, all matching "apollo".
 *
 * @return array{team: Team, project: Project, task: Task, event: Event, owner: User, admin: User, member: User, viewer: User}
 */
function searchWorld(string $word = 'Apollo'): array
{
    $roster = roster();
    $roster['team']->update(['name' => $word.' team']);
    $project = Project::factory()->create(['team_id' => $roster['team']->id, 'created_by' => $roster['owner']->id, 'name' => $word.' project']);
    $task = searchTask(['project_id' => $project->id, 'user_id' => $roster['owner']->id, 'title' => $word.' task']);
    $event = searchEvent(['team_id' => $roster['team']->id, 'project_id' => $project->id, 'created_by' => $roster['owner']->id, 'title' => $word.' event']);

    return [...$roster, 'project' => $project, 'task' => $task, 'event' => $event];
}

/**
 * @param  array<string, mixed>  $state
 */
function searchTask(array $state): Task
{
    return Task::factory()->create(['project_id' => null, 'parent_task_id' => null, 'description' => null, ...$state]);
}

/**
 * @param  array<string, mixed>  $state
 */
function searchEvent(array $state): Event
{
    return Event::factory()->create(['team_id' => null, 'project_id' => null, 'description' => null, ...$state]);
}

/**
 * The ids listed per group on the results page.
 *
 * @return array{task: list<int>, project: list<int>, team: list<int>, event: list<int>}
 */
function searchResults(User $user, string $term): array
{
    $html = test()->actingAs($user)->get(route('dashboard.search', ['search' => $term]))->assertOk()->getContent();

    return collect(['task', 'project', 'team', 'event'])->mapWithKeys(function (string $type) use ($html): array {
        preg_match_all('/data-result-'.$type.'="(\d+)"/', $html, $matches);

        return [$type => collect($matches[1])->map(fn (string $id): int => (int) $id)->sort()->values()->all()];
    })->all();
}

const NOTHING_FOUND = ['task' => [], 'project' => [], 'team' => [], 'event' => []];

describe('visibility', function () {
    it('finds, for each role, only what that role can see, with a link to each item', function (string $role) {
        $w = searchWorld();
        $other = searchWorld();
        $stranger = User::factory()->create();
        searchTask(['user_id' => $stranger->id, 'title' => 'Apollo private']);
        searchEvent(['created_by' => $stranger->id, 'title' => 'Apollo dentist']);
        $own = searchTask(['user_id' => $w[$role]->id, 'title' => 'My apollo note']);
        $personal = searchEvent(['created_by' => $w[$role]->id, 'title' => 'My apollo day']);

        expect(searchResults($w[$role], 'apollo'))->toBe([
            'task' => [$w['task']->id, $own->id],
            'project' => [$w['project']->id],
            'team' => [$w['team']->id],
            'event' => [$w['event']->id, $personal->id],
        ]);

        $this->get(route('dashboard.search', ['search' => 'apollo']))
            ->assertSee('href="'.route('calendar.task', $w['task']).'"', false)
            ->assertSee('href="'.route('projects.show', $w['project']).'"', false)
            ->assertSee('href="'.route('teams.show', $w['team']).'"', false)
            ->assertSee(e(route('dashboard.calendar', ['date' => $w['event']->start->toDateString(), 'event' => $w['event']->id])), false)
            ->assertDontSee('Apollo private')
            ->assertDontSee('Apollo dentist')
            ->assertDontSee('href="'.route('projects.show', $other['project']).'"', false);
    })->with('roles');

    it('gives a non-member nothing from other teams', function () {
        searchWorld();

        expect(searchResults(User::factory()->create(), 'apollo'))->toBe(NOTHING_FOUND);
    });

    it('finds an assigned independent task, and leaves trashed tasks out', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $task = searchTask(['user_id' => $creator->id, 'title' => 'Apollo handover']);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);
        searchTask(['user_id' => $assignee->id, 'title' => 'Apollo binned'])->delete();

        expect(searchResults($assignee, 'apollo')['task'])->toBe([$task->id]);
    });
});

describe('matching', function () {
    it('ignores case', function (string $term) {
        $w = searchWorld('ApOLLo');

        expect(searchResults($w['member'], $term))->toBe([
            'task' => [$w['task']->id],
            'project' => [$w['project']->id],
            'team' => [$w['team']->id],
            'event' => [$w['event']->id],
        ]);
    })->with(['apollo', 'APOLLO', 'aPoLlO']);

    it('looks in descriptions too', function () {
        $user = User::factory()->create();
        $task = searchTask(['user_id' => $user->id, 'title' => 'Plain', 'description' => 'Mentions the Zeppelin']);

        expect(searchResults($user, 'zeppelin')['task'])->toBe([$task->id]);
    });

    it('treats wildcards and the escape character literally', function (string $term, array $expected) {
        $user = User::factory()->create();
        $ids = collect(['percent' => '100% done', 'number' => '100 done', 'under' => 'file_a', 'letter' => 'filexa', 'bang' => 'wow!_x', 'slash' => 'a\\b path'])
            ->map(fn (string $title): int => searchTask(['user_id' => $user->id, 'title' => $title])->id);

        expect(searchResults($user, $term)['task'])->toBe($ids->only($expected)->sort()->values()->all());
    })->with([
        'percent' => ['0%', ['percent']],
        'two percents' => ['%%', []],
        'underscore' => ['e_a', ['under']],
        'two underscores' => ['__', []],
        'escape character' => ['!_', ['bang']],
        'backslash' => ['a\\b', ['slash']],
    ]);

    it('escapes wildcards for projects, teams and events as well', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'name' => 'Plain team']), $user);
        Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'name' => 'Plain project', 'description' => null]);
        searchEvent(['created_by' => $user->id, 'title' => 'Plain event']);
        $team->update(['description' => null]);

        expect(searchResults($user, '%%'))->toBe(NOTHING_FOUND)
            ->and(searchResults($user, 'Pl_in'))->toBe(NOTHING_FOUND);
    });

    it('lists at most ten per group', function () {
        $user = User::factory()->create();
        foreach (range(1, 12) as $number) {
            searchTask(['user_id' => $user->id, 'title' => "Apollo {$number}"]);
            searchEvent(['created_by' => $user->id, 'title' => "Apollo {$number}"]);
        }

        $results = searchResults($user, 'apollo');

        expect($results['task'])->toHaveCount(10)->and($results['event'])->toHaveCount(10);
    });
});

describe('short input', function () {
    it('returns nothing and runs no search query', function (array $query) {
        $w = searchWorld('a');
        $searched = [];
        DB::listen(function ($executed) use (&$searched) {
            if (preg_match('/from "(tasks|projects|teams|events)"/', $executed->sql)) {
                $searched[] = $executed->sql;
            }
        });

        $this->actingAs($w['owner'])->get(route('dashboard.search', $query))->assertOk()
            ->assertSee('Type at least 2 characters.')
            ->assertDontSee('data-result-', false);

        expect($searched)->toBe([]);
    })->with([
        'nothing' => [[]],
        'empty' => [['search' => '']],
        'one character' => [['search' => 'a']],
        'one character and spaces' => [['search' => '  a  ']],
    ]);

    it('searches from two characters on', function () {
        $user = User::factory()->create();
        $task = searchTask(['user_id' => $user->id, 'title' => 'Go home']);

        expect(searchResults($user, ' go ')['task'])->toBe([$task->id]);
    });

    it('rejects input that is not a short string', function (mixed $term) {
        $this->actingAs(User::factory()->create())->from(route('dashboard.index'))
            ->get(route('dashboard.search', ['search' => $term]))->assertSessionHasErrors('search');
    })->with([[['array']], [str_repeat('a', 101)]]);
});

describe('archived', function () {
    it('labels everything in an archived project or team', function (string $what) {
        $w = searchWorld();
        $w[$what]->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($w['viewer'])->get(route('dashboard.search', ['search' => 'apollo']))->assertOk()->getContent();

        // A project archive leaves the team itself active; a team archive covers all four.
        expect(substr_count($html, 'data-archived-label'))->toBe($what === 'team' ? 4 : 3);
    })->with(['project', 'team']);

    it('shows no label on active items', function () {
        $w = searchWorld();

        $this->actingAs($w['viewer'])->get(route('dashboard.search', ['search' => 'apollo']))->assertDontSee('data-archived-label', false);
    });
});

describe('pages', function () {
    it('has one search form in the top bar of every page', function (string $route) {
        $html = $this->actingAs(User::factory()->create())->get(route($route))->assertOk()->getContent();

        expect(substr_count($html, 'data-global-search'))->toBe(1)
            ->and($html)->toContain('action="'.route('dashboard.search').'"');
    })->with(['dashboard.index', 'tasks.index', 'dashboard.search', 'dashboard.calendar']);

    it('opens the linked event on the calendar', function () {
        $w = searchWorld();

        $this->actingAs($w['member'])->get(route('dashboard.calendar', ['event' => $w['event']->id]))
            ->assertOk()->assertSee('x-init="openEvent('.$w['event']->id.')"', false);
    });
});
