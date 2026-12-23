<?php

use App\Models\Task;
use App\Models\User;
use Dom\HTMLDocument;

/**
 * G47: below 768 px the subtask title takes its own row, at least 200 px wide, and the date and
 * button wrap below it. The widths themselves are checked by hand.
 */
it('gives the subtask title its own row on small screens and leaves the desktop row alone', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null]);

    $html = $this->actingAs($user)->get(route('tasks.subtasks.index', $task))->assertOk()->getContent();
    $form = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('form[data-subtask-form]');
    $title = preg_split('/\s+/', $form->querySelector('input[name="title"]')->getAttribute('class'));

    expect($title)->toContain('max-md:min-w-[200px]', 'max-md:basis-full', 'min-w-0', 'flex-1')
        ->and(preg_split('/\s+/', $form->getAttribute('class')))->toContain('flex', 'flex-wrap');
});
