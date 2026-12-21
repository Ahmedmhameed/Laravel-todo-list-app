<?php

use App\Exceptions\AccountDeletionBlockedException;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;

/**
 * A team owned by someone else with the user as a plain member.
 *
 * @return array{0: Team, 1: Project, 2: User}
 */
function teamWithProjectAndMember(User $member, string $role = 'member'): array
{
    $team = Team::factory()->create();
    teamWithMember('owner', $team, $team->owner);
    teamWithMember($role, $team, $member);
    $project = Project::factory()->create(['team_id' => $team->id]);

    return [$team, $project, $team->owner];
}

describe('blocked case (Q23)', function () {
    it('refuses to delete the only owner of a team that has other members and changes nothing', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id]), $user);
        teamWithMember('member', $team);
        $project = Project::factory()->create(['team_id' => $team->id]);
        $task = projectTask($project, $user);
        $task->assignees()->attach($user->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

        expect(fn () => app(UserService::class)->deleteAccount($user))
            ->toThrow(AccountDeletionBlockedException::class, $team->name);

        expect(User::find($user->id))->not->toBeNull()
            ->and($task->fresh()->user_id)->toBe($user->id)
            ->and($team->fresh()->owner_id)->toBe($user->id)
            ->and(DB::table('task_assignments')->where('user_id', $user->id)->count())->toBe(1)
            ->and($team->members()->count())->toBe(2);
    });

    it('names every blocking team', function () {
        $user = User::factory()->create();

        foreach (['Alpha', 'Beta'] as $name) {
            [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'name' => $name]), $user);
            teamWithMember('member', $team);
        }

        $exception = null;

        try {
            app(UserService::class)->deleteAccount($user);
        } catch (AccountDeletionBlockedException $caught) {
            $exception = $caught;
        }

        expect($exception->teamNames)->toBe(['Alpha', 'Beta'])
            ->and($exception->getMessage())->toContain('Alpha')->toContain('Beta')->toContain('Transfer ownership');
    });

    it('also blocks when the team is archived', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'archived_at' => now()]), $user);
        teamWithMember('member', $team);

        expect(fn () => app(UserService::class)->deleteAccount($user))->toThrow(AccountDeletionBlockedException::class);
    });

    it('succeeds after the ownership was transferred', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id]), $user);
        [, $successor] = teamWithMember('member', $team);
        $project = Project::factory()->create(['team_id' => $team->id]);
        $task = projectTask($project, $user);

        app(TeamService::class)->transferOwnership($team, $successor, $user);
        app(UserService::class)->deleteAccount($user);

        expect(User::find($user->id))->toBeNull()
            ->and($team->fresh()->owner_id)->toBe($successor->id)
            ->and($task->fresh()->user_id)->toBe($successor->id)
            ->and($team->members()->pluck('users.id')->all())->toBe([$successor->id]);
    });

    it('does not block a co-owner and hands the recorded ownership to the other owner', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id]), $user);
        [, $coOwner] = teamWithMember('owner', $team);
        $task = projectTask(Project::factory()->create(['team_id' => $team->id]), $user);

        app(UserService::class)->deleteAccount($user);

        expect(User::find($user->id))->toBeNull()
            ->and($team->fresh()->owner_id)->toBe($coOwner->id)
            ->and($task->fresh()->user_id)->toBe($coOwner->id);
    });
});

describe('team reassignment (Q23)', function () {
    it('moves tasks created in team projects to the team owner, trashed and subtasks included', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $user);
        $sub = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $task->id, 'user_id' => $user->id]);
        $trashed = projectTask($project, $user);
        $trashed->delete();
        $someoneElses = projectTask($project, $owner);

        app(UserService::class)->deleteAccount($user);

        expect(Task::withTrashed()->whereKey([$task->id, $sub->id, $trashed->id])->pluck('user_id')->unique()->all())->toBe([$owner->id])
            ->and($sub->fresh()->parent_task_id)->toBe($task->id)
            ->and(Task::withTrashed()->find($trashed->id)->trashed())->toBeTrue()
            ->and($someoneElses->fresh()->user_id)->toBe($owner->id);
    });

    it('sends each task to the owner of its own team', function () {
        $user = User::factory()->create();
        [, $firstProject, $firstOwner] = teamWithProjectAndMember($user);
        [, $secondProject, $secondOwner] = teamWithProjectAndMember($user);
        $first = projectTask($firstProject, $user);
        $second = projectTask($secondProject, $user);

        app(UserService::class)->deleteAccount($user);

        expect($first->fresh()->user_id)->toBe($firstOwner->id)
            ->and($second->fresh()->user_id)->toBe($secondOwner->id);
    });

    it('keeps the tasks with their comments, checklists and others assignments', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $colleague = User::factory()->create();
        teamWithMember('member', $team, $colleague);
        $task = projectTask($project, $user);
        $task->assignees()->attach($colleague->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

        app(UserService::class)->deleteAccount($user);

        $assignment = DB::table('task_assignments')->where('task_id', $task->id)->first();

        expect($task->fresh())->not->toBeNull()
            ->and($assignment->user_id)->toBe($colleague->id)
            ->and($assignment->assigned_by)->toBe($owner->id);
    });

    it('hands over projects the user created, so they and their tasks survive', function () {
        $user = User::factory()->create();
        [$team, , $owner] = teamWithProjectAndMember($user);
        $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
        $task = projectTask($project, $owner);

        app(UserService::class)->deleteAccount($user);

        expect($project->fresh()->created_by)->toBe($owner->id)
            ->and($task->fresh())->not->toBeNull();
    });

    it('reassigns tasks of an archived team too', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $user);
        app(TeamService::class)->archive($team);

        app(UserService::class)->deleteAccount($user);

        expect($task->fresh()->user_id)->toBe($owner->id)
            ->and($team->fresh()->isArchived())->toBeTrue();
    });
});

describe('assignments (Q23)', function () {
    it('removes the user\'s assignments everywhere and leaves the tasks in place', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $inTeam = projectTask($project, $owner);
        $trashed = projectTask($project, $owner);
        $trashed->delete();
        $independent = Task::factory()->personal()->create();
        $other = projectTask($project, $owner);

        foreach ([$inTeam, $trashed, $independent] as $task) {
            $task->assignees()->attach($user->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);
        }

        $other->assignees()->attach($owner->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);

        app(UserService::class)->deleteAccount($user);

        expect(DB::table('task_assignments')->where('user_id', $user->id)->count())->toBe(0)
            ->and(DB::table('task_assignments')->where('user_id', $owner->id)->count())->toBe(1)
            ->and(Task::withTrashed()->whereKey([$inTeam->id, $trashed->id, $independent->id])->count())->toBe(3);
    });

    it('removes the user from teams and projects', function () {
        $user = User::factory()->create();
        [$team, $project] = teamWithProjectAndMember($user);
        projectWithMember('member', $project, $user);

        app(UserService::class)->deleteAccount($user);

        expect(DB::table('team_members')->where('user_id', $user->id)->count())->toBe(0)
            ->and(DB::table('project_members')->where('user_id', $user->id)->count())->toBe(0);
    });
});
