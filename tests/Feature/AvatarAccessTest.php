<?php

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * G38 and G39: avatar files are on the private disk and served only to their owner and to
 * people who share a team with the owner now.
 */
beforeEach(function () {
    Storage::fake('local');
    Storage::fake('public');
});

/**
 * A user with an uploaded avatar, signed out again.
 */
function userWithAvatar(): User
{
    $user = User::factory()->create(['name' => 'Mona Member']);
    test()->actingAs($user)->post(route('dashboard.avatar.store'), ['avatar' => UploadedFile::fake()->image('mona.png', 40, 40)])
        ->assertSessionHasNoErrors();
    auth()->logout();

    return $user->fresh();
}

it('stores the file off the public disk, at an address under the app\'s own route', function () {
    $user = userWithAvatar();

    Storage::disk('local')->assertExists($user->avatar_path);
    expect(Storage::disk('public')->allFiles())->toBe([])
        ->and($user->avatarUrl())->toBe(route('avatars.show', basename($user->avatar_path)))
        ->not->toContain('/storage/');
});

it('answers a guest with 404, not a redirect', function () {
    $user = userWithAvatar();

    $this->get($user->avatarUrl())->assertNotFound();
    $this->getJson($user->avatarUrl())->assertNotFound();
});

/**
 * A new team holding the avatar's owner and one other person.
 *
 * @return array{0: Team, 1: User}
 */
function teamSharedWith(User $owner, string $role = 'member'): array
{
    [$team] = teamWithMember('member', user: $owner);
    [, $other] = teamWithMember($role, $team);

    return [$team, $other];
}

function assertSeesAvatar(User $viewer, User $owner): void
{
    $response = test()->actingAs($viewer)->get($owner->avatarUrl())->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->headers->get('Cache-Control'))->toContain('private')->not->toContain('public')
        ->and($response->streamedContent())->toBe(Storage::disk('local')->get($owner->avatar_path));
}

it('gives the owner their own avatar, with or without a team', function () {
    $owner = userWithAvatar();

    assertSeesAvatar($owner, $owner);
});

it('gives a team mate the image, whatever their role, for private caches only', function (string $role) {
    $owner = userWithAvatar();
    [, $mate] = teamSharedWith($owner, $role);

    assertSeesAvatar($mate, $owner);
})->with(['owner', 'admin', 'member', 'viewer']);

it('still counts an archived shared team', function () {
    $owner = userWithAvatar();
    [$team, $mate] = teamSharedWith($owner);
    $team->forceFill(['archived_at' => now()])->save();

    assertSeesAvatar($mate, $owner);
});

it('lets the owner and a member who share only an archived team see each other (G40)', function () {
    $owner = userWithAvatar();
    $member = userWithAvatar();
    [$team] = teamWithMember('owner', user: $owner);
    teamWithMember('member', $team, $member);
    $team->forceFill(['archived_at' => now()])->save();

    assertSeesAvatar($member, $owner);
    assertSeesAvatar($owner, $member);
});

it('ends access at once for a member removed from an archived team (G40)', function () {
    $owner = userWithAvatar();
    [$team] = teamWithMember('owner', user: $owner);
    [, $member] = teamWithMember('member', $team);
    $team->forceFill(['archived_at' => now()])->save();
    $remove = fn () => $this->actingAs($owner)->delete(route('teams.members.destroy', [$team, $member->id]));

    // An archived team is read-only (Q27): the removal is refused and nothing changes.
    $remove();
    assertSeesAvatar($member, $owner);

    $this->actingAs($owner)->post(route('teams.restore', $team));
    $remove();
    $this->actingAs($owner)->post(route('teams.archive', $team));

    expect($team->fresh()->isArchived())->toBeTrue();
    $this->actingAs($member)->get($owner->avatarUrl())->assertNotFound();
});

it('answers a signed-in user who shares no team with 404', function () {
    $owner = userWithAvatar();
    teamSharedWith($owner);
    [, $stranger] = teamWithMember('owner');

    $this->actingAs($stranger)->get($owner->avatarUrl())->assertNotFound();
    $this->actingAs(User::factory()->create())->get($owner->avatarUrl())->assertNotFound();
});

