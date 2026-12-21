<?php

use App\Enums\DenialReason;
use App\Models\Checklist;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProgressService;

/**
 * P2-06 (F15, G14, G11): checklists on the task details dialog and the progress they drive.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User, assignee: User}
 */
function checklistWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    [, $assignee] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null, 'progress_percentage' => 80]);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $owner->id]);

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer', 'assignee');
}

function item(Task $task, string $title, bool $done = false, ?int $order = null): Checklist
{
    return Checklist::factory()->create([
        'task_id' => $task->id,
        'title' => $title,
        'completed' => $done,
        'order' => $order ?? (($task->checklist()->max('order') ?? 0) + 1),
    ]);
}

function itemTitles(Task $task): array
{
    return Checklist::where('task_id', $task->id)->orderBy('order')->pluck('title')->all();
}

describe('ticking follows the status and progress rules', function () {
    it('allows owner, admin, member and an assignee, and refuses a plain viewer', function (string $who, bool $allowed) {
        $w = checklistWorld();
        $row = item($w['task'], 'Step');

        $response = $this->actingAs($w[$who])->post(route('tasks.checklist.toggle', [$w['task'], $row]), ['completed' => 1]);

        $allowed ? $response->assertSessionHasNoErrors()->assertRedirect() : $response->assertForbidden();
        expect((bool) $row->fresh()->completed)->toBe($allowed);
    })->with([['owner', true], ['admin', true], ['member', true], ['assignee', true], ['viewer', false]]);

    it('unticks', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'Step', true);

        $this->actingAs($w['assignee'])->post(route('tasks.checklist.toggle', [$w['task'], $row]), ['completed' => 0])->assertSessionHasNoErrors();

        expect((bool) $row->fresh()->completed)->toBeFalse();
    });
});

describe('editing items follows the field-edit rules', function () {
    it('lets owner, admin and member add, edit, delete and reorder; viewers and assignees cannot', function (string $who, bool $allowed) {
        $w = checklistWorld();
        $a = item($w['task'], 'A');
        $b = item($w['task'], 'B');
        $status = fn ($r) => $allowed ? $r->assertSessionHasNoErrors()->assertRedirect() : $r->assertForbidden();

        $status($this->actingAs($w[$who])->post(route('tasks.checklist.store', $w['task']), ['title' => 'C']));
        $status($this->actingAs($w[$who])->patch(route('tasks.checklist.update', [$w['task'], $a]), ['title' => 'A2']));
        $status($this->actingAs($w[$who])->post(route('tasks.checklist.move', [$w['task'], $b]), ['direction' => 'up']));
        $status($this->actingAs($w[$who])->delete(route('tasks.checklist.destroy', [$w['task'], $a])));

        expect(itemTitles($w['task']))->toBe($allowed ? ['B', 'C'] : ['A', 'B']);
    })->with([['owner', true], ['admin', true], ['member', true], ['viewer', false], ['assignee', false]]);

    it('validates the title', function () {
        $w = checklistWorld();

        $this->actingAs($w['owner'])->post(route('tasks.checklist.store', $w['task']), ['title' => ''])->assertSessionHasErrors('title');
        $this->actingAs($w['owner'])->post(route('tasks.checklist.store', $w['task']), ['title' => str_repeat('x', 256)])->assertSessionHasErrors('title');

        expect(Checklist::count())->toBe(0);
    });

    it('appends new items at the end', function () {
        $w = checklistWorld();

        foreach (['One', 'Two', 'Three'] as $title) {
            $this->actingAs($w['member'])->post(route('tasks.checklist.store', $w['task']), ['title' => $title]);
        }

        expect(itemTitles($w['task']))->toBe(['One', 'Two', 'Three']);
    });

    it('answers 404 for an item of another task', function () {
        $w = checklistWorld();
        $foreign = item(Task::factory()->create(['project_id' => $w['project']->id]), 'Elsewhere');

        $this->actingAs($w['owner'])->patch(route('tasks.checklist.update', [$w['task'], $foreign]), ['title' => 'x'])->assertNotFound();
        $this->actingAs($w['owner'])->delete(route('tasks.checklist.destroy', [$w['task'], $foreign]))->assertNotFound();
        $this->actingAs($w['owner'])->post(route('tasks.checklist.toggle', [$w['task'], $foreign]), ['completed' => 1])->assertNotFound();
    });
});

