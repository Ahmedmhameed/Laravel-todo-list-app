<?php

use App\Models\User;
use Dom\HTMLDocument;

/**
 * G53: the bell menu has a solid background.
 */
it('gives the menu a solid background', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('dashboard.index'))->assertOk()->getContent();
    $classes = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-bell-menu]')->getAttribute('class');

    expect($classes)->toContain('bg-surface-container-high')->not->toContain('glass-')
        ->not->toMatch('#bg-[a-z-]+/\d+#');
});
