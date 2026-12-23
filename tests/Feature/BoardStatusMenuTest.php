<?php

use App\Models\Task;
use App\Models\User;

/**
 * G44: the status menu of a board card opens inside the viewport. The list and the board share one
 * component, one position and one row class (G45). Clicks are checked by hand.
 */
beforeEach(function () {
    $this->user = User::factory()->create();
    $this->task = Task::factory()->create(['user_id' => $this->user->id, 'project_id' => null, 'status' => 'backlog']);
    $this->page = $this->actingAs($this->user)->get(route('dashboard.tasks'))->assertOk()->getContent();
});

/**
 * The classes of the status menu's panel inside the element with this id.
 */
function statusMenuClasses(string $html, string $id): array
{
    $from = strpos($html, 'id="'.$id.'"');
    preg_match('/<div class="([^"]*)" role="menu"/', substr($html, $from), $panel);

    return preg_split('/\s+/', trim($panel[1] ?? ''));
}

it('positions the board menu as the list menu, opening into the card', function () {
    $list = statusMenuClasses($this->page, 'list-task-'.$this->task->id);
    $board = statusMenuClasses($this->page, 'board-task-'.$this->task->id);

    expect($board)->toBe($list)->toContain('absolute', 'z-20', 'mt-1', 'w-44', 'left-0')->not->toContain('right-0');
});

it('lifts an open card above the cards below it and scrolls the menu into view', function () {
    preg_match('/<div class="([^"]*)"\s+id="board-task-'.$this->task->id.'"/s', $this->page, $card);

    expect($card[1] ?? '')->toContain('status-menu-row')
        ->and(file_get_contents(resource_path('js/status-menu.js')))->toContain('scrollIntoView({ block: \'nearest\', inline: \'nearest\' })');
});
