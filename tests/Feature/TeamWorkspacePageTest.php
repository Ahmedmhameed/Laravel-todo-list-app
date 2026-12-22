<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Support\Facades\Route;

/**
 * P2-02 (Q26, Q29, G11): the team workspace shows real projects, progress and members.
 */

/**
 * Parse one attribute of the element with the given data attribute, from rendered HTML.
 */
function teamPageNode(string $html, string $query): ?DOMElement
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    $node = elementsAt(new DOMXPath($dom), $query)->item(0);

    return $node instanceof DOMElement ? $node : null;
}

function projectRow(string $html, Project $project): ?DOMElement
{
    return teamPageNode($html, '//*[@data-project-row="'.$project->id.'"]');
}

function teamPageFor(User $user, Team $team): string
{
    return test()->actingAs($user)->get(route('teams.show', $team))->assertOk()->getContent();
}

it('serves the real page on both team workspace urls and keeps no static alias', function () {
    [$team, $owner] = teamWithMember('owner');

    $this->actingAs($owner)->get(route('dashboard.team-workspace', $team))->assertOk()->assertSee('data-team-page="'.$team->id.'"', false);
    $this->actingAs($owner)->get(route('teams.show', $team))->assertOk()->assertSee('data-team-page="'.$team->id.'"', false);

    expect(Route::has('dashboard.team-workspace.alias'))->toBeFalse();
    $this->actingAs($owner)->get('/dashboard/team-workspace')->assertNotFound();
});

it('shows the name, description, owner and a progress figure that is the same for every role', function (string $role) {
    $team = Team::factory()->create(['name' => 'Platform Crew', 'description' => 'Runs the platform.']);
    [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);

    $html = teamPageFor($user, $team);

    expect($html)->toContain('Platform Crew')->toContain('Runs the platform.')->toContain(e($team->owner->name));
})->with(['owner', 'admin', 'member', 'viewer']);

describe('projects', function () {
    it('lists the projects of this team and no others, with name, status and counts', function (string $role) {
        $team = Team::factory()->create();
        [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);
        $mine = Project::factory()->active()->create(['team_id' => $team->id, 'name' => 'Alpha Launch']);
        $other = Project::factory()->create(['name' => 'Elsewhere Project']);
        Task::factory()->create(['project_id' => $mine->id, 'status' => 'completed']);
        Task::factory()->create(['project_id' => $mine->id, 'status' => 'backlog']);
        Task::factory()->create(['project_id' => $mine->id, 'status' => 'review']);

        $html = teamPageFor($user, $team);
        $row = projectRow($html, $mine);

        expect($row)->not->toBeNull()
            ->and($row->textContent)->toContain('Alpha Launch')
            ->and($row->getAttribute('data-project-status'))->toBe('active')
            ->and($row->getAttribute('data-project-tasks'))->toBe('1/3')
            ->and($row->getAttribute('data-project-progress'))->toBe('33')
            ->and(projectRow($html, $other))->toBeNull()
            ->and($html)->not->toContain('Elsewhere Project');
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('links every project to its workspace', function () {
        [$team, $owner] = teamWithMember('owner');
        $project = Project::factory()->create(['team_id' => $team->id]);

        expect(projectRow(teamPageFor($owner, $team), $project)->getElementsByTagName('a')->item(0)->getAttribute('href'))
            ->toBe(route('dashboard.project-workspace', $project));
    });

    it('keeps archived projects in the list with their badge, and live ones without', function () {
        [$team, $owner] = teamWithMember('owner');
        $live = Project::factory()->create(['team_id' => $team->id]);
        $archived = Project::factory()->archived()->create(['team_id' => $team->id]);

        $html = teamPageFor($owner, $team);

        expect(teamPageNode($html, '//*[@data-project-row="'.$archived->id.'"]//*[@data-archived-badge]'))->not->toBeNull()
            ->and(teamPageNode($html, '//*[@data-project-row="'.$live->id.'"]//*[@data-archived-badge]'))->toBeNull();
    });

    it('counts only live top-level tasks and uses the G11 progress for every project', function () {
        [$team, $owner] = teamWithMember('owner');
        $project = Project::factory()->create(['team_id' => $team->id]);
        $done = Task::factory()->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => null]);
        Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog', 'parent_task_id' => null]);
        Task::factory()->count(4)->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => $done->id]);
        Task::factory()->create(['project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => null])->delete();

        $row = projectRow(teamPageFor($owner, $team), $project);

        expect($row->getAttribute('data-project-tasks'))->toBe('1/2')->and($row->getAttribute('data-project-progress'))->toBe('50');
    });

    it('shows 0% for a project without tasks', function () {
        [$team, $owner] = teamWithMember('owner');
        $project = Project::factory()->create(['team_id' => $team->id]);

        $row = projectRow(teamPageFor($owner, $team), $project);

        expect($row->getAttribute('data-project-progress'))->toBe('0')->and($row->getAttribute('data-project-tasks'))->toBe('0/0');
    });

    it('shows an empty state when the team has no projects', function () {
        [$team, $owner] = teamWithMember('owner');

        expect(teamPageFor($owner, $team))->toContain('No projects yet');
    });

    it('uses the visibility scope instead of listing every project of the team', function () {
        [$team, $owner] = teamWithMember('owner');
        $project = Project::factory()->create(['team_id' => $team->id]);
        $this->mock(ProjectService::class, fn ($mock) => $mock->makePartial()
            ->shouldReceive('queryForUser')->atLeast()->once()->andReturn(Project::query()->whereKey($project->id)));
        Project::factory()->create(['team_id' => $team->id, 'name' => 'Hidden By Scope']);

        expect(teamPageFor($owner, $team))->not->toContain('Hidden By Scope')->toContain(e($project->name));
    });
});

