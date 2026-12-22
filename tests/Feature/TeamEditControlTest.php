<?php

use App\Models\Team;
use App\Models\User;

/** The teams page as XPath. */
function teamsPageFor(User $user): DOMXPath
{
    $html = test()->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();

    // The HTML parser drops attributes that start with @, so Alpine's are renamed first.
    $html = str_replace('@click', 'data-click', $html);

    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return new DOMXPath($dom);
}

/** The Edit Team button on a team's card. */
function editTeamButton(DOMXPath $xpath, Team $team): ?DOMElement
{
    return elementsAt($xpath, '//button[@data-id="'.$team->id.'" and contains(., "Edit Team")]')->item(0);
}

it('gives owners and admins an Edit Team control that opens the page\'s dialog', function (string $role) {
    [$team, $user] = teamWithMember($role);

    $xpath = teamsPageFor($user);
    $button = editTeamButton($xpath, $team);

    expect($button)->not->toBeNull()
        ->and($button->hasAttribute('disabled'))->toBeFalse()
        // openEdit comes from the teamsPage() scope around the card; Alpine has no $parent.
        ->and($button->getAttribute('data-click'))->toBe('openEdit($el); menu = false')
        ->and($button->getAttribute('data-name'))->toBe($team->name)
        ->and(elementsAt($xpath, '//*[@x-data="teamsPage()"]//button[@data-id="'.$team->id.'"]')->length)->toBeGreaterThan(0);

    $form = elementsAt($xpath, '//*[@x-data="teamsPage()"]//*[@x-show="editOpen"]//form')->item(0);

    expect($form)->not->toBeNull()
        ->and($form->getAttribute(':action'))->toBe('`'.url('teams').'/` + editTeam.id')
        ->and(elementsAt($xpath, './/input[@name="_method" and @value="PUT"]', $form)->length)->toBe(1)
        ->and(route('teams.update', $team))->toBe(url('teams').'/'.$team->id);
})->with(['owner', 'admin']);

it('does not give a viewer a working control', function () {
    [$team, $viewer] = teamWithMember('viewer');

    $button = editTeamButton(teamsPageFor($viewer), $team);

    // Shown disabled with the reason, never hidden (Q26).
    expect($button)->not->toBeNull()
        ->and($button->hasAttribute('disabled'))->toBeTrue()
        ->and($button->hasAttribute('data-click'))->toBeFalse();

    $this->actingAs($viewer)->put(route('teams.update', $team), ['name' => 'Taken over'])->assertForbidden();
});

it('saves what the dialog posts, an emptied slug included', function (?string $slug) {
    [$team, $owner] = teamWithMember('owner');
    $before = $team->slug;

    $this->actingAs($owner)->put(route('teams.update', $team), [
        'name' => $team->name,
        'slug' => $slug ?? $before,
        'avatar' => '',
        'description' => 'New description',
        'color' => 'secondary',
    ])->assertRedirect(route('teams.index'))->assertSessionHasNoErrors();

    expect($team->refresh()->description)->toBe('New description')
        ->and($team->slug)->toBe($before);
})->with(['as prefilled' => null, 'emptied' => '']);
