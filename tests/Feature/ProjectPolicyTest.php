<?php

use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\User;

dataset('project abilities by role', [
    'view' => ['view', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'update' => ['update', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'archive' => ['archive', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'restore' => ['restore', ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false]],
    'delete' => ['delete', ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false]],
    'manageMembers' => ['manageMembers', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'createTask' => ['createTask', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => false]],
]);

it('applies the project permission matrix per project role', function (string $ability, array $expected) {
    foreach ($expected as $role => $allowed) {
        [$project, $user] = projectWithMember($role);

        expect($user->can($ability, $project))->toBe($allowed, "{$role} -> {$ability}");
    }
})->with('project abilities by role');

it('uses the team role as the default project role', function (string $ability, array $expected) {
    foreach ($expected as $role => $allowed) {
        $project = Project::factory()->create();
        [, $user] = teamWithMember($role, $project->team);

        expect($user->can($ability, $project))->toBe($allowed, "team {$role} -> {$ability}");
    }
})->with('project abilities by role');

it('lets a project role narrow the team role', function () {
    $project = Project::factory()->create();
    [, $user] = teamWithMember('admin', $project->team);
    projectWithMember('viewer', $project, $user);

    expect($user->can('update', $project))->toBeFalse()
        ->and($user->can('createTask', $project))->toBeFalse()
        ->and($user->can('view', $project))->toBeTrue();
});

it('lets a project role raise the team role', function () {
    $project = Project::factory()->create();
    [, $user] = teamWithMember('viewer', $project->team);
    projectWithMember('admin', $project, $user);

    expect($user->can('update', $project))->toBeTrue()
        ->and($user->can('createTask', $project))->toBeTrue();
});

it('resolves the effective role', function () {
    $project = Project::factory()->create();
    [, $teamAdmin] = teamWithMember('admin', $project->team);
    [, $overridden] = teamWithMember('admin', $project->team);
    projectWithMember('viewer', $project, $overridden);
    $stranger = User::factory()->create();

    expect($project->roleFor($teamAdmin))->toBe(MemberRole::Admin)
        ->and($project->roleFor($overridden))->toBe(MemberRole::Viewer)
        ->and($project->roleFor($stranger))->toBeNull();
});

it('denies every project ability to a non-member', function (string $ability) {
    $project = Project::factory()->create();
    $stranger = User::factory()->create();

    expect($stranger->can($ability, $project))->toBeFalse();
})->with(['view', 'update', 'archive', 'restore', 'delete', 'manageMembers', 'createTask']);

it('gives the project creator no role without a membership', function () {
    $creator = User::factory()->create();
    $project = Project::factory()->create(['created_by' => $creator->id]);

    expect($creator->can('view', $project))->toBeFalse()
        ->and($creator->can('update', $project))->toBeFalse();
});
