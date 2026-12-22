<?php

use App\Models\User;
use Laravel\Passkeys\Passkey;

/**
 * P3-01, G31: add, list and remove passkeys. The registration is driven with a software
 * authenticator: an ES256 key and a "none" attestation, as a browser would send it.
 */
function b64url(string $bytes): string
{
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

/**
 * The few CBOR types an attestation needs.
 */
function cbor(int|string|array $value, bool $bytes = false): string
{
    $head = fn (int $major, int $n): string => match (true) {
        $n < 24 => chr($major << 5 | $n),
        $n < 256 => chr($major << 5 | 24).chr($n),
        default => chr($major << 5 | 25).pack('n', $n),
    };

    if (is_int($value)) {
        return $value >= 0 ? $head(0, $value) : $head(1, -1 - $value);
    }

    if (is_string($value)) {
        return $head($bytes ? 2 : 3, strlen($value)).$value;
    }

    $map = $head(5, count($value));

    foreach ($value as $key => $item) {
        $map .= cbor($key).(is_array($item) && array_key_exists('bytes', $item) ? cbor($item['bytes'], true) : cbor($item));
    }

    return $map;
}

/**
 * @param  array<string, mixed>  $options  as sent to the browser
 * @return array<string, mixed>
 */
function softwareCredential(array $options): array
{
    $key = openssl_pkey_get_details(openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]));
    $id = random_bytes(32);
    $pad = fn (string $coordinate): array => ['bytes' => str_pad($coordinate, 32, "\0", STR_PAD_LEFT)];
    $publicKey = cbor([1 => 2, 3 => -7, -1 => 1, -2 => $pad($key['ec']['x']), -3 => $pad($key['ec']['y'])]);
    $authData = hash('sha256', $options['rp']['id'], true).chr(0x45).pack('N', 0).str_repeat("\0", 16).pack('n', strlen($id)).$id.$publicKey;

    return [
        'id' => b64url($id),
        'rawId' => b64url($id),
        'type' => 'public-key',
        // The extra fields are what a browser's credential.toJSON() also sends.
        'authenticatorAttachment' => 'platform',
        'clientExtensionResults' => (object) [],
        'response' => [
            'transports' => ['internal'],
            'publicKeyAlgorithm' => -7,
            'authenticatorData' => b64url($authData),
            'clientDataJSON' => b64url(json_encode(['type' => 'webauthn.create', 'challenge' => $options['challenge'], 'origin' => config('passkeys.allowed_origins')[0], 'crossOrigin' => false])),
            'attestationObject' => b64url(cbor(['fmt' => 'none', 'attStmt' => [], 'authData' => ['bytes' => $authData]])),
        ],
    ];
}

/**
 * The three requests the settings page makes.
 */
function addPasskey(User $user, string $name, string $password = 'password')
{
    test()->actingAs($user)->postJson('/user/confirm-password', ['password' => $password])->assertCreated();
    $options = test()->getJson(route('passkey.registration-options'))->assertOk()->json('options');

    return test()->postJson(route('passkey.store'), ['name' => $name, 'current_password' => $password, 'credential' => softwareCredential($options)]);
}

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
