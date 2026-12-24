<?php

use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use App\Notifications\QueuedVerifyEmail;
use Illuminate\Support\Facades\Notification;

/**
 * Q25: the two places that change a profile share one rule. A new address is unverified
 * until it is confirmed, exactly one verification mail goes out, and the verified
 * middleware keeps the user out until then. An unchanged address keeps the verification.
 */
function settingsPayload(User $user, string $email): array
{
    return ['first_name' => 'Sam', 'last_name' => 'Lee', 'email' => $email, 'current_password' => 'password'];
}

describe('settings form', function () {
    beforeEach(fn () => Notification::fake());

    it('unverifies the user and sends one verification notification when the email changes', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPayload($user, 'new@example.com'))->assertSessionHasNoErrors();

        expect($user->fresh()->email)->toBe('new@example.com')
            ->and($user->fresh()->email_verified_at)->toBeNull()
            ->and($user->fresh()->name)->toBe('Sam Lee');
        Notification::assertSentToTimes($user->fresh(), QueuedVerifyEmail::class, 1);
        Notification::assertCount(1);
    });

    it('redirects the user to the verification notice until they verify', function () {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPayload($user, 'new@example.com'));

        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertRedirect(route('verification.notice'));
        $this->actingAs($user->fresh())->get(route('tasks.index'))->assertRedirect(route('verification.notice'));

        $user->fresh()->markEmailAsVerified();

        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertOk();
    });

    it('keeps the verification and sends nothing when the email is unchanged', function () {
        $user = User::factory()->create();
        $verifiedAt = $user->email_verified_at;

        $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPayload($user, $user->email))->assertSessionHasNoErrors();

        expect($user->fresh()->email_verified_at?->timestamp)->toBe($verifiedAt->timestamp)
            ->and($user->fresh()->name)->toBe('Sam Lee');
        Notification::assertNothingSent();
    });

    it('changes nothing and sends nothing when the new email is invalid or taken', function (string $email) {
        $user = User::factory()->create();
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPayload($user, $email))->assertSessionHasErrors('email');

        expect($user->fresh()->email)->toBe($user->email)->and($user->fresh()->email_verified_at)->not->toBeNull();
        Notification::assertNothingSent();
    })->with(['not an email', 'taken@example.com']);
});

describe('Fortify profile action', function () {
    beforeEach(fn () => Notification::fake());

    it('unverifies the user and sends one verification notification over HTTP', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('user-profile-information.update'), ['name' => 'Sam Lee', 'email' => 'new@example.com', 'current_password' => 'password'])->assertSessionHasNoErrors();

        expect($user->fresh()->email)->toBe('new@example.com')->and($user->fresh()->email_verified_at)->toBeNull();
        Notification::assertSentToTimes($user->fresh(), QueuedVerifyEmail::class, 1);
        Notification::assertCount(1);
        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertRedirect(route('verification.notice'));
    });

    it('keeps the verification when the email is unchanged', function () {
        $user = User::factory()->create();

        app(UpdateUserProfileInformation::class)->update($user, ['name' => 'Sam Lee', 'email' => $user->email]);

        expect($user->fresh()->email_verified_at)->not->toBeNull()->and($user->fresh()->name)->toBe('Sam Lee');
        Notification::assertNothingSent();
    });

    it('rejects a taken email without changing anything', function () {
        $user = User::factory()->create();
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($user)->put(route('user-profile-information.update'), ['name' => 'Sam Lee', 'email' => 'taken@example.com', 'current_password' => 'password'])->assertSessionHasErrors('email', errorBag: 'updateProfileInformation');

        expect($user->fresh()->email)->toBe($user->email)->and($user->fresh()->email_verified_at)->not->toBeNull();
        Notification::assertNothingSent();
    });
});
