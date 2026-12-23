<?php

use App\Models\Project;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * G55: a button that shows only an icon has a name. The icon's own word is not a name.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    $this->task = projectTask($this->project, $this->user);
});

function iconPage(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

it('names the show password buttons', function (string $url, int $count) {
    $buttons = iconPage($this->get($url)->assertOk()->getContent())->querySelectorAll('button[onclick*="Password"], button[onclick*="Visibility"]');

    expect($buttons->length)->toBe($count);

    foreach ($buttons as $button) {
        expect($button->getAttribute('aria-label'))->toBe('Show or hide password');
    }
})->with([['/login', 1], ['/register', 1], ['/reset-password/token', 2]]);

it('names the task checkbox after its task', function () {
    $this->task->update(['status' => 'in_progress']);

    $html = $this->actingAs($this->user)->get(route('tasks.index'))->getContent();
    $button = iconPage($html)->querySelector('form[action="'.route('tasks.update', $this->task).'"] button');

    expect($button->getAttribute('aria-label'))->toBe('Mark '.$this->task->title.' as completed');
});

it('names the team card menu, its gear and the bell', function () {
    $page = iconPage($this->actingAs($this->user)->get(route('teams.index'))->getContent());

    expect($page->querySelector('[data-team-card] [data-menu-toggle]')->getAttribute('aria-label'))->toBe('Team actions')
        ->and($page->querySelector('[data-team-gear]')->getAttribute('aria-label'))->toBe('Edit Team')
        ->and($page->querySelector('[data-bell] button')->getAttribute('aria-label'))->toBe('Notifications');
});

it('leaves no button on the page without a name', function (string $page) {
    $this->actingAs($this->user);
    $url = match ($page) {
        'tasks' => route('tasks.index'),
        'board' => route('tasks.index', ['view' => 'board']),
        'projects' => route('projects.index'),
        'project workspace' => route('projects.show', $this->project),
        'teams' => route('teams.index'),
        'calendar' => route('dashboard.calendar'),
        default => route('dashboard.settings'),
    };

    $unnamed = collect(iconPage($this->get($url)->assertOk()->getContent())->querySelectorAll('button, summary'))
        ->reject(function (Element $button): bool {
            if (trim((string) $button->getAttribute('aria-label')) !== '' || $button->hasAttribute('x-text')
                || $button->querySelector('[x-text]') !== null) {
                return true;
            }

            $text = $button->textContent;

            foreach ($button->querySelectorAll('.material-symbols-outlined') as $icon) {
                $text = preg_replace('/'.preg_quote($icon->textContent, '/').'/', '', $text, 1);
            }

            return trim($text) !== '';
        })
        ->map(fn (Element $button): string => substr($button->getAttribute('class').' '.$button->innerHTML, 0, 160))
        ->values()->all();

    expect($unnamed)->toBe([]);
})->with(['tasks', 'board', 'projects', 'project workspace', 'teams', 'calendar', 'settings']);
