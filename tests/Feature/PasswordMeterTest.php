<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * The register page's password meter rates by length and by the mix of lowercase, uppercase,
 * digits and symbols, and a common password is weak whatever its length.
 */
function meterRating(string $html, string $password): array
{
    $source = collect(HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, "getElementById('strength-text')"));

    $setup = <<<'JS'
        let type;
        const meterBars = [0, 1, 2, 3].map(() => ({ className: 'strength-bar flex-1 bg-outline-variant/20' }));
        const text = { innerText: 'None', className: '' };
        const password = { addEventListener: (name, listener) => type = listener };
        const document = { getElementById: (id) => (id === 'password' ? password : text), querySelectorAll: (selector) => (selector === '.strength-bar' ? meterBars : []) };

        JS;
    $run = "\ntype({ target: { value: ".json_encode($password).' } });'
        ."\nconsole.log(JSON.stringify([text.innerText, meterBars.filter((bar) => !bar.className.includes('bg-outline-variant/20')).length]));";

    $result = Process::input($setup.$source.$run)->run(['node']);
    expect($result->errorOutput())->toBe('');

    return json_decode($result->output(), true);
}

it('rates a password', function (string $password, string $label, int $bars) {
    expect(meterRating($this->get('/register')->assertOk()->getContent(), $password))->toBe([$label, $bars]);
})->with([
    'a common password' => ['password', 'Weak', 1],
    'twelve mixed characters' => ['Tr7!kq-Vm2#x', 'Strong', 4],
    'an empty field' => ['', 'None', 0],
]);
