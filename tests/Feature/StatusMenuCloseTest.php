<?php

use App\Models\Task;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G46: an open status menu closes on a click outside, Escape, a chosen option, its own button
 * (the native <details>) and when its row is scrolled out of view. The list and the board share
 * one component. Real clicks and scrolling are checked by hand.
 */
beforeEach(function () {
    $user = User::factory()->create();
    $this->task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'backlog']);
    $this->html = $this->actingAs($user)->get(route('dashboard.tasks'))->assertOk()->getContent();
    $this->page = HTMLDocument::createFromString($this->html, LIBXML_NOERROR);
});

it('closes the menu from the shared component, the same way in both views', function (string $view) {
    $details = $this->page->querySelector("#{$view}-task-{$this->task->id} details");

    expect($details->getAttribute('x-data'))->toBe('statusMenu')
        ->and($details->getAttribute('@click.outside.capture'))->toBe('close()')
        ->and($details->getAttribute('@keydown.escape.window'))->toBe('close(true)')
        ->and($details->getAttribute('@submit'))->toBe('close(true)')
        ->and($details->getAttribute('@scroll.window.capture'))->toBe('scrolled($event)')
        ->and($details->querySelector('summary'))->not->toBeNull()
        ->and($details->querySelector('summary')->getAttribute('@click'))->toBeNull();
})->with(['list', 'board']);

it('registers the component once and keeps no second Escape handler in the page script', function () {
    expect(file_get_contents(resource_path('js/app.js')))->toContain("Alpine.data('statusMenu', statusMenu)")
        ->and($this->html)->not->toContain("querySelectorAll('[data-status-menu] details[open]')");
});

it('closes, refocuses and follows scrolling as described', function () {
    $module = str_replace('export default', 'const statusMenu =', file_get_contents(resource_path('js/status-menu.js')));
    $run = <<<'JS'

        const document = { documentElement: {} };
        const window = { innerWidth: 400, innerHeight: 800 };
        const box = (top, bottom, left = 0, right = 400) => ({ getBoundingClientRect: () => ({ top, bottom, left, right }) });
        let focused = 0;
        let button = box(300, 330, 10, 100);
        const summary = { focus: () => focused++, getBoundingClientRect: () => button.getBoundingClientRect() };
        const root = { open: true, querySelector: () => summary };
        const menu = Object.assign(statusMenu(), { $root: root });
        const scroller = { ...box(64, 800), contains: () => true };
        const out = {};
        const after = (name, call) => { root.open = true; call(); out[name] = root.open; };

        after('outside', () => menu.close());
        out.focusedOutside = focused;
        after('escape', () => menu.close(true));
        out.focusedEscape = focused;
        after('inView', () => menu.scrolled({ target: scroller }));
        button = box(20, 50, 10, 100);
        after('above', () => menu.scrolled({ target: scroller }));
        button = box(300, 330, -200, -110);
        after('sideways', () => menu.scrolled({ target: scroller }));
        after('elsewhere', () => menu.scrolled({ target: { ...box(64, 800), contains: () => false } }));
        button = box(-60, -30, 10, 100);
        after('page', () => menu.scrolled({ target: document }));
        root.open = false;
        menu.close(true);
        out.focusedWhenClosed = focused;
        console.log(JSON.stringify(out));
        JS;

    $result = Process::input($module.$run)->run(['node']);

    expect($result->successful())->toBeTrue($result->errorOutput())
        ->and(json_decode($result->output(), true))->toBe([
            'outside' => false, 'focusedOutside' => 0,
            'escape' => false, 'focusedEscape' => 1,
            'inView' => true, 'above' => false, 'sideways' => false,
            'elsewhere' => true, 'page' => false, 'focusedWhenClosed' => 1,
        ]);
})->skip(fn (): bool => ! Process::run(['node', '--version'])->successful(), 'Node is not installed');
