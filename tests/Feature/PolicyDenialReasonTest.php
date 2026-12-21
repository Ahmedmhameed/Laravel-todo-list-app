<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

/**
 * Q26: the reason shown next to a disabled control is the message of the policy result,
 * and every message lives in DenialReason, so the wording cannot drift between screens.
 */
function inspectAbility(User $user, string $ability, mixed $target): Response
{
    return Gate::forUser($user)->inspect($ability, $target);
}

it('keeps every reason text in one enum and makes them all distinct and non-empty', function () {
    $messages = collect(DenialReason::cases())->map(fn (DenialReason $reason): string => $reason->message());

    expect($messages->every(fn (string $message): bool => $message !== ''))->toBeTrue()
        ->and($messages->unique()->count())->toBe($messages->count());
});

it('returns no message when the policy allows', function () {
    [$team, $owner] = teamWithMember('owner');

    $response = inspectAbility($owner, 'update', $team);

    expect($response->allowed())->toBeTrue()->and($response->message())->toBeNull();
});

describe('team', function () {
    it('names the missing role', function (string $role) {
        [$team, $user] = teamWithMember($role);

        expect(inspectAbility($user, 'update', $team)->message())->toBe(DenialReason::NeedsManager->message())
            ->and(inspectAbility($user, 'archive', $team)->message())->toBe(DenialReason::NeedsManager->message());
    })->with(['member', 'viewer']);

    it('names a viewer on createProject', function () {
        [$team, $viewer] = teamWithMember('viewer');

        expect(inspectAbility($viewer, 'createProject', $team)->message())->toBe(DenialReason::ViewerReadOnly->message());
    });

    it('says the team is archived for every write, whatever the role (Q27)', function (string $role, string $ability) {
        [$team, $user] = teamWithMember($role, Team::factory()->create(['archived_at' => now()]));

        expect(inspectAbility($user, $ability, $team)->message())->toBe(DenialReason::TeamArchived->message());
    })->with(['owner', 'admin', 'member', 'viewer'])->with(['update', 'archive', 'createProject']);

    it('says to archive first before a hard delete, and who may delete', function () {
        [$team, $owner] = teamWithMember('owner');
        expect(inspectAbility($owner, 'delete', $team)->message())->toBe(DenialReason::ArchiveFirst->message());

        $team->forceFill(['archived_at' => now()])->save();
        [, $admin] = teamWithMember('admin', $team->fresh());

        expect(inspectAbility($admin, 'delete', $team->fresh())->message())->toBe(DenialReason::OwnerOnlyDeletes->message())
            ->and(inspectAbility($owner, 'delete', $team->fresh())->allowed())->toBeTrue();
    });

    it('says restore needs an archived team', function () {
        [$team, $owner] = teamWithMember('owner');

        expect(inspectAbility($owner, 'restore', $team)->message())->toBe(DenialReason::NotArchived->message());
    });
});

describe('project', function () {
    it('says a viewer on the project has read-only access', function () {
        [$project, $viewer] = projectWithMember('viewer');

        expect(inspectAbility($viewer, 'createTask', $project)->message())->toBe(DenialReason::ViewerReadOnly->message())
            ->and(inspectAbility($viewer, 'update', $project)->message())->toBe(DenialReason::NeedsManager->message());
    });

    it('says the project is archived for every write (Q27)', function (string $role, string $ability) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

        expect(inspectAbility($user, $ability, $project)->message())->toBe(DenialReason::ProjectArchived->message());
    })->with(['owner', 'admin', 'member', 'viewer'])->with(['update', 'archive', 'manageMembers', 'createTask']);

    it('says the team is archived when the project is frozen by its team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $owner] = projectWithMember('owner', Project::factory()->create(['team_id' => $team->id]));

        expect(inspectAbility($owner, 'update', $project)->message())->toBe(DenialReason::ProjectTeamArchived->message())
            ->and(inspectAbility($owner, 'createTask', $project)->message())->toBe(DenialReason::ProjectTeamArchived->message())
            ->and(inspectAbility($owner, 'delete', $project)->message())->toBe(DenialReason::ArchiveFirst->message());
    });

    it('asks to archive first, then limits restore and delete to managers', function () {
        [$project, $owner] = projectWithMember('owner');

        expect(inspectAbility($owner, 'delete', $project)->message())->toBe(DenialReason::ArchiveFirst->message())
            ->and(inspectAbility($owner, 'restore', $project)->message())->toBe(DenialReason::NotArchived->message());

        $project->forceFill(['archived_at' => now()])->save();
        [, $member] = projectWithMember('member', $project->fresh());

        expect(inspectAbility($member, 'delete', $project->fresh())->message())->toBe(DenialReason::NeedsManager->message())
            ->and(inspectAbility($owner, 'delete', $project->fresh())->allowed())->toBeTrue();
    });
});

describe('task', function () {
    it('says a viewer is read-only and a member only deletes their own tasks', function () {
        [$project, $viewer] = projectWithMember('viewer');
        [, $member] = projectWithMember('member', $project);
        $task = projectTask($project);

        expect(inspectAbility($viewer, 'update', $task)->message())->toBe(DenialReason::ViewerReadOnly->message())
            ->and(inspectAbility($viewer, 'delete', $task)->message())->toBe(DenialReason::ViewerReadOnly->message())
            ->and(inspectAbility($member, 'delete', $task)->message())->toBe(DenialReason::MemberOwnTasksOnly->message())
            ->and(inspectAbility($member, 'update', $task)->allowed())->toBeTrue();
    });

    it('says the creator only for independent tasks of someone else', function () {
        $task = Task::factory()->personal()->create();

        expect(inspectAbility(User::factory()->create(), 'update', $task)->message())->toBe(DenialReason::CreatorOnly->message());
    });

    it('says the project or its team is archived (Q27)', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $task = projectTask($project, $owner);

        expect(inspectAbility($owner, 'update', $task)->message())->toBe(DenialReason::ProjectArchived->message())
            ->and(inspectAbility($owner, 'delete', $task)->message())->toBe(DenialReason::ProjectArchived->message());

        $team = Team::factory()->create(['archived_at' => now()]);
        [$inFrozenTeam, $teamOwner] = projectWithMember('owner', Project::factory()->create(['team_id' => $team->id]));

        expect(inspectAbility($teamOwner, 'update', projectTask($inFrozenTeam, $teamOwner))->message())->toBe(DenialReason::ProjectTeamArchived->message());
    });
});
