<?php

use App\Models\User;

/**
 * Expected result of "actor removes / re-roles target" for every actor role against every target role.
 */
dataset('member management matrix', function () {
    $roles = ['owner', 'admin', 'member', 'viewer'];
    $allowed = [
        'owner' => ['owner' => true, 'admin' => true, 'member' => true, 'viewer' => true],
        'admin' => ['owner' => false, 'admin' => false, 'member' => true, 'viewer' => true],
        'member' => ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false],
        'viewer' => ['owner' => false, 'admin' => false, 'member' => false, 'viewer' => false],
    ];

    foreach ($roles as $actorRole) {
        foreach ($roles as $targetRole) {
            yield "{$actorRole} acts on {$targetRole}" => [$actorRole, $targetRole, $allowed[$actorRole][$targetRole]];
        }
    }
});

it('applies the member management matrix', function (string $actorRole, string $targetRole, bool $expected) {
    [$team, $actor] = teamWithMember($actorRole);
    [, $target] = teamWithMember($targetRole, $team);

    expect($actor->can('removeMember', [$team, $target]))->toBe($expected)
        ->and($actor->can('changeRole', [$team, $target]))->toBe($expected);
})->with('member management matrix');

it('never lets anyone act on themself', function (string $role) {
    [$team, $actor] = teamWithMember($role);

    expect($actor->can('removeMember', [$team, $actor]))->toBeFalse()
        ->and($actor->can('changeRole', [$team, $actor]))->toBeFalse();
})->with(['owner', 'admin', 'member', 'viewer']);

it('refuses to act on someone who is not in the team', function () {
    [$team, $owner] = teamWithMember('owner');
    $outsider = User::factory()->create();

    expect($owner->can('removeMember', [$team, $outsider]))->toBeFalse()
        ->and($owner->can('changeRole', [$team, $outsider]))->toBeFalse();
});
