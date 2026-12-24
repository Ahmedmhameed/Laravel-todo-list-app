<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

/**
 * Create a team and give an existing or new user the requested team role.
 *
 * @return array{0: Team, 1: User}
 */
function teamWithMember(string $role, ?Team $team = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $team ??= Team::factory()->create(['owner_id' => $role === 'owner' ? $user->id : User::factory()]);

    $team->members()->syncWithoutDetaching([$user->id => ['role' => $role, 'joined_at' => now()]]);

    return [$team, $user];
}

/**
 * Create a project inside a team and attach the user with an explicit project role, adding them
 * to the team as a viewer when they are not in it.
 */
function projectWithMember(string $role, ?Project $project = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $project ??= Project::factory()->create();

    // Only team members hold project roles (G12, G42). The viewer floor is the least a team gives.
    if ($project->team->owner_id !== $user->id) {
        $project->team->members()->syncWithoutDetaching(
            $project->team->members()->whereKey($user->id)->exists() ? [] : [$user->id => ['role' => 'viewer', 'joined_at' => now()]]
        );
    }

    $project->members()->syncWithoutDetaching([$user->id => ['role' => $role]]);
    $project->team->forgetRoleCache();
    $project->refresh();

    return [$project, $user];
}

/**
 * A project task created by another user, so ownership never leaks into role checks.
 */
function projectTask(Project $project, ?User $creator = null): Task
{
    return Task::factory()->create([
        'project_id' => $project->id,
        'user_id' => $creator->id ?? User::factory()->create()->id,
    ]);
}

/**
 * An XPath query whose matches are elements, as every query in these tests is.
 *
 * @return DOMNodeList<DOMElement>
 */
function elementsAt(DOMXPath $xpath, string $query, ?DOMNode $context = null): DOMNodeList
{
    /** @var DOMNodeList<DOMElement> */
    return $xpath->query($query, $context);
}

/**
 * Inspect the markup of a rendered page for x-ability-button controls (Q26).
 *
 * @return list<array{target: string|null, allowed: bool, disabled: bool, reason: string|null, described: bool}>
 */
function controlsIn(string $html, string $ability): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
    $xpath = new DOMXPath($dom);

    $controls = [];

    // The top bar repeats the create-task control on every page (walkthrough 7); the page's own controls are counted here.
    foreach (elementsAt($xpath, '//*[@data-ability="'.$ability.'"][not(ancestor::header)]') as $wrapper) {
        $control = elementsAt($xpath, './/*[@data-ability-control]', $wrapper)->item(0);
        $describedBy = $control?->getAttribute('aria-describedby');
        $reason = $describedBy ? elementsAt($xpath, './/*[@id="'.$describedBy.'"]', $wrapper)->item(0) : null;

        $controls[] = [
            'target' => $wrapper->getAttribute('data-target'),
            'allowed' => $wrapper->getAttribute('data-allowed') === 'true',
            'disabled' => $control !== null && ($control->hasAttribute('disabled') || $control->getAttribute('aria-disabled') === 'true'),
            'reason' => $reason !== null ? trim(preg_replace('/\s+/', ' ', $reason->textContent)) : null,
            'described' => $control !== null && $describedBy !== '' && $reason !== null,
        ];
    }

    return $controls;
}

/**
 * @return array{target: string|null, allowed: bool, disabled: bool, reason: string|null, described: bool}
 */
function controlFor(string $html, string $ability, string $target): array
{
    $matches = collect(controlsIn($html, $ability))->where('target', $target)->values();

    expect($matches)->toHaveCount(1, "expected exactly one {$ability} control for {$target}");

    return $matches->first();
}

function expectEnabled(array $control): void
{
    expect($control['allowed'])->toBeTrue()
        ->and($control['disabled'])->toBeFalse()
        ->and($control['reason'])->toBeNull();
}

function expectDisabledWith(array $control, DenialReason $reason): void
{
    expect($control['allowed'])->toBeFalse()
        ->and($control['disabled'])->toBeTrue()
        ->and($control['described'])->toBeTrue()
        ->and($control['reason'])->toBe($reason->message());
}

dataset('roles', ['owner', 'admin', 'member', 'viewer']);

/**
 * A team roster for the member management tests (P2-03): one user per role, plus a second admin and member.
 *
 * One user per role, plus a second admin and a second member, in one team.
 *
 * @return array{team: Team, owner: User, admin: User, admin2: User, member: User, member2: User, viewer: User}
 */
