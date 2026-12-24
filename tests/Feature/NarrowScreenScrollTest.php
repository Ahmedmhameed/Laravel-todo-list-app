<?php

use App\Models\Project;
use Dom\HTMLDocument;

/**
 * At 390 px Settings and Projects do not scroll sideways: what is wider than the screen scrolls,
 * wraps or is clipped inside its own box. These read the markup; widths are checked by hand.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('owner');
    Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->user->id]);
});

it('scrolls the settings tabs inside their own row', function () {
    $page = HTMLDocument::createFromString($this->actingAs($this->user)->get(route('dashboard.settings'))->assertOk()->getContent(), LIBXML_NOERROR);
    $row = $page->querySelector('[data-settings-tabs]');

    expect($row?->classList->contains('overflow-x-auto'))->toBeTrue()
        ->and($row->innerHTML)->toContain('shrink-0', 'whitespace-nowrap');
});

it('clips the decoration on Projects inside its own box, and lets a card header wrap', function () {
    $page = HTMLDocument::createFromString($this->actingAs($this->user)->get(route('dashboard.projects'))->assertOk()->getContent(), LIBXML_NOERROR);
    $glows = $page->querySelectorAll('main [class*="blur-["]');

    expect($glows->length)->toBe(2);

    foreach ($glows as $glow) {
        expect($glow->parentElement->tagName)->not->toBe('MAIN')
            ->and($glow->parentElement->classList->contains('inset-0'))->toBeTrue()
            ->and($glow->parentElement->classList->contains('overflow-hidden'))->toBeTrue();
    }

    $header = $page->querySelector('[data-project-card-header]');

    expect($header?->classList->contains('flex-wrap'))->toBeTrue()
        ->and($header->lastElementChild->classList->contains('flex-wrap'))->toBeTrue();
});
