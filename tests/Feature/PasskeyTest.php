<?php

use App\Models\User;
use Laravel\Passkeys\Passkey;

/**
 * P3-01, G31: add, list and remove passkeys. The registration is driven with a software
 * authenticator: an ES256 key and a "none" attestation, as a browser would send it.
 */
function storedPasskey(User $user, string $name): Passkey
{
    return $user->passkeys()->create(['name' => $name, 'credential_id' => b64url(random_bytes(16)), 'credential' => []]);
}

it('adds a passkey and lists it', function () {
    $user = User::factory()->create();

    addPasskey($user, 'Work laptop')->assertSuccessful();

    expect($user->passkeys()->pluck('name')->all())->toBe(['Work laptop']);
    $this->get(route('dashboard.settings'))->assertSee('Work laptop')->assertSee('data-passkey', false);
});

it('needs the password before and while adding', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson(route('passkey.registration-options'))->assertStatus(423);
    $this->postJson('/user/confirm-password', ['password' => 'nope'])->assertUnprocessable();
    $this->getJson(route('passkey.registration-options'))->assertStatus(423);

    $this->postJson('/user/confirm-password', ['password' => 'password']);
    $options = $this->getJson(route('passkey.registration-options'))->json('options');
    $this->postJson(route('passkey.store'), ['name' => 'X', 'current_password' => 'nope', 'credential' => softwareCredential($options)])
        ->assertUnprocessable()->assertJsonValidationErrors('current_password');

    expect(Passkey::count())->toBe(0);
});

it('removes a passkey only with the current password', function (?string $password, bool $removed) {
    $user = User::factory()->create();
    $passkey = storedPasskey($user, 'Phone');

    $response = $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()])->from(route('dashboard.settings'))
        ->delete(route('passkey.destroy', $passkey), ['current_password' => $password]);

    $removed ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrorsIn('security', 'current_password');
    expect(Passkey::count())->toBe($removed ? 0 : 1);
})->with([
    'right' => ['password', true],
    'wrong' => ['nope', false],
    'missing' => [null, false],
]);

it('never touches or lists another user\'s passkey', function () {
    $user = User::factory()->create();
    $theirs = storedPasskey(User::factory()->create(), 'Not yours');

    $this->actingAs($user)->delete(route('passkey.destroy', $theirs), ['current_password' => 'password'])->assertForbidden();
    $this->get(route('dashboard.settings'))->assertDontSee('Not yours');

    expect(Passkey::count())->toBe(1);
});
