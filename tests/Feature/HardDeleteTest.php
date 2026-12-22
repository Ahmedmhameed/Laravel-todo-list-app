<?php

use App\Exceptions\UnconfirmedDeletionException;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * An archived project with 2 tasks, 3 subtasks (one nested, one in the trash) and a trashed task,
 * so the exact counts are 3 tasks and 3 subtasks, 2 of them trashed.
 *
 * @return array{project: Project, owner: User, tasks: array<int, Task>}
 */
function archivedProjectWithTasks(): array
{
    [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());

    $first = projectTask($project, $owner);
    $second = projectTask($project, $owner);
    $trashedTask = projectTask($project, $owner);
    $sub = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $first->id, 'user_id' => $owner->id]);
    Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $sub->id, 'user_id' => $owner->id]);
    $trashedSub = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $second->id, 'user_id' => $owner->id]);

    $first->assignees()->attach($owner->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);
    $trashedSub->delete();
    $trashedTask->delete();

    return ['project' => $project, 'owner' => $owner, 'tasks' => [$first, $second, $trashedTask]];
}

describe('foreign key', function () {
    it('makes the database refuse to delete a project that still has tasks', function () {
        $project = Project::factory()->create();
        $task = projectTask($project);

        expect(fn () => DB::transaction(fn () => DB::table('projects')->where('id', $project->id)->delete()))->toThrow(QueryException::class);

        expect($task->fresh()->project_id)->toBe($project->id)
            ->and(Project::find($project->id))->not->toBeNull();
    });

    it('counts trashed tasks too', function () {
        $project = Project::factory()->create();
        projectTask($project)->delete();

        expect(fn () => DB::transaction(fn () => DB::table('projects')->where('id', $project->id)->delete()))->toThrow(QueryException::class);
    });

    it('still lets a project without tasks go', function () {
        $project = Project::factory()->create();

        DB::table('projects')->where('id', $project->id)->delete();

        expect(Project::find($project->id))->toBeNull();
    });

    it('refuses a team delete that would orphan tasks', function () {
        $project = Project::factory()->create();
        projectTask($project);

        expect(fn () => DB::transaction(fn () => DB::table('teams')->where('id', $project->team_id)->delete()))->toThrow(QueryException::class);

        expect(Task::where('project_id', $project->id)->count())->toBe(1);
    });
});

describe('deletion impact', function () {
    it('counts every task and subtask, trashed ones included', function () {
        ['project' => $project] = archivedProjectWithTasks();
        projectTask(Project::factory()->create());
        Task::factory()->personal()->create();

        $impact = app(ProjectService::class)->deletionImpact($project);

        expect($impact->tasks)->toBe(3)
            ->and($impact->subtasks)->toBe(3)
            ->and($impact->trashed)->toBe(2)
            ->and($impact->total())->toBe(6);
    });

    it('says in its text that trashed tasks are counted', function () {
        ['project' => $project] = archivedProjectWithTasks();

        $message = app(ProjectService::class)->deletionImpact($project)->message('project', $project->name);

        expect($message)->toContain($project->name)
            ->and($message)->toContain('3 tasks')
            ->and($message)->toContain('3 subtasks')
            ->and($message)->toContain('trash')
            ->and($message)->toContain('cannot be undone');
    });

    it('adds up all projects of a team', function () {
        [$team, $owner] = teamWithMember('owner');
        $one = Project::factory()->create(['team_id' => $team->id]);
        $two = Project::factory()->create(['team_id' => $team->id]);
        $parent = projectTask($one, $owner);
        Task::factory()->create(['project_id' => $one->id, 'parent_task_id' => $parent->id, 'user_id' => $owner->id]);
        projectTask($two, $owner)->delete();
        projectTask(Project::factory()->create());

        $impact = app(TeamService::class)->deletionImpact($team);

        expect($impact->tasks)->toBe(2)
            ->and($impact->subtasks)->toBe(1)
            ->and($impact->trashed)->toBe(1);
    });

    it('includes a legacy subtask that sits outside the project', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $parent = projectTask($project, $owner);
        $stray = Task::factory()->personal()->create(['parent_task_id' => $parent->id]);

        $impact = app(ProjectService::class)->deletionImpact($project);

        expect($impact->tasks)->toBe(1)->and($impact->subtasks)->toBe(1);

        app(ProjectService::class)->delete($project, $impact->asConfirmation());

        expect(Task::withTrashed()->find($stray->id))->toBeNull();
    });
});

