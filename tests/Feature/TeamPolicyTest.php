<?php

use App\Enums\MemberRole;
use App\Models\Team;
use App\Models\User;

dataset('team abilities by role', [
    'view' => ['view', ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true]],
    'update' => ['update', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'archive' => ['archive', ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false]],
    'restore' => ['restore', ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false]],
    'delete' => ['delete', ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false]],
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
})->with(['view', 'update', 'archive', 'restore', 'delete', 'invite', 'manageMembers', 'createProject', 'transferOwnership', 'leave']);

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

    expect($owner->can('update', $team))->toBeTrue()
        ->and($owner->can('leave', $team))->toBeFalse();
});

describe('Q22: admins are managed by the owner only', function () {
    it('lets only the owner invite as admin, and nobody invite as owner', function () {
        $expected = [
            'owner' => ['owner' => false, 'admin' => true, 'member' => true, 'viewer' => true],
            'admin' => ['owner' => false, 'admin' => false, 'member' => true, 'viewer' => true],
            'member' => ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false],
            'viewer' => ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false],
        ];

        foreach ($expected as $actorRole => $perInvitedRole) {
            [$team, $actor] = teamWithMember($actorRole);

            foreach ($perInvitedRole as $invitedRole => $allowed) {
                expect($actor->can('invite', [$team, MemberRole::from($invitedRole)]))
                    ->toBe($allowed, "{$actorRole} invites {$invitedRole}");
            }
        }
    });

    it('stops an admin from touching other admins', function () {
        [$team] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $otherAdmin] = teamWithMember('admin', $team);

        expect($admin->can('removeMember', [$team, $otherAdmin]))->toBeFalse()
            ->and($admin->can('changeRole', [$team, $otherAdmin]))->toBeFalse()
            ->and($admin->can('changeRole', [$team, $otherAdmin, MemberRole::Member]))->toBeFalse();
    });

    it('lets an admin move members and viewers between member and viewer only', function () {
        [$team] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $member] = teamWithMember('member', $team);
        [, $viewer] = teamWithMember('viewer', $team);

        expect($admin->can('changeRole', [$team, $member, MemberRole::Viewer]))->toBeTrue()
            ->and($admin->can('changeRole', [$team, $viewer, MemberRole::Member]))->toBeTrue()
            ->and($admin->can('changeRole', [$team, $member, MemberRole::Admin]))->toBeFalse()
            ->and($admin->can('changeRole', [$team, $viewer, MemberRole::Admin]))->toBeFalse()
            ->and($admin->can('changeRole', [$team, $member, MemberRole::Owner]))->toBeFalse();
    });

    it('lets the owner set any non-owner role and keeps the owner role for transfers', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $member] = teamWithMember('member', $team);

        expect($owner->can('changeRole', [$team, $member, MemberRole::Admin]))->toBeTrue()
            ->and($owner->can('changeRole', [$team, $admin, MemberRole::Member]))->toBeTrue()
            ->and($owner->can('changeRole', [$team, $admin, MemberRole::Viewer]))->toBeTrue()
            ->and($owner->can('changeRole', [$team, $member, MemberRole::Owner]))->toBeFalse();
    });

    it('lets the owner remove an admin', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);

        expect($owner->can('removeMember', [$team, $admin]))->toBeTrue();
    });

    it('limits ownership transfer to the owner and to existing members', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $member] = teamWithMember('member', $team);
        $outsider = User::factory()->create();

        expect($owner->can('transferOwnership', [$team, $admin]))->toBeTrue()
            ->and($owner->can('transferOwnership', [$team, $member]))->toBeTrue()
            ->and($owner->can('transferOwnership', [$team, $outsider]))->toBeFalse()
            ->and($owner->can('transferOwnership', [$team, $owner]))->toBeFalse()
            ->and($admin->can('transferOwnership', [$team, $member]))->toBeFalse()
            ->and($member->can('transferOwnership', [$team, $admin]))->toBeFalse();
    });
});
