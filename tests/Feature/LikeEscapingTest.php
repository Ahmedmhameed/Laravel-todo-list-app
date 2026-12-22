<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Services\TeamService;

/**
 * P3-04: `%` and `_` in a list filter are literal characters, and matching ignores case. The
 * global search has its own cases in GlobalSearchTest.
 */
const TITLES = [
    'percent' => '100% done',
    'number' => '100 done',
    'under' => 'file_a',
    'letter' => 'filexa',
    'bang' => 'wow!_x',
    'slash' => 'a\\b path',
];

dataset('wildcard terms', [
    'percent' => ['0%', ['100% done']],
    'two percents' => ['%%', []],
    'underscore' => ['e_a', ['file_a']],
    'two underscores' => ['__', []],
    'escape character' => ['!_', ['wow!_x']],
    'backslash' => ['a\\b', ['a\\b path']],
    'other case' => ['FILE_A', ['file_a']],
]);

/**
 * A user who owns one team, one project and one independent task per title above.
 */
function likeWorld(): User
{
    $user = User::factory()->create();

    foreach (TITLES as $title) {
        $team = Team::factory()->create(['owner_id' => $user->id, 'name' => $title, 'description' => null]);
        Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'name' => $title, 'description' => null]);
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'title' => $title, 'description' => null]);
    }

    return $user;
}

it('matches literally in the task list filter of the tasks page', function (string $term, array $expected) {
    $user = likeWorld();

    foreach (['list', 'board', 'table'] as $view) {
        $html = $this->actingAs($user)->get(route('tasks.index', ['q' => $term, 'view' => $view]))->assertOk()->getContent();
        preg_match_all('/data-task="([^"]+)"/', $html, $rows);
        $titles = collect($rows[1])->map(fn (string $json): string => json_decode(html_entity_decode($json, ENT_QUOTES), true)['title'])->unique()->sort()->values()->all();

        expect($titles)->toBe($expected, "{$view} view");
    }
})->with('wildcard terms');

it('matches literally in the task service filter', function (string $term, array $expected) {
    $user = likeWorld();

    expect(collect(app(TaskService::class)->listForUser($user, ['search' => $term])->items())->pluck('title')->sort()->values()->all())->toBe($expected);
})->with('wildcard terms');

it('matches literally in the projects list filter', function (string $term, array $expected) {
    $user = likeWorld();

    $projects = $this->actingAs($user)->get(route('projects.index', ['search' => $term]))->assertOk()->viewData('projects');

    expect(collect($projects->items())->pluck('name')->sort()->values()->all())->toBe($expected)
        ->and(collect(app(ProjectService::class)->listForUser($user, ['search' => $term])->items())->pluck('name')->sort()->values()->all())->toBe($expected);
})->with('wildcard terms');

it('matches literally in the teams list filter', function (string $term, array $expected) {
    $user = likeWorld();

    $teams = $this->actingAs($user)->get(route('teams.index', ['search' => $term]))->assertOk()->viewData('teams');

    expect(collect($teams->items())->pluck('name')->sort()->values()->all())->toBe($expected)
        ->and(collect(app(TeamService::class)->listForUser($user, ['search' => $term])->items())->pluck('name')->sort()->values()->all())->toBe($expected);
})->with('wildcard terms');

it('matches literally in descriptions and keeps the visibility scope', function () {
    $user = User::factory()->create();
    Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'title' => 'Plain', 'description' => 'half_way at 50%']);
    Task::factory()->create(['project_id' => null, 'parent_task_id' => null, 'title' => 'Hidden 50%']);

    $titles = fn (string $term): array => collect(app(TaskService::class)->listForUser($user, ['search' => $term])->items())->pluck('title')->all();

    expect($titles('50%'))->toBe(['Plain'])->and($titles('f_w'))->toBe(['Plain'])->and($titles('h%y'))->toBe([]);
});

it('builds every user-typed LIKE through the one helper', function () {
    $offenders = collect(File::allFiles(app_path()))
        ->reject(fn ($file): bool => $file->getFilename() === 'LikeSearch.php')
        ->filter(fn ($file): bool => preg_match('/[\'"]%\{?\$|like[\'"]\s*,\s*[\'"]%|\) like /i', $file->getContents()) === 1)
        ->map(fn ($file): string => $file->getFilename())
        ->values()
        ->all();

    expect($offenders)->toBe([]);
});
