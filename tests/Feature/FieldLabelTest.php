<?php

use App\Models\Project;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * G55: every visible label belongs to a field: it wraps one, or its `for` names an id that only
 * one control on the page has.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    projectTask($this->project, $this->user);
    $this->actingAs($this->user);
});

/**
 * @return list<string> the labels that lead to no field, or to more than one
 */
function looseLabels(string $html): array
{
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $ids = [];

    foreach ($page->querySelectorAll('input, select, textarea') as $control) {
        $id = (string) $control->getAttribute('id');
        $ids[$id] = ($ids[$id] ?? 0) + 1;
    }

    return collect($page->querySelectorAll('label'))
        ->reject(fn (Element $label): bool => $label->querySelector('input, select, textarea') !== null
            || ($ids[(string) $label->getAttribute('for')] ?? 0) === 1)
        ->map(fn (Element $label): string => trim($label->textContent).' ['.$label->getAttribute('for').']')
        ->values()
        ->all();
}

it('connects every label on the page to one field', function (string $page) {
    $url = match ($page) {
        'tasks' => route('tasks.index'),
        'projects' => route('projects.index'),
        'project workspace' => route('projects.show', $this->project),
        'teams' => route('teams.index'),
        'team workspace' => route('teams.show', $this->team),
        'calendar' => route('dashboard.calendar'),
        default => route('dashboard.settings'),
    };

    expect(looseLabels($this->get($url)->assertOk()->getContent()))->toBe([]);
})->with(['tasks', 'projects', 'project workspace', 'teams', 'team workspace', 'calendar', 'settings']);

it('names the settings switches by their label', function () {
    $page = HTMLDocument::createFromString($this->get(route('dashboard.settings'))->getContent(), LIBXML_NOERROR);

    foreach (['email_notifications', 'push_notifications'] as $name) {
        $box = $page->querySelector('input[type="checkbox"][name="'.$name.'"]');

        expect($page->querySelector('label[for="'.$box->getAttribute('id').'"] .font-bold, label.font-bold[for="'.$box->getAttribute('id').'"]'))->not->toBeNull();
    }
});