describe('independent tasks', function () {
    it('give the creator everything, an assignee only the ticks, and everyone else 404', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $stranger = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);

        $this->actingAs($creator)->post(route('tasks.checklist.store', $task), ['title' => 'Mine'])->assertSessionHasNoErrors();
        $row = Checklist::firstOrFail();

        $this->actingAs($assignee)->post(route('tasks.checklist.toggle', [$task, $row]), ['completed' => 1])->assertSessionHasNoErrors();
        $this->actingAs($assignee)->post(route('tasks.checklist.store', $task), ['title' => 'No'])->assertForbidden();
        $this->actingAs($assignee)->delete(route('tasks.checklist.destroy', [$task, $row]))->assertForbidden();
        $this->actingAs($stranger)->post(route('tasks.checklist.toggle', [$task, $row]), ['completed' => 0])->assertNotFound();
        $this->actingAs($stranger)->get(route('tasks.checklist.index', $task))->assertNotFound();

        expect((bool) $row->fresh()->completed)->toBeTrue();
        $this->actingAs($creator)->delete(route('tasks.checklist.destroy', [$task, $row]))->assertRedirect();
        expect(Checklist::count())->toBe(0);
    });
});

describe('progress (G14, G11)', function () {
    it('is the share of done items and ignores the manual field', function () {
        $w = checklistWorld();
        item($w['task'], 'a', true);
        item($w['task'], 'b');
        item($w['task'], 'c');
        item($w['task'], 'd');
        $task = $w['task']->fresh();

        expect($task->progress_percentage)->toBe(25)->and($task->getRawOriginal('progress_percentage'))->toBe(80)
            ->and(app(ProgressService::class)->forTask($task))->toBe(['completed' => 1, 'total' => 4, 'percent' => 25, 'source' => 'checklist'])
            ->and($task->dialogPayload($w['owner'])['progress'])->toBe(25);
    });

    it('rounds and reaches 100 when everything is done', function () {
        $w = checklistWorld();
        item($w['task'], 'a', true);
        item($w['task'], 'b', true);
        item($w['task'], 'c');
        expect($w['task']->fresh()->progress_percentage)->toBe(67);

        Checklist::where('task_id', $w['task']->id)->update(['completed' => true]);
        expect($w['task']->fresh()->progress_percentage)->toBe(100);
    });

    it('uses the manual field when there are no items, and again when the last item goes', function () {
        $w = checklistWorld();
        expect($w['task']->fresh()->progress_percentage)->toBe(80)
            ->and(app(ProgressService::class)->forTask($w['task']->fresh())['source'])->toBe('manual');

        $only = item($w['task'], 'only', true);
        expect($w['task']->fresh()->progress_percentage)->toBe(100);

        $this->actingAs($w['owner'])->delete(route('tasks.checklist.destroy', [$w['task'], $only]));
        expect($w['task']->fresh()->progress_percentage)->toBe(80);
    });

    it('does not let the manual field change the number while items exist', function () {
        $w = checklistWorld();
        item($w['task'], 'a', true);
        item($w['task'], 'b');

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), [
            'title' => $w['task']->title, 'status' => $w['task']->status->value, 'priority' => $w['task']->priority->value, 'progress_percentage' => 10,
        ])->assertSessionHasNoErrors();

        expect($w['task']->fresh()->progress_percentage)->toBe(50)->and($w['task']->fresh()->getRawOriginal('progress_percentage'))->toBe(80);
    });

    it('changes the manual field when there are no items', function () {
        $w = checklistWorld();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), [
            'title' => $w['task']->title, 'status' => $w['task']->status->value, 'priority' => $w['task']->priority->value, 'progress_percentage' => 35,
        ])->assertSessionHasNoErrors();

        expect($w['task']->fresh()->progress_percentage)->toBe(35);
    });

    it('is the same number on the task row of the tasks page and the project page, and in the dialog data', function () {
        $w = checklistWorld();
        item($w['task'], 'a', true);
        item($w['task'], 'b');
        item($w['task'], 'c');
        item($w['task'], 'd');

        foreach ([route('tasks.index'), route('projects.show', $w['project'])] as $url) {
            $html = $this->actingAs($w['member'])->get($url)->assertOk()->getContent();
            expect($html)->toContain('progress&quot;:25');
            expect($html)->not->toContain('progress&quot;:80');
        }
    });

    it('keeps the project list and the project page in step, with project progress still G11', function () {
        $w = checklistWorld();
        $w['task']->update(['status' => 'in_progress']);
        item($w['task'], 'a', true);
        item($w['task'], 'b', true);

        $list = $this->actingAs($w['owner'])->get(route('projects.index'))->viewData('projects')->getCollection()->firstWhere('id', $w['project']->id);
        $page = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->viewData('progress');
        $service = app(ProgressService::class);

        expect($service->forListedProject($list))->toBe($page)
            ->and($page['percent'])->toBe(0)
            ->and($page['total'])->toBe(1);
    });
});

