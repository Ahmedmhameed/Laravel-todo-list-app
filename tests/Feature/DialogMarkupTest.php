<?php

use App\Models\Project;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * G55: every dialog is marked as one, is modal and is named by its heading. They all come from
 * the one panel component.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    projectTask($this->project, $this->user);
});

it('marks and names every dialog on the page', function (string $page, array $dialogs) {
    $url = match ($page) {
        'tasks' => route('tasks.index'),
        'projects' => route('projects.index'),
        'project workspace' => route('projects.show', $this->project),
        'teams' => route('teams.index'),
        'team workspace' => route('teams.show', $this->team),
        'calendar' => route('dashboard.calendar'),
        default => route('password.request'),
    };

    if ($page !== 'forgot password') {
        $this->actingAs($this->user);
    }

    $document = HTMLDocument::createFromString($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR);

    // Every dimmed overlay holds a dialog.
    foreach ($document->querySelectorAll('div.fixed.inset-0') as $overlay) {
        if ($overlay->hasAttribute('data-nav-backdrop') || $overlay->hasAttribute('data-decoration')) {
            continue;
        }

        expect($overlay->querySelectorAll('[role="dialog"]')->length)->toBe(1);
    }

    $found = collect($document->querySelectorAll('[role="dialog"]'))->map(function (Element $dialog) use ($document): string {
        $id = $dialog->getAttribute('aria-labelledby');
        $heading = $dialog->querySelector('[id="'.$id.'"]');

        expect($dialog->getAttribute('aria-modal'))->toBe('true')
            ->and($heading?->tagName)->toBeIn(['H2', 'H3'])
            ->and($document->querySelectorAll('[id="'.$id.'"]')->length)->toBe(1);

        return (string) $dialog->getAttribute('data-dialog');
    })->sort()->values()->all();

    sort($dialogs);
    expect($found)->toBe($dialogs);
})->with([
    ['tasks', ['task-create', 'task-edit', 'task-delete', 'task-details']],
    ['projects', ['project-create', 'project-edit', 'project-delete']],
    ['project workspace', ['task-create', 'task-edit', 'task-delete', 'task-details', 'project-edit', 'project-delete']],
    ['teams', ['team-create', 'team-edit', 'team-delete']],
    ['team workspace', ['project-create', 'team-delete']],
    ['calendar', ['event-create', 'event-details']],
    ['forgot password', ['reset-sent']],
]);
