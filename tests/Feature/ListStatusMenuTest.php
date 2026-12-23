<?php

use App\Models\Task;
use App\Models\User;
use Dom\HTMLDocument;

/**
 * G45: the list view's status menu behaves as the board's (G44). Both use one component, so the
 * same positioning and the same row class. What is actually painted on top is checked by hand.
 */
beforeEach(function () {
    // G56: a fixed Wednesday noon, so no date here depends on when the test runs.
    $this->travelTo('2026-06-17 12:00:00');
    $this->user = User::factory()->create();
    $this->tasks = Task::factory()->count(4)->create([
        'user_id' => $this->user->id, 'project_id' => null, 'status' => 'in_progress', 'due_date' => today(),
    ]);
    $html = $this->actingAs($this->user)->get(route('dashboard.tasks'))->assertOk()->getContent();
    $this->page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
});

/**
 * The class list of the first element the selector finds.
 */
function listMenuClasses(HTMLDocument $page, string $selector): array
{
    return preg_split('/\s+/', trim($page->querySelector($selector)?->getAttribute('class') ?? ''));
}

it('lists four tasks in one group, each menu in a row that is raised while it is open', function () {
    $group = $this->page->querySelector('#group-header-today')->nextElementSibling;
    $rows = $group->querySelectorAll('[id^="list-task-"]');

    expect($rows->length)->toBe(4);

    foreach ($this->tasks as $task) {
        expect(listMenuClasses($this->page, '#list-task-'.$task->id))->toContain('status-menu-row')
            ->and(listMenuClasses($this->page, '#board-task-'.$task->id))->toContain('status-menu-row')
            ->and($this->page->querySelectorAll('#list-task-'.$task->id.' [role="menu"] button[type="submit"]')->length)->toBe(4);
    }
});

it('raises the open row above its siblings', function () {
    expect(file_get_contents(resource_path('css/app.css')))
        ->toMatch('/@utility status-menu-row\s*\{\s*&:has\(details\[open\]\)\s*\{\s*position: relative;\s*z-index: 30;/');
});

it('positions and scrolls the list menu exactly as the board menu', function () {
    $id = $this->tasks->first()->id;
    $list = listMenuClasses($this->page, "#list-task-{$id} [role=\"menu\"]");

    expect($list)->toBe(listMenuClasses($this->page, "#board-task-{$id} [role=\"menu\"]"))
        ->toContain('absolute', 'left-0')->not->toContain('right-0')
        ->and($this->page->querySelector("#list-task-{$id} details")->getAttribute('@toggle'))
        ->toBe($this->page->querySelector("#board-task-{$id} details")->getAttribute('@toggle'))
        ->toBe('toggled()');
});

it('keeps the status button, avatar and actions together, so the menu has room to its right', function () {
    $id = $this->tasks->first()->id;
    $controls = $this->page->querySelector("#list-task-{$id} [data-list-controls]");

    expect($controls?->querySelector('[data-status-menu]'))->not->toBeNull()
        ->and($controls->querySelectorAll('[data-ability="update"], [data-ability="delete"]')->length)->toBe(2)
        ->and(listMenuClasses($this->page, "#list-task-{$id} [data-list-controls]"))->toContain('max-md:ml-auto', 'shrink-0');
});
