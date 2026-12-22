<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * G38: avatar files are on the private disk and served only to signed-in users.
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

it('gives any signed-in user the image, for private caches only', function () {
    $user = userWithAvatar();

    $response = $this->actingAs(User::factory()->create())->get($user->avatarUrl())->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->headers->get('Cache-Control'))->toContain('private')->not->toContain('public')
        ->and($response->streamedContent())->toBe(Storage::disk('local')->get($user->avatar_path));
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
