<?php

use App\Models\Task;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G46: the status menu opens upward when there is no room below, and the round + button stays
 * under an open menu. Where it really lands on screen is checked by hand.
 */
beforeEach(function () {
    $user = User::factory()->create();
    $this->task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'backlog']);
    $html = $this->actingAs($user)->get(route('dashboard.tasks'))->assertOk()->getContent();
    $this->page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
});

it('has a rule that flips the menu upward, the same in both views', function (string $view) {
    $details = $this->page->querySelector("#{$view}-task-{$this->task->id} details");

    expect($details->getAttribute('@toggle'))->toBe('toggled()')
        ->and($details->querySelector('[role="menu"]')->getAttribute(':class'))->toBe("up && 'bottom-full mb-1'");
})->with(['list', 'board']);

it('keeps the + button under an open menu and above the page content', function () {
    $fab = $this->page->querySelector('main ~ [class~="fixed"][class~="bottom-lg"]');

    expect($fab)->not->toBeNull();
    preg_match('/(?<![\w-])z-(\d+)(?![\w-])/', $fab->getAttribute('class'), $fabLevel);
    preg_match('/@utility status-menu-row\s*\{.*?z-index: (\d+);/s', file_get_contents(resource_path('css/app.css')), $rowLevel);

    expect((int) $fabLevel[1])->toBeGreaterThan(0)->toBeLessThan((int) $rowLevel[1]);
});

it('opens upward only when the menu does not fit below and does fit above', function () {
    $module = str_replace('export default', 'const statusMenu =', file_get_contents(resource_path('js/status-menu.js')));
    $run = <<<'JS'

        const document = { body: {}, documentElement: {} };
        const window = { innerWidth: 400, innerHeight: 800 };
        const getComputedStyle = (node) => ({ overflowY: node.overflowY });
        const box = (top, bottom) => ({ top, bottom, left: 0, right: 400 });
        const open = (buttonTop, column = null) => {
            let scrolled = 0;
            const main = { overflowY: 'auto', getBoundingClientRect: () => box(64, 800), parentElement: document.body };
            const parent = column ? { overflowY: 'auto', getBoundingClientRect: () => column, parentElement: main } : main;
            const summary = { getBoundingClientRect: () => box(buttonTop, buttonTop + 32) };
            const list = { offsetHeight: 160, scrollIntoView: () => scrolled++ };
            const root = { open: true, parentElement: parent, querySelector: (s) => (s === 'summary' ? summary : list) };
            const menu = Object.assign(statusMenu(), { $root: root, $nextTick: (done) => done(), up: true });
            menu.toggled();
            return [menu.up, scrolled];
        };
        console.log(JSON.stringify({
            top: open(100),
            bottom: open(740),
            columnEnd: open(400, box(200, 470)),
            noRoomEitherWay: open(100, box(90, 200)),
        }));
        JS;

    $result = Process::input($module.$run)->run(['node']);

    expect($result->successful())->toBeTrue($result->errorOutput())
        ->and(json_decode($result->output(), true))->toBe([
            'top' => [false, 1], 'bottom' => [true, 1], 'columnEnd' => [true, 1], 'noRoomEitherWay' => [false, 1],
        ]);
})->skip(fn (): bool => ! Process::run(['node', '--version'])->successful(), 'Node is not installed');
