<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskCommented;
use App\Notifications\TaskStatusChanged;
use App\Services\NotificationDispatcher;
use App\Services\TaskService;
use App\Services\TeamService;
use App\Services\UserService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * P2-12 (F17, G21): watching and unwatching a task, the default watchers, the watch list on the
 * details dialog, and what happens to watches when people leave or are deleted.
 */

/**
 * A project task created by a user outside the roster's roles, plus one user per role.
 *
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, admin2: User, member: User, member2: User, viewer: User}
 */
function watchWorld(): array
{
    $roster = roster();
    $project = Project::factory()->create(['team_id' => $roster['team']->id, 'created_by' => $roster['owner']->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $roster['admin2']->id, 'parent_task_id' => null, 'status' => 'backlog']);

    return [...$roster, 'project' => $project, 'task' => $task];
}

function watchRows(Task $task, ?User $user = null): int
{
    return DB::table('task_watchers')->where('task_id', $task->id)
        ->when($user, fn ($query) => $query->where('user_id', $user->id))
        ->count();
}

describe('watch and unwatch', function () {
    it('lets every role watch a task it can see, then remove its own watch', function (string $role) {
        $w = watchWorld();
        $w['task']->watchers()->attach($w['member2']->id);

        $this->actingAs($w[$role])->post(route('tasks.watch', $w['task']))->assertRedirect()->assertSessionHas('open_task', $w['task']->id);
        expect(watchRows($w['task'], $w[$role]))->toBe(1);

        $this->actingAs($w[$role])->delete(route('tasks.unwatch', $w['task']))->assertRedirect()->assertSessionHas('open_task', $w['task']->id);
        expect(watchRows($w['task'], $w[$role]))->toBe(0)
            ->and(watchRows($w['task'], $w['member2']))->toBe(1);
    })->with('roles');

    it('lets the creator and an assignee of an independent task watch and unwatch', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);

        foreach ([$creator, $assignee] as $user) {
            $this->actingAs($user)->post(route('tasks.watch', $task))->assertRedirect();
            expect(watchRows($task, $user))->toBe(1);
            $this->actingAs($user)->delete(route('tasks.unwatch', $task))->assertRedirect();
            expect(watchRows($task, $user))->toBe(0);
        }
    });

    it('does not create a second row when watching twice, and tolerates unwatching twice', function () {
        $w = watchWorld();

        $this->actingAs($w['member'])->post(route('tasks.watch', $w['task']))->assertRedirect();
        $this->actingAs($w['member'])->post(route('tasks.watch', $w['task']))->assertRedirect();
        expect(watchRows($w['task'], $w['member']))->toBe(1);

        $this->actingAs($w['member'])->delete(route('tasks.unwatch', $w['task']))->assertRedirect();
        $this->actingAs($w['member'])->delete(route('tasks.unwatch', $w['task']))->assertRedirect();
        expect(watchRows($w['task'], $w['member']))->toBe(0);
    });

    it('is unique per task and user in the database', function () {
        $w = watchWorld();
        $row = ['task_id' => $w['task']->id, 'user_id' => $w['member']->id];
        DB::table('task_watchers')->insert($row);

        expect(fn () => DB::table('task_watchers')->insert($row))->toThrow(UniqueConstraintViolationException::class);
    });

    it('answers 404 to a non-member on every watch route', function () {
        $w = watchWorld();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->post(route('tasks.watch', $w['task']))->assertNotFound();
        $this->actingAs($stranger)->delete(route('tasks.unwatch', $w['task']))->assertNotFound();
        $this->actingAs($stranger)->get(route('tasks.watchers.index', $w['task']))->assertNotFound();
        expect(watchRows($w['task']))->toBe(0);
    });

    it('refuses to watch or unwatch in an archived project or team', function (string $what, DenialReason $reason, string $role) {
        $w = watchWorld();
        $w['task']->watchers()->attach($w['member2']->id);
        $w[$what]->forceFill(['archived_at' => now()])->save();

        $this->actingAs($w[$role])->post(route('tasks.watch', $w['task']))->assertForbidden();
        $this->actingAs($w['member2'])->delete(route('tasks.unwatch', $w['task']))->assertForbidden();
        expect(watchRows($w['task']))->toBe(1);

        $html = $this->actingAs($w[$role])->get(route('tasks.watchers.index', $w['task']))->assertOk()->getContent();
        expectDisabledWith(controlFor($html, 'watch', 'task:'.$w['task']->id), $reason);
    })->with([
        'project' => ['project', DenialReason::ProjectArchived],
        'team' => ['team', DenialReason::ProjectTeamArchived],
    ])->with('roles');
});

