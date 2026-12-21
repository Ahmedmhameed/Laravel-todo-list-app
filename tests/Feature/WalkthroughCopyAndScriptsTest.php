<?php

use App\Models\Task;
use App\Models\User;

/**
 * Walkthrough bugs 4 and 10: the delete dialog says what happens (Trash, restorable), and the
 * reports and search pages carry no script that throws on load.
 */
it('tells the user a deleted task goes to Trash and can be restored', function () {
    $user = User::factory()->create();
    Task::factory()->create(['user_id' => $user->id, 'project_id' => null]);

    $html = $this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();
    $dialog = substr($html, strpos($html, 'Delete Task'), 1200);

    expect($dialog)->toContain('moves to Trash')->toContain('restored')
        ->and($dialog)->not->toContain('cannot be undone')->not->toContain('permanently');
});

it('does not declare `bars` twice on the reports page', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('dashboard.reports'))->assertOk()->getContent();

    expect(preg_match_all('/\bconst bars\b/', $html))->toBeLessThanOrEqual(1);
});

it('guards the search page scripts against a missing input', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('dashboard.search'))->assertOk()->getContent();

    expect($html)->not->toMatch('/\bsearchInput\.addEventListener/')
        ->and($html)->toContain('searchInput?.addEventListener');
});
