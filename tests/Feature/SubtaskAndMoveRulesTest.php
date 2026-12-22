<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function assignUser(Task $task, User $user): void
{
    $task->assignees()->attach($user->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);
}

function taskForm(array $overrides = []): array
{
    return array_merge(['title' => 'Moved task', 'status' => 'backlog', 'priority' => 'low'], $overrides);
}

/**
 * The actor is a member of project A and project B (different teams). `both` belongs to
 * both projects, `onlyA` only to A. The task in A has a subtask and three assignments.
 *
 * @return array{actor: User, a: Project, b: Project, both: User, onlyA: User, task: Task, sub: Task}
 */
function moveScenario(): array
{
    [$a, $actor] = projectWithMember('member');
    [$b] = projectWithMember('member', null, $actor);
    [, $both] = projectWithMember('member', $a);
    projectWithMember('member', $b, $both);
    [, $onlyA] = projectWithMember('member', $a);

    $task = projectTask($a, $actor);
    $sub = Task::factory()->create(['project_id' => $a->id, 'parent_task_id' => $task->id, 'user_id' => $actor->id]);
    assignUser($task, $both);
    assignUser($task, $onlyA);
    assignUser($sub, $onlyA);

    return compact('actor', 'a', 'b', 'both', 'onlyA', 'task', 'sub');
}

describe('Q19: subtasks share their parent project', function () {
    it('keeps independent parents to independent subtasks', function () {
        $user = User::factory()->create();
        [$project] = projectWithMember('member', null, $user);
        $parent = Task::factory()->personal()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('tasks.store'), taskForm(['parent_task_id' => $parent->id, 'project_id' => $project->id]))
            ->assertSessionHasErrors('parent_task_id');

        $this->actingAs($user)
            ->post(route('tasks.store'), taskForm(['title' => 'Independent child', 'parent_task_id' => $parent->id]))
            ->assertSessionHasNoErrors();

        expect(Task::where('title', 'Independent child')->first()->project_id)->toBeNull();
    });

    it('keeps project parents to subtasks of the same project', function () {
        [$project, $member] = projectWithMember('member');
        [$other] = projectWithMember('member', null, $member);
        $parent = projectTask($project);

        $this->actingAs($member)
            ->post(route('tasks.store'), taskForm(['parent_task_id' => $parent->id]))
            ->assertSessionHasErrors('parent_task_id');
        $this->actingAs($member)
            ->post(route('tasks.store'), taskForm(['parent_task_id' => $parent->id, 'project_id' => $other->id]))
            ->assertSessionHasErrors('parent_task_id');
        $this->actingAs($member)
            ->post(route('tasks.store'), taskForm(['title' => 'Same project child', 'parent_task_id' => $parent->id, 'project_id' => $project->id]))
            ->assertSessionHasNoErrors();
    });

    it('refuses to move a subtask away from its parent on its own', function () {
        ['actor' => $actor, 'b' => $b, 'sub' => $sub, 'a' => $a] = moveScenario();

        $this->actingAs($actor)
            ->put(route('tasks.update', $sub), taskForm(['project_id' => $b->id]))
            ->assertSessionHasErrors('project_id');

        expect($sub->fresh()->project_id)->toBe($a->id);
    });

    it('lets a subtask move when it is detached in the same request', function () {
        ['actor' => $actor, 'b' => $b, 'sub' => $sub] = moveScenario();

        $this->actingAs($actor)
            ->put(route('tasks.update', $sub), taskForm(['project_id' => $b->id, 'parent_task_id' => null]))
            ->assertSessionHasNoErrors();

        expect($sub->fresh()->project_id)->toBe($b->id)
            ->and($sub->fresh()->parent_task_id)->toBeNull();
    });

    it('refuses to re-parent a task into a different project in one request', function () {
        ['actor' => $actor, 'b' => $b, 'sub' => $sub, 'task' => $task] = moveScenario();
        $parentInB = projectTask($b);

        $this->actingAs($actor)
            ->put(route('tasks.update', $sub), taskForm(['parent_task_id' => $parentInB->id]))
            ->assertSessionHasErrors('parent_task_id');
    });

    it('refuses to move a subtask in the service as well', function () {
        ['actor' => $actor, 'b' => $b, 'sub' => $sub] = moveScenario();

        expect(fn () => app(TaskService::class)->move($sub, $b, $actor))->toThrow(DomainException::class);
    });
});

