<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('answers 404 for a project_id the user cannot access', function () {
    $project = Project::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('tasks.index', ['project_id' => $project->id]))
        ->assertNotFound();
});

it('answers 404 for a project_slug the user cannot access', function () {
    $project = Project::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('tasks.index', ['project_slug' => $project->slug]))
        ->assertNotFound();
});

it('answers 404 for a project that does not exist, same as a forbidden one', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('tasks.index', ['project_id' => 999999]))
        ->assertNotFound();
});

it('scopes the list to an accessible project by id and slug', function () {
    [$project, $member] = projectWithMember('viewer');
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Inside the project']);
    Task::factory()->personal()->create(['user_id' => $member->id, 'title' => 'Personal elsewhere']);

    foreach ([['project_id' => $project->id], ['project_slug' => $project->slug]] as $query) {
        $this->actingAs($member)
            ->get(route('tasks.index', $query))
            ->assertOk()
            ->assertSee('Inside the project')
            ->assertDontSee('Personal elsewhere');
    }
});

it('lets a team member scope to a project through the default team role', function () {
    $project = Project::factory()->create();
    [, $teamMember] = teamWithMember('viewer', $project->team);

    $this->actingAs($teamMember)
        ->get(route('tasks.index', ['project_id' => $project->id]))
        ->assertOk();
});
