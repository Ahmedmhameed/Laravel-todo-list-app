<?php

use App\Enums\DenialReason;
use App\Models\Checklist;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProgressService;

/**
 * P2-09 (F11, G17, Q19, Q20): subtasks on the task details dialog, three levels deep.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User, assignee: User}
 */
function subtaskWorld(): array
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
        'status' => 'backlog', 'progress_percentage' => 40, 'completed_at' => null,
    ]);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $owner->id]);

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer', 'assignee');
}

function childOf(Task $parent, array $state = []): Task
{
    return Task::factory()->create(['project_id' => $parent->project_id, 'user_id' => $parent->user_id, 'parent_task_id' => $parent->id, 'status' => 'backlog', ...$state]);
}

function addSubtask(User $user, Task $parent, string $title = 'A subtask', array $extra = [])
{
    return test()->actingAs($user)->post(route('tasks.subtasks.store', $parent), ['title' => $title, ...$extra]);
}

describe('adding a subtask follows the field-edit rule', function () {
    it('lets owner, admin and member add one, in the parent project', function (string $who) {
        $w = subtaskWorld();

        addSubtask($w[$who], $w['task'], 'Write the intro')->assertSessionHasNoErrors()->assertRedirect();

        $sub = Task::where('title', 'Write the intro')->firstOrFail();
        expect($sub->parent_task_id)->toBe($w['task']->id)->and($sub->project_id)->toBe($w['project']->id)
            ->and($sub->user_id)->toBe($w[$who]->id)->and($sub->status->value)->toBe('backlog');
    })->with(['owner', 'admin', 'member']);

    it('refuses viewers and assignees who cannot edit, with the reason', function (string $who) {
        $w = subtaskWorld();

        addSubtask($w[$who], $w['task'])->assertForbidden();

        expect(Task::where('parent_task_id', $w['task']->id)->count())->toBe(0);
    })->with(['viewer', 'assignee']);

    it('validates the title and due date', function () {
        $w = subtaskWorld();

        addSubtask($w['member'], $w['task'], '')->assertSessionHasErrors('title');
        addSubtask($w['member'], $w['task'], str_repeat('x', 256))->assertSessionHasErrors('title');
        addSubtask($w['member'], $w['task'], 'ok', ['due_date' => 'not a date'])->assertSessionHasErrors('due_date');
        addSubtask($w['member'], $w['task'], 'with date', ['due_date' => '2027-01-15'])->assertSessionHasNoErrors();

        expect(Task::where('parent_task_id', $w['task']->id)->count())->toBe(1);
    });

    it('lets the creator of an independent task add one, which stays independent, and refuses an assignee', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);

        addSubtask($assignee, $task)->assertForbidden();
        addSubtask($creator, $task, 'Mine')->assertSessionHasNoErrors();

        expect(Task::where('title', 'Mine')->firstOrFail()->project_id)->toBeNull();
    });

    it('inherits the project of the parent even when the form says otherwise (Q19)', function () {
        $w = subtaskWorld();
        $other = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);

        addSubtask($w['member'], $w['task'], 'Stays here', ['project_id' => $other->id])->assertSessionHasNoErrors();

        expect(Task::where('title', 'Stays here')->firstOrFail()->project_id)->toBe($w['project']->id);
    });

    it('refuses a parent_task_id from another project through the normal create route (Q19)', function () {
        $w = subtaskWorld();
        $other = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);

        $this->actingAs($w['member'])->post(route('tasks.store'), ['title' => 'Wrong project', 'status' => 'backlog', 'priority' => 'medium', 'project_id' => $other->id, 'parent_task_id' => $w['task']->id])
            ->assertSessionHasErrors('parent_task_id');
    });
});

