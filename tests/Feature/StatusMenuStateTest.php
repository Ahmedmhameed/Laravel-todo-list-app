<?php

use App\Models\Project;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G55: the status button says whether its menu is open.
 */
it('reports the menu as closed on every status button', function (string $view) {
    [$team, $user] = teamWithMember('owner');
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
    projectTask($project, $user);

    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index', ['view' => $view]))->getContent(), LIBXML_NOERROR);
    $buttons = $page->querySelectorAll('[data-status-menu] summary');

    expect($buttons->length)->toBeGreaterThan(0);

    foreach ($buttons as $button) {
        expect($button->getAttribute('aria-expanded'))->toBe('false')
            ->and($button->getAttribute(':aria-expanded'))->toBe('expanded');
    }
})->with(['list', 'board']);

it('follows the menu as it opens and closes', function () {
    $module = str_replace('export default', 'const statusMenu =', file_get_contents(resource_path('js/status-menu.js')));
    $script = <<<'JS'

        const menu = Object.assign(statusMenu(), {
            $root: { open: false, querySelector: () => null },
            $nextTick: () => {},
        });
        const out = [menu.expanded];
        menu.$root.open = true; menu.toggled(); out.push(menu.expanded);
        menu.$root.open = false; menu.toggled(); out.push(menu.expanded);
        console.log(JSON.stringify(out));
        JS;

    $result = Process::input($module.$script)->run(['node']);

    expect($result->errorOutput())->toBe('')
        ->and(json_decode($result->output(), true))->toBe([false, true, false]);
});