it('takes access away at once, at the same address, when the membership ends', function (string $how) {
    $owner = userWithAvatar();
    [$team, $mate] = teamSharedWith($owner);
    [, $admin] = teamWithMember('owner', $team);
    $url = $owner->avatarUrl();
    assertSeesAvatar($mate, $owner);

    match ($how) {
        'the viewer leaves' => $this->actingAs($mate)->post(route('teams.leave', $team)),
        'the viewer is removed' => $this->actingAs($admin)->delete(route('teams.members.destroy', [$team, $mate->id])),
        default => $this->actingAs($admin)->delete(route('teams.members.destroy', [$team, $owner->id])),
    };

    expect($owner->fresh()->avatarUrl())->toBe($url);
    $this->actingAs($mate)->get($url)->assertNotFound();
})->with(['the viewer leaves', 'the viewer is removed', 'the owner of the avatar is removed']);

it('keeps access while another team is still shared', function () {
    $owner = userWithAvatar();
    [$first, $mate] = teamSharedWith($owner);
    [$second] = teamWithMember('member', user: $owner);
    teamWithMember('viewer', $second, $mate);

    $this->actingAs($mate)->post(route('teams.leave', $first));

    assertSeesAvatar($mate, $owner);
});

it('answers a guest, a stranger and a missing file alike', function () {
    $owner = userWithAvatar();
    $url = $owner->avatarUrl();
    $guest = $this->getJson($url)->assertNotFound()->json('message');
    $stranger = $this->actingAs(User::factory()->create())->getJson($url)->assertNotFound()->json('message');
    Storage::disk('local')->delete($owner->avatar_path);
    $missing = $this->actingAs($owner)->getJson($url)->assertNotFound()->json('message');

    expect([$stranger, $missing])->each->toBe($guest);
});

it('serves nothing under the old storage address', function () {
    $user = userWithAvatar();

    expect($this->get('/storage/'.$user->avatar_path)->status())->toBeIn([403, 404])
        ->and($this->actingAs($user)->get('/storage/'.$user->avatar_path)->status())->toBeIn([403, 404]);
});

it('answers 404 for a name no user has, a removed avatar or a missing file', function () {
    $user = userWithAvatar();
    $url = $user->avatarUrl();
    Storage::disk('local')->put('avatars/orphan.png', 'x');
    Storage::disk('local')->put('secret.txt', 'x');
    $this->actingAs($user);

    $this->get(route('avatars.show', 'orphan.png'))->assertNotFound();
    $this->get(route('avatars.show', 'nobody.png'))->assertNotFound();
    $this->get('/avatars/..%2Fsecret.txt')->assertNotFound();

    Storage::disk('local')->delete($user->avatar_path);
    $this->get($url)->assertNotFound();

    $this->delete(route('dashboard.avatar.destroy'));
    $this->get($url)->assertNotFound();
});

it('does not become the page that "back" returns to', function () {
    $user = userWithAvatar();
    $this->actingAs($user)->get(route('dashboard.settings'))->assertOk();

    $this->get($user->avatarUrl())->assertOk();

    expect(session()->previousUrl())->toBe(route('dashboard.settings'));
});

it('shows initials, with no image request, to and for a user without an avatar', function () {
    $user = User::factory()->create(['name' => 'Mona Member']);

    $this->actingAs($user)->get(route('dashboard.settings'))->assertOk()
        ->assertSee('data-initials="MM"', false)->assertDontSee('/avatars/', false);
});

it('moves files uploaded before G38 from the public disk, and back on rollback', function () {
    $user = User::factory()->create();
    $user->forceFill(['avatar_path' => 'avatars/old.png'])->save();
    Storage::disk('public')->put('avatars/old.png', 'image');
    User::factory()->create()->forceFill(['avatar_path' => 'avatars/gone.png'])->save();
    $file = collect(glob(database_path('migrations/*_move_avatars_to_the_private_disk.php')))->sole();
    $migration = require $file;

    $migration->up();
    $migration->up();

    expect(Storage::disk('local')->get('avatars/old.png'))->toBe('image')
        ->and(Storage::disk('public')->exists('avatars/old.png'))->toBeFalse();

    $migration->down();

    expect(Storage::disk('public')->get('avatars/old.png'))->toBe('image');
});