describe('three levels (G17)', function () {
    it('allows task, subtask, sub-subtask and refuses a fourth level with a clear message', function () {
        $w = subtaskWorld();
        $level2 = childOf($w['task']);
        $level3 = childOf($level2);

        addSubtask($w['member'], $level2, 'Level three')->assertSessionHasNoErrors();
        addSubtask($w['member'], $level3, 'Level four')->assertForbidden();

        expect(Task::where('title', 'Level four')->exists())->toBeFalse()
            ->and(Task::where('title', 'Level three')->firstOrFail()->depth())->toBe(3);
    });

    it('is refused at create through the normal route as well', function () {
        $w = subtaskWorld();
        $level3 = childOf(childOf($w['task']));

        $this->actingAs($w['member'])->post(route('tasks.store'), ['title' => 'Too deep', 'status' => 'backlog', 'priority' => 'medium', 'project_id' => $w['project']->id, 'parent_task_id' => $level3->id])
            ->assertSessionHasErrors(['parent_task_id' => 'Subtasks go three levels deep at most: task, subtask, sub-subtask.']);
    });

    it('is refused at move: a task with children cannot go under a parent that makes the tree too deep', function () {
        $w = subtaskWorld();
        $branch = Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null]);
        childOf($branch);
        $deepParent = childOf(childOf($w['task']));
        $fine = Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null]);
        $update = fn (Task $task, int $parent) => $this->actingAs($w['owner'])->put(route('tasks.update', $task), ['title' => $task->title, 'status' => 'backlog', 'priority' => 'medium', 'project_id' => $w['project']->id, 'parent_task_id' => $parent]);

        $update($branch, $deepParent->id)->assertSessionHasErrors('parent_task_id');
        $update($fine, $deepParent->id)->assertSessionHasErrors('parent_task_id');
        $update($branch, $w['task']->id)->assertSessionHasNoErrors();

        expect($branch->fresh()->parent_task_id)->toBe($w['task']->id)->and($fine->fresh()->parent_task_id)->toBeNull();
    });

    it('shows the add button disabled with the reason on a level-three task', function () {
        $w = subtaskWorld();
        $level3 = childOf(childOf($w['task']));

        $html = $this->actingAs($w['member'])->get(route('tasks.subtasks.index', $level3))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'addSubtask', 'task:'.$level3->id), DenialReason::SubtaskDepthLimit);
    });
});

describe('progress (G17, G14)', function () {
    it('is the share of completed direct subtasks, before checklist items and the manual value', function () {
        $w = subtaskWorld();
        Checklist::factory()->create(['task_id' => $w['task']->id, 'completed' => true, 'order' => 1]);
        childOf($w['task'], ['status' => 'completed']);
        childOf($w['task']);
        childOf($w['task']);
        childOf($w['task']);

        $task = $w['task']->fresh();

        expect($task->progress_percentage)->toBe(25)
            ->and(app(ProgressService::class)->forTask($task))->toBe(['completed' => 1, 'total' => 4, 'percent' => 25, 'source' => 'subtasks'])
            ->and($task->getRawOriginal('progress_percentage'))->toBe(40);
    });

    it('counts direct subtasks only, not grandchildren, and not trashed ones', function () {
        $w = subtaskWorld();
        $a = childOf($w['task'], ['status' => 'completed']);
        childOf($w['task']);
        childOf($a, ['status' => 'backlog']);
        childOf($w['task'], ['status' => 'backlog'])->delete();

        expect($w['task']->fresh()->progress_percentage)->toBe(50);
    });

    it('falls back to the checklist, then the manual value, when the last subtask goes', function () {
        $w = subtaskWorld();
        Checklist::factory()->create(['task_id' => $w['task']->id, 'completed' => true, 'order' => 1]);
        Checklist::factory()->create(['task_id' => $w['task']->id, 'completed' => false, 'order' => 2]);
        $only = childOf($w['task'], ['status' => 'completed']);
        expect($w['task']->fresh()->progress_percentage)->toBe(100);

        $this->actingAs($w['owner'])->delete(route('tasks.destroy', $only));
        expect($w['task']->fresh()->progress_percentage)->toBe(50);

        Checklist::where('task_id', $w['task']->id)->delete();
        expect($w['task']->fresh()->progress_percentage)->toBe(40);
    });

    it('moves when a subtask is completed, and the manual field is ignored while subtasks exist', function () {
        $w = subtaskWorld();
        $a = childOf($w['task']);
        childOf($w['task']);

        $this->actingAs($w['member'])->patchJson(route('tasks.status', $a), ['status' => 'completed'])->assertOk();
        expect($w['task']->fresh()->progress_percentage)->toBe(50);

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), ['title' => $w['task']->title, 'status' => 'backlog', 'priority' => 'medium', 'progress_percentage' => 5])->assertSessionHasNoErrors();
        expect($w['task']->fresh()->progress_percentage)->toBe(50)->and($w['task']->fresh()->getRawOriginal('progress_percentage'))->toBe(40);
    });

    it('is the same number on the task row, the project page and the dialog data; project progress stays G11', function () {
        $w = subtaskWorld();
        childOf($w['task'], ['status' => 'completed']);
        childOf($w['task']);
        childOf($w['task']);
        childOf($w['task']);
        $w['task']->update(['status' => 'in_progress']);

        foreach ([route('tasks.index'), route('projects.show', $w['project'])] as $url) {
            $html = $this->actingAs($w['member'])->get($url)->assertOk()->getContent();
            expect($html)->toContain('progress&quot;:25')->not->toContain('progress&quot;:40');
        }

        expect(app(ProgressService::class)->forProject($w['project']))->toBe(['completed' => 0, 'total' => 1, 'percent' => 0]);
    });
});

