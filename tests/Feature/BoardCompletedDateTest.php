<?php

use App\Models\Project;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * A completed task is never shown as overdue on the board (G26, G27), on a fresh page or after
 * its status changes in place.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    $this->task = projectTask($project, $this->user);
    $this->task->update(['status' => 'completed', 'due_date' => today()->subDays(3)]);
});

it('shows no red date on a completed card', function () {
    $page = HTMLDocument::createFromString($this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->getContent(), LIBXML_NOERROR);
    $card = $page->querySelector('#board-task-'.$this->task->id);

    expect($card->querySelector('[data-due]'))->not->toBeNull()
        ->and($card->querySelector('[data-due].text-error'))->toBeNull();
});

it('tells the page whether the moved task is overdue', function () {
    $move = fn (string $from, string $to) => $this->actingAs($this->user)
        ->patchJson(route('tasks.status', $this->task), ['status' => $to, 'from' => $from])->assertOk();

    $move('completed', 'review')->assertJsonPath('task.overdue', true);
    $move('review', 'completed')->assertJsonPath('task.overdue', false);
});

it('recolours the date in place from that answer', function (bool $overdue) {
    $html = $this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->getContent();
    $source = collect(HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, 'data-board-banner'));

    $answer = json_encode(['status' => 'completed', 'changed' => true, 'task' => ['status' => 'completed', 'overdue' => $overdue]]);
    $setup = <<<JS
        const listeners = {};
        const classes = new Set(['flex', ...($answer.task.overdue ? [] : ['text-error'])]);
        const date = { classList: { toggle: (name, on) => (on ? classes.add(name) : classes.delete(name)) } };
        const document = { querySelector: () => null, getElementById: () => null, querySelectorAll: (selector) => (selector === '[data-due="7"]' ? [date] : []), addEventListener: (name, listener) => listeners[name] = listener };
        globalThis.fetch = async () => ({ ok: true, status: 200, json: async () => ($answer) });

        JS;
    $run = <<<'JS'

        const form = { dataset: { taskId: '7', statusValue: 'completed' }, querySelector: () => ({ value: 'review' }), closest: () => null };
        listeners.submit({ target: { closest: () => form }, preventDefault: () => {} });
        setTimeout(() => console.log(JSON.stringify(classes.has('text-error'))), 20);
        JS;

    $result = Process::input($setup.$source.$run)->run(['node']);

    expect($result->errorOutput())->toBe('')
        ->and(json_decode($result->output(), true))->toBe($overdue);
})->with([true, false]);
