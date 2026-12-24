<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * The spinner on "Send Reset Link" shows only while the form is being sent.
 */
beforeEach(function () {
    $this->html = $this->get('/forgot-password')->assertOk()->getContent();
    $this->page = HTMLDocument::createFromString($this->html, LIBXML_NOERROR);
});

it('keeps a hidden icon hidden, whatever the icon font sets', function () {
    expect($this->page->querySelector('#loadingIcon')->classList->contains('hidden'))->toBeTrue()
        ->and($this->html)->toMatch('/\.material-symbols-outlined\.hidden\s*\{\s*display:\s*none;?\s*\}/');
});

it('shows the spinner on sending, without disabling the fields that are sent', function () {
    $source = collect($this->page->querySelectorAll('script'))
        ->map(fn ($node): string => $node->textContent)
        ->sole(fn (string $text): bool => str_contains($text, 'loadingIcon'));

    expect($this->page->querySelector('form#forgotPasswordForm[action="'.route('password.email').'"]'))->not->toBeNull();

    $setup = <<<'JS'
        let send;
        const later = [];
        const setTimeout = (run) => later.push(run);
        const list = () => { const set = new Set(['hidden']); return { add: (name) => set.add(name), remove: (name) => set.delete(name), contains: (name) => set.has(name) }; };
        const button = { disabled: false };
        const field = { disabled: false };
        const formStub = { addEventListener: (name, listener) => send = listener, querySelector: () => button, querySelectorAll: () => [field, button] };
        const icon = { classList: list() };
        const elements = { forgotPasswordForm: formStub, btnText: { classList: list() }, loadingIcon: icon };
        const document = { getElementById: (id) => elements[id], body: { addEventListener: () => {} } };

        JS;
    $run = <<<'JS'

        send();
        later.forEach((task) => task());
        console.log(JSON.stringify([icon.classList.contains('hidden'), button.disabled, field.disabled]));
        JS;

    $result = Process::input($setup.$source.$run)->run(['node']);

    expect($result->errorOutput())->toBe('')
        ->and(json_decode($result->output(), true))->toBe([false, true, false]);
});
