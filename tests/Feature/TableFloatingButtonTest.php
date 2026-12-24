<?php

use App\Models\Task;
use Dom\HTMLDocument;

/**
 * The floating "+" must not sit on the table's last row: the table view has room below it to
 * scroll that row clear.
 */
it('leaves room under the table for the floating button', function () {
    [, $user] = teamWithMember('owner');
    Task::factory()->create(['user_id' => $user->id, 'project_id' => null]);

    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index', ['view' => 'table']))->assertOk()->getContent(), LIBXML_NOERROR);
    $view = $page->querySelector('main [x-show="view === \'table\'"]');

    expect($view->classList->contains('pb-24'))->toBeTrue()
        ->and($view->querySelector('table'))->not->toBeNull();
});
