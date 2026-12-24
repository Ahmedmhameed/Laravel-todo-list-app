<?php

use App\Models\Task;
use Dom\HTMLDocument;

/**
 * A completed row is faded, but not while its status menu is open: the fade would let the rows
 * behind show through the menu.
 */
it('is not see-through while its status menu is open', function () {
    [, $user] = teamWithMember('owner');
    $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'completed', 'completed_at' => now()]);

    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $row = $page->querySelector('#list-task-'.$task->id);

    expect($row->classList->contains('opacity-70'))->toBeTrue()
        ->and($row->classList->contains('has-[details[open]]:opacity-100'))->toBeTrue();
});
