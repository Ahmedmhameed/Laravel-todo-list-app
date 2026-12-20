<?php

use App\Models\Team;
use App\Models\User;

dataset('team abilities by role', [
    'view' => ['view', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'update' => ['update', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'archive' => ['archive', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'delete' => ['delete', ['owner' => true, 'admin' => false, 'member' => false, 'viewer' => false]],
    'invite' => ['invite', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'manageMembers' => ['manageMembers', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'createProject' => ['createProject', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => false]],
    'transferOwnership' => ['transferOwnership', ['owner' => true, 'admin' => false, 'member' => false, 'viewer' => false]],
    'leave' => ['leave', ['owner' => false, 'admin' => true, 'member' => true, 'viewer' => true]],
]);

it('applies the team permission matrix per role', function (string $ability, array $expected) {
    foreach ($expected as $role => $allowed) {
        [$team, $user] = teamWithMember($role);

        expect($user->can($ability, $team))->toBe($allowed, "{$role} -> {$ability}");
    }
})->with('team abilities by role');

it('denies every team ability to a non-member', function (string $ability) {
    $team = Team::factory()->create();
    $stranger = User::factory()->create();

    expect($stranger->can($ability, $team))->toBeFalse();
})->with(['view', 'update', 'archive', 'delete', 'invite', 'manageMembers', 'createProject', 'transferOwnership', 'leave']);

it('lets an owner remove or re-role other members', function () {
    [$team, $owner] = teamWithMember('owner');
    [, $member] = teamWithMember('member', $team);

    expect($owner->can('removeMember', [$team, $member]))->toBeTrue()
        ->and($owner->can('changeRole', [$team, $member]))->toBeTrue();
});

it('stops an admin from touching owners', function () {
    [$team, $owner] = teamWithMember('owner');
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);

    expect($admin->can('removeMember', [$team, $member]))->toBeTrue()
        ->and($admin->can('changeRole', [$team, $member]))->toBeTrue()
        ->and($admin->can('removeMember', [$team, $owner]))->toBeFalse()
        ->and($admin->can('changeRole', [$team, $owner]))->toBeFalse();
});

it('never lets members or viewers manage anyone', function (string $role) {
    [$team] = teamWithMember('owner');
    [, $actor] = teamWithMember($role, $team);
    [, $target] = teamWithMember('member', $team);

    expect($actor->can('removeMember', [$team, $target]))->toBeFalse()
        ->and($actor->can('changeRole', [$team, $target]))->toBeFalse();
})->with(['member', 'viewer']);

it('keeps the last owner from removing or demoting themself', function () {
    [$team, $owner] = teamWithMember('owner');

    expect($owner->can('removeMember', [$team, $owner]))->toBeFalse()
        ->and($owner->can('changeRole', [$team, $owner]))->toBeFalse();
});

it('treats teams.owner_id as the owner even without a pivot row', function () {
    $owner = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $owner->id]);

    expect($owner->can('delete', $team))->toBeTrue()
        ->and($owner->can('leave', $team))->toBeFalse();
});
