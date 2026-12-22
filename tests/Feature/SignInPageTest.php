<?php

/**
 * The sign-in page offers no button that does nothing.
 */
it('shows no social sign-in buttons', function (string $url, string $text) {
    $this->get($url)->assertOk()->assertDontSee($text);
})->with(['/', '/login'])->with(['Google', 'GitHub', 'OR CONTINUE WITH', 'Social Logins']);

it('keeps the sign-in form', function () {
    $this->get('/login')->assertOk()->assertSee('action="'.route('login').'"', false)
        ->assertSee('name="email"', false)->assertSee('name="password"', false)->assertSee('name="remember"', false);
});

it('claims no user numbers and states no number of days', function (string $text) {
    $this->get('/login')->assertOk()->assertDontSee($text);
})->with(['Join thousands of high-performance teams', 'Remember me for 30 days', '30 days']);

it('still offers to remember the user', function () {
    $this->get('/login')->assertSee('Remember me');
});
