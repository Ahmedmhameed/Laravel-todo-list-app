<?php

/**
 * G53: an icon is written as a word the icon font turns into a picture. The word stays hidden
 * until that font has loaded.
 */
it('hides icon names until the icon font loads', function (string $url) {
    $html = $this->get($url)->assertOk()->getContent();

    expect($html)->toMatch('/html\.icons-pending \.material-symbols-outlined\s*\{[^}]*visibility:\s*hidden/')
        ->toContain("classList.add('icons-pending')")
        ->toContain('document.fonts.load(\'24px "Material Symbols Outlined"\')')
        ->toContain("classList.remove('icons-pending')");

    // The script runs after the font stylesheet, so the font face is known when it asks for it.
    expect(strpos($html, "classList.add('icons-pending')"))->toBeGreaterThan(strpos($html, 'rel="stylesheet"'));
})->with(['/login', '/register', '/forgot-password']);
