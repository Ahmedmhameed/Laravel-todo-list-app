<?php

use App\Models\User;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use PragmaRX\Google2FA\Google2FA;

/**
 * G37: with two-factor on, a passkey sign-in leads to the same challenge as a password sign-in.
 * The passkey is never counted as the second factor.
 */

/**
 * A signed-out user with a registered passkey, with or without confirmed two-factor.
 *
 * @return array{0: User, 1: array{key: OpenSSLAsymmetricKey, id: string}}
 */
function passkeyOwner(bool $twoFactor = true, bool $confirmed = true): array
{
    $user = User::factory()->create();
    $device = softwareAuthenticator();
    addPasskey($user, 'Laptop', authenticator: $device)->assertSuccessful();
    test()->post(route('logout'));

    if ($twoFactor) {
        app(EnableTwoFactorAuthentication::class)($user);
        $user->forceFill(['two_factor_confirmed_at' => $confirmed ? now() : null])->save();
    }

    test()->assertGuest();

    return [$user->fresh(), $device];
}

/**
 * @param  array{key: OpenSSLAsymmetricKey, id: string}  $device
 */
function signInWithDevice(User $user, array $device, bool $remember = false)
{
    $options = test()->getJson(route('passkey.login-options'))->assertOk()->json('options');

    return test()->postJson(route('passkey.login'), ['credential' => softwareAssertion($options, $device, $user), 'remember' => $remember]);
}

function currentCode(User $user): string
{
    return (new Google2FA)->getCurrentOtp(decrypt($user->two_factor_secret));
}

it('asks a user with two-factor for a code and does not sign in yet', function () {
    [$user, $device] = passkeyOwner();

    signInWithDevice($user, $device)->assertOk()->assertExactJson(['redirect' => route('two-factor.login')]);

    $this->assertGuest();
    $this->get(route('two-factor.login'))->assertOk()->assertSee('name="code"', false)->assertSee('name="recovery_code"', false);
    $this->get(route('dashboard.index'))->assertRedirect(route('login'));
});

it('does not ask a user without two-factor, or with it unconfirmed', function (bool $twoFactor) {
    [$user, $device] = passkeyOwner(twoFactor: $twoFactor, confirmed: false);

    signInWithDevice($user, $device)->assertOk()->assertJsonPath('redirect', url('/dashboard'));

    $this->assertAuthenticatedAs($user);
})->with(['off' => false, 'pending' => true]);

it('signs in after the right code', function () {
    [$user, $device] = passkeyOwner();
    signInWithDevice($user, $device);

    $this->post(route('two-factor.login'), ['code' => currentCode($user)])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('refuses a wrong code or recovery code and stays signed out', function (string $field) {
    [$user, $device] = passkeyOwner();
    signInWithDevice($user, $device);
    $wrong = $field === 'code' ? sprintf('%06d', ((int) currentCode($user) + 500000) % 1000000) : 'not-a-code';

    $this->post(route('two-factor.login'), [$field => $wrong])->assertRedirect(route('two-factor.login'))->assertSessionHasErrors($field);

    $this->assertGuest();
})->with(['code', 'recovery_code']);

it('accepts a recovery code once', function () {
    [$user, $device] = passkeyOwner();
    $code = $user->recoveryCodes()[0];
    signInWithDevice($user, $device);

    $this->post(route('two-factor.login'), ['recovery_code' => $code])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->recoveryCodes())->not->toContain($code);
});

it('asks every time', function () {
    [$user, $device] = passkeyOwner();
    signInWithDevice($user, $device);
    $this->post(route('two-factor.login'), ['recovery_code' => $user->recoveryCodes()[0]]);
    $this->post(route('logout'));

    signInWithDevice($user, $device)->assertJsonPath('redirect', route('two-factor.login'));

    $this->assertGuest();
});

it('keeps the remember choice and the page asked for through the challenge', function (bool $remember) {
    [$user, $device] = passkeyOwner();
    $this->get(route('tasks.index'))->assertRedirect(route('login'));
    signInWithDevice($user, $device, $remember);

    $response = $this->post(route('two-factor.login'), ['code' => currentCode($user)])->assertRedirect(route('tasks.index'));
    $recaller = auth()->guard('web')->getRecallerName();

    $remember ? $response->assertCookie($recaller) : $response->assertCookieMissing($recaller);
})->with([true, false]);

it('redirects a plain form post to the challenge too', function () {
    [$user, $device] = passkeyOwner();
    $options = $this->getJson(route('passkey.login-options'))->json('options');

    $this->post(route('passkey.login'), ['credential' => softwareAssertion($options, $device, $user)])
        ->assertRedirect(route('two-factor.login'));

    $this->assertGuest();
});
