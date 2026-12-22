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