describe('deleting and restoring a parent (Q20)', function () {
    it('deletes the subtasks with it, nested ones too, and restoring brings them back', function () {
        $w = subtaskWorld();
        $a = childOf($w['task']);
        $b = childOf($a);

        $this->actingAs($w['owner'])->delete(route('tasks.destroy', $w['task']))->assertRedirect();
        expect(Task::whereIn('id', [$a->id, $b->id])->count())->toBe(0)->and(Task::onlyTrashed()->whereIn('id', [$a->id, $b->id])->count())->toBe(2);

        $this->actingAs($w['owner'])->post(route('tasks.restore', $w['task']))->assertRedirect();
        expect(Task::whereIn('id', [$a->id, $b->id])->count())->toBe(2);
    });

    it('lets a subtask be deleted on its own with the normal rules', function () {
        $w = subtaskWorld();
        $sub = childOf($w['task']);

        $this->actingAs($w['viewer'])->delete(route('tasks.destroy', $sub))->assertForbidden();
        $this->actingAs($w['owner'])->delete(route('tasks.destroy', $sub))->assertRedirect();

        expect(Task::find($sub->id))->toBeNull()->and(Task::find($w['task']->id))->not->toBeNull();
    });

    it('serves the subtask fragment of a trashed task as 404', function () {
        $w = subtaskWorld();
        $w['task']->delete();

        $this->actingAs($w['owner'])->get(route('tasks.subtasks.index', $w['task']))->assertNotFound();
    });
});

describe('top-level lists', function () {
    it('leave subtasks out of the list, board and table views and show their count on the parent', function () {
        $w = subtaskWorld();
        childOf($w['task'], ['title' => 'Hidden child alpha']);
        childOf($w['task'], ['title' => 'Hidden child beta']);

        foreach (['list', 'board', 'table'] as $view) {
            $html = $this->actingAs($w['member'])->get(route('tasks.index', ['view' => $view]))->assertOk()->getContent();
            expect($html)->not->toContain('<p class="font-body-lg text-body-lg text-on-surface font-medium truncate')
                ->and(substr_count($html, 'data-task-subtask-count="2"'))->toBeGreaterThan(0);
        }

        $page = $this->actingAs($w['member'])->get(route('tasks.index'))->getContent();
        expect($page)->not->toContain('id="list-task-'.Task::where('title', 'Hidden child alpha')->value('id').'"')
            ->and($page)->toContain('id="list-task-'.$w['task']->id.'"');
    });

    it('keep subtasks out of the project page rows and the project counts', function () {
        $w = subtaskWorld();
        $sub = childOf($w['task']);

        $html = $this->actingAs($w['member'])->get(route('projects.show', $w['project']))->getContent();

        expect($html)->not->toContain('id="project-task-'.$sub->id.'"')
            ->and(app(ProgressService::class)->forProject($w['project'])['total'])->toBe(1);
    });
});

