<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\UserService;

/**
 * P3-01, G31: delete the account from the settings page, with the password and the counted
 * confirmation, under the account deletion rules (Q23, G24).
 */
function deletionForm(User $user, array $overrides = []): array
{
    return [...app(UserService::class)->deletionImpact($user)->asConfirmation(), 'current_password' => 'password', ...$overrides];
}

it('offers the button with the counts and a password field', function () {
    $user = User::factory()->create();
    Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'My own thing']);

    $this->actingAs($user)->get(route('dashboard.settings'))->assertOk()
        ->assertSee('data-delete-account', false)->assertSee('My own thing')->assertSee('name="independent[tasks]" value="1"', false);
});

it('needs the current password', function (?string $password) {
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('dashboard.settings'))->delete(route('dashboard.account.destroy'), deletionForm($user, ['current_password' => $password]))
        ->assertRedirect(route('dashboard.settings'))->assertSessionHasErrorsIn('deleteAccount', 'current_password');

    expect($user->fresh())->not->toBeNull();
    $this->assertAuthenticatedAs($user);
})->with(['wrong' => 'nope', 'missing' => null]);

it('deletes the account, signs out and hands the tasks to the team owner', function (string $role) {
    $team = Team::factory()->create();
    $user = User::factory()->create();
    $bystander = User::factory()->create();
    $team->members()->attach($user, ['role' => $role, 'joined_at' => now()]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id]);
    $handed = Task::factory()->create(['project_id' => $project->id, 'user_id' => $user->id]);
    $own = Task::factory()->personal()->create(['user_id' => $user->id]);

    $this->actingAs($user)->delete(route('dashboard.account.destroy'), deletionForm($user, ['user_id' => $bystander->id]))
        ->assertRedirect(route('login'));

    $this->assertGuest();
    expect(User::find($user->id))->toBeNull()
        ->and($bystander->fresh())->not->toBeNull()
        ->and($handed->fresh()->user_id)->toBe($team->owner_id)
        ->and($handed->watchers()->pluck('users.id')->all())->toContain($team->owner_id)
        ->and(Task::withTrashed()->find($own->id))->toBeNull();
    $this->get(route('login'))->assertSee('Your account has been deleted.');
})->with(['admin', 'member', 'viewer']);

it('refuses the only owner of a team with members and says what to do next', function () {
    $team = Team::factory()->create(['name' => 'Rocket crew']);
    $team->members()->attach($team->owner_id, ['role' => 'owner', 'joined_at' => now()]);
    $team->members()->attach(User::factory()->create(), ['role' => 'member', 'joined_at' => now()]);
    $owner = $team->owner;

    $this->actingAs($owner)->from(route('dashboard.settings'))->followingRedirects()
        ->delete(route('dashboard.account.destroy'), deletionForm($owner))
        ->assertSee('Rocket crew')->assertSee('Transfer ownership first');

    expect($owner->fresh())->not->toBeNull();
    $this->assertAuthenticatedAs($owner);
});

it('refuses counts that are out of date and shows the new ones', function () {
    $user = User::factory()->create();
    $form = deletionForm($user);
    Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Added meanwhile']);

    $this->actingAs($user)->from(route('dashboard.settings'))->followingRedirects()->delete(route('dashboard.account.destroy'), $form)
        ->assertSee('Added meanwhile');

    expect($user->fresh())->not->toBeNull();
});

it('says on the legal pages that the account can be deleted', function () {
    $this->get('/terms')->assertSee('Settings')->assertSee('handed to the team')->assertDontSee('no button');
    $this->get('/privacy')->assertDontSee('no button');
});
