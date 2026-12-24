<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Dom\HTMLDocument;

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
