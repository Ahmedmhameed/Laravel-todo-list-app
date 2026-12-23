<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G47: the register page and the shared script (partials/scripts) both declared `const bars`, so
 * the shared script never ran.
 */
beforeEach(function () {
    $this->html = $this->get('/register')->assertOk()->getContent();
    $this->page = HTMLDocument::createFromString($this->html, LIBXML_NOERROR);
});

it('declares the strength bars once and includes the shared script once', function () {
    expect(substr_count($this->html, 'const bars'))->toBe(1)
        ->and(substr_count($this->html, '// Simple Chart Hover Animation'))->toBe(1);
});

it('has inline scripts that parse together, as the browser runs them', function () {
    $scripts = collect($this->page->querySelectorAll('script:not([src]):not([type])'))->map(fn ($script): string => $script->textContent);

    $result = Process::input($scripts->implode("\n;\n"))->run(['node', '--check', '-']);

    expect($result->successful())->toBeTrue($result->errorOutput());
})->skip(fn (): bool => ! Process::run(['node', '--version'])->successful(), 'Node is not installed');

it('shows no rating while the password is empty', function () {
    $filled = collect($this->page->querySelectorAll('.strength-bar'))
        ->reject(fn ($bar): bool => str_contains($bar->getAttribute('class'), 'bg-outline-variant/20'));

    expect($this->page->querySelectorAll('.strength-bar')->length)->toBe(4)
        ->and($filled)->toBeEmpty()
        ->and(trim($this->page->querySelector('#strength-text')->textContent))->toBe('None');
});
