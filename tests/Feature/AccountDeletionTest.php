<?php

use App\Exceptions\AccountDeletionBlockedException;
use App\Exceptions\UnconfirmedAccountDeletionException;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskWatcher;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskCommented;
use App\Services\NotificationDispatcher;
use App\Services\TeamService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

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

/**
 * A team only the user belongs to: 2 projects, 2 tasks (one by a former member), a subtask and a trashed task,
 * so the exact counts are 3 tasks and 1 subtask, 1 of them trashed.
 *
 * @return array{team: Team, user: User, tasks: array<int, Task>}
 */
function soloTeamOf(User $user, bool $archived = false): array
{
    $team = Team::factory()->create(['owner_id' => $user->id, 'archived_at' => $archived ? now() : null]);
    teamWithMember('owner', $team, $user);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
    $formerMember = User::factory()->create();
    $mine = projectTask($project, $user);
    $theirs = projectTask($project, $formerMember);
    $sub = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $mine->id, 'user_id' => $user->id]);
    $trashed = projectTask($project, $user);
    $trashed->delete();
    Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);

    return ['team' => $team, 'user' => $user, 'tasks' => [$mine, $theirs, $sub, $trashed]];
}

describe('sole owner with no other members (G3)', function () {
    it('lists the team with its counts', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);

        $impact = app(UserService::class)->deletionImpact($user);

        expect($impact->soloTeams)->toHaveCount(1)
            ->and($impact->soloTeams[0]['id'])->toBe($team->id)
            ->and($impact->soloTeams[0]['impact']->tasks)->toBe(3)
            ->and($impact->soloTeams[0]['impact']->subtasks)->toBe(1)
            ->and($impact->soloTeams[0]['impact']->trashed)->toBe(1)
            ->and($impact->independent->total())->toBe(0)
            ->and($impact->asConfirmation()['teams'])->toBe([$team->id => ['tasks' => 3, 'subtasks' => 1]])
            ->and($impact->message())->toContain($team->name)->toContain('3 tasks');
    });

    it('archives the team and hard deletes it with everything in it, not blocking the user', function () {
        $user = User::factory()->create();
        ['team' => $team, 'tasks' => $tasks] = soloTeamOf($user);

        deleteAccountConfirmed($user);

        expect(User::find($user->id))->toBeNull()
            ->and(Team::find($team->id))->toBeNull()
            ->and(Project::where('team_id', $team->id)->count())->toBe(0)
            ->and(Task::withTrashed()->whereKey(collect($tasks)->pluck('id'))->count())->toBe(0)
            ->and(DB::table('team_members')->where('team_id', $team->id)->count())->toBe(0);
    });

    it('deletes an already archived team the same way', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user, archived: true);

        deleteAccountConfirmed($user);

        expect(Team::find($team->id))->toBeNull()->and(User::find($user->id))->toBeNull();
    });

    it('goes through TeamService::delete, so the team really was archived first', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);
        $archivedWhenDeleted = null;
        Team::deleting(function (Team $deleting) use (&$archivedWhenDeleted): void {
            $archivedWhenDeleted = $deleting->isArchived();
        });

        deleteAccountConfirmed($user);

        expect($archivedWhenDeleted)->toBeTrue();
    });

    it('refuses without the team counts and changes nothing, the team stays unarchived', function () {
        $user = User::factory()->create();
        ['team' => $team, 'tasks' => $tasks] = soloTeamOf($user);

        expect(fn () => app(UserService::class)->deleteAccount($user, ['independent' => ['tasks' => 0, 'subtasks' => 0]]))
            ->toThrow(UnconfirmedAccountDeletionException::class, $team->name);

        expect(User::find($user->id))->not->toBeNull()
            ->and($team->fresh()->isArchived())->toBeFalse()
            ->and(Task::withTrashed()->whereKey(collect($tasks)->pluck('id'))->count())->toBe(4);
    });

    it('refuses wrong team counts', function (array $teamCounts) {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);

        expect(fn () => app(UserService::class)->deleteAccount($user, [
            'independent' => ['tasks' => 0, 'subtasks' => 0],
            'teams' => [$team->id => $teamCounts],
        ]))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(Team::find($team->id))->not->toBeNull()->and($team->fresh()->isArchived())->toBeFalse();
    })->with([
        'wrong tasks' => [['tasks' => 2, 'subtasks' => 1]],
        'wrong subtasks' => [['tasks' => 3, 'subtasks' => 0]],
        'missing' => [['tasks' => 3]],
        'not numbers' => [['tasks' => 'x', 'subtasks' => 'y']],
    ]);

    it('refuses counts for a team that is not being deleted, or that were given for the wrong team', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);
        $other = Team::factory()->create();

        expect(fn () => app(UserService::class)->deleteAccount($user, [
            'independent' => ['tasks' => 0, 'subtasks' => 0],
            'teams' => [$team->id => ['tasks' => 3, 'subtasks' => 1], $other->id => ['tasks' => 0, 'subtasks' => 0]],
        ]))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(fn () => app(UserService::class)->deleteAccount($user, [
            'independent' => ['tasks' => 0, 'subtasks' => 0],
            'teams' => [$other->id => ['tasks' => 3, 'subtasks' => 1]],
        ]))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(Team::find($team->id))->not->toBeNull();
    });

    it('refuses stale counts after a task was added to the team', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);
        $confirmation = app(UserService::class)->deletionImpact($user)->asConfirmation();
        projectTask($team->projects()->first(), $user);

        expect(fn () => app(UserService::class)->deleteAccount($user, $confirmation))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(Team::find($team->id))->not->toBeNull()->and($team->fresh()->isArchived())->toBeFalse();
    });

    it('refuses stale counts after someone joined the team, which then blocks instead', function () {
        $user = User::factory()->create();
        ['team' => $team] = soloTeamOf($user);
        $confirmation = app(UserService::class)->deletionImpact($user)->asConfirmation();
        teamWithMember('member', $team);

        expect(fn () => app(UserService::class)->deleteAccount($user, $confirmation))->toThrow(AccountDeletionBlockedException::class);

        expect(Team::find($team->id))->not->toBeNull()->and($team->fresh()->isArchived())->toBeFalse();
    });

    it('refuses a team that appeared after the confirmation was shown', function () {
        $user = User::factory()->create();
        $confirmation = app(UserService::class)->deletionImpact($user)->asConfirmation();
        ['team' => $team] = soloTeamOf($user);

        expect(fn () => app(UserService::class)->deleteAccount($user, $confirmation))->toThrow(UnconfirmedAccountDeletionException::class);

        expect(Team::find($team->id))->not->toBeNull();
    });

    it('combines with team reassignment and independent tasks in one deletion', function () {
        $user = User::factory()->create();
        ['team' => $solo] = soloTeamOf($user);
        [, $project, $owner] = teamWithProjectAndMember($user);
        $teamTask = projectTask($project, $user);
        $independent = Task::factory()->personal()->create(['user_id' => $user->id]);

        deleteAccountConfirmed($user);

        expect(Team::find($solo->id))->toBeNull()
            ->and($teamTask->fresh()->user_id)->toBe($owner->id)
            ->and(Task::find($independent->id))->toBeNull()
            ->and(User::find($user->id))->toBeNull();
    });
});

