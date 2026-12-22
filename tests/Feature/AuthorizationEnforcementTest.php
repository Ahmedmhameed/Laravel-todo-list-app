<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

describe('non-members get 404', function () {
    it('hides project tasks from outsiders', function (string $method, string $route) {
        $task = projectTask(Project::factory()->create());
        $outsider = User::factory()->create();

        $this->actingAs($outsider)
            ->call($method, route($route, $task), ['title' => 'x', 'status' => 'backlog', 'priority' => 'low'])
            ->assertNotFound();
    })->with([
        'update' => ['PUT', 'tasks.update'],
        'destroy' => ['DELETE', 'tasks.destroy'],
    ]);

    it('hides other users independent tasks', function () {
        $task = Task::factory()->personal()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('tasks.comments.index', $task))
            ->assertNotFound();
    });

    it('hides projects from outsiders', function (string $method, string $route) {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->create())
            ->call($method, route($route, $project), ['name' => 'x'])
            ->assertNotFound();
    })->with([
        'show' => ['GET', 'projects.show'],
        'update' => ['PUT', 'projects.update'],
        'destroy' => ['DELETE', 'projects.destroy'],
    ]);

    it('hides teams from outsiders', function (string $method, string $route) {
        $team = Team::factory()->create();

        $this->actingAs(User::factory()->create())
            ->call($method, route($route, $team), ['name' => 'x'])
            ->assertNotFound();
    })->with([
        'show' => ['GET', 'teams.show'],
        'update' => ['PUT', 'teams.update'],
        'destroy' => ['DELETE', 'teams.destroy'],
    ]);
});

describe('tasks', function () {
    it('forbids viewers from updating or deleting', function () {
        [$project, $viewer] = projectWithMember('viewer');
        $task = projectTask($project);

        $this->actingAs($viewer)
            ->put(route('tasks.update', $task), ['title' => 'hacked', 'status' => 'backlog', 'priority' => 'low'])
            ->assertForbidden();
        $this->actingAs($viewer)->delete(route('tasks.destroy', $task))->assertForbidden();

        expect($task->fresh()->title)->toBe($task->title)
            ->and(Task::find($task->id))->not->toBeNull();
    });

    it('lets members edit any task but delete only their own', function () {
        [$project, $member] = projectWithMember('member');
        $other = projectTask($project);
        $own = projectTask($project, $member);

        $this->actingAs($member)
            ->put(route('tasks.update', $other), ['title' => 'Renamed', 'status' => 'in_progress', 'priority' => 'low'])
            ->assertRedirect(route('tasks.index'));
        expect($other->fresh()->title)->toBe('Renamed');

        $this->actingAs($member)->delete(route('tasks.destroy', $other))->assertForbidden();
        $this->actingAs($member)->delete(route('tasks.destroy', $own))->assertRedirect(route('tasks.index'));

        expect(Task::find($other->id))->not->toBeNull()
            ->and(Task::find($own->id))->toBeNull();
    });

    it('lets admins delete any task', function () {
        [$project, $admin] = projectWithMember('admin');
        $task = projectTask($project);

        $this->actingAs($admin)->delete(route('tasks.destroy', $task))->assertRedirect(route('tasks.index'));

        expect(Task::find($task->id))->toBeNull();
    });

    it('limits an assignee to status and progress', function () {
        $task = projectTask(Project::factory()->create());
        $task->update(['priority' => 'low', 'status' => 'backlog']);
        $assignee = User::factory()->create();
        teamWithMember('viewer', $task->project->team, $assignee);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);
        $originalTitle = $task->title;

        $this->actingAs($assignee)
            ->put(route('tasks.update', $task), [
                'title' => 'Attempted rename',
                'status' => 'completed',
                'priority' => 'critical',
                'progress_percentage' => 100,
                'assignee_ids' => [],
            ])
            ->assertRedirect(route('tasks.index'));

        $task->refresh();
        expect($task->status->value)->toBe('completed')
            ->and($task->progress_percentage)->toBe(100)
            ->and($task->completed_at)->not->toBeNull()
            ->and($task->title)->toBe($originalTitle)
            ->and($task->priority->value)->toBe('low')
            ->and($task->assignees()->count())->toBe(1);

        $this->actingAs($assignee)->delete(route('tasks.destroy', $task))->assertForbidden();
    });

    it('lets team members see project tasks without a project row', function () {
        $task = projectTask(Project::factory()->create(['name' => 'Hidden gem']));
        $task->update(['title' => 'Team visible task']);
        [, $teamMember] = teamWithMember('member', $task->project->team);

        $this->actingAs($teamMember)->get(route('tasks.index'))->assertSee('Team visible task');
    });

    it('lets the creator of an independent task manage it', function () {
        $creator = User::factory()->create();
        $task = Task::factory()->personal()->create(['user_id' => $creator->id]);

        $this->actingAs($creator)
            ->put(route('tasks.update', $task), ['title' => 'Mine', 'status' => 'backlog', 'priority' => 'low'])
            ->assertRedirect(route('tasks.index'));
        $this->actingAs($creator)->delete(route('tasks.destroy', $task))->assertRedirect(route('tasks.index'));
    });
});

