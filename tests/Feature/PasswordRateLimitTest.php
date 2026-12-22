<?php

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Testing\TestResponse;

/**
 * G32: 5 wrong passwords in a minute from one user and IP, then a 60-second wait.
 */
dataset('password forms', ['sign-in', 'change password', 'enable 2FA', 'remove passkey', 'delete account', 'confirm password']);

/**
 * Submit one of the forms with a password, as a browser would.
 */
function tryPassword(string $form, User $user, string $password): TestResponse
{
    $from = fn () => test()->actingAs($user->fresh())->from(route('dashboard.settings'));

    if ($form === 'sign-in') {
        auth()->logout();

        return test()->from('/login')->post('/login', ['email' => $user->email, 'password' => $password]);
    }

    return match ($form) {
        'change password' => $from()->put(route('user-password.update'), ['current_password' => $password, 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1']),
        'enable 2FA' => $from()->post(route('two-factor.enable'), ['current_password' => $password]),
        'remove passkey' => $from()->delete(route('passkey.destroy', $user->passkeys()->firstOrCreate(['credential_id' => 'c'.$user->id], ['name' => 'Key', 'credential' => []])), ['current_password' => $password]),
        'delete account' => $from()->delete(route('dashboard.account.destroy'), ['current_password' => $password, 'independent' => ['tasks' => 0, 'subtasks' => 0]]),
        'confirm password' => $from()->post('/user/confirm-password', ['password' => $password]),
        default => throw new InvalidArgumentException($form),
    };
}

/**
 * Whatever the form put in its error bags.
 */
function passwordMessage(): string
{
    $errors = session('errors');

    // With JSON session serialisation the bags are plain arrays once the request has ended.
    $bags = $errors instanceof ViewErrorBag
        ? collect($errors->getBags())->map(fn ($bag) => $bag->getMessages())->all()
        : collect($errors)->map(fn (array $bag) => $bag['messages'] ?? [])->all();

    return implode(' ', Arr::flatten($bags));
}

/**
 * Did the right password do what the form is for?
 */
function formWorked(string $form, User $user): bool
{
    return match ($form) {
        'sign-in' => auth()->id() === $user->id,
        'change password' => Hash::check('new-password-1', $user->fresh()->password),
        'enable 2FA' => $user->fresh()->two_factor_secret !== null,
        'remove passkey' => $user->passkeys()->count() === 0,
        'delete account' => User::find($user->id) === null,
        'confirm password' => session()->has('auth.password_confirmed_at') && passwordMessage() === '',
        default => throw new InvalidArgumentException($form),
    };
}

it('refuses the sixth try for 60 seconds, then accepts the right password', function (string $form) {
    $this->freezeTime();
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        tryPassword($form, $user, 'wrong-'.$attempt);
        expect(passwordMessage())->not->toBe('')->not->toContain('Too many');
        session()->forget('errors');
    }

    // Even the right password is refused during the wait.
    tryPassword($form, $user, 'password');
    expect(passwordMessage())->toContain('Too many wrong passwords. Try again in 60 seconds.')
        ->and(formWorked($form, $user))->toBeFalse();
    session()->forget('errors');

    $this->travel(30)->seconds();
    tryPassword($form, $user, 'password');
    expect(passwordMessage())->toContain('Try again in 30 seconds.');
    session()->forget('errors');

    $this->travel(31)->seconds();
    tryPassword($form, $user, 'password');
    expect(formWorked($form, $user))->toBeTrue();
})->with('password forms');

it('leaves a different user alone', function (string $form) {
    $blocked = User::factory()->create();
    $other = User::factory()->create();

    foreach (range(1, 6) as $attempt) {
        tryPassword($form, $blocked, 'wrong');
        session()->forget('errors');
    }

    tryPassword($form, $other, 'password');

    expect(formWorked($form, $other))->toBeTrue();
})->with('password forms');

it('counts one user and IP across the forms, and not another IP', function () {
    $user = User::factory()->create();

    foreach (['sign-in', 'sign-in', 'change password', 'enable 2FA', 'delete account'] as $form) {
        tryPassword($form, $user, 'wrong');
        session()->forget('errors');
    }

    tryPassword('change password', $user, 'password');
    expect(passwordMessage())->toContain('Too many');
    session()->forget('errors');

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.9']);
    tryPassword('change password', $user, 'password');
    expect(formWorked('change password', $user))->toBeTrue();
});

it('counts only wrong passwords, and only those within a minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 4) as $attempt) {
        tryPassword('confirm password', $user, 'wrong');
        session()->forget('errors');
    }

    foreach (range(1, 6) as $attempt) {
        tryPassword('confirm password', $user, 'password');
        expect(passwordMessage())->toBe('');
    }

    $this->travel(61)->seconds();
    tryPassword('confirm password', $user, 'wrong');
    session()->forget('errors');
    tryPassword('confirm password', $user, 'password');
    expect(passwordMessage())->toBe('');
});

it('limits an email with no account the same way, and shows the message on the page', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong']);
    }

    $this->from('/login')->followingRedirects()->post('/login', ['email' => 'NOBODY@example.com', 'password' => 'wrong'])
        ->assertSee('Too many wrong passwords.');
});
