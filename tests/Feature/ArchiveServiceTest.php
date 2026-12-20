<?php

use App\Models\Project;
use App\Models\Task;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Auth\Access\AuthorizationException;

describe('teams', function () {
    it('are archived and restored by owners and admins', function (string $role) {
        [$team, $actor] = teamWithMember($role);

        app(TeamService::class)->archive($team, $actor);
        expect($team->fresh()->archived_at)->not->toBeNull()
            ->and($team->isArchived())->toBeTrue();

        app(TeamService::class)->restore($team, $actor);
        expect($team->fresh()->archived_at)->toBeNull()
            ->and($team->isArchived())->toBeFalse();
    })->with(['owner', 'admin']);

    it('refuse members and viewers', function (string $role) {
        [$team, $actor] = teamWithMember($role);

        expect(fn () => app(TeamService::class)->archive($team, $actor))->toThrow(AuthorizationException::class);

        $team->forceFill(['archived_at' => now()])->save();

        expect(fn () => app(TeamService::class)->restore($team->fresh(), $actor))->toThrow(AuthorizationException::class)
            ->and($team->fresh()->archived_at)->not->toBeNull();
    })->with(['member', 'viewer']);

    it('cannot be archived twice or restored while active', function () {
        [$team, $owner] = teamWithMember('owner');

        expect(fn () => app(TeamService::class)->restore($team, $owner))->toThrow(AuthorizationException::class);

        app(TeamService::class)->archive($team, $owner);

        expect(fn () => app(TeamService::class)->archive($team, $owner))->toThrow(AuthorizationException::class);
    });

    it('can be archived without an actor, which is idempotent', function () {
        [$team] = teamWithMember('owner');
        $service = app(TeamService::class);

        $service->archive($team);
        $first = $team->fresh()->archived_at;
        $service->archive($team->fresh());

        expect($team->fresh()->archived_at->equalTo($first))->toBeTrue();
    });

    it('freeze their projects and tasks until restored', function () {
        [$project, $owner] = projectWithMember('owner');
        teamWithMember('owner', $project->team, $owner);
        $task = projectTask($project, $owner);

        app(TeamService::class)->archive($project->team, $owner);

        expect($owner->can('update', $task->fresh()))->toBeFalse();

        app(TeamService::class)->restore($project->team->fresh(), $owner);

        expect($owner->can('update', $task->fresh()))->toBeTrue()
            ->and($project->fresh()->archived_at)->toBeNull();
    });
});

describe('projects', function () {
    it('are archived and restored by owners and admins', function (string $role) {
        [$project, $actor] = projectWithMember($role);

        app(ProjectService::class)->archive($project, $actor);
        expect($project->fresh()->archived_at)->not->toBeNull()
            ->and($project->isArchived())->toBeTrue();

        app(ProjectService::class)->restore($project, $actor);
        expect($project->fresh()->archived_at)->toBeNull();
    })->with(['owner', 'admin']);

    it('refuse members and viewers', function (string $role) {
        [$project, $actor] = projectWithMember($role);

        expect(fn () => app(ProjectService::class)->archive($project, $actor))->toThrow(AuthorizationException::class)
            ->and($project->fresh()->archived_at)->toBeNull();
    })->with(['member', 'viewer']);

    it('keep their tasks as they are', function () {
        [$project, $owner] = projectWithMember('owner');
        $task = projectTask($project, $owner);

        app(ProjectService::class)->archive($project, $owner);

        expect(Task::find($task->id)->project_id)->toBe($project->id)
            ->and($owner->can('update', $task->fresh()))->toBeFalse();
    });

    it('stay frozen while their team is archived, and cannot be restored then', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $project->team->forceFill(['archived_at' => now()])->save();

        expect(fn () => app(ProjectService::class)->restore($project->fresh(), $owner))->toThrow(AuthorizationException::class);
    });

    it('can be archived without an actor', function () {
        $project = Project::factory()->create();

        app(ProjectService::class)->archive($project);

        expect($project->fresh()->archived_at)->not->toBeNull();
    });
});
