<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

function taskPayload(array $overrides = []): array
{
    return array_merge(['title' => 'New task', 'status' => 'backlog', 'priority' => 'low'], $overrides);
}

describe('team_id on projects', function () {
    it('rejects a team the user does not belong to', function () {
        $team = Team::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('projects.store'), ['team_id' => $team->id, 'name' => 'Intruder'])
            ->assertSessionHasErrors('team_id');

        expect(Project::where('name', 'Intruder')->exists())->toBeFalse();
    });

    it('rejects a team where the user is only a viewer', function () {
        [$team, $viewer] = teamWithMember('viewer');

        $this->actingAs($viewer)
            ->post(route('projects.store'), ['team_id' => $team->id, 'name' => 'Nope'])
            ->assertSessionHasErrors('team_id');
    });

    it('accepts a team where the user is a member', function () {
        [$team, $member] = teamWithMember('member');

        $this->actingAs($member)
            ->post(route('projects.store'), ['team_id' => $team->id, 'name' => 'Allowed'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        expect(Project::where('name', 'Allowed')->exists())->toBeTrue();
    });

    it('rejects moving a project into a foreign team', function () {
        [$project, $admin] = projectWithMember('admin');
        $foreign = Team::factory()->create();

        $this->actingAs($admin)
            ->put(route('projects.update', $project), ['team_id' => $foreign->id])
            ->assertSessionHasErrors('team_id');

        expect($project->fresh()->team_id)->toBe($project->team_id);
    });

    it('allows editing a project without re-checking its unchanged team', function () {
        [$project, $admin] = projectWithMember('admin');

        $this->actingAs($admin)
            ->put(route('projects.update', $project), ['team_id' => $project->team_id, 'name' => 'Same team'])
            ->assertSessionHasNoErrors();
    });
});

describe('project_id on tasks', function () {
    it('rejects a project the user is not in', function () {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id]))
            ->assertSessionHasErrors('project_id');

        expect(Task::where('title', 'New task')->exists())->toBeFalse();
    });

    it('rejects a project where the user is a viewer', function () {
        [$project, $viewer] = projectWithMember('viewer');

        $this->actingAs($viewer)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id]))
            ->assertSessionHasErrors('project_id');
    });

    it('accepts a project where the user is a member', function () {
        [$project, $member] = projectWithMember('member');

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id]))
            ->assertSessionHasNoErrors();

        expect(Task::where('title', 'New task')->where('project_id', $project->id)->exists())->toBeTrue();
    });

    it('accepts a team member through the default team role', function () {
        $project = Project::factory()->create();
        [, $member] = teamWithMember('member', $project->team);

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id]))
            ->assertSessionHasNoErrors();
    });

    it('rejects moving a task into a foreign project on update', function () {
        [$project, $member] = projectWithMember('member');
        $task = projectTask($project);
        $foreign = Project::factory()->create();

        $this->actingAs($member)
            ->put(route('tasks.update', $task), taskPayload(['project_id' => $foreign->id]))
            ->assertSessionHasErrors('project_id');

        expect($task->fresh()->project_id)->toBe($project->id);
    });
});

describe('parent_task_id', function () {
    it('rejects a parent task the user cannot see', function () {
        $user = User::factory()->create();
        $foreignParent = Task::factory()->personal()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), taskPayload(['parent_task_id' => $foreignParent->id]))
            ->assertSessionHasErrors('parent_task_id');
    });

    it('rejects a parent from a different project', function () {
        [$project, $member] = projectWithMember('member');
        $parentElsewhere = Task::factory()->personal()->create(['user_id' => $member->id]);

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id, 'parent_task_id' => $parentElsewhere->id]))
            ->assertSessionHasErrors('parent_task_id');
    });

    it('accepts a visible parent in the same project', function () {
        [$project, $member] = projectWithMember('member');
        $parent = projectTask($project);

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id, 'parent_task_id' => $parent->id]))
            ->assertSessionHasNoErrors();

        expect(Task::where('title', 'New task')->first()->parent_task_id)->toBe($parent->id);
    });

    it('rejects a task as its own parent or a descendant as parent', function () {
        $user = User::factory()->create();
        $task = Task::factory()->personal()->create(['user_id' => $user->id]);
        $child = Task::factory()->personal()->create(['user_id' => $user->id, 'parent_task_id' => $task->id]);

        $this->actingAs($user)
            ->put(route('tasks.update', $task), taskPayload(['parent_task_id' => $task->id]))
            ->assertSessionHasErrors('parent_task_id');
        $this->actingAs($user)
            ->put(route('tasks.update', $task), taskPayload(['parent_task_id' => $child->id]))
            ->assertSessionHasErrors('parent_task_id');
    });
});

describe('assignee_ids', function () {
    it('rejects an assignee who is not in the project', function () {
        [$project, $member] = projectWithMember('member');
        $stranger = User::factory()->create();

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload(['project_id' => $project->id, 'assignee_ids' => [$stranger->id]]))
            ->assertSessionHasErrors('assignee_ids.0');

        expect(Task::where('title', 'New task')->exists())->toBeFalse();
    });

    it('accepts project members and team members as assignees', function () {
        [$project, $member] = projectWithMember('member');
        [, $projectMate] = projectWithMember('viewer', $project);
        [, $teamMate] = teamWithMember('member', $project->team);

        $this->actingAs($member)
            ->post(route('tasks.store'), taskPayload([
                'project_id' => $project->id,
                'assignee_ids' => [$projectMate->id, $teamMate->id],
            ]))
            ->assertSessionHasNoErrors();

        expect(Task::where('title', 'New task')->first()->assignees()->count())->toBe(2);
    });

    it('rejects assigning an unrelated user to an independent task', function () {
        $user = User::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), taskPayload(['assignee_ids' => [$stranger->id]]))
            ->assertSessionHasErrors('assignee_ids.0');
    });

    it('accepts a teammate or oneself on an independent task', function () {
        [$team, $user] = teamWithMember('member');
        [, $teammate] = teamWithMember('member', $team);

        $this->actingAs($user)
            ->post(route('tasks.store'), taskPayload(['assignee_ids' => [$teammate->id, $user->id]]))
            ->assertSessionHasNoErrors();
    });

    it('rejects a foreign assignee on update but keeps existing assignees valid', function () {
        [$project, $member] = projectWithMember('member');
        $task = projectTask($project);
        $leftTeam = User::factory()->create();
        $task->assignees()->attach($leftTeam->id, ['assigned_by' => $member->id, 'assigned_at' => now()]);
        $stranger = User::factory()->create();

        $this->actingAs($member)
            ->put(route('tasks.update', $task), taskPayload(['assignee_ids' => [$leftTeam->id, $stranger->id]]))
            ->assertSessionHasErrors('assignee_ids.1');

        $this->actingAs($member)
            ->put(route('tasks.update', $task), taskPayload(['assignee_ids' => [$leftTeam->id]]))
            ->assertSessionHasNoErrors();
    });
});

it('lets an assignee submit the edit form without tripping relation checks', function () {
    $task = projectTask(Project::factory()->create());
    $assignee = User::factory()->create();
    teamWithMember('viewer', $task->project->team, $assignee);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);

    $this->actingAs($assignee)
        ->put(route('tasks.update', $task), taskPayload([
            'project_id' => $task->project_id,
            'assignee_ids' => [$assignee->id],
            'status' => 'in_progress',
        ]))
        ->assertSessionHasNoErrors();

    expect($task->fresh()->status->value)->toBe('in_progress');
});
