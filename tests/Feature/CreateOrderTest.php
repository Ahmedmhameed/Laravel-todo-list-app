<?php

use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

/**
 * G48: a create request checks the right in the team before it validates the form. Someone without
 * the right gets 403, someone who is not (or no longer) a member 404, whatever else is sent.
 */
beforeEach(function () {
    $this->roster = roster();
    $this->project = Project::factory()->create([
        'team_id' => $this->roster['team']->id,
        'created_by' => $this->roster['owner']->id,
    ]);
    $this->removed = $this->roster['member2'];
    $this->roster['team']->members()->detach($this->removed);
    $this->roster['removed'] = $this->removed;
});

it('checks the team in the route before the fields', function (string $route, string $who, int $status) {
    $this->actingAs($this->roster[$who])->postJson(route($route, $this->roster['team']))->assertStatus($status);
})->with(['teams.labels.store', 'teams.categories.store'])
    ->with([['viewer', 403], ['member', 403], ['removed', 404], ['admin', 422], ['owner', 422]]);

/**
 * The route, and the one field that names the team or project of the new record.
 */
function createTarget(string $action, Project $project): array
{
    return match ($action) {
        'task' => ['tasks.store', ['project_id' => $project->id]],
        'project' => ['projects.store', ['team_id' => $project->team_id]],
        'team event' => ['events.store', ['scope' => 'team:'.$project->team_id]],
        default => ['events.store', ['scope' => 'project:'.$project->id]],
    };
}

it('checks the team or project the form names before the other fields', function (string $action, string $who, int $status) {
    [$route, $target] = createTarget($action, $this->project);
    $before = [Task::count(), Project::count(), Event::count()];

    $this->actingAs($this->roster[$who])->postJson(route($route), $target)->assertStatus($status);
    $this->actingAs($this->roster[$who])->post(route($route), $target)->assertStatus($status === 422 ? 302 : $status);

    expect([Task::count(), Project::count(), Event::count()])->toBe($before);
})->with(['task', 'project', 'team event', 'project event'])
    ->with([['viewer', 403], ['removed', 404], ['member', 422]]);

it('answers a team or project that does not exist like one you cannot see', function (string $route, array $target) {
    $this->actingAs(User::factory()->create())->postJson(route($route), $target)->assertNotFound();
})->with([
    ['tasks.store', ['project_id' => 999999]],
    ['projects.store', ['team_id' => 999999]],
    ['events.store', ['scope' => 'team:999999']],
]);

it('leaves a form that names no team or project to validation', function (string $route) {
    $this->actingAs($this->roster['viewer'])->postJson(route($route))->assertUnprocessable();
})->with(['tasks.store', 'projects.store', 'events.store']);