describe('archived teams (G8, P1-15)', function () {
    it('refuses the leave path as a write but does not block account deletion', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $user);
        $task->assignees()->attach($user->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);
        projectWithMember('member', $project, $user);
        app(TeamService::class)->archive($team);

        expect($user->can('leave', $team->fresh()))->toBeFalse();

        deleteAccountConfirmed($user);

        expect(User::find($user->id))->toBeNull()
            ->and($team->fresh()->isArchived())->toBeTrue()
            ->and($team->members()->pluck('users.id')->all())->toBe([$owner->id])
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->count())->toBe(0)
            ->and(DB::table('project_members')->where('user_id', $user->id)->count())->toBe(0)
            ->and($task->fresh()->user_id)->toBe($owner->id);
    });

    it('lets a co-owner of an archived team go and hands the recorded ownership on', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id, 'archived_at' => now()]), $user);
        [, $coOwner] = teamWithMember('owner', $team);

        deleteAccountConfirmed($user);

        expect($team->fresh()->owner_id)->toBe($coOwner->id)->and($team->fresh()->isArchived())->toBeTrue();
    });

    it('leaves the team untouched when the deletion is refused', function () {
        $user = User::factory()->create();
        [$team, $project] = teamWithProjectAndMember($user);
        projectTask($project, $user);
        app(TeamService::class)->archive($team);

        expect(fn () => app(UserService::class)->deleteAccount($user, []))->toThrow(UnconfirmedAccountDeletionException::class);

        expect($team->members()->where('users.id', $user->id)->exists())->toBeTrue();
    });
});