describe('default watchers', function () {
    it('makes the creator and the assignees watchers', function () {
        $w = watchWorld();
        $tasks = app(TaskService::class);
        $this->actingAs($w['owner']);

        $task = $tasks->create($w['owner'], ['title' => 'New', 'project_id' => $w['project']->id, 'status' => 'backlog', 'priority' => 'low']);
        $tasks->assignUser($task, $w['member'], $w['owner']);

        expect($task->watchers()->pluck('users.id')->sort()->values()->all())
            ->toBe(collect([$w['owner']->id, $w['member']->id])->sort()->values()->all());
    });

    it('keeps the watch when the assignment is removed', function () {
        $w = watchWorld();
        $tasks = app(TaskService::class);
        $this->actingAs($w['owner']);
        $tasks->assignUser($w['task'], $w['member'], $w['owner']);
        $tasks->assignUser($w['task'], $w['member2'], $w['owner']);

        $tasks->unassignUser($w['task'], $w['member']);
        $tasks->syncAssignees($w['task'], [], $w['owner']);

        expect($w['task']->assignees()->count())->toBe(0)
            ->and(watchRows($w['task'], $w['member']))->toBe(1)
            ->and(watchRows($w['task'], $w['member2']))->toBe(1);
    });

    it('does not add a second row for someone already watching who gets assigned', function () {
        $w = watchWorld();
        $w['task']->watchers()->attach($w['member']->id);
        $this->actingAs($w['owner']);

        app(TaskService::class)->assignUser($w['task'], $w['member'], $w['owner']);

        expect(watchRows($w['task'], $w['member']))->toBe(1);
    });

    it('backfills existing tasks, skipping people who left the team, and removes duplicates', function () {
        $w = watchWorld();
        $gone = User::factory()->create();
        $orphaned = Task::factory()->create(['project_id' => $w['project']->id, 'user_id' => $gone->id, 'parent_task_id' => null]);
        $independent = Task::factory()->create(['project_id' => null, 'user_id' => $gone->id, 'parent_task_id' => null]);
        $w['task']->assignees()->attach($w['member']->id, ['assigned_by' => $w['owner']->id]);

        $migration = require database_path('migrations/2026_12_22_120000_make_task_watchers_unique_and_add_default_watchers.php');
        $migration->down();
        DB::table('task_watchers')->insert([
            ['task_id' => $w['task']->id, 'user_id' => $w['viewer']->id],
            ['task_id' => $w['task']->id, 'user_id' => $w['viewer']->id],
        ]);
        $migration->up();

        expect(watchRows($w['task'], $w['viewer']))->toBe(1)
            ->and(watchRows($w['task'], $w['member']))->toBe(1)
            ->and(watchRows($w['task'], $w['admin2']))->toBe(1)
            ->and(watchRows($orphaned))->toBe(0)
            ->and(watchRows($independent, $gone))->toBe(1);
    });
});

