<?php

use App\Models\User;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * G53: no auth page scrolls sideways. A test cannot lay a page out, so it checks what made these
 * wider than the screen: a shape placed past an edge, or a fixed width over 390 px, outside a box
 * that clips it.
 */
function isClipped(Element $element): bool
{
    for ($parent = $element->parentElement; $parent !== null && $parent->tagName !== 'BODY'; $parent = $parent->parentElement) {
        if (preg_match('/(^|\s)overflow(-x)?-hidden(\s|$)/', (string) $parent->getAttribute('class')) === 1) {
            return true;
        }
    }

    return false;
}

it('keeps everything wider than the screen inside a clipping box', function (string $page) {
    $response = match ($page) {
        'forgot password' => $this->get(route('password.request')),
        'verify email' => $this->actingAs(User::factory()->unverified()->create())->get(route('verification.notice')),
        'confirm password' => $this->actingAs(User::factory()->create())->get(route('password.confirm')),
        'two-factor challenge' => $this->withSession(['login.id' => User::factory()->create()->id])->get(route('two-factor.login')),
        'login' => $this->get(route('login')),
        'register' => $this->get(route('register')),
        default => $this->get(route('password.reset', ['token' => 'token'])),
    };

    $loose = [];

    foreach (HTMLDocument::createFromString($response->assertOk()->getContent(), LIBXML_NOERROR)->querySelectorAll('[class]') as $element) {
        $classes = $element->getAttribute('class');
        $pastAnEdge = preg_match('/(^|\s)(left|right)-\[-\d+%\]/', $classes) === 1;
        $tooWide = preg_match('/(^|\s)(min-)?w-\[(\d+)px\]/', $classes, $width) === 1 && (int) $width[3] > 390;

        if (($pastAnEdge || $tooWide) && ! isClipped($element)) {
            $loose[] = $classes;
        }
    }

    expect($loose)->toBe([]);
})->with(['forgot password', 'verify email', 'confirm password', 'two-factor challenge', 'login', 'register', 'reset password']);
