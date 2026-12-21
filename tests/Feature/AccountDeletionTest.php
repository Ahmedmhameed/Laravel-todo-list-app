<?php

use App\Exceptions\AccountDeletionBlockedException;
use App\Exceptions\UnconfirmedAccountDeletionException;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;

/**
 * Delete the account with the confirmation the user would be shown.
 */
function deleteAccountConfirmed(User $user): void
{
    $service = app(UserService::class);

    $service->deleteAccount($user, $service->deletionImpact($user)->asConfirmation());
}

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

        expect(fn () => app(UserService::class)->deleteAccount($user, []))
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
            app(UserService::class)->deleteAccount($user, []);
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

        expect(fn () => app(UserService::class)->deleteAccount($user, []))->toThrow(AccountDeletionBlockedException::class);
    });

    it('succeeds after the ownership was transferred', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id]), $user);
        [, $successor] = teamWithMember('member', $team);
        $project = Project::factory()->create(['team_id' => $team->id]);
        $task = projectTask($project, $user);

        app(TeamService::class)->transferOwnership($team, $successor, $user);
        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

        expect($project->fresh()->created_by)->toBe($owner->id)
            ->and($task->fresh())->not->toBeNull();
    });

    it('reassigns tasks of an archived team too', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $user);
        app(TeamService::class)->archive($team);

        deleteAccountConfirmed($user);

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

        deleteAccountConfirmed($user);

        expect(DB::table('task_assignments')->where('user_id', $user->id)->count())->toBe(0)
            ->and(DB::table('task_assignments')->where('user_id', $owner->id)->count())->toBe(1)
            ->and(Task::withTrashed()->whereKey([$inTeam->id, $trashed->id, $independent->id])->count())->toBe(3);
    });

    it('removes the user from teams and projects', function () {
        $user = User::factory()->create();
        [$team, $project] = teamWithProjectAndMember($user);
        projectWithMember('member', $project, $user);

        deleteAccountConfirmed($user);

        expect(DB::table('team_members')->where('user_id', $user->id)->count())->toBe(0)
            ->and(DB::table('project_members')->where('user_id', $user->id)->count())->toBe(0);
    });
});

/**
 * Independent tasks of the user: 2 tasks, 3 subtasks (one nested, one by someone else, one trashed)
 * and a trashed task. Counts: 3 tasks, 3 subtasks, 2 of them trashed.
 *
 * @return array{user: User, tasks: array<int, Task>, other: Task}
 */
function userWithIndependentTasks(): array
{
    $user = User::factory()->create();
    $first = Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Buy milk']);
    $second = Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Tax return']);
    $trashed = Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Old idea']);
    $sub = Task::factory()->personal()->create(['user_id' => $user->id, 'parent_task_id' => $first->id]);
    Task::factory()->personal()->create(['user_id' => $user->id, 'parent_task_id' => $sub->id]);
    $trashedSub = Task::factory()->personal()->create(['user_id' => User::factory()->create()->id, 'parent_task_id' => $second->id]);
    $trashedSub->delete();
    $trashed->delete();
    $other = Task::factory()->personal()->create();

    return ['user' => $user, 'tasks' => [$first, $second, $trashed, $sub, $trashedSub], 'other' => $other];
}

