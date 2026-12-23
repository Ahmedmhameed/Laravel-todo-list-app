<?php

use App\Models\Project;
use App\Models\Task;
use Dom\HTMLDocument;

/**
 * G49: a task created from a project workspace stays there and says "Task created."
 */
function workspaceTaskForm(array $overrides = []): array
{
    return ['title' => 'From the workspace', 'status' => 'backlog', 'priority' => 'low', ...$overrides];
}

it('stays in the project and shows the message', function () {
    [$project, $user] = projectWithMember('member');
    $workspace = route('dashboard.project-workspace', $project);

    $html = $this->actingAs($user)->get($workspace)->getContent();
    $field = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('input[name="from_project"]');

    expect($field?->getAttribute('value'))->toBe((string) $project->id);

    $this->post(route('tasks.store'), workspaceTaskForm(['project_id' => $project->id, 'from_project' => $project->id]))
        ->assertRedirect($workspace)->assertSessionHas('status', 'Task created.');

    $this->get($workspace)->assertSee('Task created.')->assertSee('From the workspace');
});

it('still goes to the Tasks page from elsewhere', function () {
    [$project, $user] = projectWithMember('member');

    $this->actingAs($user)->post(route('tasks.store'), workspaceTaskForm(['project_id' => $project->id]))
        ->assertRedirect(route('tasks.index'));
});

it('does not redirect into a project the user cannot see', function () {
    [$project, $user] = projectWithMember('member');
    $foreign = Project::factory()->create();

    $this->actingAs($user)->post(route('tasks.store'), workspaceTaskForm(['project_id' => $project->id, 'from_project' => $foreign->id]))
        ->assertRedirect(route('tasks.index'));

    expect(Task::query()->where('project_id', $project->id)->count())->toBe(1);
});
