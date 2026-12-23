<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * G44: below 768 px (Tailwind's `md`) the sidebar is hidden until the top bar's menu button opens
 * it. These read the classes and handlers in the page; the widths themselves are checked by hand.
 */
function ownerWithWork(): User
{
    $user = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $team->members()->attach($user, ['role' => 'owner', 'joined_at' => now()]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'user_id' => $user->id, 'status' => 'in_progress']);

    return $user;
}

/**
 * The class list of the first tag with that name (`<main`), or that carries the marker.
 */
function classesOf(string $html, string $marker): array
{
    $pattern = str_starts_with($marker, '<') ? $marker.'\b[^<>]*>' : '<[a-z]+\b[^<>]*'.$marker.'[^<>]*>';
    preg_match('/'.$pattern.'/s', $html, $tag);
    preg_match('/(?<![:\w-])class="([^"]*)"/s', $tag[0] ?? '', $class);

    return preg_split('/\s+/', trim($class[1] ?? ''));
}

it('has a menu button in the top bar, only below 768 px', function () {
    $page = $this->actingAs(ownerWithWork())->get(route('dashboard.index'))->assertOk()->getContent();
    preg_match('/<header\b.*?<\/header>/s', $page, $header);

    expect($header[0])->toContain('data-nav-toggle')->toContain('aria-label="Menu"')->toContain('aria-controls="app-sidebar"')
        ->and(classesOf($header[0], 'data-nav-toggle'))->toContain('md:hidden')
        ->and(classesOf($page, 'data-app-header'))->toContain('left-0', 'md:left-[240px]')->not->toContain('left-[240px]');
});

it('hides the sidebar below 768 px and closes it on Escape, a click outside and a link', function () {
    $page = $this->actingAs(ownerWithWork())->get(route('dashboard.index'))->getContent();

    expect(classesOf($page, 'id="app-sidebar"'))->toContain('max-md:hidden')
        ->and($page)->toContain('x-data="{ navOpen: false }"')
        ->toContain("'max-md:flex!': navOpen")
        ->toContain('@keydown.escape.window="navOpen = false"')
        ->toContain('data-nav-backdrop')
        ->toContain('$event.target.closest(\'a\')')
        ->and(classesOf($page, 'data-nav-backdrop'))->toContain('md:hidden');
});

it('gives the main area the full width below 768 px on every page', function (string $route) {
    $user = ownerWithWork();
    $parameters = match ($route) {
        'projects.show' => [Project::query()->firstOrFail()],
        'teams.show', 'teams.tags.index', 'teams.reports' => [Team::query()->firstOrFail()],
        default => [],
    };

    $page = $this->actingAs($user)->get(route($route, $parameters))->assertOk()->getContent();

    expect(classesOf($page, '<main'))->toContain('md:ml-[240px]')->not->toContain('ml-[240px]', 'ml-60');
})->with([
    'dashboard.index', 'dashboard.tasks', 'dashboard.projects', 'projects.show', 'dashboard.teams', 'teams.show',
    'teams.tags.index', 'teams.reports', 'dashboard.calendar', 'dashboard.activity', 'dashboard.notifications',
    'dashboard.search', 'trash.index', 'dashboard.settings',
]);

it('keeps Create Task whole in the top bar', function () {
    $page = $this->actingAs(ownerWithWork())->get(route('dashboard.index'))->getContent();
    preg_match('/<header\b.*?<\/header>/s', $page, $header);
    preg_match('/<span class="([^"]*)" data-ability="create"/s', $header[0], $wrapper);

    expect($wrapper[1])->toContain('shrink-0')
        ->and($header[0])->toContain('whitespace-nowrap');
});

it('keeps a width for the title and the status menu in the task list', function () {
    $user = ownerWithWork();
    $task = Task::query()->firstOrFail();

    $page = $this->actingAs($user)->get(route('dashboard.tasks'))->getContent();

    expect(classesOf($page, 'id="list-task-'.$task->id.'"'))->toContain('max-md:flex-wrap')
        ->and(classesOf($page, 'data-list-title'))->toContain('max-md:min-w-[10rem]')
        ->and(classesOf($page, 'data-list-status'))->toContain('shrink-0', 'max-md:ml-auto', 'max-md:min-w-[7rem]');
});
