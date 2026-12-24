<?php

use Dom\HTMLDocument;

/**
 * A refused "Make owner" shows its reason beside the form that was sent, and the page opens
 * there.
 */
beforeEach(function () {
    [$this->team, $this->owner] = teamWithMember('owner');
    [, $this->heir] = teamWithMember('member', $this->team);
    [, $this->other] = teamWithMember('member', $this->team);
});

it('shows a wrong password beside the transfer form that was sent, and scrolls to it', function () {
    $this->actingAs($this->owner)->from(route('teams.show', $this->team))
        ->post(route('teams.transfer', $this->team), ['user_id' => $this->heir->id, 'current_password' => 'wrong'])
        ->assertRedirect(route('teams.show', $this->team));

    $page = HTMLDocument::createFromString($this->get(route('teams.show', $this->team))->getContent(), LIBXML_NOERROR);
    $row = $page->querySelector('[data-member-row="'.$this->heir->id.'"]');
    $error = $row->querySelector('[data-transfer-error][role="alert"]');
    $input = $row->querySelector('input[data-transfer-password]');

    expect($error?->textContent)->toContain('The password is incorrect.')
        ->and($input->hasAttribute('autofocus'))->toBeTrue()
        ->and($input->getAttribute('aria-describedby'))->toBe($error->getAttribute('id'))
        ->and($page->querySelectorAll('[data-transfer-error]')->length)->toBe(1)
        ->and($page->querySelectorAll('input[data-transfer-password][autofocus]')->length)->toBe(1)
        ->and($this->team->fresh()->owner_id)->toBe($this->owner->id);
});

it('marks no transfer form before anything was sent', function () {
    $page = HTMLDocument::createFromString($this->actingAs($this->owner)->get(route('teams.show', $this->team))->getContent(), LIBXML_NOERROR);

    expect($page->querySelectorAll('[data-transfer-error], input[data-transfer-password][autofocus]')->length)->toBe(0);
});