describe('cleanup', function () {
    it('removes a member\'s watches in that team when they are removed or leave', function (string $how) {
        $w = watchWorld();
        $trashed = projectTask($w['project'], $w['owner']);
        [$otherTeam] = teamWithMember('member', user: $w['member']);
        $elsewhere = projectTask(Project::factory()->create(['team_id' => $otherTeam->id]));
        foreach ([$w['task'], $trashed, $elsewhere] as $task) {
            $task->watchers()->attach($w['member']->id);
        }
        $w['task']->watchers()->attach($w['member2']->id);
        $trashed->delete();

        $how === 'removed'
            ? app(TeamService::class)->removeMember($w['team'], $w['member'], $w['owner'])
            : app(TeamService::class)->leave($w['team'], $w['member']);

        expect(watchRows($w['task'], $w['member']))->toBe(0)
            ->and(watchRows($trashed, $w['member']))->toBe(0)
            ->and(watchRows($elsewhere, $w['member']))->toBe(1)
            ->and(watchRows($w['task'], $w['member2']))->toBe(1);
    })->with(['removed', 'left']);

    it('removes the watches of a deleted user', function () {
        $w = watchWorld();
        $w['task']->watchers()->attach([$w['member']->id, $w['member2']->id]);

        $users = app(UserService::class);
        $users->deleteAccount($w['member'], $users->deletionImpact($w['member'])->asConfirmation());

        expect(watchRows($w['task'], $w['member']))->toBe(0)
            ->and(watchRows($w['task'], $w['member2']))->toBe(1);
    });
});

describe('notifications', function () {
    it('reaches assignees and people who chose Watch, once each, and not after Unwatch', function () {
        Notification::fake();
        $w = watchWorld();
        $this->actingAs($w['owner']);
        app(TaskService::class)->assignUser($w['task'], $w['member'], $w['owner']);
        $this->actingAs($w['viewer'])->post(route('tasks.watch', $w['task']));
        $this->actingAs($w['member2'])->post(route('tasks.watch', $w['task']));
        $this->actingAs($w['member2'])->delete(route('tasks.unwatch', $w['task']));

        app(NotificationDispatcher::class)->taskCommented($w['task'], $w['owner']);
        app(NotificationDispatcher::class)->taskStatusChanged($w['task'], 'backlog', 'completed', $w['owner']);

        foreach ([TaskCommented::class, TaskStatusChanged::class] as $class) {
            Notification::assertSentToTimes($w['member'], $class, 1);
            Notification::assertSentToTimes($w['viewer'], $class, 1);
            Notification::assertNotSentTo($w['member2'], $class);
            Notification::assertNotSentTo($w['owner'], $class);
        }
    });

    it('sends nothing to a watcher who can no longer see the task', function () {
        Notification::fake();
        $creator = User::factory()->create();
        $former = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->watchers()->attach($former->id);

        app(NotificationDispatcher::class)->taskCommented($task, $creator);

        Notification::assertNotSentTo($former, TaskCommented::class);
    });
});

describe('watch list on the details dialog', function () {
    it('shows each watcher with an avatar and name, and the user\'s own state', function () {
        $w = watchWorld();
        $w['member']->update(['name' => 'Mona Watcher']);
        $w['task']->watchers()->attach($w['member']->id);

        $this->actingAs($w['viewer'])->get(route('tasks.watchers.index', $w['task']))->assertOk()
            ->assertSee('data-watcher="'.$w['member']->id.'"', false)
            ->assertSee('Mona Watcher')
            ->assertSee('data-watcher-avatar', false)
            ->assertSee('You are not watching this task.')
            ->assertSee('data-watch-form', false)
            ->assertDontSee('data-unwatch-form', false);

        $this->actingAs($w['member'])->get(route('tasks.watchers.index', $w['task']))->assertOk()
            ->assertSee('You are watching this task.')
            ->assertSee('data-unwatch-form', false)
            ->assertDontSee('data-watch-form', false);
    });

    it('offers an enabled control to every role', function (string $role) {
        $w = watchWorld();

        $html = $this->actingAs($w[$role])->get(route('tasks.watchers.index', $w['task']))->getContent();

        expectEnabled(controlFor($html, 'watch', 'task:'.$w['task']->id));
    })->with('roles');

    it('does not list a watcher who can no longer see the task', function () {
        $creator = User::factory()->create();
        $former = User::factory()->create(['name' => 'Former Person']);
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->watchers()->attach($former->id);

        $this->actingAs($creator)->get(route('tasks.watchers.index', $task))->assertOk()
            ->assertDontSee('Former Person')
            ->assertSee('Nobody is watching yet.');
    });

    it('is loaded by the details dialog', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard.tasks'))->assertOk()
            ->assertSee('data-task-watchers', false)
            ->assertSee('/watchers', false);
    });
});
