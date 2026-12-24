<?php

use App\Models\Project;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * A status chosen in the list menu is saved like the other task saves: the form posts, and the
 * list comes back with the message and the new row, group and counts.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    $this->task = projectTask($project, $this->user);
    $this->task->update(['status' => 'backlog', 'due_date' => today()->subDays(3)]);
});

it('returns to the list with the message, and the row has moved', function () {
    $this->actingAs($this->user)->from(route('tasks.index', ['view' => 'board']))
        ->patch(route('tasks.status', $this->task), ['status' => 'completed', 'from' => 'backlog'])
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('status', 'Task moved to Completed.');

    $page = HTMLDocument::createFromString($this->get(route('tasks.index'))->getContent(), LIBXML_NOERROR);
    $group = fn (string $key) => $page->querySelector('#group-header-'.$key)->parentElement;
    $row = '#list-task-'.$this->task->id;

    expect($group('completed_earlier')->querySelector($row))->not->toBeNull()
        ->and($group('overdue')->querySelector($row))->toBeNull()
        ->and($group('overdue')->querySelector('button')->textContent)->toContain('0')
        ->and($group('completed_earlier')->querySelector('button')->textContent)->toContain('1');
});

it('returns a board form to the board', function () {
    $html = $this->actingAs($this->user)->get(route('tasks.index'))->getContent();
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $task = $this->task->id;

    expect($page->querySelector("#board-task-{$task} form[data-status-form] input[name=\"origin\"][value=\"board\"]"))->not->toBeNull()
        ->and($page->querySelector("#list-task-{$task} form[data-status-form] input[name=\"origin\"]"))->toBeNull();

    $this->patch(route('tasks.status', $this->task), ['status' => 'review', 'from' => 'backlog', 'origin' => 'board'])
        ->assertRedirect(route('tasks.index', ['view' => 'board']));
});

it('lets the list menu post its form, and still updates the board in place', function () {
    $html = $this->actingAs($this->user)->get(route('tasks.index'))->getContent();
    $source = collect(HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, 'data-board-banner'));

    $setup = <<<'JS'
        const listeners = {};
        const document = { querySelector: () => null, querySelectorAll: () => [], getElementById: () => null, addEventListener: (name, listener) => listeners[name] = listener };
        globalThis.fetch = async () => ({ ok: false, status: 500, json: async () => ({}) });

        JS;
    $run = <<<'JS'

        const submit = (inList) => {
            let prevented = false;
            const form = { dataset: { taskId: '1', statusValue: 'completed' }, querySelector: () => ({ value: 'backlog' }), closest: (selector) => (inList && selector === '[data-list-status]' ? {} : null) };
            listeners.submit({ target: { closest: () => form }, preventDefault: () => prevented = true });
            return prevented;
        };
        console.log(JSON.stringify([submit(true), submit(false)]));
        JS;

    $result = Process::input($setup.$source.$run)->run(['node']);

    expect($result->errorOutput())->toBe('')
        ->and(json_decode($result->output(), true))->toBe([false, true]);
});
