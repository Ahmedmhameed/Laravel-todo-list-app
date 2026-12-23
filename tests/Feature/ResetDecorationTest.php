<?php

use Dom\HTMLDocument;

/**
 * G53: the circles on the reset page are behind the content and do not cover the header.
 */
it('stacks the decoration behind the header', function () {
    $html = $this->get(route('password.reset', ['token' => 'token']))->assertOk()->getContent();
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $decoration = $page->querySelector('[data-decoration]');

    expect($decoration->getAttribute('class'))->toContain('-z-10', 'pointer-events-none', 'overflow-hidden')
        ->and($page->querySelector('main')->getAttribute('class'))->toContain('relative', 'z-10');

    // Soft, as on the other auth pages: a solid circle hides the text in front of it.
    $circles = $page->querySelectorAll('[data-decoration] > div');
    expect($circles->length)->toBe(2);

    foreach ($circles as $circle) {
        expect($circle->getAttribute('class'))->toContain('blur-[120px]')->toMatch('#bg-[a-z-]+/\d+#');
    }
});
