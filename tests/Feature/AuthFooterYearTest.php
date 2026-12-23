<?php

use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * G53: the footer of the auth pages shows the current year, from the app's clock.
 */
it('shows the current year', function (string $page) {
    $this->travelTo(Carbon::parse('2031-05-01'));

    $response = match ($page) {
        'login' => $this->get(route('login')),
        'forgot password' => $this->get(route('password.request')),
        'verify email' => $this->actingAs(User::factory()->unverified()->create())->get(route('verification.notice')),
        'confirm password' => $this->actingAs(User::factory()->create())->get(route('password.confirm')),
        default => $this->withSession(['login.id' => User::factory()->create()->id])->get(route('two-factor.login')),
    };

    $response->assertOk()->assertSee('© 2031 Apex Task')->assertDontSee('© 2024');
})->with(['login', 'forgot password', 'verify email', 'confirm password', 'two-factor challenge']);