describe('Q20: soft delete cascades to subtasks', function () {
    it('has a marker column for cascaded deletes', function () {
        expect(Schema::hasColumn('tasks', 'deleted_with_task_id'))->toBeTrue();
    });

    it('soft-deletes direct and nested subtasks with the parent', function () {
        $parent = Task::factory()->personal()->create();
        $child = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);
        $grandchild = Task::factory()->personal()->create(['parent_task_id' => $child->id]);
        $unrelated = Task::factory()->personal()->create();

        $parent->delete();

        expect(Task::withTrashed()->find($child->id)->trashed())->toBeTrue()
            ->and(Task::withTrashed()->find($grandchild->id)->trashed())->toBeTrue()
            ->and(Task::find($unrelated->id))->not->toBeNull();
    });

    it('does not touch the parent or siblings when a subtask is deleted', function () {
        $parent = Task::factory()->personal()->create();
        $first = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);
        $second = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);

        $first->delete();

        expect(Task::find($parent->id))->not->toBeNull()
            ->and(Task::find($second->id))->not->toBeNull();
    });

    it('restores the cascaded subtasks together with the parent', function () {
        $parent = Task::factory()->personal()->create();
        $child = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);
        $grandchild = Task::factory()->personal()->create(['parent_task_id' => $child->id]);
        $parent->delete();

        app(TaskService::class)->restore($parent->id);

        expect(Task::find($child->id))->not->toBeNull()
            ->and(Task::find($grandchild->id))->not->toBeNull()
            ->and(Task::find($parent->id))->not->toBeNull()
            ->and(Task::find($child->id)->deleted_with_task_id)->toBeNull();
    });

    it('does not restore a subtask that was deleted earlier, even in the same second', function () {
        $parent = Task::factory()->personal()->create();
        $earlier = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);
        $later = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);

        $earlier->delete();
        $parent->delete();
        $parent->restore();

        expect(Task::find($later->id))->not->toBeNull()
            ->and(Task::find($earlier->id))->toBeNull()
            ->and(Task::withTrashed()->find($earlier->id)->trashed())->toBeTrue();
    });

    it('restores only its own cascaded subtasks when a middle task is restored', function () {
        $parent = Task::factory()->personal()->create();
        $child = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);
        $grandchild = Task::factory()->personal()->create(['parent_task_id' => $child->id]);
        $parent->delete();

        Task::withTrashed()->find($child->id)->restore();

        expect(Task::find($grandchild->id))->not->toBeNull()
            ->and(Task::find($parent->id))->toBeNull();
    });

    it('cascades through the delete route', function () {
        [$project, $admin] = projectWithMember('admin');
        $parent = projectTask($project);
        $child = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $parent->id]);

        $this->actingAs($admin)->delete(route('tasks.destroy', $parent))->assertRedirect(route('tasks.index'));

        expect(Task::find($child->id))->toBeNull()
            ->and(Task::withTrashed()->find($child->id))->not->toBeNull();
    });
});

