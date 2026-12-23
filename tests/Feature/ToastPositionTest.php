<?php

use App\Models\User;
use Dom\HTMLDocument;

/**
 * G53: a toast is fixed clear of the top bar, and of the headings and buttons under it.
 */
it('shows toasts at the bottom of the window', function (string $key) {
    $html = $this->actingAs(User::factory()->create())->withSession([$key => 'Saved.'])
        ->get(route('dashboard.index'))->assertOk()->getContent();
    $toast = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-flash]');
    $classes = $toast->getAttribute('class');

    expect($classes)->toContain('fixed', 'bottom-24')->not->toMatch('/(^|\s)top-/')
        // Solid, so it can be read over whatever is under it.
        ->toContain('bg-surface-container-highest');
})->with(['status', 'error']);
