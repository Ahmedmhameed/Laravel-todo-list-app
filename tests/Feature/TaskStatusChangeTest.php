<?php

use App\Enums\DenialReason;
use App\Enums\TaskStatus;
use App\Models\Checklist;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * P2-08 (F09, G16): quick status change on a row and by dragging a board card. One route.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User, assignee: User}
 */
function statusWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    [, $assignee] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create([
        'project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null,
        'status' => 'backlog', 'completed_at' => null, 'progress_percentage' => 40,
    ]);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $owner->id]);

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer', 'assignee');
}

function moveStatus(User $user, Task $task, string $status, array $extra = [], bool $json = true)
{
    $request = test()->actingAs($user);

    return $json
        ? $request->patchJson(route('tasks.status', $task), ['status' => $status, ...$extra])
        : $request->patch(route('tasks.status', $task), ['status' => $status, ...$extra]);
}

describe('changing the status (G16)', function () {
    it('lets owner, admin, member and an assignee change it, and returns the updated card', function (string $who) {
        $w = statusWorld();

        moveStatus($w[$who], $w['task'], 'in_progress', ['from' => 'backlog'])
            ->assertOk()
            ->assertJsonPath('status', 'in_progress')
            ->assertJsonPath('task.id', $w['task']->id)
            ->assertJsonPath('task.status', 'in_progress')
            ->assertJsonPath('stale', false);

        expect($w['task']->fresh()->status)->toBe(TaskStatus::InProgress);
    })->with(['owner', 'admin', 'member', 'assignee']);

    it('refuses a viewer with the reason', function () {
        $w = statusWorld();

        moveStatus($w['viewer'], $w['task'], 'in_progress')->assertForbidden()->assertJsonPath('message', DenialReason::ViewerReadOnly->message());

        expect($w['task']->fresh()->status)->toBe(TaskStatus::Backlog);
    });

    it('works the same without JavaScript: a form post redirects back with a message', function () {
        $w = statusWorld();

        $this->from(route('tasks.index'))->actingAs($w['member'])->patch(route('tasks.status', $w['task']), ['status' => 'review'])
            ->assertRedirect(route('tasks.index'))->assertSessionHas('status');

        expect($w['task']->fresh()->status)->toBe(TaskStatus::Review);
    });

    it('lets the creator and an assignee of an independent task change it, and nobody else see it', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $stranger = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog']);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);

        moveStatus($creator, $task, 'review')->assertOk();
        moveStatus($assignee, $task, 'completed')->assertOk();
        moveStatus($stranger, $task, 'backlog')->assertNotFound();

        expect($task->fresh()->status)->toBe(TaskStatus::Completed);
    });

    it('validates the status', function () {
        $w = statusWorld();

        moveStatus($w['member'], $w['task'], 'archived')->assertUnprocessable()->assertJsonValidationErrors('status');
        moveStatus($w['member'], $w['task'], '')->assertUnprocessable();
    });

    it('changes the status only: project, assignees, order and other fields stay', function () {
        $w = statusWorld();
        $other = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);
        $before = $w['task']->fresh()->only(['title', 'description', 'priority', 'due_date', 'project_id', 'category_id', 'parent_task_id', 'user_id']);

        moveStatus($w['member'], $w['task'], 'review', ['project_id' => $other->id, 'title' => 'Hacked', 'priority' => 'high', 'assignee_ids' => []])->assertOk();

        $after = $w['task']->fresh();
        expect($after->only(array_keys($before)))->toEqual($before)
            ->and($after->assignees()->pluck('users.id')->all())->toBe([$w['assignee']->id])
            ->and($after->status)->toBe(TaskStatus::Review);
    });

    it('does nothing when the status is already the one asked for', function () {
        $w = statusWorld();
        $w['task']->forceFill(['status' => 'review'])->save();
        $stamp = $w['task']->fresh()->updated_at;
        $this->travel(5)->minutes();

        moveStatus($w['member'], $w['task'], 'review', ['from' => 'review'])->assertOk()->assertJsonPath('status', 'review')->assertJsonPath('changed', false);

        expect($w['task']->fresh()->updated_at->equalTo($stamp))->toBeTrue();
    });
});

describe('completed_at and progress (G14)', function () {
    it('sets completed_at when moving to completed and clears it when moving out', function () {
        $w = statusWorld();

        moveStatus($w['member'], $w['task'], 'completed')->assertOk();
        expect($w['task']->fresh()->completed_at)->not->toBeNull();

        moveStatus($w['member'], $w['task'], 'in_progress')->assertOk();
        expect($w['task']->fresh()->completed_at)->toBeNull();
    });

    it('keeps the original completed_at when completed again from the same state', function () {
        $w = statusWorld();
        $at = now()->subDays(3)->startOfSecond();
        $w['task']->forceFill(['status' => 'completed', 'completed_at' => $at])->save();

        moveStatus($w['member'], $w['task'], 'completed')->assertOk();

        expect($w['task']->fresh()->completed_at->equalTo($at))->toBeTrue();
    });

    it('keeps the checklist progress of a task with items (G14) and the manual value under it', function () {
        $w = statusWorld();
        Checklist::factory()->create(['task_id' => $w['task']->id, 'completed' => true, 'order' => 1]);
        Checklist::factory()->create(['task_id' => $w['task']->id, 'completed' => false, 'order' => 2]);

        moveStatus($w['member'], $w['task'], 'completed')->assertOk()->assertJsonPath('task.progress', 50);

        expect($w['task']->fresh()->progress_percentage)->toBe(50)->and($w['task']->fresh()->getRawOriginal('progress_percentage'))->toBe(40);
    });

    it('leaves the manual progress alone when there is no checklist', function () {
        $w = statusWorld();

        moveStatus($w['member'], $w['task'], 'completed')->assertOk()->assertJsonPath('task.progress', 40);
    });
});

