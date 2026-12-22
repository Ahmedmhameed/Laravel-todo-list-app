<?php

use App\Enums\MemberRole;
use App\Exceptions\LastOwnerException;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssignmentsCancelled;
use App\Services\TeamService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => Notification::fake());

/**
 * @return array{0: Team, 1: User, 2: Project}
 */
function soleOwnerTeam(): array
{
    [$team, $owner] = teamWithMember('owner');
    $project = Project::factory()->create(['team_id' => $team->id]);
    projectWithMember('owner', $project, $owner);
    $task = projectTask($project, User::factory()->create());
    $task->assignees()->attach($owner->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);

    return [$team, $owner, $project];
}

it('refuses to remove the only owner and changes nothing', function () {
    [$team, $owner, $project] = soleOwnerTeam();

    expect(fn () => app(TeamService::class)->removeMember($team, $owner))->toThrow(LastOwnerException::class);

    expect($team->members()->where('users.id', $owner->id)->exists())->toBeTrue()
        ->and($project->members()->where('users.id', $owner->id)->exists())->toBeTrue()
        ->and(DB::table('task_assignments')->where('user_id', $owner->id)->count())->toBe(1)
        ->and($team->fresh()->owner_id)->toBe($owner->id);
    Notification::assertNothingSent();
});

it('refuses a leave by the only owner and changes nothing', function () {
    [$team, $owner, $project] = soleOwnerTeam();

    expect(fn () => app(TeamService::class)->leave($team, $owner))->toThrow(LastOwnerException::class);

    expect($team->members()->where('users.id', $owner->id)->exists())->toBeTrue()
        ->and($project->members()->where('users.id', $owner->id)->exists())->toBeTrue()
        ->and(DB::table('task_assignments')->where('user_id', $owner->id)->count())->toBe(1);
    Notification::assertNotSentTo($owner, TaskAssignmentsCancelled::class);
});

it('counts teams.owner_id as an owner even without a pivot row', function () {
    $owner = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $owner->id]);

    expect(fn () => app(TeamService::class)->removeMember($team, $owner))->toThrow(LastOwnerException::class);
});

it('is a domain exception', function () {
    expect((new ReflectionClass(LastOwnerException::class))->isSubclassOf(DomainException::class))->toBeTrue();
});

it('removes one of two owners', function () {
    [$team, $first] = teamWithMember('owner');
    [, $second] = teamWithMember('owner', $team);

    app(TeamService::class)->removeMember($team, $second);

    expect($team->members()->where('users.id', $second->id)->exists())->toBeFalse()
        ->and($team->roleFor($first))->toBe(MemberRole::Owner);
});

it('lets one of two owners leave', function () {
    [$team, $first] = teamWithMember('owner');
    [, $second] = teamWithMember('owner', $team);

    app(TeamService::class)->leave($team, $first);

    expect($team->members()->where('users.id', $first->id)->exists())->toBeFalse()
        ->and($team->fresh()->roleFor($second))->toBe(MemberRole::Owner);
});

it('hands teams.owner_id to another owner when the recorded owner goes', function () {
    [$team, $first] = teamWithMember('owner');
    [, $second] = teamWithMember('owner', $team);

    app(TeamService::class)->removeMember($team, $first);

    $team->refresh();

    expect($team->owner_id)->toBe($second->id)
        ->and($team->roleFor($first))->toBeNull()
        ->and($team->roleFor($second))->toBe(MemberRole::Owner);
});

it('still removes ordinary members and viewers', function (string $role) {
    [$team] = teamWithMember('owner');
    [, $person] = teamWithMember($role, $team);

    app(TeamService::class)->removeMember($team, $person);

    expect($team->members()->where('users.id', $person->id)->exists())->toBeFalse();
})->with(['admin', 'member', 'viewer']);

it('refuses to demote the only owner', function (string $role) {
    [$team, $owner] = teamWithMember('owner');

    expect(fn () => app(TeamService::class)->updateMemberRole($team, $owner, $role))->toThrow(LastOwnerException::class);

    expect($team->roleFor($owner))->toBe(MemberRole::Owner);
})->with(['admin', 'member', 'viewer']);

it('demotes one of two owners', function () {
    [$team] = teamWithMember('owner');
    [, $second] = teamWithMember('owner', $team);

    app(TeamService::class)->updateMemberRole($team, $second, 'admin');

    expect($team->members()->where('users.id', $second->id)->first()->pivot->getAttribute('role'))->toBe('admin');
});

it('allows promotions and a no-op owner update on the only owner', function () {
    [$team, $owner] = teamWithMember('owner');
    [, $member] = teamWithMember('member', $team);

    app(TeamService::class)->updateMemberRole($team, $owner, 'owner');
    app(TeamService::class)->updateMemberRole($team, $member, 'admin');

    expect($team->roleFor($owner))->toBe(MemberRole::Owner)
        ->and($team->members()->where('users.id', $member->id)->first()->pivot->getAttribute('role'))->toBe('admin');
});
