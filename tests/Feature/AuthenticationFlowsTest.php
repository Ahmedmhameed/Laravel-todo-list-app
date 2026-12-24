<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\QueuedResetPassword;
use App\Notifications\QueuedVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthenticationFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_registration_page_renders(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_registration_creates_user_and_logs_in(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
        Notification::assertSentTo(User::first(), QueuedVerifyEmail::class);
    }

    public function test_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $this->post(route('login'), [
            'email' => 'login@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_invalid_credentials_fails(): void
    {
        User::factory()->create([
            'email' => 'bad@example.com',
            'password' => 'password123',
        ]);

        $this->post(route('login'), [
            'email' => 'bad@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_password_reset_link_request(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, QueuedResetPassword::class);
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    public function test_reset_password_page_renders_with_token(): void
    {
        $user = User::factory()->create();

        $this->get(route('password.reset', ['token' => 'dummy-token', 'email' => $user->email]))
            ->assertOk();
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $token = null;

        Password::sendResetLink(['email' => $user->email]);
        Notification::assertSentTo($user, QueuedResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertRedirect(route('login'));

        $this->assertCredentials(['email' => $user->email, 'password' => 'new-password123']);
    }

    public function test_email_verification_notice_renders_for_unverified_users(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk();
    }

    public function test_email_verification_resend(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, QueuedVerifyEmail::class);
    }

    public function test_email_verification_via_signed_link(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(URL::signedRoute('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)]))
            ->assertRedirectContains('/dashboard');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_confirm_password_screen(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->actingAs($user)
            ->get(route('password.confirm'))
            ->assertOk();

        $this->actingAs($user)
            ->post(route('password.confirm'), ['password' => 'password123'])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('password.confirm'), ['password' => 'wrong'])
            ->assertSessionHasErrors('password');
    }

    public function test_two_factor_challenge_screen_does_not_error(): void
    {
        $response = $this->get(route('two-factor.login'));

        $this->assertNotEquals(500, $response->getStatusCode());
    }
}
