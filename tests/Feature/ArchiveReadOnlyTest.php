<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * Write abilities per policy. Everything here is false for every role on an archived
 * team or project (Q27). Reads stay allowed.
 */
dataset('team writes', ['update', 'archive', 'invite', 'manageMembers', 'createProject', 'transferOwnership', 'leave']);
dataset('project writes', ['update', 'archive', 'manageMembers', 'createTask']);
dataset('task writes', ['update', 'updateProgress', 'assign', 'delete', 'comment', 'watch']);

function archivedTeamWith(string $role): array
{
    [$team, $user] = teamWithMember($role);
    $team->forceFill(['archived_at' => now()])->save();

    return [$team->fresh(), $user];
}

describe('archived team', function () {
    it('refuses every write to every role', function (string $ability) {
        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            [$team, $user] = archivedTeamWith($role);

            expect($user->can($ability, $team))->toBeFalse("{$role} -> {$ability}");
        }
    })->with('team writes');

    it('refuses member changes to every role', function () {
        foreach (['owner', 'admin'] as $role) {
            [$team, $actor] = archivedTeamWith($role);
            [, $target] = teamWithMember('member', $team);

            expect($actor->can('removeMember', [$team, $target]))->toBeFalse($role)
                ->and($actor->can('changeRole', [$team, $target, 'viewer']))->toBeFalse($role)
                ->and($actor->can('invite', [$team, 'member']))->toBeFalse($role);
        }
    });

    it('stays readable for every member', function () {
        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            [$team, $user] = archivedTeamWith($role);

            expect($user->can('view', $team))->toBeTrue($role);
        }
    });

    it('can be restored by owners and admins only', function () {
        $expected = ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false];

        foreach ($expected as $role => $allowed) {
            [$team, $user] = archivedTeamWith($role);

            expect($user->can('restore', $team))->toBe($allowed, $role);
        }
    });

    it('can be deleted by its owner only', function () {
        $expected = ['owner' => true, 'admin' => false, 'member' => false, 'viewer' => false];

        foreach ($expected as $role => $allowed) {
            [$team, $user] = archivedTeamWith($role);

            expect($user->can('delete', $team))->toBe($allowed, $role);
        }
    });

    it('cannot be restored or deleted by a non-member', function () {
        [$team] = archivedTeamWith('owner');
        $stranger = User::factory()->create();

        expect($stranger->can('restore', $team))->toBeFalse()
            ->and($stranger->can('delete', $team))->toBeFalse();
    });

    it('allows writes again once restored', function () {
        [$team, $owner] = archivedTeamWith('owner');
        $team->forceFill(['archived_at' => null])->save();

        expect($owner->can('update', $team->fresh()))->toBeTrue()
            ->and($owner->can('restore', $team->fresh()))->toBeFalse();
    });
});

describe('archived team projects and tasks', function () {
    it('freezes the projects and tasks of an archived team', function () {
        [$project, $owner] = projectWithMember('owner');
        $task = projectTask($project, $owner);
        $project->team->forceFill(['archived_at' => now()])->save();
        $project = $project->fresh();
        $task = $task->fresh();

        expect($owner->can('view', $project))->toBeTrue()
            ->and($owner->can('view', $task))->toBeTrue();

        foreach (['update', 'archive', 'manageMembers', 'createTask', 'restore', 'delete'] as $ability) {
            expect($owner->can($ability, $project))->toBeFalse($ability);
        }

        foreach (['update', 'updateProgress', 'assign', 'delete', 'comment', 'watch'] as $ability) {
            expect($owner->can($ability, $task))->toBeFalse($ability);
        }
    });

    it('thaws them when the team is restored', function () {
        [$project, $owner] = projectWithMember('owner');
        $project->team->forceFill(['archived_at' => now()])->save();
        $project->team->forceFill(['archived_at' => null])->save();

        expect($owner->can('update', $project->fresh()))->toBeTrue();
    });

    it('keeps an archived project archived after its team is restored', function () {
        [$project, $owner] = projectWithMember('owner');
        $project->forceFill(['archived_at' => now()])->save();
        $project->team->forceFill(['archived_at' => now()])->save();
        $project->team->forceFill(['archived_at' => null])->save();

        expect($owner->can('update', $project->fresh()))->toBeFalse()
            ->and($owner->can('restore', $project->fresh()))->toBeTrue();
    });
});

