<?php

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Services\Display;
use Dom\HTMLDocument;

/**
 * G49: initials are the first letters of the first two words of a name, in upper case, from one
 * helper.
 */
it('takes the first letters of the first two words', function (string $name, string $initials) {
    expect(Display::initials($name))->toBe($initials);
})->with([
    'one word' => ['design', 'D'],
    'two words' => ['demo studio', 'DS'],
    'three words' => ['one two three', 'OT'],
    'leading space' => ['  mobile app', 'MA'],
    'empty' => ['', ''],
    'accented' => ['émile zola', 'ÉZ'],
]);

it('uses it on the team card and both workspaces', function () {
    $user = User::factory()->create();
    [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'name' => ' quiet river club']), $user);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'name' => 'bright sky']);
    $this->actingAs($user);

    $text = fn (string $url, string $selector): string => trim(HTMLDocument::createFromString(
        $this->get($url)->assertOk()->getContent(), LIBXML_NOERROR
    )->querySelector($selector)->textContent);

    expect($text(route('teams.index'), '[data-team-card] [data-initials-tile]'))->toBe('QR')
        ->and($text(route('teams.show', $team), '[data-initials-tile]'))->toBe('QR')
        ->and($text(route('projects.show', $project), '[data-initials-tile]'))->toBe('BS');
});
