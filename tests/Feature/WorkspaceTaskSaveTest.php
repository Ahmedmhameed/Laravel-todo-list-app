<?php

use Dom\Element;
use Dom\HTMLDocument;

/**
 * G51: editing a task from its row inside a workspace stays on that workspace, with "Task
 * updated." on success and the errors in the edit dialog otherwise.
 */
beforeEach(function () {
    [$this->project, $this->user] = projectWithMember('owner');
    $this->task = projectTask($this->project, $this->user);
    $this->workspace = route('dashboard.project-workspace', $this->project);
    $this->actingAs($this->user);
});

function workspaceTaskEditForm(string $html): Element
{
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);

    return $document->querySelector('[name="progress_percentage"][x-model="editTask.progress"]')->closest('form');
}

it('returns to the workspace with "Task updated."', function () {
    $from = workspaceTaskEditForm($this->get($this->workspace)->getContent())->querySelector('input[name="from_project"]');

    expect($from?->getAttribute('value'))->toBe((string) $this->project->id);

    $this->put(route('tasks.update', $this->task), ['title' => 'Edited in place', 'from_project' => $this->project->id])
        ->assertRedirect($this->workspace)->assertSessionHas('status', 'Task updated.');

    $this->get($this->workspace)->assertSee('Task updated.')->assertSee('Edited in place');
});

it('reopens the dialog on the workspace with the error and what was typed', function () {
    $html = $this->from($this->workspace)->followingRedirects()
        ->put(route('tasks.update', $this->task), ['title' => '', 'description' => 'Typed note', 'from_project' => $this->project->id])
        ->assertOk()->getContent();

    expect(workspaceTaskEditForm($html)->textContent)->toContain('The title field is required.')
        ->and($html)->toContain('const refused = ')->toContain('Typed note')
        ->and($this->task->fresh()->title)->toBe($this->task->title);
});

it('reopens nothing on an ordinary visit', function () {
    expect($this->get($this->workspace)->getContent())->toContain('const refused = null;');
});

it('goes to the Tasks page for a save made there', function () {
    $this->put(route('tasks.update', $this->task), ['title' => 'From the list'])
        ->assertRedirect(route('tasks.index'))->assertSessionHas('status', 'Task updated.');
});
