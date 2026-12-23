<?php

use App\Models\Project;

/**
 * G47: on a denied request the permission check runs first. A user without the right gets 403
 * whatever the request carries; a non-member still gets 404; validation, the password included,
 * runs only for a user who has the right.
 */
beforeEach(function () {
    $this->roster = roster(archived: true);
    $this->project = Project::factory()->create([
        'team_id' => $this->roster['team']->id,
        'created_by' => $this->roster['owner']->id,
        'archived_at' => now(),
    ]);
});

it('forbids a team delete before asking for the password', function (string $who, int $status) {
    $this->actingAs($this->roster[$who])->deleteJson(route('teams.destroy', $this->roster['team']))->assertStatus($status);
    $this->actingAs($this->roster[$who])->delete(route('teams.destroy', $this->roster['team']))->assertStatus($status === 422 ? 302 : $status);

    expect($this->roster['team']->fresh())->not->toBeNull();
})->with([['viewer', 403], ['member', 403], ['admin', 403], ['owner', 422]]);

it('forbids a project delete before asking for the password', function (string $who, int $status) {
    // An archived project of a live team, which an admin may delete too.
    $this->roster['team']->forceFill(['archived_at' => null])->save();

    $this->actingAs($this->roster[$who])->deleteJson(route('projects.destroy', $this->project))->assertStatus($status);

    expect($this->project->fresh())->not->toBeNull();
})->with([['viewer', 403], ['member', 403], ['admin', 422], ['owner', 422]]);

it('forbids an ownership transfer before asking for the password', function (string $who, int $status) {
    $this->roster['team']->forceFill(['archived_at' => null])->save();

    $this->actingAs($this->roster[$who])->postJson(route('teams.transfer', $this->roster['team']))->assertStatus($status);
})->with([['viewer', 403], ['member', 403], ['admin', 403], ['owner', 422]]);

it('answers a removed user with 404', function (string $route) {
    $user = $this->roster['member'];
    $this->roster['team']->members()->detach($user);
    $parameter = $route === 'projects.destroy' ? $this->project : $this->roster['team'];
    $method = $route === 'teams.transfer' ? 'postJson' : 'deleteJson';

    $this->actingAs($user)->{$method}(route($route, $parameter))->assertNotFound();
})->with(['teams.destroy', 'projects.destroy', 'teams.transfer']);
