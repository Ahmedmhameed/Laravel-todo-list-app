<?php

use App\Models\Task;
use App\Models\User;

dataset('project task abilities by role', [
    'view' => ['view', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'update' => ['update', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => false]],
    'updateProgress' => ['updateProgress', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => false]],
    'assign' => ['assign', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => false]],
    'comment' => ['comment', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'watch' => ['watch', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'delete someone else\'s task' => ['delete', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
]);

it('applies the task permission matrix per project role', function (string $ability, array $expected) {
    foreach ($expected as $role => $allowed) {
        [$project, $user] = projectWithMember($role);
        $task = projectTask($project);

        expect($user->can($ability, $task))->toBe($allowed, "{$role} -> {$ability}");
    }
})->with('project task abilities by role');

it('lets a member delete only their own task', function () {
    [$project, $member] = projectWithMember('member');
    $own = projectTask($project, $member);
    $other = projectTask($project);

    expect($member->can('delete', $own))->toBeTrue()
        ->and($member->can('delete', $other))->toBeFalse();
});

it('keeps viewers from deleting even their own task', function () {
    [$project, $viewer] = projectWithMember('viewer');
    $task = projectTask($project, $viewer);

    expect($viewer->can('delete', $task))->toBeFalse()
        ->and($viewer->can('update', $task))->toBeFalse();
});

it('lets an assignee change progress, comment and watch but not edit', function () {
    [$project, $viewer] = projectWithMember('viewer');
    $task = projectTask($project);
    $task->assignees()->attach($viewer->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);

    expect($viewer->can('view', $task))->toBeTrue()
        ->and($viewer->can('updateProgress', $task))->toBeTrue()
        ->and($viewer->can('comment', $task))->toBeTrue()
        ->and($viewer->can('watch', $task))->toBeTrue()
        ->and($viewer->can('update', $task))->toBeFalse()
        ->and($viewer->can('assign', $task))->toBeFalse()
        ->and($viewer->can('delete', $task))->toBeFalse();
});

it('lets a project role override the team role for tasks', function () {
    [$project, $user] = projectWithMember('viewer');
    teamWithMember('admin', $project->team, $user);
    $task = projectTask($project);

    expect($user->can('update', $task))->toBeFalse();

    [$project2] = projectWithMember('admin');
    [, $viewerOnTeam] = teamWithMember('viewer', $project2->team);
    projectWithMember('admin', $project2, $viewerOnTeam);

    expect($viewerOnTeam->can('update', projectTask($project2)))->toBeTrue();
});

it('gives the team default role to team members with no project row', function () {
    $task = projectTask(Task::factory()->project()->create()->project);
    [, $teamMember] = teamWithMember('member', $task->project->team);

    expect($teamMember->can('update', $task))->toBeTrue();
});

it('gives the creator of an independent task full rights', function () {
    $creator = User::factory()->create();
    $task = Task::factory()->personal()->create(['user_id' => $creator->id]);

    foreach (['view', 'update', 'updateProgress', 'assign', 'delete', 'comment', 'watch'] as $ability) {
        expect($creator->can($ability, $task))->toBeTrue($ability);
    }
});

it('limits an independent task assignee to progress, comment and watch', function () {
    $assignee = User::factory()->create();
    $task = Task::factory()->personal()->create();
    $task->assignees()->attach($assignee->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);

    foreach (['view', 'updateProgress', 'comment', 'watch'] as $ability) {
        expect($assignee->can($ability, $task))->toBeTrue($ability);
    }
    foreach (['update', 'assign', 'delete'] as $ability) {
        expect($assignee->can($ability, $task))->toBeFalse($ability);
    }
});

it('denies every task ability to a stranger', function (string $ability) {
    $stranger = User::factory()->create();

    expect($stranger->can($ability, Task::factory()->personal()->create()))->toBeFalse()
        ->and($stranger->can($ability, Task::factory()->project()->create()))->toBeFalse();
})->with(['view', 'update', 'updateProgress', 'assign', 'delete', 'comment', 'watch']);

it('shows a former member nothing of a project, not even a task they created', function () {
    [$project] = projectWithMember('member');
    $ex = User::factory()->create();
    $task = projectTask($project, $ex);

    expect($ex->can('view', $task))->toBeFalse()
        ->and($ex->can('update', $task))->toBeFalse()
        ->and($ex->can('delete', $task))->toBeFalse();
});
