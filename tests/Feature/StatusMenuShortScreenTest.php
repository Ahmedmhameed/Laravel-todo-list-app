<?php

use Illuminate\Support\Facades\Process;

/**
 * The status menu on a short screen (G46). Alpine applies the flip class only after the code that
 * asked for it, so these run the component with a `$nextTick` that behaves that way. Where the
 * menu really lands is checked by hand.
 */
function runStatusMenu(string $script): array
{
    $module = str_replace('export default', 'const statusMenu =', file_get_contents(resource_path('js/status-menu.js')));
    $setup = <<<'JS'

        const document = { body: {}, documentElement: {} };
        const window = { innerWidth: 390, innerHeight: 580 };
        const getComputedStyle = (node) => ({ overflowY: node.overflowY });
        const box = (top, bottom) => ({ top, bottom, left: 24, right: 200 });
        // A 160 px menu under a 32 px button, inside a scrolling area. Scrolling it into view while it
        // points downward and does not fit pushes the button out of the area.
        const setup = (area, buttonTop) => {
            const log = { popover: null, shown: 0, hidden: 0, upAtScroll: null };
            let button = box(buttonTop, buttonTop + 32);
            const scroller = { overflowY: 'auto', getBoundingClientRect: () => area, parentElement: document.body, contains: () => true };
            const classes = new Set();
            const list = {
                offsetHeight: 160, offsetWidth: 176, style: {},
                classList: { toggle: (name, on) => (on ? classes.add(name) : classes.delete(name)) },
                setAttribute: (name, value) => (log.popover = value),
                removeAttribute: () => (log.popover = null),
                showPopover: () => log.shown++,
                hidePopover: () => log.hidden++,
                scrollIntoView: () => {
                    log.upAtScroll = classes.has('bottom-full');
                    if (log.popover === null && !log.upAtScroll && button.bottom + 164 > area.bottom) {
                        button = box(area.top - 40, area.top - 8);
                        menu.scrolled({ target: scroller });
                    }
                },
            };
            const summary = { getBoundingClientRect: () => button, focus: () => {} };
            const root = { open: true, parentElement: scroller, querySelector: (s) => (s === 'summary' ? summary : list) };
            const menu = Object.assign(statusMenu(), { $root: root, $nextTick: (done) => done() });
            menu.toggled();
            return { menu, root, list, log, scroller };
        };

        JS;

    $result = Process::input($module.$setup.$script)->run(['node']);

    expect($result->successful())->toBeTrue($result->errorOutput());

    return json_decode($result->output(), true);
}

it('flips into the space above before it scrolls, so opening does not close it', function () {
    // The list at 390 x 580: the area is 319 to 580 and the button sits near its bottom.
    $out = runStatusMenu(<<<'JS'
        const { root, log } = setup(box(319, 580), 493);
        console.log(JSON.stringify({ open: root.open, upAtScroll: log.upAtScroll, floating: log.shown }));
        JS);

    expect($out)->toBe(['open' => true, 'upAtScroll' => true, 'floating' => 0]);
});

it('leaves the scrolling area when the menu fits neither above nor below the button in it', function () {
    // The board at 390 x 580: a card column 137 px tall.
    $out = runStatusMenu(<<<'JS'
        const { menu, root, list, log, scroller } = setup(box(397, 534), 476);
        menu.scrolled({ target: scroller });
        const top = parseFloat(list.style.top);
        const opened = { open: root.open, popover: log.popover, shown: log.shown, position: list.style.position, inside: top >= 0 && top + 160 <= 580 };
        root.open = false;
        menu.toggled();
        console.log(JSON.stringify({ ...opened, popoverAfterClose: log.popover, hidden: log.hidden, positionAfterClose: list.style.position }));
        JS);

    expect($out)->toBe([
        'open' => true, 'popover' => 'manual', 'shown' => 1, 'position' => 'fixed', 'inside' => true,
        'popoverAfterClose' => null, 'hidden' => 1, 'positionAfterClose' => '',
    ]);
});