describe('projects', function () {
    it('forbids members from updating or deleting', function () {
        [$project, $member] = projectWithMember('member');

        $this->actingAs($member)->put(route('projects.update', $project), ['name' => 'Nope'])->assertForbidden();
        $this->actingAs($member)->delete(route('projects.destroy', $project), ['current_password' => 'password'])->assertForbidden();

        expect($project->fresh())->not->toBeNull()->and($project->fresh()->name)->toBe($project->name);
    });

    it('lets admins update, and refuses to delete a project that is not archived', function () {
        [$project, $admin] = projectWithMember('admin');

        $this->actingAs($admin)->put(route('projects.update', $project), ['name' => 'Renamed'])
            ->assertRedirect(route('projects.index'));
        $this->actingAs($admin)->delete(route('projects.destroy', $project), ['current_password' => 'password'])->assertForbidden();

        expect($project->fresh()->name)->toBe('Renamed');
    });

    it('lets owners and admins delete an archived project', function (string $role) {
        [$project, $user] = projectWithMember($role);
        $project->forceFill(['archived_at' => now()])->save();

        $this->actingAs($user)->delete(route('projects.destroy', $project), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertRedirect(route('projects.index'));

        expect(Project::find($project->id))->toBeNull();
    })->with(['owner', 'admin']);

    it('lets viewers read but not edit', function () {
        [$project, $viewer] = projectWithMember('viewer');

        $this->actingAs($viewer)->get(route('projects.show', $project))->assertOk();
        $this->actingAs($viewer)->put(route('projects.update', $project), ['name' => 'Nope'])->assertForbidden();
    });
});

describe('teams', function () {
    it('forbids members from updating or deleting', function () {
        [$team, $member] = teamWithMember('member');

        $this->actingAs($member)->put(route('teams.update', $team), ['name' => 'Nope'])->assertForbidden();
        $this->actingAs($member)->delete(route('teams.destroy', $team), ['current_password' => 'password'])->assertForbidden();

        expect(Team::find($team->id))->not->toBeNull();
    });

    it('lets admins update but not delete, even when archived', function () {
        [$team, $admin] = teamWithMember('admin');

        $this->actingAs($admin)->put(route('teams.update', $team), ['name' => 'Renamed'])
            ->assertRedirect(route('teams.index'));
        $team->forceFill(['archived_at' => now()])->save();
        $this->actingAs($admin)->delete(route('teams.destroy', $team), ['current_password' => 'password'])->assertForbidden();

        expect($team->fresh()->name)->toBe('Renamed');
    });

    it('lets owners delete an archived team', function () {
        [$team, $owner] = teamWithMember('owner');
        $team->forceFill(['archived_at' => now()])->save();

        $this->actingAs($owner)->delete(route('teams.destroy', $team), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertRedirect(route('teams.index'));

        expect(Team::find($team->id))->toBeNull();
    });
});
