<?php

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use PragmaRX\Google2FA\Google2FA;

/**
 * P3-01, G31: password and 2FA from the settings page, each change with the current password.
 */
function securityUser(string $role = 'member'): User
{
    $user = User::factory()->create();
    Team::factory()->create()->members()->attach($user, ['role' => $role, 'joined_at' => now()]);

    return $user;
}

/**
 * A user whose 2FA is on and confirmed.
 */
function twoFactorUser(): User
{
    $user = securityUser();
    app(EnableTwoFactorAuthentication::class)($user);
    $user->forceFill(['two_factor_confirmed_at' => now()])->save();

    return $user->fresh();
}

/**
 * Turns 2FA on and confirms it over HTTP, then returns the settings page that follows.
 */
function confirmTwoFactor(User $user): string
{
    test()->actingAs($user)->post(route('two-factor.enable'), ['current_password' => 'password']);
    $code = (new Google2FA)->getCurrentOtp(decrypt($user->fresh()->two_factor_secret));
    test()->from(route('dashboard.settings'))->post(route('two-factor.confirm'), ['code' => $code]);

    return test()->actingAs($user->fresh())->get(route('dashboard.settings'))->getContent();
}

dataset('team roles', ['owner', 'admin', 'member', 'viewer']);

describe('password', function () {
    it('changes with the current password, for every role', function (string $role) {
        $user = securityUser($role);
        $other = securityUser($role);

        $this->actingAs($user)->from(route('dashboard.settings'))->put(route('user-password.update'), [
            'current_password' => 'password', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1', 'user_id' => $other->id,
        ])->assertRedirect(route('dashboard.settings'))->assertSessionHasNoErrors();

        expect(Hash::check('new-password-1', $user->fresh()->password))->toBeTrue()
            ->and(Hash::check('password', $other->fresh()->password))->toBeTrue();
    })->with('team roles');

    it('refuses a wrong or missing current password with a message', function (array $input, string $field) {
        $user = securityUser();

        $this->actingAs($user)->from(route('dashboard.settings'))->put(route('user-password.update'), [
            'current_password' => 'password', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1', ...$input,
        ])->assertSessionHasErrorsIn('updatePassword', $field);

        expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
    })->with([
        'wrong' => [['current_password' => 'nope'], 'current_password'],
        'missing' => [['current_password' => ''], 'current_password'],
        'too short' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
        'not confirmed' => [['password_confirmation' => 'different-1'], 'password'],
    ]);

    it('shows the message on the security tab', function () {
        $user = securityUser();

        $this->actingAs($user)->from(route('dashboard.settings'))->followingRedirects()->put(route('user-password.update'), [
            'current_password' => 'nope', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1',
        ])->assertSee('does not match your current password')->assertSee("settingsPage('security')", false);
    });
});

