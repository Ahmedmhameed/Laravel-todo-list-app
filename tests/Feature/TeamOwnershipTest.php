<?php

use App\Enums\MemberRole;
use App\Exceptions\LastOwnerException;
use App\Exceptions\OwnershipTransferException;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

function pivotRole(Team $team, User $user): ?string
{
    return DB::table('team_members')->where('team_id', $team->id)->where('user_id', $user->id)->value('role');
}

function ownerCount(Team $team): int
{
    return DB::table('team_members')->where('team_id', $team->id)->where('role', 'owner')->count();
}

/**
 * Invariant: the recorded owner is always one of the owner-role members.
 */
function expectOwnerIdInSync(Team $team): void
{
    $team->refresh();

    expect(pivotRole($team, User::findOrFail($team->owner_id)))->toBe('owner');
}

describe('ownership transfer', function () {
    it('makes an existing member the owner and the old owner an admin', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $successor] = teamWithMember('member', $team);

        app(TeamService::class)->transferOwnership($team, $successor, $owner);

        $team->refresh();

        expect($team->owner_id)->toBe($successor->id)
            ->and(pivotRole($team, $successor))->toBe('owner')
            ->and(pivotRole($team, $owner))->toBe('admin')
            ->and($team->roleFor($owner))->toBe(MemberRole::Admin)
            ->and($team->roleFor($successor))->toBe(MemberRole::Owner)
            ->and(ownerCount($team))->toBe(1);
    });

    it('works for any non-owner role', function (string $role) {
        [$team, $owner] = teamWithMember('owner');
        [, $successor] = teamWithMember($role, $team);

        app(TeamService::class)->transferOwnership($team, $successor, $owner);

        expectOwnerIdInSync($team);
        expect(ownerCount($team))->toBe(1);
    })->with(['admin', 'member', 'viewer']);

    it('defaults to the recorded owner as the old owner', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $successor] = teamWithMember('admin', $team);

        app(TeamService::class)->transferOwnership($team, $successor);

        expect(pivotRole($team, $owner))->toBe('admin')
            ->and($team->fresh()->owner_id)->toBe($successor->id);
    });

    it('gives a recorded owner without a pivot row an admin row', function () {
        $owner = User::factory()->create();
        $team = Team::factory()->create(['owner_id' => $owner->id]);
        [, $successor] = teamWithMember('member', $team);

        app(TeamService::class)->transferOwnership($team, $successor, $owner);

        expect(pivotRole($team, $owner))->toBe('admin');
        expectOwnerIdInSync($team);
    });

    it('leaves co-owners in place', function () {
        [$team, $first] = teamWithMember('owner');
        [, $second] = teamWithMember('owner', $team);
        [, $successor] = teamWithMember('member', $team);

        app(TeamService::class)->transferOwnership($team, $successor, $first);

        expect(pivotRole($team, $first))->toBe('admin')
            ->and(pivotRole($team, $second))->toBe('owner')
            ->and(ownerCount($team))->toBe(2);
        expectOwnerIdInSync($team);
    });

    it('refuses a successor who is not a member and changes nothing', function () {
        [$team, $owner] = teamWithMember('owner');
        $outsider = User::factory()->create();

        expect(fn () => app(TeamService::class)->transferOwnership($team, $outsider, $owner))
            ->toThrow(OwnershipTransferException::class);

        expect(pivotRole($team, $owner))->toBe('owner')
            ->and($team->fresh()->owner_id)->toBe($owner->id)
            ->and(DB::table('team_members')->where('user_id', $outsider->id)->exists())->toBeFalse();
    });

    it('refuses to transfer to oneself', function () {
        [$team, $owner] = teamWithMember('owner');

        expect(fn () => app(TeamService::class)->transferOwnership($team, $owner, $owner))
            ->toThrow(OwnershipTransferException::class);
    });

    it('refuses a transfer started by someone who is not an owner', function (string $role) {
        [$team] = teamWithMember('owner');
        [, $actor] = teamWithMember($role, $team);
        [, $successor] = teamWithMember('member', $team);

        expect(fn () => app(TeamService::class)->transferOwnership($team, $successor, $actor))
            ->toThrow(OwnershipTransferException::class);

        expect(pivotRole($team, $successor))->toBe('member');
    })->with(['admin', 'member', 'viewer']);

    it('changes the powers of both people', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $successor] = teamWithMember('member', $team);

        app(TeamService::class)->transferOwnership($team, $successor, $owner);
        $team->refresh();

        expect($owner->can('transferOwnership', $team))->toBeFalse()
            ->and($owner->can('leave', $team))->toBeTrue()
            ->and($owner->can('update', $team))->toBeTrue()
            ->and($successor->can('transferOwnership', $team))->toBeTrue()
            ->and($successor->can('leave', $team))->toBeFalse();

        $team->forceFill(['archived_at' => now()])->save();

        expect($owner->can('delete', $team))->toBeFalse()
            ->and($successor->can('delete', $team))->toBeTrue();
    });

    it('lets the old owner leave afterwards without tripping the last-owner guard', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $successor] = teamWithMember('member', $team);

        app(TeamService::class)->transferOwnership($team, $successor, $owner);
        app(TeamService::class)->leave($team->fresh(), $owner);

        expect(pivotRole($team, $owner))->toBeNull()
            ->and($team->fresh()->owner_id)->toBe($successor->id);
    });
});

