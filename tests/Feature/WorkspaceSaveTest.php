<?php

use Dom\HTMLDocument;

/**
 * G51: saving the project dialog from its workspace stays on the workspace, with the message on
 * success and the errors in the dialog otherwise. A save from the Projects list stays there.
 */
beforeEach(function () {
    [$this->project, $this->user] = projectWithMember('owner');
    $this->workspace = route('dashboard.project-workspace', $this->project);
    $this->actingAs($this->user);
});

function workspaceProjectDialog(string $html): array
{
    $scope = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-project-edit-scope]');

    return [$scope, $scope->querySelector('input[name="from_project"]')?->getAttribute('value')];
}

it('returns to the workspace with "Project updated."', function () {
    [, $from] = workspaceProjectDialog($this->get($this->workspace)->getContent());

    expect($from)->toBe((string) $this->project->id);

    $this->put(route('projects.update', $this->project), ['name' => 'Renamed', 'from_project' => $from])
        ->assertRedirect($this->workspace)->assertSessionHas('status', 'Project updated.');

    $this->get($this->workspace)->assertSee('Project updated.')->assertSee('Renamed');
});

it('shows the errors in the dialog on the workspace, with what was typed', function () {
    $html = $this->from($this->workspace)->followingRedirects()
        ->put(route('projects.update', $this->project), ['name' => '', 'description' => 'Typed text', 'from_project' => $this->project->id])
        ->assertOk()->getContent();

    [$scope] = workspaceProjectDialog($html);

    expect($scope->textContent)->toContain('The name field is required.')
        ->and($scope->getAttribute('x-data'))->toContain('editOpen: true')->toContain('Typed text')
        ->and($this->project->fresh()->name)->toBe($this->project->name);
});

it('keeps the dialog closed on an ordinary visit', function () {
    [$scope] = workspaceProjectDialog($this->get($this->workspace)->getContent());

    expect($scope->getAttribute('x-data'))->toContain('editOpen: false');
});

it('stays on the Projects list for a save made there', function () {
    $this->put(route('projects.update', $this->project), ['name' => 'From the list'])
        ->assertRedirect(route('projects.index'))->assertSessionHas('status', 'Project updated.');
});