describe('the current password for 2FA', function () {
    dataset('two factor writes', [
        'enable' => ['post', 'two-factor.enable'],
        'disable' => ['delete', 'two-factor.disable'],
        'new codes' => ['post', 'two-factor.regenerate-recovery-codes'],
    ]);

    it('is needed for every change, even right after it was confirmed', function (string $method, string $route, ?string $password) {
        $user = twoFactorUser();
        $before = $user->only('two_factor_secret', 'two_factor_recovery_codes');

        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()])
            ->from(route('dashboard.settings'))->{$method}(route($route), ['current_password' => $password])
            ->assertRedirect(route('dashboard.settings'))->assertSessionHasErrorsIn('security', 'current_password');

        expect($user->fresh()->only('two_factor_secret', 'two_factor_recovery_codes'))->toBe($before);
    })->with('two factor writes')->with(['wrong' => 'nope', 'missing' => null]);

    it('turns 2FA on, asks for a code, shows the recovery codes once and turns it off', function (string $role) {
        $user = securityUser($role);
        $other = twoFactorUser();
        $settings = fn () => $this->actingAs($user->fresh())->get(route('dashboard.settings'));

        $this->actingAs($user)->from(route('dashboard.settings'))->post(route('two-factor.enable'), ['current_password' => 'password'])
            ->assertSessionHasNoErrors();
        $settings()->assertSee('<svg', false)->assertSee('data-two-factor="pending"', false)->assertDontSee('data-recovery-codes', false);

        $code = (new Google2FA)->getCurrentOtp(decrypt($user->fresh()->two_factor_secret));
        $this->from(route('dashboard.settings'))->post(route('two-factor.confirm'), ['code' => $code])->assertSessionHasNoErrors();

        $first = $user->fresh()->recoveryCodes()[0];
        $settings()->assertSee('data-recovery-codes', false)->assertSee($first)->assertSee('data-two-factor="on"', false);
        $settings()->assertDontSee($first)->assertDontSee('data-recovery-codes', false);
        $this->get('/user/two-factor-recovery-codes')->assertNotFound();

        $this->delete(route('two-factor.disable'), ['current_password' => 'password'])->assertSessionHasNoErrors();

        expect($user->fresh()->two_factor_secret)->toBeNull()
            ->and($other->fresh()->two_factor_secret)->not->toBeNull();
    })->with('team roles');

    it('asks for the code at sign-in once 2FA is on', function () {
        $user = twoFactorUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('two-factor.login'));
        $this->assertGuest();

        $this->post(route('two-factor.login'), ['recovery_code' => $user->recoveryCodes()[0]])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    });
});

it('never prints a status code as the flash message', function (string $status) {
    $this->actingAs(securityUser())->withSession(['status' => $status])->get(route('dashboard.settings'))
        ->assertDontSee('data-flash', false);
})->with([
    'password-updated', 'two-factor-authentication-enabled', 'two-factor-authentication-confirmed',
    'two-factor-authentication-disabled', 'passkey-deleted', 'passkey-registered',
]);

describe('recovery codes after confirming (G44)', function () {
    it('puts them in a panel at the top of the Security page', function (string $role) {
        $user = securityUser($role);

        $page = confirmTwoFactor($user);

        $panel = strpos($page, 'data-recovery-codes');

        expect($panel)->not->toBeFalse()
            ->and($page)->toContain("settingsPage('security')")
            ->and($panel)->toBeLessThan(strpos($page, 'Change password'))
            ->and($panel)->toBeLessThan(strpos($page, 'data-two-factor='))
            ->and(substr_count($page, 'data-recovery-codes'))->toBe(1);

        foreach ($user->fresh()->recoveryCodes() as $code) {
            expect($page)->toContain($code);
        }
    })->with('team roles');

    it('copies and downloads the existing codes, one per line, without making new ones', function () {
        $user = securityUser();

        $page = confirmTwoFactor($user);
        $codes = $user->fresh()->recoveryCodes();
        $stored = $user->fresh()->two_factor_recovery_codes;
        $lines = implode("\n", $codes);

        expect(preg_match('/data-recovery-text="([^"]*)"/', $page, $copy))->toBe(1)
            ->and(html_entity_decode($copy[1]))->toBe($lines)
            ->and($page)->toContain('navigator.clipboard')
            ->and(preg_match('/<a[^>]*download="recovery-codes\.txt"[^>]*href="data:text\/plain;charset=utf-8,([^"]*)"/s', $page, $file))->toBe(1)
            ->and(rawurldecode($file[1]))->toBe($lines."\n")
            ->and($user->fresh()->two_factor_recovery_codes)->toBe($stored);
    });

    it('shows the panel, Copy and Download only once', function () {
        $user = securityUser();
        confirmTwoFactor($user);

        $this->actingAs($user->fresh())->get(route('dashboard.settings'))
            ->assertDontSee('data-recovery-codes', false)
            ->assertDontSee('data-recovery-text', false)
            ->assertDontSee('recovery-codes.txt', false)
            ->assertDontSee('Show recovery codes');
    });
});
