<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Process;

/**
 * G59: Delete in the task dialog is shown to everyone who can open the dialog, disabled with the
 * policy's reason for a user who may not delete that task. The dialog is shared by every row, so
 * the button is a fragment it fetches for the open task.
 *
 * @return array{project: Project, task: Task, users: array<string, User>}
 */
function taskWithTeam(): array
{
    $project = Project::factory()->create();
    $users = ['owner' => $project->team->owner];

    foreach (['owner', 'member', 'viewer'] as $role) {
        [, $users[$role]] = teamWithMember($role, $project->team, $users[$role] ?? null);
    }

    return ['project' => $project, 'task' => projectTask($project, $users['owner']), 'users' => $users];
}

it('shows Delete disabled, with the reason, to a user who may not delete the task', function (string $role, DenialReason $reason) {
    ['task' => $task, 'users' => $users] = taskWithTeam();

    $html = $this->actingAs($users[$role])->get(route('tasks.delete-button', $task))->assertOk()->getContent();

    expectDisabledWith(controlFor($html, 'delete', "task:{$task->id}"), $reason);
    expect($html)->not->toContain('openDelete()');
})->with([
    'a member, on a task someone else created' => ['member', DenialReason::MemberOwnTasksOnly],
    'a viewer' => ['viewer', DenialReason::ViewerReadOnly],
]);

it('shows Delete enabled to a user who may delete the task', function () {
    ['project' => $project, 'task' => $task, 'users' => $users] = taskWithTeam();

    foreach ([[$users['owner'], $task], [$users['member'], projectTask($project, $users['member'])]] as [$user, $deletable]) {
        $html = $this->actingAs($user)->get(route('tasks.delete-button', $deletable))->assertOk()->getContent();

        expectEnabled(controlFor($html, 'delete', "task:{$deletable->id}"));
        expect($html)->toContain('@click="openDelete()"');
    }
});

it('hides the button of a task the user cannot see', function () {
    ['task' => $task] = taskWithTeam();

    $this->actingAs(User::factory()->create())->get(route('tasks.delete-button', $task))->assertNotFound();
});

it('refuses a delete sent by hand with 403', function (string $role) {
    ['task' => $task, 'users' => $users] = taskWithTeam();

    $this->actingAs($users[$role])->delete(route('tasks.destroy', $task))->assertForbidden();

    expect($task->fresh()->trashed())->toBeFalse();
})->with(['member', 'viewer']);

it('loads that button into the task dialog on both pages that have it', function (string $page) {
    ['project' => $project, 'users' => $users] = taskWithTeam();
    $url = $page === 'tasks' ? route('tasks.index') : route('projects.show', $project);

    $document = HTMLDocument::createFromString($this->actingAs($users['member'])->get($url)->assertOk()->getContent(), LIBXML_NOERROR);
    $header = $document->querySelector('#task-details-heading')->closest('.justify-between');

    expect($header->querySelector('[data-task-delete]')?->getAttribute('x-effect'))->toContain('/delete-button')
        ->and($header->innerHTML)->not->toContain('openDelete()');
})->with(['tasks', 'workspace']);

/**
 * The overlay (the fixed backdrop) of the task dialog and of its delete confirmation, as the page
 * renders them.
 *
 * @return array{details: Element, delete: Element}
 */
function taskOverlays(string $page): array
{
    ['project' => $project, 'users' => $users] = taskWithTeam();
    $url = $page === 'tasks' ? route('tasks.index') : route('projects.show', $project);
    $document = HTMLDocument::createFromString(test()->actingAs($users['owner'])->get($url)->assertOk()->getContent(), LIBXML_NOERROR);

    return [
        'details' => $document->querySelector('[data-dialog="task-details"]')->parentElement,
        'delete' => $document->querySelector('[data-dialog="task-delete"]')->parentElement,
    ];
}

function zIndexOf(Element $overlay): int
{
    preg_match('/(?:^|\s)z-\[?(\d+)\]?(?:\s|$)/', $overlay->getAttribute('class'), $match);

    return (int) ($match[1] ?? 0);
}

it('stacks the delete confirmation above the task dialog', function (string $page) {
    ['details' => $details, 'delete' => $delete] = taskOverlays($page);

    expect(zIndexOf($delete))->toBeGreaterThan(zIndexOf($details));
})->with(['tasks', 'workspace']);

it('moves the focus into the confirmation when it opens over the task dialog', function () {
    ['delete' => $delete] = taskOverlays('tasks');
    expect($delete->firstElementChild->getAttribute('x-effect'))->toBe('followDialog(Boolean(deleteOpen))');

    // The shared dialog script (G55), with one dialog already open beneath.
    expect(runDialog(<<<'JS'
        const under = dialog(['delete-button']); under.component.followDialog(true);
        const over = dialog(['cancel', 'confirm']); over.component.followDialog(true); out.push(at());
        over.component.followDialog(false); out.push(at());
        JS))->toBe(['cancel', 'delete-button']);
});

/**
 * Press Escape with the page's own handlers, in Node. With the focus in a dialog its panel handles
 * the key and stops it; elsewhere both overlays hear it from the window, in the order given.
 *
 * @param  list<string>  $handlers
 * @return array{detailsOpen: bool, deleteOpen: bool}
 */
function pressEscape(array $handlers): array
{
    $script = 'const state = { detailsOpen: true, deleteOpen: true };'
        .'const $event = { defaultPrevented: false, preventDefault() { this.defaultPrevented = true; } };'
        .'for (const code of '.json_encode($handlers).') { new Function("state", "$event", `with (state) { ${code} }`)(state, $event); }'
        .'console.log(JSON.stringify(state));';

    return json_decode(Process::input($script)->run(['node'])->throw()->output(), true);
}

it('closes only the confirmation on Escape', function (string $page) {
    ['details' => $details, 'delete' => $delete] = taskOverlays($page);
    $onWindow = fn (Element $overlay): string => $overlay->getAttribute('@keydown.escape.window');
    $onlyConfirmationClosed = ['detailsOpen' => true, 'deleteOpen' => false];

    // Focus outside both panels, whichever listener runs first.
    expect(pressEscape([$onWindow($delete), $onWindow($details)]))->toBe($onlyConfirmationClosed)
        ->and(pressEscape([$onWindow($details), $onWindow($delete)]))->toBe($onlyConfirmationClosed);

    // Focus in either panel.
    foreach ([$delete, $details] as $overlay) {
        expect(pressEscape([$overlay->firstElementChild->getAttribute('x-on:keydown.escape.stop')]))->toBe($onlyConfirmationClosed);
    }
})->with(['tasks', 'workspace']);