describe('Q21: moving a task', function () {
    it('needs createTask on the target project', function (string $role) {
        ['actor' => $actor, 'task' => $task] = moveScenario();
        [$target, $mover] = projectWithMember($role);
        projectWithMember('member', $task->project, $mover);
        $task->update(['user_id' => $mover->id]);

        $this->actingAs($mover)
            ->put(route('tasks.update', $task), taskForm(['project_id' => $target->id]))
            ->assertSessionHasErrors('project_id');

        expect($task->fresh()->project_id)->not->toBe($target->id);
    })->with(['viewer']);

    it('is refused for a project the actor is not in', function () {
        ['actor' => $actor, 'task' => $task] = moveScenario();
        $foreign = Project::factory()->create();

        $this->actingAs($actor)
            ->put(route('tasks.update', $task), taskForm(['project_id' => $foreign->id]))
            ->assertSessionHasErrors('project_id');
    });

    it('lists exactly the assignees who are not members of the target, subtasks included', function () {
        ['actor' => $actor, 'b' => $b, 'both' => $both, 'onlyA' => $onlyA, 'task' => $task, 'sub' => $sub] = moveScenario();

        $impact = app(TaskService::class)->assignmentsLostOnMove($task, $b, $actor);

        expect($impact)->toHaveCount(1)
            ->and($impact->first()['user_id'])->toBe($onlyA->id)
            ->and(collect($impact->first()['task_ids'])->sort()->values()->all())->toBe(collect([$task->id, $sub->id])->sort()->values()->all())
            ->and($impact->pluck('user_id')->contains($both->id))->toBeFalse();
    });

    it('counts team members of the target as members', function () {
        ['actor' => $actor, 'b' => $b, 'onlyA' => $onlyA, 'task' => $task] = moveScenario();
        teamWithMember('viewer', $b->team, $onlyA);

        expect(app(TaskService::class)->assignmentsLostOnMove($task, $b, $actor))->toBeEmpty();
    });

    it('exposes the warning data as JSON', function () {
        ['actor' => $actor, 'b' => $b, 'onlyA' => $onlyA, 'task' => $task, 'sub' => $sub] = moveScenario();

        $this->actingAs($actor)
            ->getJson(route('tasks.move-preview', $task).'?project_id='.$b->id)
            ->assertOk()
            ->assertJsonPath('task_id', $task->id)
            ->assertJsonPath('target_project_id', $b->id)
            ->assertJsonCount(1, 'assignees_losing')
            ->assertJsonPath('assignees_losing.0.user_id', $onlyA->id)
            ->assertJsonPath('assignees_losing.0.name', $onlyA->name)
            ->assertJsonFragment(['affected_task_ids' => [$task->id, $sub->id]]);

        expect($task->fresh()->project_id)->not->toBe($b->id);
    });

    it('guards the preview', function () {
        ['actor' => $actor, 'b' => $b, 'a' => $a, 'task' => $task, 'sub' => $sub] = moveScenario();
        [, $viewer] = projectWithMember('viewer', $a);
        $outsider = User::factory()->create();
        $foreign = Project::factory()->create();

        $this->actingAs($outsider)->getJson(route('tasks.move-preview', $task).'?project_id='.$b->id)->assertNotFound();
        $this->actingAs($viewer)->getJson(route('tasks.move-preview', $task).'?project_id='.$b->id)->assertForbidden();
        $this->actingAs($actor)->getJson(route('tasks.move-preview', $task).'?project_id='.$foreign->id)->assertStatus(422);
        $this->actingAs($actor)->getJson(route('tasks.move-preview', $task).'?project_id=999999')->assertStatus(422);
        $this->actingAs($actor)->getJson(route('tasks.move-preview', $sub).'?project_id='.$b->id)->assertStatus(422);
    });

    it('moves the task and its subtasks and cancels only the assignments that lose access', function () {
        ['actor' => $actor, 'b' => $b, 'both' => $both, 'onlyA' => $onlyA, 'task' => $task, 'sub' => $sub] = moveScenario();
        $deepSub = Task::factory()->create(['project_id' => $task->project_id, 'parent_task_id' => $sub->id, 'user_id' => $actor->id]);
        $trashedSub = Task::factory()->create(['project_id' => $task->project_id, 'parent_task_id' => $task->id, 'user_id' => $actor->id]);
        $trashedSub->delete();
        assignUser($deepSub, $both);

        $this->actingAs($actor)
            ->put(route('tasks.update', $task), taskForm([
                'project_id' => $b->id,
                'assignee_ids' => [$both->id, $onlyA->id],
            ]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('removed_assignees', fn (array $removed) => collect($removed)->pluck('user_id')->all() === [$onlyA->id]);

        foreach ([$task, $sub, $deepSub] as $moved) {
            expect($moved->fresh()->project_id)->toBe($b->id);
        }
        expect(Task::withTrashed()->find($trashedSub->id)->project_id)->toBe($b->id)
            ->and(DB::table('task_assignments')->where('user_id', $onlyA->id)->count())->toBe(0)
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $both->id)->exists())->toBeTrue()
            ->and(DB::table('task_assignments')->where('task_id', $deepSub->id)->where('user_id', $both->id)->exists())->toBeTrue();
    });

    it('applies the same cancellation when the form omits assignee_ids', function () {
        ['actor' => $actor, 'b' => $b, 'onlyA' => $onlyA, 'task' => $task] = moveScenario();

        $this->actingAs($actor)->put(route('tasks.update', $task), taskForm(['project_id' => $b->id]))->assertSessionHasNoErrors();

        expect(DB::table('task_assignments')->where('user_id', $onlyA->id)->count())->toBe(0);
    });

    it('cancels nothing when the project does not change', function () {
        ['actor' => $actor, 'a' => $a, 'onlyA' => $onlyA, 'task' => $task] = moveScenario();

        $this->actingAs($actor)
            ->put(route('tasks.update', $task), taskForm(['project_id' => $a->id]))
            ->assertSessionMissing('removed_assignees');

        expect(DB::table('task_assignments')->where('user_id', $onlyA->id)->count())->toBe(2);
    });

    it('moves an independent task into a project with its subtasks', function () {
        [$project, $actor] = projectWithMember('member');
        $task = Task::factory()->personal()->create(['user_id' => $actor->id]);
        $sub = Task::factory()->personal()->create(['user_id' => $actor->id, 'parent_task_id' => $task->id]);

        $this->actingAs($actor)->put(route('tasks.update', $task), taskForm(['project_id' => $project->id]))->assertSessionHasNoErrors();

        expect($task->fresh()->project_id)->toBe($project->id)
            ->and($sub->fresh()->project_id)->toBe($project->id);
    });

    it('moves a project task to independent and drops assignees outside the actor teammates', function () {
        ['actor' => $actor, 'a' => $a, 'onlyA' => $onlyA, 'both' => $both, 'task' => $task] = moveScenario();
        teamWithMember('member', $a->team, $actor);
        teamWithMember('member', $a->team, $both);
        // An assignment left over from someone who is no longer in the team, so not a teammate.
        $a->team->members()->detach($onlyA->id);

        $this->actingAs($actor)->put(route('tasks.update', $task), taskForm(['project_id' => null]))->assertSessionHasNoErrors();

        expect($task->fresh()->project_id)->toBeNull()
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $both->id)->exists())->toBeTrue()
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $onlyA->id)->exists())->toBeFalse();
    });
});

describe('assignee sync on update', function () {
    it('adds new assignees as assigned by the editor and keeps existing assignment details', function () {
        ['actor' => $actor, 'a' => $a, 'both' => $both, 'task' => $task] = moveScenario();
        [, $newcomer] = projectWithMember('member', $a);
        $originalAssignedBy = DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $both->id)->value('assigned_by');

        $this->actingAs($actor)
            ->put(route('tasks.update', $task), taskForm(['assignee_ids' => [$both->id, $newcomer->id]]))
            ->assertSessionHasNoErrors();

        $added = DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $newcomer->id)->first();

        expect($added->assigned_by)->toBe($actor->id)
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->where('user_id', $both->id)->value('assigned_by'))->toBe($originalAssignedBy)
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->count())->toBe(2);
    });
});

it('can add and drop the cascade marker column again', function () {
    $files = glob(database_path('migrations/*_add_deleted_with_task_id_to_tasks_table.php'));
    $migration = require $files[0];

    $migration->down();
    expect(Schema::hasColumn('tasks', 'deleted_with_task_id'))->toBeFalse();

    $migration->up();
    expect(Schema::hasColumn('tasks', 'deleted_with_task_id'))->toBeTrue();
});