describe('archived projects and teams (Q27)', function () {
    it('refuse the change with the archive reason', function (string $what, string $who) {
        $w = statusWorld();
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();
        $reason = $what === 'project' ? DenialReason::ProjectArchived : DenialReason::ProjectTeamArchived;

        moveStatus($w[$who], $w['task'], 'completed')->assertForbidden()->assertJsonPath('message', $reason->message());

        expect($w['task']->fresh()->status)->toBe(TaskStatus::Backlog);
    })->with(['project', 'team'])->with(['owner', 'member', 'assignee']);
});

describe('non-members', function () {
    it('get 404 on the route', function () {
        $w = statusWorld();

        moveStatus(User::factory()->create(), $w['task'], 'completed')->assertNotFound();
        expect($w['task']->fresh()->status)->toBe(TaskStatus::Backlog);
    });

    it('get 404 for a trashed task, and guests go to login', function () {
        $w = statusWorld();

        $this->patch(route('tasks.status', $w['task']), ['status' => 'review'])->assertRedirect(route('login'));
        $w['task']->delete();
        moveStatus($w['owner'], $w['task'], 'review')->assertNotFound();
    });
});

describe('a stale card', function () {
    it('gets the current status back and nothing is overwritten', function () {
        $w = statusWorld();
        $w['task']->forceFill(['status' => 'review'])->save();

        moveStatus($w['member'], $w['task'], 'completed', ['from' => 'backlog'])
            ->assertStatus(409)
            ->assertJsonPath('stale', true)
            ->assertJsonPath('status', 'review')
            ->assertJsonPath('task.status', 'review');

        expect($w['task']->fresh()->status)->toBe(TaskStatus::Review)->and($w['task']->fresh()->completed_at)->toBeNull();
    });

    it('redirects back with a message for a plain form', function () {
        $w = statusWorld();
        $w['task']->forceFill(['status' => 'review'])->save();

        $this->from(route('tasks.index'))->actingAs($w['member'])->patch(route('tasks.status', $w['task']), ['status' => 'completed', 'from' => 'backlog'])
            ->assertRedirect(route('tasks.index'))->assertSessionHas('error');

        expect($w['task']->fresh()->status)->toBe(TaskStatus::Review);
    });

    it('still refuses a stale card from a viewer before looking at the status', function () {
        $w = statusWorld();

        moveStatus($w['viewer'], $w['task'], 'completed', ['from' => 'review'])->assertForbidden();
    });
});

describe('the pages', function () {
    it('give each row a status menu with an ability button per status for those who may', function () {
        $w = statusWorld();

        $html = $this->actingAs($w['member'])->get(route('tasks.index'))->assertOk()->getContent();

        foreach (TaskStatus::cases() as $status) {
            expectEnabled(controlFor($html, 'updateProgress', 'status-'.$status->value.':'.$w['task']->id));
        }
        expect($html)->toContain(route('tasks.status', $w['task']));
    });

    it('shows a viewer one disabled control with the reason', function () {
        $w = statusWorld();

        $html = $this->actingAs($w['viewer'])->get(route('tasks.index'))->getContent();

        expectDisabledWith(controlFor($html, 'updateProgress', 'status-menu:'.$w['task']->id), DenialReason::ViewerReadOnly);
    });

    it('shows the archive reason on an archived project', function () {
        $w = statusWorld();
        $w['project']->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($w['member'])->get(route('tasks.index'))->getContent();

        expectDisabledWith(controlFor($html, 'updateProgress', 'status-menu:'.$w['task']->id), DenialReason::ProjectArchived);
    });

    it('makes board cards draggable only for people who may move them, with one drop target per status', function () {
        $w = statusWorld();

        $member = $this->actingAs($w['member'])->get(route('tasks.index', ['view' => 'board']))->getContent();
        $viewer = $this->actingAs($w['viewer'])->get(route('tasks.index', ['view' => 'board']))->getContent();

        $draggable = '/data-board-card="'.$w['task']->id.'"[^>]*draggable="true"/s';

        expect($member)->toMatch($draggable)
            ->and(preg_match_all('/ data-board-col="[a-z_]+"/', $member))->toBe(count(TaskStatus::cases()))
            ->and($viewer)->toContain('data-board-card="'.$w['task']->id.'"')->not->toMatch($draggable);
    });
});
