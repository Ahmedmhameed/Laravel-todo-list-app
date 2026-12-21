<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Support\Facades\Route;

/**
 * P2-01 (Q3, Q26, Q27, Q29, G11): the project workspace shows real tasks grouped by status,
 * members with their effective role, progress and the archived banner.
 */
function projectNode(string $html, string $query): ?DOMElement
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    $node = (new DOMXPath($dom))->query($query)->item(0);

    return $node instanceof DOMElement ? $node : null;
}

/**
 * @return list<int> the ids of the task rows inside a status group, in page order
 */
function taskIdsInGroup(string $html, string $status): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
    $ids = [];

    foreach ((new DOMXPath($dom))->query('//*[@data-status-group="'.$status.'"]//*[@data-task-row]') as $row) {
        $ids[] = (int) $row->getAttribute('data-task-row');
    }

    return $ids;
}

/**
 * @return list<int> every task row on the page
 */
function allTaskRows(string $html): array
{
    preg_match_all('/data-task-row="(\d+)"/', $html, $matches);

    return array_map('intval', $matches[1]);
}

function projectPageFor(User $user, Project $project): string
{
    return test()->actingAs($user)->get(route('projects.show', $project))->assertOk()->getContent();
}

/**
 * A project in a team, and a user holding the given team role.
 *
 * @return array{0: Project, 1: User, 2: Team}
 */
function projectAs(string $role, array $projectState = []): array
{
    $team = Team::factory()->create();
    [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);
    $project = Project::factory()->create(['team_id' => $team->id, ...$projectState]);

    return [$project, $user, $team];
}

it('serves the real page on both project workspace urls and keeps no static alias', function () {
    [$project, $owner] = projectAs('owner');

    $this->actingAs($owner)->get(route('dashboard.project-workspace', $project))->assertOk()->assertSee('data-project-page="'.$project->id.'"', false);
    $this->actingAs($owner)->get(route('projects.show', $project))->assertOk()->assertSee('data-project-page="'.$project->id.'"', false);

    expect(Route::has('dashboard.project-workspace.alias'))->toBeFalse();
    $this->actingAs($owner)->get('/dashboard/project-workspace')->assertNotFound();
});

it('shows name, team, description, due date and the G11 progress', function () {
    [$project, $owner] = projectAs('owner', ['name' => 'Apollo Rewrite', 'description' => 'Moves the core to v2.']);
    Task::factory()->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => null]);
    Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
    Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);

    $html = projectPageFor($owner, $project);

    expect($html)->toContain('Apollo Rewrite')->toContain('Moves the core to v2.')->toContain(e($project->team->name))
        ->and(projectNode($html, '//*[@data-project-progress]')->getAttribute('data-project-progress'))->toBe('33');
});

describe('tasks', function () {
    it('groups the live top-level tasks by status', function (string $role) {
        [$project, $user] = projectAs($role);
        $backlog = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
        $progress = Task::factory()->create(['project_id' => $project->id, 'status' => 'in_progress', 'parent_task_id' => null]);
        $review = Task::factory()->create(['project_id' => $project->id, 'status' => 'review', 'parent_task_id' => null]);
        $done = Task::factory()->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => null]);

        $html = projectPageFor($user, $project);

        expect(taskIdsInGroup($html, 'backlog'))->toBe([$backlog->id])
            ->and(taskIdsInGroup($html, 'in_progress'))->toBe([$progress->id])
            ->and(taskIdsInGroup($html, 'review'))->toBe([$review->id])
            ->and(taskIdsInGroup($html, 'completed'))->toBe([$done->id]);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('shows every status group, empty ones included, in workflow order', function () {
        [$project, $owner] = projectAs('owner');

        $html = projectPageFor($owner, $project);

        preg_match_all('/data-status-group="([a-z_]+)"/', $html, $groups);
        expect($groups[1])->toBe(['backlog', 'in_progress', 'review', 'completed']);
    });

    it('leaves out subtasks and trashed tasks, like G11', function () {
        [$project, $owner] = projectAs('owner');
        $parent = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
        $subtask = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => $parent->id]);
        $trashed = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
        $trashed->delete();

        $rows = allTaskRows(projectPageFor($owner, $project));

        expect($rows)->toContain($parent->id)->not->toContain($subtask->id)->not->toContain($trashed->id);
    });

    it('leaves out tasks of other projects and independent tasks', function () {
        [$project, $owner] = projectAs('owner');
        $mine = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null]);
        $elsewhere = Task::factory()->create(['project_id' => Project::factory(), 'parent_task_id' => null]);
        $independent = Task::factory()->personal()->create(['user_id' => $owner->id, 'parent_task_id' => null]);

        expect(allTaskRows(projectPageFor($owner, $project)))->toBe([$mine->id])->not->toContain($elsewhere->id)->not->toContain($independent->id);
    });

    it('shows assignees, due date, priority and progress of each task', function () {
        [$project, $owner, $team] = projectAs('owner');
        [, $assignee] = teamWithMember('member', $team);
        $task = Task::factory()->create([
            'project_id' => $project->id, 'parent_task_id' => null, 'status' => 'in_progress', 'priority' => 'critical',
            'due_date' => '2031-03-15', 'progress_percentage' => 40, 'title' => 'Wire the gateway',
        ]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);

        $row = projectNode(projectPageFor($owner, $project), '//*[@data-task-row="'.$task->id.'"]');

        expect($row->textContent)->toContain('Wire the gateway')->toContain($assignee->name)->toContain('Mar 15, 2031')->toContain('40%')
            ->and($row->getAttribute('data-task-priority'))->toBe('critical');
    });

    it('shows how many subtasks a task has without listing them', function () {
        [$project, $owner] = projectAs('owner');
        $parent = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null]);
        Task::factory()->count(3)->create(['project_id' => $project->id, 'parent_task_id' => $parent->id]);

        $row = projectNode(projectPageFor($owner, $project), '//*[@data-task-row="'.$parent->id.'"]');

        expect($row->getAttribute('data-subtasks'))->toBe('3');
    });

    it('lists only tasks the visibility scope returns', function () {
        [$project, $owner] = projectAs('owner');
        $visible = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null]);
        $hidden = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null]);
        $this->mock(TaskService::class, fn ($mock) => $mock->makePartial()
            ->shouldReceive('queryForUser')->atLeast()->once()->andReturn(Task::query()->whereKey($visible->id)));

        expect(allTaskRows(projectPageFor($owner, $project)))->toBe([$visible->id])->not->toContain($hidden->id);
    });

    it('shows an empty state for a project without tasks', function () {
        [$project, $owner] = projectAs('owner');

        expect(projectPageFor($owner, $project))->toContain('No tasks yet');
    });
});

