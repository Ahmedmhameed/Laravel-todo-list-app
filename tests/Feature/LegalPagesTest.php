<?php

/**
 * G28: Terms and Privacy are public draft pages, linked from the sign-in pages.
 */
it('shows the page without sign-in, marked as a draft', function (string $url, string $heading) {
    $this->get($url)->assertOk()->assertSee($heading)->assertSee('Draft for owner review. Not legal advice.');
    $this->assertGuest();
})->with([
    'terms' => ['/terms', 'Terms of use'],
    'privacy' => ['/privacy', 'Privacy'],
]);

it('links each sign-in page to pages that answer 200', function (string $page) {
    $html = $this->get($page)->assertOk()->getContent();
    preg_match_all('/<a\b[^>]*href="([^"]*)"[^>]*>\s*(Terms of Service|Privacy Policy)\s*<\/a>/', $html, $links);

    expect(collect($links[2])->unique()->sort()->values()->all())->toBe(['Privacy Policy', 'Terms of Service']);

    foreach ($links[1] as $url) {
        $this->get($url)->assertOk();
    }
})->with(['/login', '/register']);

it('leaves no dead link and no support link on the sign-in pages', function (string $page) {
    $html = $this->get($page)->assertOk()->assertDontSee('href="#"', false)->getContent();

    expect(preg_match('/<a\b[^>]*>[^<]*Support/i', $html))->toBe(0);
})->with(['/login', '/register', '/forgot-password']);

it('says what the app does with passkeys, avatars and deletion', function (string $url, array $statements) {
    $response = $this->get($url)->assertOk();

    foreach ($statements as $statement) {
        $response->assertSee($statement);
    }
})->with([
    'privacy' => ['/privacy', [
        'passkey', 'the private key stays on your device', 'avatar', 'Anyone who has its address can open it',
        'Your avatar file, passkeys, settings and notifications are deleted',
        'Invitations that others sent to your email address are kept',
        'until it expires',
    ]],
    'terms' => ['/terms', ['passkey', 'does not ask for your password or a two-factor code', 'avatar']],
]);