describe('hard delete of a project', function () {
    it('refuses without the counts and deletes nothing', function () {
        ['project' => $project] = archivedProjectWithTasks();

        expect(fn () => app(ProjectService::class)->delete($project, []))->toThrow(UnconfirmedDeletionException::class)
            ->and(fn () => app(ProjectService::class)->delete($project, ['tasks' => 3]))->toThrow(UnconfirmedDeletionException::class)
            ->and(fn () => app(ProjectService::class)->delete($project, ['subtasks' => 3]))->toThrow(UnconfirmedDeletionException::class);

        expect(Project::find($project->id))->not->toBeNull()
            ->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(6);
    });

    it('refuses wrong counts and deletes nothing', function (int $tasks, int $subtasks) {
        ['project' => $project] = archivedProjectWithTasks();

        expect(fn () => app(ProjectService::class)->delete($project, ['tasks' => $tasks, 'subtasks' => $subtasks]))
            ->toThrow(UnconfirmedDeletionException::class);

        expect(Project::find($project->id))->not->toBeNull()
            ->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(6);
    })->with([[2, 3], [4, 3], [3, 2], [3, 4], [3, 0], [0, 0], [6, 0], [0, 6], [1, 5]]);

    it('refuses counts that were right before a task was added', function () {
        ['project' => $project, 'owner' => $owner] = archivedProjectWithTasks();
        $confirmed = app(ProjectService::class)->deletionImpact($project)->asConfirmation();

        projectTask($project, $owner);

        expect(fn () => app(ProjectService::class)->delete($project, $confirmed))->toThrow(UnconfirmedDeletionException::class);

        expect(Project::find($project->id))->not->toBeNull();
    });

    it('carries the real counts in the exception', function () {
        ['project' => $project] = archivedProjectWithTasks();

        try {
            app(ProjectService::class)->delete($project, ['tasks' => 1, 'subtasks' => 1]);
        } catch (UnconfirmedDeletionException $exception) {
            expect($exception->impact->tasks)->toBe(3)->and($exception->impact->subtasks)->toBe(3);

            return;
        }

        $this->fail('Expected UnconfirmedDeletionException');
    });

    it('deletes the project and every task including trashed ones, with their children', function () {
        ['project' => $project, 'tasks' => $tasks] = archivedProjectWithTasks();
        $bystander = projectTask(Project::factory()->create());
        $personal = Task::factory()->personal()->create();
        $nullBefore = Task::withTrashed()->whereNull('project_id')->count();
        $tasks[0]->comments()->create(['user_id' => $tasks[0]->user_id, 'comment' => 'gone']);

        app(ProjectService::class)->delete($project, ['tasks' => 3, 'subtasks' => 3]);

        expect(Project::find($project->id))->toBeNull()
            ->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(0)
            ->and(Task::withTrashed()->whereNull('project_id')->count())->toBe($nullBefore)
            ->and(Task::find($bystander->id))->not->toBeNull()
            ->and(Task::find($personal->id))->not->toBeNull()
            ->and(DB::table('task_assignments')->count())->toBe(0)
            ->and(DB::table('task_comments')->count())->toBe(0);
    });

    it('accepts string counts as sent by a form', function () {
        ['project' => $project] = archivedProjectWithTasks();

        app(ProjectService::class)->delete($project, ['tasks' => '3', 'subtasks' => '3']);

        expect(Project::find($project->id))->toBeNull();
    });

    it('deletes an empty project with zero counts but not without them', function () {
        $project = Project::factory()->archived()->create();

        expect(fn () => app(ProjectService::class)->delete($project, []))->toThrow(UnconfirmedDeletionException::class);

        app(ProjectService::class)->delete($project, ['tasks' => 0, 'subtasks' => 0]);

        expect(Project::find($project->id))->toBeNull();
    });

    it('refuses a project that is not archived even with the right counts', function () {
        [$project] = projectWithMember('owner');
        projectTask($project);

        expect(fn () => app(ProjectService::class)->delete($project, ['tasks' => 1, 'subtasks' => 0]))->toThrow(DomainException::class);

        expect(Project::find($project->id))->not->toBeNull();
    });

    it('applies the policy when an actor is given', function (string $role, bool $allowed) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

        $attempt = fn () => app(ProjectService::class)->delete($project, ['tasks' => 0, 'subtasks' => 0], $user);

        if ($allowed) {
            $attempt();
            expect(Project::find($project->id))->toBeNull();
        } else {
            expect($attempt)->toThrow(AuthorizationException::class);
        }
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);
});