describe('archived project', function () {
    it('refuses every write to every role', function (string $ability) {
        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

            expect($user->can($ability, $project))->toBeFalse("{$role} -> {$ability}");
        }
    })->with('project writes');

    it('stays readable for every member', function () {
        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

            expect($user->can('view', $project))->toBeTrue($role);
        }
    });

    it('refuses every task write to every role', function (string $ability) {
        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());
            $task = projectTask($project, $user);
            $task->assignees()->attach($user->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

            expect($user->can($ability, $task))->toBeFalse("{$role} -> task {$ability}");
        }
    })->with('task writes');

    it('keeps its tasks readable', function () {
        [$project, $user] = projectWithMember('viewer', Project::factory()->archived()->create());

        expect($user->can('view', projectTask($project)))->toBeTrue();
    });

    it('can be restored and deleted by owners and admins only', function () {
        $expected = ['owner' => true, 'admin' => true, 'member' => false, 'viewer' => false];

        foreach ($expected as $role => $allowed) {
            [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

            expect($user->can('restore', $project))->toBe($allowed, "restore {$role}")
                ->and($user->can('delete', $project))->toBe($allowed, "delete {$role}");
        }
    });

    it('uses the team role for restore and delete too', function () {
        $project = Project::factory()->archived()->create();
        [, $teamAdmin] = teamWithMember('admin', $project->team);
        [, $teamMember] = teamWithMember('member', $project->team);

        expect($teamAdmin->can('restore', $project))->toBeTrue()
            ->and($teamAdmin->can('delete', $project))->toBeTrue()
            ->and($teamMember->can('delete', $project))->toBeFalse();
    });

    it('allows writes again once restored', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $project->forceFill(['archived_at' => null])->save();

        expect($owner->can('update', $project->fresh()))->toBeTrue()
            ->and($owner->can('createTask', $project->fresh()))->toBeTrue()
            ->and($owner->can('restore', $project->fresh()))->toBeFalse();
    });
});

describe('independent tasks', function () {
    it('are not affected by any archive', function () {
        $user = User::factory()->create();
        $task = Task::factory()->personal()->create(['user_id' => $user->id]);

        expect($user->can('update', $task))->toBeTrue()
            ->and($user->can('delete', $task))->toBeTrue();
    });
});

describe('over HTTP', function () {
    it('rejects edits, task creation and task changes in an archived project', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $task = projectTask($project, $owner);

        $this->actingAs($owner)->put(route('projects.update', $project), ['name' => 'Nope'])->assertForbidden();
        $this->actingAs($owner)->put(route('tasks.update', $task), taskPayload(['title' => 'Nope']))->assertForbidden();
        $this->actingAs($owner)->delete(route('tasks.destroy', $task))->assertForbidden();
        $this->actingAs($owner)->post(route('tasks.store'), taskPayload(['title' => 'New', 'project_id' => $project->id]))->assertSessionHasErrors('project_id');
        $this->actingAs($owner)->get(route('projects.show', $project))->assertOk();

        expect($project->fresh()->name)->not->toBe('Nope')
            ->and(Task::find($task->id))->not->toBeNull()
            ->and(Task::where('title', 'New')->exists())->toBeFalse();
    });

    it('rejects edits in an archived team', function () {
        [$team, $owner] = archivedTeamWith('owner');

        $this->actingAs($owner)->put(route('teams.update', $team), ['name' => 'Nope'])->assertForbidden();
        $this->actingAs($owner)->get(route('teams.show', $team))->assertOk();
    });
});