function roster(bool $archived = false): array
{
    $roster = ['team' => Team::factory()->create(['archived_at' => $archived ? now() : null])];
    $roster['owner'] = $roster['team']->owner;

    teamWithMember('owner', $roster['team'], $roster['owner']);

    foreach (['admin' => 'admin', 'admin2' => 'admin', 'member' => 'member', 'member2' => 'member', 'viewer' => 'viewer'] as $key => $role) {
        [, $roster[$key]] = teamWithMember($role, $roster['team']);
    }

    return $roster;
}

function roleOf(Team $team, User $user): ?string
{
    return DB::table('team_members')->where('team_id', $team->id)->where('user_id', $user->id)->value('role');
}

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
 * The key and credential id a passkey device would keep.
 *
 * @return array{key: OpenSSLAsymmetricKey, id: string}
 */
function softwareAuthenticator(): array
{
    return ['key' => openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]), 'id' => random_bytes(32)];
}

/**
 * The answer to a registration challenge.
 *
 * @param  array<string, mixed>  $options  as sent to the browser
 * @param  array{key: OpenSSLAsymmetricKey, id: string}|null  $authenticator
 * @return array<string, mixed>
 */
function softwareCredential(array $options, ?array $authenticator = null): array
{
    $authenticator ??= softwareAuthenticator();
    $key = openssl_pkey_get_details($authenticator['key']);
    $id = $authenticator['id'];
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
 *
 * @param  array{key: OpenSSLAsymmetricKey, id: string}|null  $authenticator
 */
function addPasskey(User $user, string $name, string $password = 'password', ?array $authenticator = null)
{
    test()->actingAs($user)->postJson('/user/confirm-password', ['password' => $password])->assertCreated();
    $options = test()->getJson(route('passkey.registration-options'))->assertOk()->json('options');

    return test()->postJson(route('passkey.store'), ['name' => $name, 'current_password' => $password, 'credential' => softwareCredential($options, $authenticator)]);
}

/**
 * The answer to a sign-in challenge, signed by the device's key.
 *
 * @param  array<string, mixed>  $options  as sent to the browser
 * @param  array{key: OpenSSLAsymmetricKey, id: string}  $authenticator
 * @return array<string, mixed>
 */
function softwareAssertion(array $options, array $authenticator, User $user): array
{
    // User present and verified. The signature counter must go up with every use.
    static $counter = 0;
    $authData = hash('sha256', $options['rpId'], true).chr(0x05).pack('N', ++$counter);
    $client = json_encode(['type' => 'webauthn.get', 'challenge' => $options['challenge'], 'origin' => config('passkeys.allowed_origins')[0], 'crossOrigin' => false]);
    openssl_sign($authData.hash('sha256', $client, true), $signature, $authenticator['key'], OPENSSL_ALGO_SHA256);

    return [
        'id' => b64url($authenticator['id']),
        'rawId' => b64url($authenticator['id']),
        'type' => 'public-key',
        'clientExtensionResults' => (object) [],
        'response' => [
            'authenticatorData' => b64url($authData),
            'clientDataJSON' => b64url($client),
            'signature' => b64url($signature),
            'userHandle' => $user->passkeys()->sole()->credential['userHandle'],
        ],
    ];
}

/**
 * Run the shared dialog script (resources/js/dialog.js, G55) in Node with stand-ins for the
 * elements, and return what `script` pushed to `out`.
 */
function runDialog(string $script): array
{
    $module = str_replace('export default', 'const modalDialog =', file_get_contents(resource_path('js/dialog.js')));
    $setup = <<<'JS'

        const document = { activeElement: null };
        const requestAnimationFrame = (run) => run();
        const element = (name, host = null) => ({
            name, isConnected: true, shown: true,
            getClientRects() { return this.shown ? [1] : []; },
            focus() { document.activeElement = this; },
            closest: (selector) => (selector === '[data-dialog]' ? host : null),
        });
        const dialog = (names) => {
            const panel = element('panel');
            const items = names.map((name) => element(name, panel));
            panel.querySelectorAll = () => items;
            panel.contains = (node) => node === panel || items.includes(node);
            const component = Object.assign(modalDialog(), { $root: panel });
            return { component, panel, items };
        };
        const tab = (component, shiftKey = false) => {
            let held = false;
            component.trapTab({ key: 'Tab', shiftKey, preventDefault: () => (held = true) });
            return held;
        };
        const at = () => document.activeElement?.name;
        const out = [];
        JS;

    $result = Process::input($module.$setup.$script.'; console.log(JSON.stringify(out));')->run(['node']);
    expect($result->errorOutput())->toBe('');

    return json_decode($result->output(), true);
}
