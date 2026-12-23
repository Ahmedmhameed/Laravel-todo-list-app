<?php

use App\Models\Task;
use App\Services\Display;
use Dom\HTMLDocument;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

/**
 * G52: every date reads like "Dec 30, 2026", times follow the user's timezone, no raw database
 * value is printed, and a task's status is shown by its label.
 */
beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-23 12:00:00', 'UTC'));
    [$this->project, $this->user] = projectWithMember('owner');
    $this->task = projectTask($this->project, $this->user);
    $this->task->forceFill(['title' => 'Dated task', 'due_date' => '2026-12-30', 'start_date' => '2026-12-24 09:00:00', 'status' => 'backlog'])->save();
    $this->project->forceFill(['due_date' => '2026-12-30'])->save();
    $this->actingAs($this->user);
});

/**
 * What a reader of the page sees: its text, without scripts and styles.
 */
function visibleText(string $html): string
{
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);

    foreach ($document->querySelectorAll('script, style') as $node) {
        $node->remove();
    }

    return $document->body->textContent;
}

it('writes the due date one way on every page', function (string $page) {
    $url = match ($page) {
        'list', 'board', 'table' => route('tasks.index', ['view' => $page]),
        'dashboard' => route('dashboard.index'),
        'projects' => route('projects.index'),
        'project' => route('projects.show', $this->project),
    };

    $text = visibleText($this->get($url)->assertOk()->getContent());

    expect($text)->toContain('Dec 30, 2026')
        ->not->toMatch('/\bDec 30\b(?!, 2026)/')
        ->not->toMatch('/\d{4}-\d{2}-\d{2}/');
})->with(['list', 'board', 'table', 'dashboard', 'projects', 'project']);

it('writes it the same way on the calendar', function () {
    $html = $this->get(route('dashboard.calendar', ['date' => '2026-12-30']))->assertOk()->getContent();
    $task = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-calendar-task="'.$this->task->id.'"]');

    expect($task->getAttribute('title'))->toBe('Due Dec 30, 2026')
        ->and(visibleText($html))->not->toMatch('/\d{4}-\d{2}-\d{2}/');
});

it('gives the task details the written dates and the status label', function () {
    $payload = $this->task->fresh()->load('assignees', 'project', 'labels', 'category')->dialogPayload($this->user);

    expect($payload['due_date_label'])->toBe('Dec 30, 2026')
        ->and($payload['start_date_label'])->toBe('Dec 24, 2026')
        // The edit form still needs the machine value.
        ->and($payload['due_date'])->toBe('2026-12-30');

    foreach ([route('tasks.index'), route('projects.show', $this->project)] as $url) {
        $html = $this->get($url)->getContent();
        $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $labels = [...$page->querySelectorAll('[data-task-status-label]')];

        expect($html)->toContain('x-text="detailsTask.due_date_label', 'x-text="detailsTask.start_date_label')
            ->not->toContain("detailsTask.status.replace('_', ' ')")
            ->and($labels)->toHaveCount(2)
            ->and($labels[0]->getAttribute('x-text'))->toContain('Backlog', 'In Progress');
    }
});

it('writes times in the user\'s timezone', function () {
    $this->user->settings()->updateOrCreate([], ['timezone' => 'Asia/Gaza']);

    expect(Display::time(Carbon::parse('2026-12-30 23:30:00', 'UTC')))->toBe('Dec 31, 2026 01:30')
        ->and(Display::date(Carbon::parse('2026-12-30')))->toBe('Dec 30, 2026')
        ->and(Display::date(null))->toBeNull()
        ->and(Display::time(null))->toBeNull();
});

it('leaves no view with a date format of its own', function () {
    $own = collect(File::allFiles(resource_path('views')))
        ->filter(fn (SplFileInfo $file): bool => preg_match('/[\'"](M j|M d|d M|F j|j M|F Y\'\) \}\}<)/', $file->getContents()) === 1
            || preg_match('/Display::format\([^)]*[\'"][MFdj][^\'"]*[\'"]/', $file->getContents()) === 1)
        ->map(fn (SplFileInfo $file): string => $file->getRelativePathname())
        ->values()->all();

    expect($own)->toBe([]);
});
