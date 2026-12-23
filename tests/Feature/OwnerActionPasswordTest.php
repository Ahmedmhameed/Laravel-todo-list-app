<?php

use App\Models\Project;
use App\Models\Team;
use App\Models\User;

/**
 * G33, P3-06: transfer, team delete, project delete and email change need the current password,
 * on top of who may do them.
 */

/**
 * One owner action, ready to run: who it is allowed to, how to run it and whether it happened.
 *
 * @return array{actor: User, run: Closure, done: Closure, allowed: bool}
 */
function ownerAction(string $action, string $role): array
{
    $team = Team::factory()->create();
    $team->members()->attach($team->owner_id, ['role' => 'owner', 'joined_at' => now()]);
    $actor = $role === 'owner' ? $team->owner : User::factory()->create();
    $heir = User::factory()->create();
    $team->members()->attach($heir, ['role' => 'member', 'joined_at' => now()]);

    if ($role !== 'owner') {
        $team->members()->attach($actor, ['role' => $role, 'joined_at' => now()]);
    }
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id]);
    $counts = ['confirm_tasks' => 0, 'confirm_subtasks' => 0];
    $send = fn (string $method, string $url, array $data) => fn (?string $password) => test()->actingAs($actor->fresh())
        ->from(route('dashboard.index'))->{$method}($url, [...$data, 'current_password' => $password]);

    if ($action === 'delete team') {
        $team->forceFill(['archived_at' => now()])->save();
    }

    if ($action === 'delete project') {
        $project->forceFill(['archived_at' => now()])->save();
    }

    [$run, $done, $allowed] = match ($action) {
        'transfer' => [$send('post', route('teams.transfer', $team), ['user_id' => $heir->id]), fn () => $team->fresh()->owner_id === $heir->id, $role === 'owner'],
        'delete team' => [$send('delete', route('teams.destroy', $team), $counts), fn () => Team::find($team->id) === null, $role === 'owner'],
        'delete project' => [$send('delete', route('projects.destroy', $project), $counts), fn () => Project::find($project->id) === null, in_array($role, ['owner', 'admin'], true)],
        'change email' => [$send('post', route('dashboard.settings.update'), ['first_name' => 'A', 'email' => 'new@example.com']), fn () => $actor->fresh()->email === 'new@example.com', true],
        'change email (Fortify)' => [$send('put', route('user-profile-information.update'), ['name' => 'A', 'email' => 'new@example.com']), fn () => $actor->fresh()->email === 'new@example.com', true],
        default => throw new InvalidArgumentException($action),
    };

    return ['actor' => $actor, 'run' => $run, 'done' => $done, 'allowed' => $allowed];
}

dataset('owner actions', ['transfer', 'delete team', 'delete project', 'change email', 'change email (Fortify)']);
dataset('roles', ['owner', 'admin', 'member', 'viewer']);

function ownerActionBag(string $action): string
{
    return $action === 'change email (Fortify)' ? 'updateProfileInformation' : 'default';
}

it('runs with the right password for the roles allowed to, and is forbidden for the others', function (string $action, string $role) {
    ['run' => $run, 'done' => $done, 'allowed' => $allowed] = ownerAction($action, $role);

    $response = $run('password');

    $allowed ? $response->assertSessionHasNoErrors() : $response->assertForbidden();
    expect($done())->toBe($allowed);
})->with('owner actions')->with('roles');

it('is refused without the password or with a wrong one, with a message, or forbidden first (G47)', function (string $action, string $role, ?string $password) {
    ['run' => $run, 'done' => $done, 'allowed' => $allowed] = ownerAction($action, $role);

    $allowed
        ? $run($password)->assertRedirect(route('dashboard.index'))->assertSessionHasErrorsIn(ownerActionBag($action), 'current_password')
        : $run($password)->assertForbidden();

    expect($done())->toBeFalse();
})->with('owner actions')->with('roles')->with(['missing' => null, 'wrong' => 'nope']);

it('answers the delete dialog with the message', function () {
    ['run' => $run, 'actor' => $actor] = ownerAction('delete team', 'owner');

    $team = Team::query()->where('owner_id', $actor->id)->firstOrFail();

    $this->actingAs($actor)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'nope'])
        ->assertUnprocessable()->assertJsonValidationErrors('current_password');
});

it('asks for no password while the email stays the same', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.settings.update'), ['first_name' => 'New', 'last_name' => 'Name', 'email' => $user->email])
        ->assertSessionHasNoErrors();
    $this->put(route('user-profile-information.update'), ['name' => 'Newer', 'email' => $user->email])->assertSessionHasNoErrors();

    expect($user->fresh()->name)->toBe('Newer');
});

it('limits wrong passwords here too (G32)', function () {
    ['run' => $run, 'done' => $done] = ownerAction('transfer', 'owner');

    foreach (range(1, 5) as $attempt) {
        $run('nope');
    }

    $this->from(route('dashboard.index'));
    $run('password');

    expect($done())->toBeFalse();
});

it('has a password field wherever these actions start', function () {
    $roster = roster();

    $this->actingAs($roster['owner'])->get(route('teams.show', $roster['team']))->assertSee('data-transfer-password', false);
    $this->actingAs($roster['member'])->get(route('teams.show', $roster['team']))->assertDontSee('data-transfer-password', false);
    $this->get(route('dashboard.settings'))->assertSee('data-email-password', false);

    $roster['team']->forceFill(['archived_at' => now()])->save();
    $this->actingAs($roster['owner'])->get(route('teams.show', $roster['team']))->assertSee('data-delete-password', false);
});