describe('order', function () {
    it('reorders with move up and down and stays stable after a delete', function () {
        $w = checklistWorld();
        $a = item($w['task'], 'A');
        $b = item($w['task'], 'B');
        $c = item($w['task'], 'C');
        $d = item($w['task'], 'D');
        $move = fn (Checklist $row, string $direction) => $this->actingAs($w['member'])->post(route('tasks.checklist.move', [$w['task'], $row]), ['direction' => $direction])->assertSessionHasNoErrors();

        $move($c, 'up');
        expect(itemTitles($w['task']))->toBe(['A', 'C', 'B', 'D']);

        $this->actingAs($w['member'])->delete(route('tasks.checklist.destroy', [$w['task'], $a]));
        expect(itemTitles($w['task']))->toBe(['C', 'B', 'D'])
            ->and(Checklist::where('task_id', $w['task']->id)->orderBy('order')->pluck('order')->all())->toBe([1, 2, 3]);

        $move($d, 'up');
        expect(itemTitles($w['task']))->toBe(['C', 'D', 'B']);
        $move($c, 'up');
        $move($b, 'down');
        expect(itemTitles($w['task']))->toBe(['C', 'D', 'B']);
        $move($c, 'down');
        expect(itemTitles($w['task']))->toBe(['D', 'C', 'B']);
    });

    it('handles items that share an order value from older data', function () {
        $w = checklistWorld();
        item($w['task'], 'A', false, 1);
        $b = item($w['task'], 'B', false, 1);
        item($w['task'], 'C', false, 1);

        $this->actingAs($w['member'])->post(route('tasks.checklist.move', [$w['task'], $b]), ['direction' => 'down'])->assertSessionHasNoErrors();

        expect(itemTitles($w['task']))->toHaveCount(3)->and(Checklist::pluck('order')->unique()->count())->toBe(3);
    });

    it('rejects an unknown direction', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'A');

        $this->actingAs($w['member'])->post(route('tasks.checklist.move', [$w['task'], $row]), ['direction' => 'sideways'])->assertSessionHasErrors('direction');
    });
});

describe('archived projects and teams (Q27)', function () {
    it('refuse every checklist write', function (string $what, string $who) {
        $w = checklistWorld();
        $row = item($w['task'], 'Step');
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();

        $this->actingAs($w[$who])->post(route('tasks.checklist.store', $w['task']), ['title' => 'New'])->assertForbidden();
        $this->actingAs($w[$who])->patch(route('tasks.checklist.update', [$w['task'], $row]), ['title' => 'Changed'])->assertForbidden();
        $this->actingAs($w[$who])->post(route('tasks.checklist.toggle', [$w['task'], $row]), ['completed' => 1])->assertForbidden();
        $this->actingAs($w[$who])->post(route('tasks.checklist.move', [$w['task'], $row]), ['direction' => 'down'])->assertForbidden();
        $this->actingAs($w[$who])->delete(route('tasks.checklist.destroy', [$w['task'], $row]))->assertForbidden();

        expect(itemTitles($w['task']))->toBe(['Step'])->and((bool) $row->fresh()->completed)->toBeFalse();
        $this->actingAs($w[$who])->get(route('tasks.checklist.index', $w['task']))->assertOk()->assertSee('Step');
    })->with(['project', 'team'])->with(['owner', 'admin', 'member', 'assignee']);
});

describe('deleting and restoring the task', function () {
    it('keeps the checklist with the task through the Trash and back', function () {
        $w = checklistWorld();
        item($w['task'], 'A', true);
        item($w['task'], 'B');

        $this->actingAs($w['owner'])->delete(route('tasks.destroy', $w['task']))->assertRedirect();
        expect(Task::find($w['task']->id))->toBeNull()
            ->and(Checklist::where('task_id', $w['task']->id)->count())->toBe(2);
        $this->actingAs($w['owner'])->get(route('tasks.checklist.index', $w['task']))->assertNotFound();
        $this->actingAs($w['owner'])->post(route('tasks.checklist.store', $w['task']), ['title' => 'X'])->assertNotFound();

        $this->actingAs($w['owner'])->post(route('tasks.restore', $w['task']))->assertRedirect();

        expect(itemTitles($w['task']))->toBe(['A', 'B']);
        $this->actingAs($w['owner'])->get(route('tasks.checklist.index', $w['task']))->assertOk()->assertSee('A')->assertSee('B');
        expect($w['task']->fresh()->progress_percentage)->toBe(50);
    });

    it('removes the items for good with a permanent delete of the task', function () {
        $w = checklistWorld();
        item($w['task'], 'A');

        $w['task']->forceDelete();

        expect(Checklist::count())->toBe(0);
    });
});

