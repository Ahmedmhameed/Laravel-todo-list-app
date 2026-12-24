<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G56: the "+" of a board column opens the Create Task dialog with that column's status.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
});

function boardPage(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

/**
 * Runs the tasks page's own script in Node, with a stand-in for the dialog's status select.
 *
 * @return list<mixed>
 */
function runTaskPage(string $html, string $script): array
{
    $source = collect(boardPage($html)->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, 'function taskPage()'));

    $setup = <<<'JS'

        const select = { value: 'backlog' };
        const document = { getElementById: (id) => (id === 'task-create-status' ? select : null) };
        const page = taskPage();
        const out = [];
        JS;

    $result = Process::input($source.$setup.$script.'; console.log(JSON.stringify(out));')->run(['node']);
    expect($result->errorOutput())->toBe('');

    return json_decode($result->output(), true);
}

it('gives each board column an add button carrying its status', function () {
    $page = boardPage($this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->assertOk()->getContent());

    foreach (TaskStatus::cases() as $status) {
        $buttons = $page->querySelectorAll('#board-col-'.$status->value.' button[data-board-add]');

        expect($buttons->length)->toBe(1)
            ->and($buttons[0]->getAttribute('data-board-add'))->toBe($status->value)
            ->and($buttons[0]->getAttribute('@click'))->toBe("openCreate('{$status->value}')")
            ->and($buttons[0]->textContent)->toContain('Add task to '.$status->label())
            // The dialog offers the status the button asks for.
            ->and($page->querySelector('#task-create-status option[value="'.$status->value.'"]'))->not->toBeNull();
    }
});

it('preselects Review from the Review column, and Backlog from the other buttons', function () {
    $html = $this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->getContent();
    $review = boardPage($html)->querySelector('#board-col-review button[data-board-add]')->getAttribute('@click');

    expect(runTaskPage($html, "page.{$review}; out.push(page.createOpen, select.value); page.openCreate(); out.push(select.value)"))
        ->toBe([true, 'review', 'backlog']);
});

it('saves a task with the preselected status into that column', function () {
    $this->actingAs($this->user)->post(route('tasks.store'), ['title' => 'From Review', 'status' => 'review', 'priority' => 'medium', 'project_id' => $this->project->id])
        ->assertSessionHasNoErrors();

    $page = boardPage($this->get(route('tasks.index', ['view' => 'board']))->getContent());

    expect($page->querySelector('#board-col-review [data-board-card]')?->textContent)->toContain('From Review');
});

it('shows the add buttons disabled, with the reason, to someone who may not create here', function () {
    [, $viewer] = teamWithMember('viewer', $this->team);
    $page = boardPage($this->actingAs($viewer)->get(route('tasks.index', ['view' => 'board', 'project_id' => $this->project->id]))->assertOk()->getContent());

    foreach (TaskStatus::cases() as $status) {
        $button = $page->querySelector('#board-col-'.$status->value.' button[data-board-add]');

        expect($button?->hasAttribute('disabled'))->toBeTrue()
            ->and($button->hasAttribute('@click'))->toBeFalse()
            ->and($page->querySelector('[id="'.$button->getAttribute('aria-describedby').'"]'))->not->toBeNull();
    }
});

it('puts each column add button in the column header, not among or below the cards', function () {
    $page = boardPage($this->actingAs($this->user)->get(route('tasks.index', ['view' => 'board']))->assertOk()->getContent());

    foreach (TaskStatus::cases() as $status) {
        $header = $page->querySelector('#board-col-'.$status->value.' > div:first-child');

        expect($header?->querySelector('h4'))->not->toBeNull()
            ->and($header->querySelector('button[data-board-add]'))->not->toBeNull()
            ->and($header->querySelector('[data-board-cards]'))->toBeNull();
    }
});
