<?php

use Dom\HTMLDocument;

/**
 * G49: the team card's gear opens Edit Team for those who may edit the team. Without the right
 * there is no gear at all.
 */
it('gives owners and admins a gear that opens the edit dialog, and nobody else', function (string $role, bool $sees) {
    [$team, $user] = teamWithMember($role);

    $html = $this->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();
    $card = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-team-card]');
    $gear = $card->querySelector('[data-team-gear]');

    expect($gear !== null)->toBe($sees)
        ->and(str_contains($card->textContent, 'settings'))->toBe($sees);

    if ($sees) {
        expect($gear->getAttribute('@click'))->toBe('openEdit($el)')
            ->and($gear->getAttribute('data-id'))->toBe((string) $team->id)
            ->and($gear->getAttribute('data-name'))->toBe($team->name);
    }
})->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);