describe('not subtasks', function () {
    it('are never listed as tasks or counted as subtasks', function () {
        $w = checklistWorld();
        item($w['task'], 'Unique checklist item xyz');
        $before = Task::count();

        $tasks = $this->actingAs($w['owner'])->get(route('tasks.index'))->getContent();
        $page = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->getContent();

        expect(Task::count())->toBe($before)->and($tasks)->not->toContain('Unique checklist item xyz')->and($page)->not->toContain('Unique checklist item xyz')
            ->and($w['task']->subtasks()->count())->toBe(0);
        expect(app(ProgressService::class)->forProject($w['project'])['total'])->toBe(1);
    });
});

describe('non-members', function () {
    it('get 404 on every checklist route', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'A');
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->get(route('tasks.checklist.index', $w['task']))->assertNotFound();
        $this->actingAs($outsider)->post(route('tasks.checklist.store', $w['task']), ['title' => 'x'])->assertNotFound();
        $this->actingAs($outsider)->patch(route('tasks.checklist.update', [$w['task'], $row]), ['title' => 'x'])->assertNotFound();
        $this->actingAs($outsider)->post(route('tasks.checklist.toggle', [$w['task'], $row]), ['completed' => 1])->assertNotFound();
        $this->actingAs($outsider)->post(route('tasks.checklist.move', [$w['task'], $row]), ['direction' => 'down'])->assertNotFound();
        $this->actingAs($outsider)->delete(route('tasks.checklist.destroy', [$w['task'], $row]))->assertNotFound();

        expect(itemTitles($w['task']))->toBe(['A']);
    });

    it('redirects guests to login', function () {
        $w = checklistWorld();

        $this->post(route('tasks.checklist.store', $w['task']), ['title' => 'x'])->assertRedirect(route('login'));
    });
});

describe('the checklist panel', function () {
    it('has ability buttons with the reason where denied', function (string $who, DenialReason $reason) {
        $w = checklistWorld();
        $row = item($w['task'], 'Step');

        $html = $this->actingAs($w[$who])->get(route('tasks.checklist.index', $w['task']))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'update', 'task:'.$w['task']->id), $reason);
        expectDisabledWith(controlFor($html, 'update', 'item-edit:'.$row->id), $reason);
        expectDisabledWith(controlFor($html, 'update', 'item-delete:'.$row->id), $reason);
        expectDisabledWith(controlFor($html, 'update', 'item-down:'.$row->id), $reason);
        expectDisabledWith(controlFor($html, 'update', 'item-up:'.$row->id), $reason);
    })->with([['viewer', DenialReason::ViewerReadOnly], ['assignee', DenialReason::ViewerReadOnly]]);

    it('lets an assignee tick but not edit, and a plain viewer do neither', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'Step');

        $assignee = $this->actingAs($w['assignee'])->get(route('tasks.checklist.index', $w['task']))->getContent();
        $viewer = $this->actingAs($w['viewer'])->get(route('tasks.checklist.index', $w['task']))->getContent();

        expectEnabled(controlFor($assignee, 'updateProgress', 'item:'.$row->id));
        expectDisabledWith(controlFor($viewer, 'updateProgress', 'item:'.$row->id), DenialReason::ViewerReadOnly);
    });

    it('enables everything for a member, and shows the progress source', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'Step', true);

        $html = $this->actingAs($w['member'])->get(route('tasks.checklist.index', $w['task']))->getContent();

        expectEnabled(controlFor($html, 'update', 'task:'.$w['task']->id));
        expectEnabled(controlFor($html, 'update', 'item-delete:'.$row->id));
        expectEnabled(controlFor($html, 'updateProgress', 'item:'.$row->id));
        expect(preg_replace('/\s+/', ' ', $html))->toContain('1 of 1 done')->toContain('Progress follows the checklist');
    });

    it('shows the archive reason on an archived project', function () {
        $w = checklistWorld();
        $row = item($w['task'], 'Step');
        $w['project']->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($w['member'])->get(route('tasks.checklist.index', $w['task']))->getContent();

        expectDisabledWith(controlFor($html, 'update', 'task:'.$w['task']->id), DenialReason::ProjectArchived);
        expectDisabledWith(controlFor($html, 'updateProgress', 'item:'.$row->id), DenialReason::ProjectArchived);
    });

    it('is loaded into the details dialog of the tasks page and the project page', function () {
        $w = checklistWorld();

        foreach ([route('tasks.index'), route('projects.show', $w['project'])] as $url) {
            expect($this->actingAs($w['member'])->get($url)->getContent())->toContain('data-task-checklist')->toContain(url('tasks'));
        }
    });
});
