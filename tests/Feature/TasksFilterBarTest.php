<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * Walkthrough bug 8: /tasks shows search, status, priority and project controls, and they
 * change the results.
 *
 * @return DOMNodeList<DOMElement>
 */
function filterBarNodes(string $html, string $query): DOMNodeList
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return elementsAt(new DOMXPath($dom), $query);
}

function filterBarWorld(): array
{
    $user = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $alpha = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'name' => 'Alpha']);
    $beta = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'name' => 'Beta']);
    $make = fn (string $title, array $state) => Task::factory()->create(['user_id' => $user->id, 'title' => $title, ...$state]);

    $tasks = [
        'urgent' => $make('Fix login bug', ['project_id' => $alpha->id, 'status' => 'backlog', 'priority' => 'high']),
        'docs' => $make('Write the docs', ['project_id' => $beta->id, 'status' => 'in_progress', 'priority' => 'low']),
        'solo' => $make('Buy milk', ['project_id' => null, 'status' => 'completed', 'priority' => 'medium']),
    ];

    return [$user, $tasks, $alpha, $beta];
}

function listedTitles($response): array
{
    return collect($response->viewData('tableTasks')->items())->pluck('title')->sort()->values()->all();
}

it('shows search, status, priority and project controls in a GET form', function () {
    [$user] = filterBarWorld();

    $html = $this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();
    $form = filterBarNodes($html, '//form[@data-task-filters]');

    expect($form)->toHaveCount(1)->and(strtolower($form->item(0)->getAttribute('method')))->toBe('get')
        ->and(filterBarNodes($html, '//form[@data-task-filters]//input[@name="q"]'))->toHaveCount(1);

    foreach (['status', 'priority', 'project_id'] as $name) {
        expect(filterBarNodes($html, '//form[@data-task-filters]//select[@name="'.$name.'"]'))->toHaveCount(1);
    }

    expect(filterBarNodes($html, '//form[@data-task-filters]//select[@name="project_id"]/option'))->toHaveCount(3);
});

it('filters by search text', function () {
    [$user] = filterBarWorld();

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['q' => 'login']))))->toBe(['Fix login bug']);
});

it('filters by status', function () {
    [$user] = filterBarWorld();

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['status' => 'in_progress']))))->toBe(['Write the docs']);
});

it('filters by priority', function () {
    [$user] = filterBarWorld();

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['priority' => 'medium']))))->toBe(['Buy milk']);
});

it('filters by project', function () {
    [$user, , , $beta] = filterBarWorld();

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['project_id' => $beta->id]))))->toBe(['Write the docs']);
});

it('combines the filters', function () {
    [$user, , $alpha] = filterBarWorld();

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['project_id' => $alpha->id, 'status' => 'backlog', 'priority' => 'high', 'q' => 'bug']))))->toBe(['Fix login bug'])
        ->and(listedTitles($this->actingAs($user)->get(route('tasks.index', ['project_id' => $alpha->id, 'status' => 'completed']))))->toBe([]);
});

it('keeps the chosen values in the controls and offers a way to clear them', function () {
    [$user, , $alpha] = filterBarWorld();

    $html = $this->actingAs($user)->get(route('tasks.index', ['q' => 'login', 'status' => 'backlog', 'priority' => 'high', 'project_id' => $alpha->id]))->getContent();

    expect(filterBarNodes($html, '//input[@name="q"]')->item(0)->getAttribute('value'))->toBe('login')
        ->and(filterBarNodes($html, '//form[@data-task-filters]//select[@name="status"]/option[@selected]')->item(0)->getAttribute('value'))->toBe('backlog')
        ->and(filterBarNodes($html, '//form[@data-task-filters]//select[@name="priority"]/option[@selected]')->item(0)->getAttribute('value'))->toBe('high')
        ->and(filterBarNodes($html, '//form[@data-task-filters]//select[@name="project_id"]/option[@selected]')->item(0)->getAttribute('value'))->toBe((string) $alpha->id)
        ->and(filterBarNodes($html, '//a[@data-clear-task-filters]'))->toHaveCount(1);

    $plain = $this->actingAs($user)->get(route('tasks.index'))->getContent();
    expect(filterBarNodes($plain, '//a[@data-clear-task-filters]'))->toHaveCount(0);
});

it('lists only projects the user can use in the project filter', function () {
    [$user] = filterBarWorld();
    Project::factory()->create(['name' => 'Foreign project']);

    expect($this->actingAs($user)->get(route('tasks.index'))->getContent())->not->toContain('Foreign project');
});

it('never shows tasks outside the visibility scope even when filtered', function () {
    [$user] = filterBarWorld();
    Task::factory()->create(['user_id' => User::factory(), 'project_id' => null, 'title' => 'Stranger login task']);

    expect(listedTitles($this->actingAs($user)->get(route('tasks.index', ['q' => 'login']))))->toBe(['Fix login bug']);
});
