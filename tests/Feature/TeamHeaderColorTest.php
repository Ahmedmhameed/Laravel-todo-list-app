<?php

use App\Models\Team;
use Dom\HTMLDocument;

/**
 * G51: the team workspace header tile uses the team's colour as a real CSS colour, and a default
 * for anything that is not one.
 */
it('paints the header tile with a valid CSS colour', function (?string $color, string $background, string $text) {
    [$team, $user] = teamWithMember('owner', Team::factory()->create(['color' => $color]));

    $style = HTMLDocument::createFromString($this->actingAs($user)->get(route('teams.show', $team))->assertOk()->getContent(), LIBXML_NOERROR)
        ->querySelector('[data-initials-tile]')->getAttribute('style');

    expect($style)->toBe("background-color: {$background}; color: {$text}");
})->with([
    ['primary', 'var(--color-primary)', 'var(--color-on-primary)'],
    ['secondary', 'var(--color-secondary)', 'var(--color-on-secondary)'],
    ['tertiary', 'var(--color-tertiary)', 'var(--color-on-tertiary)'],
    ['error', 'var(--color-error)', 'var(--color-on-error)'],
    ['#10b981', '#10b981', '#ffffff'],
    ['banana', '#6366f1', '#ffffff'],
    ['red;position:fixed', '#6366f1', '#ffffff'],
    [null, '#6366f1', '#ffffff'],
]);
