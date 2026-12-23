<?php

use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G55: an open dialog takes the focus, keeps Tab and Shift+Tab inside and hands the focus back on
 * closing. The script runs here in Node with stand-ins for the elements; no browser is involved.
 */
function runDialog(string $script): array
{
    $module = str_replace('export default', 'const modalDialog =', file_get_contents(resource_path('js/dialog.js')));
    $setup = <<<'JS'

        const document = { activeElement: null };
        const requestAnimationFrame = (run) => run();
        const element = (name, host = null) => ({
            name, isConnected: true, shown: true,
            getClientRects() { return this.shown ? [1] : []; },
            focus() { document.activeElement = this; },
            closest: (selector) => (selector === '[data-dialog]' ? host : null),
        });
        const dialog = (names) => {
            const panel = element('panel');
            const items = names.map((name) => element(name, panel));
            panel.querySelectorAll = () => items;
            panel.contains = (node) => node === panel || items.includes(node);
            const component = Object.assign(modalDialog(), { $root: panel });
            return { component, panel, items };
        };
        const tab = (component, shiftKey = false) => {
            let held = false;
            component.trapTab({ key: 'Tab', shiftKey, preventDefault: () => (held = true) });
            return held;
        };
        const at = () => document.activeElement?.name;
        const out = [];
        JS;

    $result = Process::input($module.$setup.$script.'; console.log(JSON.stringify(out));')->run(['node']);
    expect($result->errorOutput())->toBe('');

    return json_decode($result->output(), true);
}

it('moves the focus in on opening and back to the opener on closing', function () {
    expect(runDialog(<<<'JS'
        const opener = element('opener'); opener.focus();
        const { component } = dialog(['close', 'save']);
        component.followDialog(true); out.push(at());
        component.followDialog(false); out.push(at());
        JS))->toBe(['close', 'opener']);
});

it('keeps Tab and Shift+Tab inside the dialog', function () {
    expect(runDialog(<<<'JS'
        const { component, items } = dialog(['first', 'middle', 'last']);
        component.followDialog(true);
        items[2].focus(); out.push(tab(component), at());
        out.push(tab(component, true), at());
        items[1].focus(); out.push(tab(component), at());
        element('outside').focus(); out.push(tab(component), at());
        JS))->toBe([true, 'first', true, 'last', false, 'middle', true, 'first']);
});

it('traps only in the dialog on top, and returns to the button in the one below', function () {
    expect(runDialog(<<<'JS'
        const row = element('row'); row.focus();
        const details = dialog(['edit', 'shut']);
        details.component.followDialog(true);
        details.items[0].focus();
        const edit = dialog(['title', 'save']);
        edit.component.followDialog(true);
        edit.items[1].focus(); out.push(tab(details.component), tab(edit.component), at());
        edit.component.followDialog(false); out.push(at());
        details.component.followDialog(false); out.push(at());
        JS))->toBe([false, true, 'title', 'edit', 'row']);
});

it('returns to the menu button when the menu that opened it has closed', function () {
    expect(runDialog(<<<'JS'
        const toggle = element('toggle');
        const item = element('item');
        item.closest = (selector) => (selector === '[data-menu]' ? { querySelector: () => toggle } : null);
        item.focus();
        const { component } = dialog(['close']);
        component.followDialog(true);
        item.shown = false;
        component.followDialog(false); out.push(at());
        JS))->toBe(['toggle']);
});

it('wires the script into the dialogs', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('tasks.index'))->assertOk()->getContent();
    $panel = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('[data-dialog="task-edit"]');

    expect($panel->getAttribute('x-data'))->toBe('modalDialog')
        ->and($panel->getAttribute('x-effect'))->toBe('followDialog(Boolean(editOpen))')
        ->and($panel->getAttribute('x-on:keydown.window'))->toBe('trapTab($event)')
        ->and($panel->getAttribute('x-on:keydown.escape.stop'))->toBe('editOpen = false')
        ->and($panel->getAttribute('tabindex'))->toBe('-1')
        ->and(file_get_contents(resource_path('js/app.js')))->toContain("Alpine.data('modalDialog', modalDialog)");
});