describe('the team always keeps an owner and owner_id stays in sync', function () {
    it('after removing the recorded owner while another owner exists', function () {
        [$team, $first] = teamWithMember('owner');
        [, $second] = teamWithMember('owner', $team);

        app(TeamService::class)->removeMember($team, $first);

        expect(ownerCount($team))->toBe(1);
        expectOwnerIdInSync($team);
    });

    it('after demoting the recorded owner while another owner exists', function () {
        [$team, $first] = teamWithMember('owner');
        [, $second] = teamWithMember('owner', $team);

        app(TeamService::class)->updateMemberRole($team, $first, 'admin');

        expect(ownerCount($team))->toBe(1);
        expectOwnerIdInSync($team);
    });

    it('never lets the last owner go through any service path', function () {
        [$team, $owner] = teamWithMember('owner');
        $service = app(TeamService::class);

        expect(fn () => $service->removeMember($team, $owner))->toThrow(LastOwnerException::class)
            ->and(fn () => $service->leave($team, $owner))->toThrow(LastOwnerException::class)
            ->and(fn () => $service->updateMemberRole($team, $owner, 'admin'))->toThrow(LastOwnerException::class);

        expect(ownerCount($team))->toBe(1);
        expectOwnerIdInSync($team);
    });

    it('keeps exactly one owner through a chain of transfers', function () {
        [$team, $first] = teamWithMember('owner');
        [, $second] = teamWithMember('member', $team);
        [, $third] = teamWithMember('viewer', $team);
        $service = app(TeamService::class);

        $service->transferOwnership($team, $second, $first);
        $service->transferOwnership($team->fresh(), $third, $second);
        $service->transferOwnership($team->fresh(), $first, $third);

        expect(ownerCount($team))->toBe(1)
            ->and(pivotRole($team, $first))->toBe('owner')
            ->and(pivotRole($team, $second))->toBe('admin')
            ->and(pivotRole($team, $third))->toBe('admin');
        expectOwnerIdInSync($team);
    });
});

describe('the service applies the same rules when it knows the actor', function () {
    it('lets only the owner add an admin', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        $newcomer = User::factory()->create();

        expect(fn () => app(TeamService::class)->addMember($team, $newcomer, 'admin', $admin))->toThrow(AuthorizationException::class);
        expect(pivotRole($team, $newcomer))->toBeNull();

        app(TeamService::class)->addMember($team, $newcomer, 'admin', $owner);
        expect(pivotRole($team, $newcomer))->toBe('admin');
    });

    it('lets an admin add members and viewers', function () {
        [$team] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        $member = User::factory()->create();
        $viewer = User::factory()->create();

        app(TeamService::class)->addMember($team, $member, 'member', $admin);
        app(TeamService::class)->addMember($team, $viewer, 'viewer', $admin);

        expect(pivotRole($team, $member))->toBe('member')
            ->and(pivotRole($team, $viewer))->toBe('viewer');
    });

    it('refuses an admin who changes or removes another admin', function () {
        [$team] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $otherAdmin] = teamWithMember('admin', $team);
        $service = app(TeamService::class);

        expect(fn () => $service->updateMemberRole($team, $otherAdmin, 'member', $admin))->toThrow(AuthorizationException::class)
            ->and(fn () => $service->removeMember($team, $otherAdmin, $admin))->toThrow(AuthorizationException::class);

        expect(pivotRole($team, $otherAdmin))->toBe('admin');
    });

    it('refuses an admin who promotes someone to admin or owner', function (string $role) {
        [$team] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        [, $member] = teamWithMember('member', $team);

        expect(fn () => app(TeamService::class)->updateMemberRole($team, $member, $role, $admin))->toThrow(AuthorizationException::class);

        expect(pivotRole($team, $member))->toBe('member');
    })->with(['admin', 'owner']);

    it('lets the owner promote, demote and remove admins', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $member] = teamWithMember('member', $team);
        $service = app(TeamService::class);

        $service->updateMemberRole($team, $member, 'admin', $owner);
        expect(pivotRole($team, $member))->toBe('admin');

        $service->updateMemberRole($team, $member, 'viewer', $owner);
        expect(pivotRole($team, $member))->toBe('viewer');

        $service->updateMemberRole($team, $member, 'admin', $owner);
        $service->removeMember($team, $member, $owner);
        expect(pivotRole($team, $member))->toBeNull();
    });

    it('does not make owners through role changes, only through a transfer', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $member] = teamWithMember('member', $team);

        expect(fn () => app(TeamService::class)->updateMemberRole($team, $member, 'owner', $owner))->toThrow(AuthorizationException::class);
    });

    it('lets only the owner invite an admin and never invites an owner', function () {
        [$team, $owner] = teamWithMember('owner');
        [, $admin] = teamWithMember('admin', $team);
        $service = app(TeamService::class);

        expect(fn () => $service->invite($team, 'a@example.com', $admin, 'admin'))->toThrow(AuthorizationException::class)
            ->and(fn () => $service->invite($team, 'b@example.com', $owner, 'owner'))->toThrow(AuthorizationException::class)
            ->and(fn () => $service->invite($team, 'c@example.com', null, 'owner'))->toThrow(InvalidArgumentException::class);

        $service->invite($team, 'd@example.com', $admin, 'member');
        $service->invite($team, 'e@example.com', $owner, 'admin');

        expect(DB::table('invitations')->pluck('email')->sort()->values()->all())->toBe(['d@example.com', 'e@example.com']);
    });

    it('refuses members and viewers who try to manage anyone', function (string $role) {
        [$team] = teamWithMember('owner');
        [, $actor] = teamWithMember($role, $team);
        [, $target] = teamWithMember('member', $team);
        $service = app(TeamService::class);

        expect(fn () => $service->removeMember($team, $target, $actor))->toThrow(AuthorizationException::class)
            ->and(fn () => $service->updateMemberRole($team, $target, 'viewer', $actor))->toThrow(AuthorizationException::class)
            ->and(fn () => $service->invite($team, 'x@example.com', $actor, 'member'))->toThrow(AuthorizationException::class);
    })->with(['member', 'viewer']);
});
