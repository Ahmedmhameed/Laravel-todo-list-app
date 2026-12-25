<?php

use App\Models\Task;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * Below 768 px the task dialog's Edit and Delete show their icon only, so the title and the
 * status line keep their room. The words stay as the buttons' names (G55).
 */
it('gives the task title room on a narrow screen', function () {
    [, $user] = teamWithMember('owner');
    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $header = $page->querySelector('#task-details-heading')->closest('.justify-between');

    expect($header->innerHTML)->toContain('@click="openEdit()"')->toContain('<span class="max-md:sr-only">Edit</span>');

    $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null]);
    expect($this->actingAs($user)->get(route('tasks.delete-button', $task))->assertOk()->getContent())
        ->toContain('<span class="max-md:sr-only">Delete</span>');
});

/** G59: below 480 px the buttons sit under the title and project name instead of beside them. */
it('stacks the header buttons under the project name below 480 px', function () {
    [, $user] = teamWithMember('owner');
    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $header = $page->querySelector('#task-details-heading')->closest('.justify-between');
    $buttons = $header->lastElementChild;
    $classes = fn (Element $element): array => preg_split('/\s+/', trim($element->getAttribute('class')));

    // The title block comes first in the header, so a column puts the buttons below it.
    expect($buttons->querySelector('[aria-label="Close dialog"]'))->not->toBeNull()
        ->and($header->firstElementChild->querySelector('#task-details-heading'))->not->toBeNull()
        ->and($classes($header))->toContain('max-[480px]:flex-col', 'max-[480px]:items-stretch')
        ->and($classes($buttons))->toContain('max-[480px]:justify-end')
        // The desktop layout is the same as before.
        ->and($classes($header))->toContain('flex', 'items-start', 'justify-between')
        ->and($classes($header))->not->toContain('flex-col');
});