describe('independent tasks (Q23)', function () {
    it('lists them with their counts, trashed ones included', function () {
        ['user' => $user] = userWithIndependentTasks();

        $impact = app(UserService::class)->deletionImpact($user);

        expect($impact->independent->tasks)->toBe(3)
            ->and($impact->independent->subtasks)->toBe(3)
            ->and($impact->independent->trashed)->toBe(2)
            ->and($impact->independentTaskTitles)->toEqualCanonicalizing(['Buy milk', 'Tax return', 'Old idea'])
            ->and($impact->message())->toContain('3 independent tasks')->toContain('3 subtasks')->toContain('Buy milk');
    });

    it('does not count team tasks, other people\'s tasks or its own team tasks', function () {
        $user = User::factory()->create();
        [, $project] = teamWithProjectAndMember($user);
        projectTask($project, $user);
        Task::factory()->personal()->create();

        $impact = app(UserService::class)->deletionImpact($user);

        expect($impact->independent->total())->toBe(0)->and($impact->independentTaskTitles)->toBe([]);
    });

    it('deletes them with their subtasks, trashed ones too, after the counts are confirmed', function () {
        ['user' => $user, 'tasks' => $tasks, 'other' => $other] = userWithIndependentTasks();
        $assigned = $tasks[0];
        $assigned->assignees()->attach($other->user_id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

        deleteAccountConfirmed($user);

        expect(User::find($user->id))->toBeNull()
            ->and(Task::withTrashed()->whereKey(collect($tasks)->pluck('id'))->count())->toBe(0)
            ->and(Task::withTrashed()->where('user_id', $user->id)->count())->toBe(0)
            ->and(Task::find($other->id))->not->toBeNull()
            ->and(DB::table('task_assignments')->where('task_id', $assigned->id)->count())->toBe(0);
    });

    it('refuses without counts and changes nothing', function () {
        ['user' => $user, 'tasks' => $tasks] = userWithIndependentTasks();

        expect(fn () => app(UserService::class)->deleteAccount($user, []))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(User::find($user->id))->not->toBeNull()
            ->and(Task::withTrashed()->whereKey(collect($tasks)->pluck('id'))->count())->toBe(5);
    });

    it('refuses wrong, partial or non-numeric counts', function (array $confirmation) {
        ['user' => $user, 'tasks' => $tasks] = userWithIndependentTasks();

        expect(fn () => app(UserService::class)->deleteAccount($user, $confirmation))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(User::find($user->id))->not->toBeNull()
            ->and(Task::withTrashed()->whereKey(collect($tasks)->pluck('id'))->count())->toBe(5);
    })->with([
        'wrong tasks' => [['independent' => ['tasks' => 2, 'subtasks' => 3]]],
        'wrong subtasks' => [['independent' => ['tasks' => 3, 'subtasks' => 2]]],
        'missing subtasks' => [['independent' => ['tasks' => 3]]],
        'not numbers' => [['independent' => ['tasks' => 'three', 'subtasks' => 'three']]],
        'flat shape' => [['tasks' => 3, 'subtasks' => 3]],
    ]);

    it('refuses stale counts after a task was added', function () {
        ['user' => $user] = userWithIndependentTasks();
        $confirmation = app(UserService::class)->deletionImpact($user)->asConfirmation();
        Task::factory()->personal()->create(['user_id' => $user->id]);

        expect(fn () => app(UserService::class)->deleteAccount($user, $confirmation))
            ->toThrow(UnconfirmedAccountDeletionException::class, '4 independent tasks');

        expect(User::find($user->id))->not->toBeNull();
    });

    it('still asks for the zero counts when there is nothing to delete', function () {
        $user = User::factory()->create();

        expect(fn () => app(UserService::class)->deleteAccount($user, []))->toThrow(UnconfirmedAccountDeletionException::class);

        deleteAccountConfirmed($user);

        expect(User::find($user->id))->toBeNull();
    });

    it('rolls everything back when the confirmation is wrong, team tasks included', function () {
        $user = User::factory()->create();
        [$team, $project] = teamWithProjectAndMember($user);
        $teamTask = projectTask($project, $user);
        Task::factory()->personal()->create(['user_id' => $user->id]);

        expect(fn () => app(UserService::class)->deleteAccount($user, ['independent' => ['tasks' => 0, 'subtasks' => 0]]))
            ->toThrow(UnconfirmedAccountDeletionException::class);

        expect($teamTask->fresh()->user_id)->toBe($user->id)
            ->and($team->members()->where('users.id', $user->id)->exists())->toBeTrue();
    });
});
