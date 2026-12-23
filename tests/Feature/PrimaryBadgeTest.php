<?php

use App\Models\Team;
use App\Models\User;
use Dom\HTMLDocument;

/**
 * G49: the Primary badge marks the user's own personal team, and no card carries an accent badge
 * otherwise.
 */
it('shows the Primary badge on the personal team only', function () {
    $user = User::factory()->create();
    [$personal] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'is_personal' => true, 'name' => 'Mine', 'color' => 'secondary']), $user);
    teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'name' => 'Work', 'color' => 'primary']), $user);
    $other = User::factory()->create();
    teamWithMember('member', Team::factory()->create(['owner_id' => $other->id, 'is_personal' => true, 'name' => 'Theirs', 'color' => 'error']), $user);

    $html = $this->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();
    $badges = [];

    foreach (HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('[data-team-card]') as $card) {
        $name = trim($card->querySelector('h3')->textContent);
        $badges[$name] = $card->querySelector('[data-primary-badge]') !== null;

        expect($card->textContent)->not->toContain('Secondary', 'Tertiary', 'Error');
    }

    ksort($badges);
    expect($badges)->toBe(['Mine' => true, 'Theirs' => false, 'Work' => false]);
});
