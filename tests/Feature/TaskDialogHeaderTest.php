<?php

use App\Models\Task;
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
