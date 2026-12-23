<?php

use App\Models\Event;
use App\Models\Project;

/**
 * G47 on the other routes that read fields before asking who may act: an empty request from
 * someone without the right is 403, and from someone with it 422.
 */
beforeEach(function () {
    $this->roster = roster();
    $team = $this->roster['team'];
    $owner = $this->roster['owner'];
    $this->project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $this->event = Event::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
});

it('checks the right before the fields', function (string $action, string $who, int $status) {
    $team = $this->roster['team'];

    [$method, $url] = match ($action) {
        'change a team role' => ['patchJson', route('teams.members.update', [$team, $this->roster['member2']])],
        'invite' => ['postJson', route('teams.invitations.store', $team)],
        'set a project role' => ['patchJson', route('projects.members.update', [$this->project, $this->roster['member2']])],
        'edit an event' => ['patchJson', route('events.update', $this->event)],
    };

    $this->actingAs($this->roster[$who])->{$method}($url)->assertStatus($status);
})->with(['change a team role', 'invite', 'set a project role', 'edit an event'])
    ->with([['viewer', 403], ['member', 403], ['owner', 422]]);

it('forbids removing another user\'s passkey before asking for the password', function () {
    $owner = $this->roster['owner'];
    $passkey = $owner->passkeys()->create(['name' => 'Theirs', 'credential_id' => 'abc', 'credential' => []]);

    $this->actingAs($this->roster['member'])->deleteJson(route('passkey.destroy', $passkey))->assertForbidden();
    $this->actingAs($owner)->deleteJson(route('passkey.destroy', $passkey))->assertUnprocessable();

    expect($passkey->fresh())->not->toBeNull();
});
