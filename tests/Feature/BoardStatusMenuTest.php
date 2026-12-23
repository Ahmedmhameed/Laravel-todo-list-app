<?php

use App\Models\Task;
use App\Models\User;

/**
 * G44: the status menu of a board card opens inside the viewport. The list and the board share one
 * component and its positioning; only the side it opens to differs, because the list's button is at
 * the right end of its row and the board's at the left edge of its card. Clicks are checked by hand.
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

    expect($list)->toContain('absolute', 'z-20', 'mt-1', 'w-44', 'right-0')
        ->and($board)->toContain('absolute', 'z-20', 'mt-1', 'w-44', 'left-0')->not->toContain('right-0');
});

it('lifts an open card above the cards below it and scrolls the menu into view', function () {
    preg_match('/<div class="([^"]*)"\s+id="board-task-'.$this->task->id.'"/s', $this->page, $card);

    expect($card[1] ?? '')->toContain('has-[details[open]]:relative')->toContain('has-[details[open]]:z-30')
        ->and($this->page)->toContain('scrollIntoView({ block: \'nearest\', inline: \'nearest\' })');
});