describe('records created by the user (G9)', function () {
    it('keeps task comments and shows the author as deleted user', function () {
        $user = User::factory()->create();
        [, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $owner);
        $comment = TaskComment::factory()->create(['task_id' => $task->id, 'user_id' => $user->id]);
        $reply = TaskComment::factory()->create(['task_id' => $task->id, 'user_id' => $owner->id, 'parent_id' => $comment->id]);

        deleteAccountConfirmed($user);

        expect(TaskComment::find($comment->id))->not->toBeNull()
            ->and($comment->fresh()->user_id)->toBeNull()
            ->and($comment->fresh()->user)->toBeNull()
            ->and($comment->fresh()->authorName())->toBe('deleted user')
            ->and($reply->fresh()->parent_id)->toBe($comment->id)
            ->and($reply->fresh()->authorName())->toBe($owner->name);
    });

    it('keeps activity log entries with a null user', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $log = ActivityLog::factory()->create(['user_id' => $user->id, 'team_id' => $team->id, 'project_id' => $project->id, 'task_id' => null]);

        deleteAccountConfirmed($user);

        expect(ActivityLog::find($log->id))->not->toBeNull()
            ->and($log->fresh()->user_id)->toBeNull()
            ->and($log->fresh()->actorName())->toBe('deleted user');
    });

    it('reassigns team events to the team owner and deletes personal events', function () {
        $user = User::factory()->create();
        [$team, $project, $owner] = teamWithProjectAndMember($user);
        $teamEvent = Event::factory()->create(['created_by' => $user->id, 'team_id' => $team->id, 'project_id' => $project->id]);
        $personal = Event::factory()->create(['created_by' => $user->id, 'team_id' => null, 'project_id' => null]);
        $others = Event::factory()->create(['team_id' => $team->id, 'project_id' => $project->id, 'created_by' => $owner->id]);

        deleteAccountConfirmed($user);

        expect($teamEvent->fresh()->created_by)->toBe($owner->id)
            ->and(Event::find($personal->id))->toBeNull()
            ->and($others->fresh()->created_by)->toBe($owner->id);
    });

    it('reassigns invitations to the team owner and keeps pending ones pending', function () {
        $user = User::factory()->create();
        [$team, , $owner] = teamWithProjectAndMember($user);
        $pending = Invitation::factory()->create(['team_id' => $team->id, 'invited_by' => $user->id]);
        $accepted = Invitation::factory()->accepted()->create(['team_id' => $team->id, 'invited_by' => $user->id]);
        $token = $pending->token;

        deleteAccountConfirmed($user);

        expect($pending->fresh()->invited_by)->toBe($owner->id)
            ->and($pending->fresh()->accepted_at)->toBeNull()
            ->and($pending->fresh()->expires_at->isFuture())->toBeTrue()
            ->and($pending->fresh()->token)->toBe($token)
            ->and($accepted->fresh()->invited_by)->toBe($owner->id);
    });

    it('hands events and invitations of a co-owned team to the remaining owner', function () {
        $user = User::factory()->create();
        [$team] = teamWithMember('owner', Team::factory()->create(['owner_id' => $user->id]), $user);
        [, $coOwner] = teamWithMember('owner', $team);
        $event = Event::factory()->create(['created_by' => $user->id, 'team_id' => $team->id, 'project_id' => null]);
        $invitation = Invitation::factory()->create(['team_id' => $team->id, 'invited_by' => $user->id]);

        deleteAccountConfirmed($user);

        expect($event->fresh()->created_by)->toBe($coOwner->id)
            ->and($invitation->fresh()->invited_by)->toBe($coOwner->id);
    });

    it('makes the team owner a watcher of every handed-over task, who is then notified (G24)', function () {
        Notification::fake();
        $user = User::factory()->create();
        [, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $user);
        $trashed = projectTask($project, $user);
        $trashed->delete();
        $alreadyWatched = projectTask($project, $user);
        $alreadyWatched->watchers()->attach($owner->id);
        $untouched = projectTask($project, User::factory()->create());

        deleteAccountConfirmed($user);

        foreach ([$task, $trashed, $alreadyWatched] as $handedOver) {
            expect($handedOver->watchers()->pluck('users.id')->all())->toBe([$owner->id]);
        }
        expect($untouched->watchers()->count())->toBe(0);

        $this->actingAs($owner)->get(route('tasks.watchers.index', $task))->assertOk()
            ->assertSee('data-watcher="'.$owner->id.'"', false);

        app(NotificationDispatcher::class)->taskCommented($task->fresh(), User::factory()->create());

        Notification::assertSentTo($owner, TaskCommented::class);
    });

    it('deletes the user\'s task watchers and keeps other watchers', function () {
        $user = User::factory()->create();
        [, $project, $owner] = teamWithProjectAndMember($user);
        $task = projectTask($project, $owner);
        $mine = TaskWatcher::factory()->create(['task_id' => $task->id, 'user_id' => $user->id]);
        $theirs = TaskWatcher::factory()->create(['task_id' => $task->id, 'user_id' => $owner->id]);

        deleteAccountConfirmed($user);

        expect(TaskWatcher::find($mine->id))->toBeNull()
            ->and(TaskWatcher::find($theirs->id))->not->toBeNull()
            ->and(Task::find($task->id))->not->toBeNull();
    });

    it('does not touch these records when the deletion is refused', function () {
        $user = User::factory()->create();
        [, $project, $owner] = teamWithProjectAndMember($user);
        $comment = TaskComment::factory()->create(['task_id' => projectTask($project, $owner)->id, 'user_id' => $user->id]);

        expect(fn () => app(UserService::class)->deleteAccount($user, ['independent' => ['tasks' => 9, 'subtasks' => 9]]))
            ->toThrow(UnconfirmedAccountDeletionException::class);

        expect($comment->fresh()->user_id)->toBe($user->id);
    });
});

describe('foreign keys (G9)', function () {
    it('lets the database null the author of comments and log entries on its own', function () {
        $user = User::factory()->create();
        $comment = TaskComment::factory()->create(['user_id' => $user->id]);
        $log = ActivityLog::factory()->create(['user_id' => $user->id]);

        DB::table('users')->where('id', $user->id)->delete();

        expect($comment->fresh()->user_id)->toBeNull()->and($log->fresh()->user_id)->toBeNull();
    });
});
