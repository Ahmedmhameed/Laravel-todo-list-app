<?php

/**
 * The register page claims nothing the app does not do, and offers no button that does nothing.
 */
it('shows no invented claims and no social sign-up buttons', function (string $text) {
    $this->get('/register')->assertOk()->assertDontSee($text);
})->with([
    '24/7', 'Uptime', '99.9%', 'Support', '256-bit', 'free trial', '14-day', '10,000', 'developers', 'Google</span>', 'GitHub', 'Or continue with',
]);

it('still offers the registration form', function () {
    $this->get('/register')->assertOk()->assertSee('name="email"', false)->assertSee('name="password_confirmation"', false);
});