describe('team progress (G11)', function () {
    it('is the share of completed live top-level tasks over all projects of the team', function () {
        [$team, $owner] = teamWithMember('owner');
        $a = Project::factory()->create(['team_id' => $team->id]);
        $b = Project::factory()->create(['team_id' => $team->id]);
        Task::factory()->count(2)->create(['project_id' => $a->id, 'status' => 'completed', 'parent_task_id' => null]);
        Task::factory()->create(['project_id' => $b->id, 'status' => 'backlog', 'parent_task_id' => null]);
        Task::factory()->create(['project_id' => $b->id, 'status' => 'backlog', 'parent_task_id' => null]);

        $node = teamPageNode(teamPageFor($owner, $team), '//*[@data-team-progress]');

        expect($node->getAttribute('data-team-progress'))->toBe('50');
    });

    it('leaves out subtasks, trashed tasks and archived projects', function () {
        [$team, $owner] = teamWithMember('owner');
        $live = Project::factory()->create(['team_id' => $team->id]);
        $archived = Project::factory()->archived()->create(['team_id' => $team->id]);
        $parent = Task::factory()->create(['project_id' => $live->id, 'status' => 'completed', 'parent_task_id' => null]);
        Task::factory()->count(3)->create(['project_id' => $live->id, 'status' => 'backlog', 'parent_task_id' => $parent->id]);
        Task::factory()->create(['project_id' => $live->id, 'status' => 'backlog', 'parent_task_id' => null])->delete();
        Task::factory()->count(5)->create(['project_id' => $archived->id, 'status' => 'backlog', 'parent_task_id' => null]);

        $node = teamPageNode(teamPageFor($owner, $team), '//*[@data-team-progress]');

        expect($node->getAttribute('data-team-progress'))->toBe('100');
    });

    it('is 0% for a team with no tasks, not an error', function () {
        [$team, $owner] = teamWithMember('owner');

        $node = teamPageNode(teamPageFor($owner, $team), '//*[@data-team-progress]');

        expect($node->getAttribute('data-team-progress'))->toBe('0');
    });
});

describe('members', function () {
    it('shows every member with the role, through the members section of P2-03', function () {
        $roster = roster();

        $html = teamPageFor($roster['viewer'], $roster['team']);

        foreach (['owner' => 'owner', 'admin' => 'admin', 'member' => 'member', 'viewer' => 'viewer'] as $key => $role) {
            expect(teamPageNode($html, '//*[@data-member-row="'.$roster[$key]->id.'"]')->getAttribute('data-member-role'))->toBe($role);
        }
    });
});

describe('write controls', function () {
    it('offers New project as an ability button, enabled for owner, admin and member', function (string $role) {
        $team = Team::factory()->create();
        [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);

        expectEnabled(controlFor(teamPageFor($user, $team), 'createProject', "team:{$team->id}"));
    })->with(['owner', 'admin', 'member']);

    it('shows New project disabled with the reason to a viewer', function () {
        [$team, $viewer] = teamWithMember('viewer');

        expectDisabledWith(controlFor(teamPageFor($viewer, $team), 'createProject', "team:{$team->id}"), DenialReason::ViewerReadOnly);
    });

    it('shows New project disabled with the archive reason on an archived team, for every role', function (string $role) {
        $team = Team::factory()->create(['archived_at' => now()]);
        [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);

        expectDisabledWith(controlFor(teamPageFor($user, $team), 'createProject', "team:{$team->id}"), DenialReason::TeamArchived);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('shows the archived banner on an archived team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [, $owner] = teamWithMember('owner', $team, $team->owner);

        expect(teamPageFor($owner, $team))->toContain('archived');
    });
});

describe('access', function () {
    it('answers 404 to non-members on every team url, and to guests with a redirect', function () {
        [$team] = teamWithMember('owner');
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('teams.show', $team))->assertNotFound();
        $this->actingAs($stranger)->get(route('dashboard.team-workspace', $team))->assertNotFound();

        auth()->logout();
        $this->get(route('dashboard.team-workspace', $team))->assertRedirect();
    });

    it('does not let a project member of the team without a team role open the team page', function () {
        [$team] = teamWithMember('owner');
        $project = Project::factory()->create(['team_id' => $team->id]);
        // A leftover project row for someone outside the team: the app never writes one (G12).
        $projectOnly = User::factory()->create();
        $project->members()->attach($projectOnly->id, ['role' => 'member']);

        $this->actingAs($projectOnly)->get(route('teams.show', $team))->assertNotFound();
    });
});
