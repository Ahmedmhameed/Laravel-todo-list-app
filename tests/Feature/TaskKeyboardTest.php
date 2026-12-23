<?php

use App\Models\Project;
use Dom\HTMLDocument;

/**
 * G55: a task that opens on a click also takes the focus and opens with Enter.
 */
beforeEach(function () {
    [$team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $this->user->id]);
    $this->task = projectTask($this->project, $this->user);
    $this->task->update(['status' => 'in_progress', 'due_date' => today()]);
    $this->actingAs($this->user);
});

it('can be tabbed to and opened with Enter', function (string $view, string $id) {
    $url = $view === 'workspace' ? route('projects.show', $this->project) : route('tasks.index', ['view' => $view]);
    $card = HTMLDocument::createFromString($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR)
        ->querySelector('#'.$id.'-'.$this->task->id);

    expect($card)->not->toBeNull()
        ->and($card->getAttribute('tabindex'))->toBe('0')
        ->and($card->getAttribute('@click'))->toBe('openDetails($el)')
        // .self: Enter on a button inside the card stays with that button.
        ->and($card->getAttribute('@keydown.enter.self'))->toBe('openDetails($el)');
})->with([
    ['list', 'list-task'],
    ['board', 'board-task'],
    ['table', 'table-task'],
    ['workspace', 'project-task'],
]);