describe('hard delete of a team', function () {
    /**
     * @return array{team: Team, owner: User}
     */
    function archivedTeamWithProjects(): array
    {
        [$team, $owner] = teamWithMember('owner');
        $team->forceFill(['archived_at' => now()])->save();
        $one = Project::factory()->create(['team_id' => $team->id]);
        $two = Project::factory()->archived()->create(['team_id' => $team->id]);
        $parent = projectTask($one, $owner);
        Task::factory()->create(['project_id' => $one->id, 'parent_task_id' => $parent->id, 'user_id' => $owner->id]);
        projectTask($two, $owner)->delete();

        return ['team' => $team->fresh(), 'owner' => $owner];
    }

    it('refuses without or with wrong counts and deletes nothing', function () {
        ['team' => $team] = archivedTeamWithProjects();
        $service = app(TeamService::class);

        expect(fn () => $service->delete($team, []))->toThrow(UnconfirmedDeletionException::class)
            ->and(fn () => $service->delete($team, ['tasks' => 1, 'subtasks' => 1]))->toThrow(UnconfirmedDeletionException::class)
            ->and(fn () => $service->delete($team, ['tasks' => 2, 'subtasks' => 0]))->toThrow(UnconfirmedDeletionException::class);

        expect(Team::find($team->id))->not->toBeNull()
            ->and(Project::where('team_id', $team->id)->count())->toBe(2)
            ->and(Task::withTrashed()->count())->toBe(3);
    });

    it('deletes the team, its projects and all their tasks with the right counts', function () {
        ['team' => $team] = archivedTeamWithProjects();
        $bystander = projectTask(Project::factory()->create());

        app(TeamService::class)->delete($team, ['tasks' => 2, 'subtasks' => 1]);

        expect(Team::find($team->id))->toBeNull()
            ->and(Project::where('team_id', $team->id)->count())->toBe(0)
            ->and(Task::withTrashed()->count())->toBe(1)
            ->and(Task::find($bystander->id))->not->toBeNull()
            ->and(DB::table('team_members')->where('team_id', $team->id)->count())->toBe(0);
    });

    it('refuses a team that is not archived', function () {
        [$team] = teamWithMember('owner');

        expect(fn () => app(TeamService::class)->delete($team, ['tasks' => 0, 'subtasks' => 0]))->toThrow(DomainException::class);

        expect(Team::find($team->id))->not->toBeNull();
    });

    it('is for the owner only when an actor is given', function (string $role, bool $allowed) {
        [$team, $user] = teamWithMember($role);
        $team->forceFill(['archived_at' => now()])->save();

        $attempt = fn () => app(TeamService::class)->delete($team->fresh(), ['tasks' => 0, 'subtasks' => 0], $user);

        if ($allowed) {
            $attempt();
            expect(Team::find($team->id))->toBeNull();
        } else {
            expect($attempt)->toThrow(AuthorizationException::class);
        }
    })->with([['owner', true], ['admin', false], ['member', false], ['viewer', false]]);
});

describe('over HTTP', function () {
    it('rejects a project delete without counts, with wrong counts, and accepts the right ones', function () {
        ['project' => $project, 'owner' => $owner] = archivedProjectWithTasks();

        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['current_password' => 'password'])
            ->assertSessionHasErrors(['confirm_tasks', 'confirm_subtasks']);
        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 1, 'confirm_subtasks' => 3, 'current_password' => 'password'])
            ->assertSessionHasErrors('confirm_tasks');
        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 'x', 'confirm_subtasks' => -1, 'current_password' => 'password'])
            ->assertSessionHasErrors(['confirm_tasks', 'confirm_subtasks']);

        expect(Project::find($project->id))->not->toBeNull();

        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 3, 'confirm_subtasks' => 3, 'current_password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        expect(Project::find($project->id))->toBeNull();
    });

    it('explains the real counts when they are wrong', function () {
        ['project' => $project, 'owner' => $owner] = archivedProjectWithTasks();

        $response = $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 1, 'confirm_subtasks' => 1, 'current_password' => 'password']);

        expect(json_encode($response->baseResponse->getSession()->get('errors')))->toContain('3 tasks')->toContain('trash');
    });

    it('forbids deleting a project that is not archived', function () {
        [$project, $owner] = projectWithMember('owner');

        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertForbidden();
    });

    it('exposes the impact for the confirmation dialog', function () {
        ['project' => $project, 'owner' => $owner] = archivedProjectWithTasks();
        [, $member] = projectWithMember('member', $project);

        $this->actingAs($owner)->getJson(route('projects.deletion-impact', $project))
            ->assertOk()
            ->assertJsonPath('tasks', 3)
            ->assertJsonPath('subtasks', 3)
            ->assertJsonPath('trashed', 2)
            ->assertJsonPath('includes_trashed', true)
            ->assertJsonStructure(['message']);

        $this->actingAs($member)->getJson(route('projects.deletion-impact', $project))->assertForbidden();
        $this->actingAs(User::factory()->create())->getJson(route('projects.deletion-impact', $project))->assertNotFound();
    });

    it('does the same for teams', function () {
        ['team' => $team, 'owner' => $owner] = archivedTeamWithProjects();

        $this->actingAs($owner)->delete(route('teams.destroy', $team), ['current_password' => 'password'])->assertSessionHasErrors(['confirm_tasks', 'confirm_subtasks']);
        $this->actingAs($owner)->delete(route('teams.destroy', $team), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertSessionHasErrors('confirm_tasks');

        $this->actingAs($owner)->getJson(route('teams.deletion-impact', $team))
            ->assertOk()
            ->assertJsonPath('tasks', 2)
            ->assertJsonPath('subtasks', 1);

        expect(Team::find($team->id))->not->toBeNull();

        $this->actingAs($owner)->delete(route('teams.destroy', $team), ['confirm_tasks' => 2, 'confirm_subtasks' => 1, 'current_password' => 'password'])
            ->assertRedirect(route('teams.index'));

        expect(Team::find($team->id))->toBeNull();
    });
});
