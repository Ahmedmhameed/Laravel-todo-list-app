<?php

use App\Models\Project;
use App\Models\Task;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G57: a task created with a board column's "+" returns to the board. Anything else returns to
 * the list view.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
    $this->task = ['title' => 'From Review', 'status' => 'review', 'priority' => 'medium', 'project_id' => $this->project->id];
});

it('returns to the board, with the new task in its column', function () {
    $this->actingAs($this->user)->post(route('tasks.store'), [...$this->task, 'origin' => 'board'])
        ->assertRedirect(route('tasks.index', ['view' => 'board']))
        ->assertSessionHas('status', 'Task created.');

    $page = HTMLDocument::createFromString($this->get(route('tasks.index', ['view' => 'board']))->getContent(), LIBXML_NOERROR);

    expect($page->querySelector('#board-col-review [data-board-card]')?->textContent)->toContain('From Review')
        ->and(Task::query()->sole()->status->value)->toBe('review');
});

it('returns to the list view when the origin is missing or not on the list', function (mixed $origin) {
    $this->actingAs($this->user)->post(route('tasks.store'), [...$this->task, 'origin' => $origin])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('tasks.index'));
})->with([null, '', 'table', 'https://example.com', [['board']]]);

it('sends the board as the origin only when a column button opened the dialog', function () {
    $html = $this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->getContent();
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $source = collect($page->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, 'function taskPage()'));

    expect($page->querySelector('form[action="'.route('tasks.store').'"] input[type="hidden"][name="origin"]#task-create-origin'))->not->toBeNull();

    $harness = <<<'JS'

        const fields = { 'task-create-status': { value: 'backlog' }, 'task-create-origin': { value: '' } };
        const document = { getElementById: (id) => fields[id] ?? null };
        const view = taskPage();
        const out = [];
        view.openCreate('review'); out.push(fields['task-create-origin'].value);
        view.openCreate(); out.push(fields['task-create-origin'].value, fields['task-create-status'].value);
        console.log(JSON.stringify(out));
        JS;

    $result = Process::input($source.$harness)->run(['node']);

    expect($result->errorOutput())->toBe('')
        ->and(json_decode($result->output(), true))->toBe(['board', '', 'backlog']);
});
