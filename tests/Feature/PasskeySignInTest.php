<?php

use App\Models\User;
use Illuminate\Support\Facades\Process;

/**
 * G34: sign in with a passkey, without a password and outside the wrong-password limit (G32).
 * The sign-in is driven with a software authenticator (tests/Pest.php).
 */

/**
 * A user who registered a passkey and then signed out.
 *
 * @return array{0: User, 1: array{key: OpenSSLAsymmetricKey, id: string}}
 */
function userWithDevice(): array
{
    $user = User::factory()->create();
    $device = softwareAuthenticator();

    addPasskey($user, 'Laptop', authenticator: $device)->assertSuccessful();
    test()->post(route('logout'));
    test()->assertGuest();

    return [$user, $device];
}

/**
 * The two requests the sign-in button makes.
 *
 * @param  array{key: OpenSSLAsymmetricKey, id: string}  $device
 */
function passkeySignInRequest(User $user, array $device, bool $remember = false)
{
    $options = test()->getJson(route('passkey.login-options'))->assertOk()->json('options');

    return test()->postJson(route('passkey.login'), ['credential' => softwareAssertion($options, $device, $user), 'remember' => $remember]);
}

it('shows the passkey button beside the password form', function () {
    $this->get(route('login'))->assertOk()
        ->assertSee('data-passkey-signin', false)
        ->assertSee('Sign in with a passkey')
        ->assertSee('name="password"', false)
        ->assertDontSee('No passkey for this account</p>', false);
});

it('signs in a user who has a passkey, without a password', function () {
    [$user, $device] = userWithDevice();

    passkeySignInRequest($user, $device)->assertOk()->assertJsonPath('redirect', url('/dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('returns to the page that was asked for', function () {
    [$user, $device] = userWithDevice();
    $this->get(route('tasks.index'))->assertRedirect(route('login'));

    passkeySignInRequest($user, $device)->assertJsonPath('redirect', route('tasks.index'));
});

it('remembers the user only when asked', function (bool $remember) {
    [$user, $device] = userWithDevice();

    $response = passkeySignInRequest($user, $device, $remember)->assertOk();
    $recaller = auth()->guard('web')->getRecallerName();

    $remember ? $response->assertCookie($recaller) : $response->assertCookieMissing($recaller);
})->with([true, false]);

it('refuses a passkey that no account has', function () {
    [$user, $device] = userWithDevice();
    $user->passkeys()->sole();
    $options = $this->getJson(route('passkey.login-options'))->json('options');
    $assertion = softwareAssertion($options, $device, $user);
    $user->passkeys()->delete();

    $this->postJson(route('passkey.login'), ['credential' => $assertion])->assertUnprocessable();

    $this->assertGuest();
});

it('keeps the password form working', function () {
    [$user] = userWithDevice();

    $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('does not count passkey attempts as wrong passwords', function () {
    [$user, $device] = userWithDevice();

    foreach (range(1, 6) as $ignored) {
        $options = $this->getJson(route('passkey.login-options'))->json('options');
        $assertion = softwareAssertion($options, ['key' => softwareAuthenticator()['key'], 'id' => $device['id']], $user);
        $this->postJson(route('passkey.login'), ['credential' => $assertion])->assertUnprocessable();
    }

    $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasNoErrors();
    $this->assertAuthenticatedAs($user);
});

it('signs in with a passkey while the password is locked', function () {
    [$user, $device] = userWithDevice();

    foreach (range(1, 6) as $ignored) {
        $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong']);
    }

    $this->post(route('login'), ['email' => $user->email, 'password' => 'password']);
    $this->assertGuest();

    passkeySignInRequest($user, $device)->assertOk();
    $this->assertAuthenticatedAs($user);
});

it('says "No passkey for this account" only after the prompt is cancelled or fails', function () {
    $html = $this->get(route('login'))->getContent();
    preg_match_all('/<script>(.*?)<\/script>/s', $html, $scripts);
    $script = collect($scripts[1])->first(fn (string $script): bool => str_contains($script, 'function passkeySignIn('), '');

    expect($script)->not->toBe('');

    // Run it in Node with a stand-in browser and take each way the prompt can end.
    $harness = <<<'JS'
        let prompt, answer;
        const calls = [];
        const PublicKeyCredential = { parseRequestOptionsFromJSON: (options) => options };
        globalThis.PublicKeyCredential = PublicKeyCredential;
        globalThis.window = { PublicKeyCredential, location: {} };
        globalThis.document = {
            querySelector: () => ({ content: 'token' }),
            getElementById: () => ({ checked: true, addEventListener() {} }),
            addEventListener() {},
        };
        Object.defineProperty(globalThis, 'navigator', { value: { credentials: { get: () => prompt() } } });
        globalThis.fetch = async (url, options = {}) => {
            calls.push({ url, ...options });
            return options.method === 'POST' ? answer : { ok: true, json: async () => ({ options: {} }) };
        };
        JS;
    $run = <<<'JS'

        (async () => {
            const state = passkeySignIn();
            const before = state.error;
            prompt = async () => { throw new Error('NotAllowedError'); };
            await state.start();
            const cancelled = state.error;
            prompt = async () => ({ toJSON: () => ({ id: 'x' }) });
            answer = { ok: false, json: async () => ({ message: 'Passkey not recognized.' }) };
            await state.start();
            const refused = state.error;
            answer = { ok: true, json: async () => ({ redirect: '/dashboard' }) };
            await state.start();
            console.log(JSON.stringify({ before, cancelled, refused, after: state.error, href: window.location.href, body: calls.at(-1).body }));
        })();
        JS;

    $result = Process::input($harness."\n".$script.$run)->run(['node']);

    expect($result->successful())->toBeTrue($result->errorOutput());
    $out = json_decode($result->output(), true);

    expect($out['before'])->toBe('')
        ->and($out['cancelled'])->toBe('No passkey for this account')
        ->and($out['refused'])->toBe('No passkey for this account')
        ->and($out['after'])->toBe('')
        ->and($out['href'])->toBe('/dashboard')
        ->and(json_decode($out['body'], true))->toBe(['credential' => ['id' => 'x'], 'remember' => true]);
})->skip(fn (): bool => ! Process::run(['node', '--version'])->successful(), 'Node is not installed');