describe('members', function () {
    it('shows team roles marked "from team" and project roles marked "project"', function () {
        [$project, , $team] = projectAs('owner');
        [, $teamAdmin] = teamWithMember('admin', $team);
        [, $teamMember] = teamWithMember('member', $team);
        [, $narrowed] = teamWithMember('admin', $team);
        $project->members()->attach($narrowed->id, ['role' => 'viewer']);
        $viewer = $team->owner;

        $html = projectPageFor($viewer, $project);
        $row = fn (User $user) => projectNode($html, '//*[@data-member-row="'.$user->id.'"]');

        expect($row($teamAdmin)->getAttribute('data-member-role'))->toBe('admin')
            ->and($row($teamAdmin)->getAttribute('data-role-source'))->toBe('team')
            ->and($row($teamAdmin)->textContent)->toContain('from team')
            ->and($row($teamMember)->getAttribute('data-role-source'))->toBe('team')
            ->and($row($team->owner)->getAttribute('data-member-role'))->toBe('owner')
            ->and($row($team->owner)->getAttribute('data-role-source'))->toBe('team')
            ->and($row($narrowed)->getAttribute('data-member-role'))->toBe('viewer')
            ->and($row($narrowed)->getAttribute('data-role-source'))->toBe('project')
            ->and($row($narrowed)->textContent)->not->toContain('from team');
    });

    it('shows a raised project role as the effective role', function () {
        [$project, , $team] = projectAs('owner');
        [, $teamViewer] = teamWithMember('viewer', $team);
        $project->members()->attach($teamViewer->id, ['role' => 'admin']);

        $row = projectNode(projectPageFor($team->owner, $project), '//*[@data-member-row="'.$teamViewer->id.'"]');

        expect($row->getAttribute('data-member-role'))->toBe('admin')->and($row->getAttribute('data-role-source'))->toBe('project');
    });

    it('shows a person who is only a project member, with the project role', function () {
        [$project, $owner] = projectAs('owner');
        [, $guest] = projectWithMember('member', $project);

        $row = projectNode(projectPageFor($owner, $project), '//*[@data-member-row="'.$guest->id.'"]');

        expect($row->getAttribute('data-member-role'))->toBe('member')->and($row->getAttribute('data-role-source'))->toBe('project');
    });

    it('lists every member of the team exactly once, so the team floor holds (Q29)', function () {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);

        $html = projectPageFor($roster['viewer'], $project);

        foreach (['owner', 'admin', 'admin2', 'member', 'member2', 'viewer'] as $key) {
            expect(substr_count($html, 'data-member-row="'.$roster[$key]->id.'"'))->toBe(1);
        }
    });

    it('matches Project::roleFor for everyone listed', function () {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);
        $project->members()->attach($roster['member']->id, ['role' => 'viewer']);
        $project->members()->attach($roster['viewer']->id, ['role' => 'admin']);

        $html = projectPageFor($roster['owner'], $project);

        foreach (['owner', 'admin', 'admin2', 'member', 'member2', 'viewer'] as $key) {
            $expected = $project->fresh()->roleFor($roster[$key])->value;
            expect(projectNode($html, '//*[@data-member-row="'.$roster[$key]->id.'"]')->getAttribute('data-member-role'))->toBe($expected);
        }
    });
});