describe('the subtask panel', function () {
    it('lists direct subtasks with status, assignee and due date, and nested ones indented', function () {
        $w = subtaskWorld();
        $first = childOf($w['task'], ['title' => 'First child', 'status' => 'review', 'due_date' => '2027-03-04']);
        $first->assignees()->attach($w['member']->id, ['assigned_by' => $w['owner']->id]);
        childOf($first, ['title' => 'Grandchild']);

        $html = $this->actingAs($w['viewer'])->get(route('tasks.subtasks.index', $w['task']))->assertOk()->getContent();
        $flat = preg_replace('/\s+/', ' ', $html);

        expect($flat)->toContain('First child')->toContain('Review')->toContain(e($w['member']->name))->toContain('Mar 4, 2027')->toContain('Grandchild')
            ->and($flat)->toContain('data-subtask-level="2"')->toContain('data-subtask-level="3"');
    });

    it('gives each row the dialog data, so it opens the same details dialog', function () {
        $w = subtaskWorld();
        $sub = childOf($w['task'], ['title' => 'Openable']);

        $html = $this->actingAs($w['member'])->get(route('tasks.subtasks.index', $w['task']))->getContent();

        expect($html)->toContain('data-subtask="'.$sub->id.'"')->toContain('data-task=')->toContain('openDetails($el)')->toContain('&quot;parent_task_id&quot;:'.$w['task']->id);
    });

    it('shows the add button enabled for those who may and with the reason for viewers', function () {
        $w = subtaskWorld();

        $member = $this->actingAs($w['member'])->get(route('tasks.subtasks.index', $w['task']))->getContent();
        $viewer = $this->actingAs($w['viewer'])->get(route('tasks.subtasks.index', $w['task']))->getContent();

        expectEnabled(controlFor($member, 'addSubtask', 'task:'.$w['task']->id));
        expectDisabledWith(controlFor($viewer, 'addSubtask', 'task:'.$w['task']->id), DenialReason::ViewerReadOnly);
    });

    it('is loaded into the details dialog of the tasks page and the project page', function () {
        $w = subtaskWorld();

        foreach ([route('tasks.index'), route('projects.show', $w['project'])] as $url) {
            expect($this->actingAs($w['member'])->get($url)->getContent())->toContain('data-task-subtasks');
        }
    });
});

describe('archived projects and teams (Q27)', function () {
    it('refuse adding a subtask, and still show the panel', function (string $what) {
        $w = subtaskWorld();
        $sub = childOf($w['task'], ['title' => 'Still readable']);
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();
        $reason = $what === 'project' ? DenialReason::ProjectArchived : DenialReason::ProjectTeamArchived;

        addSubtask($w['owner'], $w['task'])->assertForbidden();
        $html = $this->actingAs($w['owner'])->get(route('tasks.subtasks.index', $w['task']))->assertOk()->assertSee('Still readable')->getContent();

        expectDisabledWith(controlFor($html, 'addSubtask', 'task:'.$w['task']->id), $reason);
        expect(Task::where('parent_task_id', $w['task']->id)->count())->toBe(1)->and($sub->exists)->toBeTrue();
    })->with(['project', 'team']);
});

describe('non-members', function () {
    it('get 404 on every subtask route', function () {
        $w = subtaskWorld();
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->get(route('tasks.subtasks.index', $w['task']))->assertNotFound();
        addSubtask($outsider, $w['task'])->assertNotFound();

        expect(Task::where('parent_task_id', $w['task']->id)->count())->toBe(0);
    });

    it('send guests to login', function () {
        $w = subtaskWorld();

        $this->post(route('tasks.subtasks.store', $w['task']), ['title' => 'x'])->assertRedirect(route('login'));
    });
});