describe('archived banner (Q27)', function () {
    it('shows no banner on a live project', function () {
        [$project, $owner] = projectAs('owner');

        expect(projectNode(projectPageFor($owner, $project), '//*[@data-archived-banner]'))->toBeNull();
    });

    it('shows the project-archived reason when the project is archived', function (string $role) {
        [$project, $user] = projectAs($role, ['archived_at' => now()]);

        $banner = projectNode(projectPageFor($user, $project), '//*[@data-archived-banner]');

        expect($banner)->not->toBeNull()->and($banner->textContent)->toContain(DenialReason::ProjectArchived->message());
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('shows the team-archived reason when only the team is archived', function () {
        [$project, $owner, $team] = projectAs('owner');
        $team->forceFill(['archived_at' => now()])->save();

        $banner = projectNode(projectPageFor($owner, $project->fresh()), '//*[@data-archived-banner]');

        expect($banner->textContent)->toContain(DenialReason::ProjectTeamArchived->message());
    });
});

describe('write controls (Q26)', function () {
    it('offers New task as an ability button, enabled from member up and disabled for a viewer', function (string $role, bool $allowed) {
        [$project, $user] = projectAs($role);

        $control = controlFor(projectPageFor($user, $project), 'createTask', "project:{$project->id}");

        $allowed ? expectEnabled($control) : expectDisabledWith($control, DenialReason::ViewerReadOnly);
    })->with([['owner', true], ['admin', true], ['member', true], ['viewer', false]]);

    it('disables New task with the archive reason when the project or its team is archived', function (string $role) {
        [$project, $user] = projectAs($role, ['archived_at' => now()]);

        expectDisabledWith(controlFor(projectPageFor($user, $project), 'createTask', "project:{$project->id}"), DenialReason::ProjectArchived);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('disables New task with the team reason when only the team is archived', function () {
        [$project, $owner, $team] = projectAs('owner');
        $team->forceFill(['archived_at' => now()])->save();

        expectDisabledWith(controlFor(projectPageFor($owner, $project->fresh()), 'createTask', "project:{$project->id}"), DenialReason::ProjectTeamArchived);
    });

    it('offers edit and delete on each task exactly as the policy answers', function (string $role) {
        [$project, $user, $team] = projectAs($role);
        $own = Task::factory()->create(['project_id' => $project->id, 'user_id' => $user->id, 'parent_task_id' => null]);
        $others = Task::factory()->create(['project_id' => $project->id, 'user_id' => $team->owner_id, 'parent_task_id' => null]);

        $html = projectPageFor($user, $project);

        foreach ([$own, $others] as $task) {
            foreach (['update', 'delete'] as $ability) {
                $control = controlFor($html, $ability, "task:{$task->id}");

                expect($control['allowed'])->toBe($user->can($ability, $task));
                $control['allowed'] ? expectEnabled($control) : expect($control['reason'])->not->toBeEmpty()->and($control['described'])->toBeTrue();
            }
        }
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('disables edit and delete with the archive reason on an archived project', function () {
        [$project, $owner] = projectAs('owner', ['archived_at' => now()]);
        $task = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => null]);

        $html = projectPageFor($owner, $project);

        expectDisabledWith(controlFor($html, 'update', "task:{$task->id}"), DenialReason::ProjectArchived);
        expectDisabledWith(controlFor($html, 'delete', "task:{$task->id}"), DenialReason::ProjectArchived);
    });

    it('offers archive to owners and admins and shows the reason to a member', function (string $role, bool $allowed) {
        [$project, $user] = projectAs($role);

        $control = controlFor(projectPageFor($user, $project), 'archive', "project:{$project->id}");

        $allowed ? expectEnabled($control) : expectDisabledWith($control, DenialReason::NeedsManager);
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

    it('offers restore instead of archive on an archived project', function () {
        [$project, $owner] = projectAs('owner', ['archived_at' => now()]);

        $html = projectPageFor($owner, $project);

        expectEnabled(controlFor($html, 'restore', "project:{$project->id}"));
        expect(controlsIn($html, 'archive'))->toBeEmpty();
    });
});

describe('access', function () {
    it('answers 404 to non-members on every project url', function () {
        [$project] = projectAs('owner');
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('projects.show', $project))->assertNotFound();
        $this->actingAs($stranger)->get(route('dashboard.project-workspace', $project))->assertNotFound();
        $this->actingAs($stranger)->get(route('projects.edit', $project))->assertNotFound();
    });

    it('lets a person who is only a project member open the page', function () {
        [$project] = projectAs('owner');
        [, $guest] = projectWithMember('viewer', $project);

        $this->actingAs($guest)->get(route('projects.show', $project))->assertOk();
    });

    it('redirects guests to login', function () {
        [$project] = projectAs('owner');

        $this->get(route('dashboard.project-workspace', $project))->assertRedirect();
    });
});
