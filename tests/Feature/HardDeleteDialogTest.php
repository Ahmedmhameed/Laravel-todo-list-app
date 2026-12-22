<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;

/**
 * P2-16 (Q24, G8): the counted hard-delete dialog. The dialog reads the numbers from the
 * deletion-impact route, the user confirms them, and the delete request carries
 * confirm_tasks and confirm_subtasks. A stale count answers 422 and deletes nothing.
 */

/**
 * An archived team with 3 tasks (one trashed) and 2 subtasks (one trashed), 2 of them trashed.
 *
 * @return array{team: Team, owner: User, project: Project}
 */
function dialogTeam(string $role = 'owner'): array
{
    [$team, $user] = teamWithMember($role, Team::factory()->create(['archived_at' => now()]));
    $project = Project::factory()->create(['team_id' => $team->id]);
    $creator = User::factory()->create();
    $one = projectTask($project, $creator);
    projectTask($project, $creator);
    projectTask($project, $creator)->delete();
    Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $one->id, 'user_id' => $creator->id]);
    Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $one->id, 'user_id' => $creator->id])->delete();

    return ['team' => $team, 'owner' => $user, 'project' => $project];
}

/**
 * @return array{project: Project, user: User}
 */
function dialogProject(string $role = 'owner'): array
{
    [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());
    $creator = User::factory()->create();
    $one = projectTask($project, $creator);
    projectTask($project, $creator)->delete();
    Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $one->id, 'user_id' => $creator->id])->delete();

    return ['project' => $project, 'user' => $user];
}

describe('control', function () {
    it('is disabled on an active team with the reason pointing at the archive button', function (string $role) {
        [$team, $user] = teamWithMember($role);

        foreach ([route('teams.index'), route('teams.show', $team)] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();

            expectDisabledWith(controlFor($html, 'delete', "team:{$team->id}"), $role === 'owner' ? DenialReason::ArchiveFirst : DenialReason::OwnerOnlyDeletes);
            expect($html)->toContain('id="archive-team-'.$team->id.'"')->toContain('href="#archive-team-'.$team->id.'"');
        }
    })->with('roles');

    it('is disabled on an active project with the reason pointing at the archive button', function (string $role) {
        [$project, $user] = projectWithMember($role);

        foreach ([route('projects.index'), route('projects.show', $project)] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();

            expectDisabledWith(controlFor($html, 'delete', "project:{$project->id}"), in_array($role, ['owner', 'admin'], true) ? DenialReason::ArchiveFirst : DenialReason::NeedsManager);
            expect($html)->toContain('id="archive-project-'.$project->id.'"')->toContain('href="#archive-project-'.$project->id.'"');
        }
    })->with('roles');

    it('says Archive it first and names the button', function () {
        expect(DenialReason::ArchiveFirst->message())->toStartWith('Archive it first')->toContain('Archive button');
    });

    it('is enabled on an archived team for the owner only', function (string $role) {
        ['team' => $team, 'owner' => $user] = dialogTeam($role);

        foreach ([route('teams.index'), route('teams.show', $team)] as $url) {
            $control = controlFor($this->actingAs($user)->get($url)->assertOk()->getContent(), 'delete', "team:{$team->id}");

            match ($role) {
                'owner' => expectEnabled($control),
                'admin' => expectDisabledWith($control, DenialReason::OwnerOnlyDeletes),
                default => expectDisabledWith($control, DenialReason::OwnerOnlyDeletes),
            };
        }
    })->with('roles');

    it('is enabled on an archived project for owners and admins', function (string $role) {
        ['project' => $project, 'user' => $user] = dialogProject($role);

        foreach ([route('projects.index'), route('projects.show', $project)] as $url) {
            $control = controlFor($this->actingAs($user)->get($url)->assertOk()->getContent(), 'delete', "project:{$project->id}");

            in_array($role, ['owner', 'admin'], true) ? expectEnabled($control) : expectDisabledWith($control, DenialReason::NeedsManager);
        }
    })->with('roles');
});

describe('dialog markup', function () {
    it('replaces the old delete dialogs with the counted one on every team and project page', function () {
        ['team' => $team, 'owner' => $owner] = dialogTeam();
        ['project' => $project] = dialogProject();
        [, $projectOwner] = projectWithMember('owner', $project);

        $teams = $this->actingAs($owner)->get(route('teams.index'))->getContent();
        $teamPage = $this->actingAs($owner)->get(route('teams.show', $team))->getContent();
        $projects = $this->actingAs($projectOwner)->get(route('projects.index'))->getContent();
        $projectPage = $this->actingAs($projectOwner)->get(route('projects.show', $project))->getContent();

        foreach ([$teams, $teamPage] as $html) {
            expect($html)->toContain('data-counted-delete="team"')->toContain('data-base-url="'.url('teams').'"')
                ->toContain('name="confirm_tasks"')->toContain('name="confirm_subtasks"')
                ->not->toContain('deleteTeam')->not->toContain('This will permanently remove all associated projects');
        }

        foreach ([$projects, $projectPage] as $html) {
            expect($html)->toContain('data-counted-delete="project"')->toContain('data-base-url="'.url('projects').'"')
                ->toContain('name="confirm_tasks"')->toContain('name="confirm_subtasks"')
                ->not->toContain('deleteProject')->not->toContain('This will permanently remove all associated tasks, files');
        }
    });

    it('reads the numbers from the deletion-impact route, then deletes with the counts', function () {
        ['owner' => $owner] = dialogTeam();
        $this->actingAs($owner);

        $html = $this->get(route('teams.index'))->getContent();

        expect($html)->toContain('/deletion-impact')->toContain('confirm_tasks')->toContain("method: 'DELETE'");
    });
});

describe('impact route', function () {
    it('gives the exact counts the dialog shows, trashed ones included', function () {
        ['team' => $team, 'owner' => $owner] = dialogTeam();

        $this->actingAs($owner)->getJson(route('teams.deletion-impact', $team))
            ->assertOk()
            ->assertJsonPath('tasks', 3)
            ->assertJsonPath('subtasks', 2)
            ->assertJsonPath('trashed', 2)
            ->assertJsonPath('includes_trashed', true)
            ->assertJsonPath('message', app(TeamService::class)->deletionImpact($team)->message('team', $team->name));
    });

    it('is refused on an active item, to a non-owner admin of a team and to non-members', function () {
        [$active, $activeOwner] = teamWithMember('owner');
        ['team' => $archived, 'owner' => $admin] = dialogTeam('admin');

        $this->actingAs($activeOwner)->getJson(route('teams.deletion-impact', $active))->assertForbidden();
        $this->actingAs($admin)->getJson(route('teams.deletion-impact', $archived))->assertForbidden();
        $this->actingAs(User::factory()->create())->getJson(route('teams.deletion-impact', $archived))->assertNotFound();
        $this->actingAs(User::factory()->create())->getJson(route('projects.deletion-impact', dialogProject()['project']))->assertNotFound();
    });

    it('lets a project admin read and delete', function () {
        ['project' => $project, 'user' => $admin] = dialogProject('admin');

        $this->actingAs($admin)->getJson(route('projects.deletion-impact', $project))->assertOk()->assertJsonPath('tasks', 2)->assertJsonPath('subtasks', 1);
        $this->actingAs($admin)->deleteJson(route('projects.destroy', $project), ['confirm_tasks' => 2, 'confirm_subtasks' => 1, 'current_password' => 'password'])->assertOk()->assertJsonPath('redirect', route('projects.index'));

        expect(Project::find($project->id))->toBeNull();
    });
});

describe('delete request', function () {
    it('deletes a team with the counts from the impact route and answers with where to go', function () {
        ['team' => $team, 'owner' => $owner, 'project' => $project] = dialogTeam();

        $impact = $this->actingAs($owner)->getJson(route('teams.deletion-impact', $team))->json();

        $this->actingAs($owner)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => $impact['tasks'], 'confirm_subtasks' => $impact['subtasks'], 'current_password' => 'password'])
            ->assertOk()
            ->assertJsonPath('redirect', route('teams.index'));

        expect(Team::find($team->id))->toBeNull()
            ->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(0);
    });

    it('answers 422 to a stale count, deletes nothing, and the reloaded numbers then succeed', function () {
        ['team' => $team, 'owner' => $owner, 'project' => $project] = dialogTeam();
        $shown = $this->actingAs($owner)->getJson(route('teams.deletion-impact', $team))->json();

        projectTask($project, $owner);

        $this->actingAs($owner)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => $shown['tasks'], 'confirm_subtasks' => $shown['subtasks'], 'current_password' => 'password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('confirm_tasks');

        expect(Team::find($team->id))->not->toBeNull()
            ->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(6);

        $reloaded = $this->actingAs($owner)->getJson(route('teams.deletion-impact', $team))->json();

        expect($reloaded['tasks'])->toBe($shown['tasks'] + 1);

        $this->actingAs($owner)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => $reloaded['tasks'], 'confirm_subtasks' => $reloaded['subtasks'], 'current_password' => 'password'])->assertOk();

        expect(Team::find($team->id))->toBeNull();
    });

    it('answers 422 to a stale or missing project count and deletes nothing', function (array $payload) {
        ['project' => $project, 'user' => $owner] = dialogProject();

        $this->actingAs($owner)->deleteJson(route('projects.destroy', $project), [...$payload, 'current_password' => 'password'])->assertUnprocessable();

        expect(Project::find($project->id))->not->toBeNull()->and(Task::withTrashed()->where('project_id', $project->id)->count())->toBe(3);
    })->with([
        'stale tasks' => [['confirm_tasks' => 1, 'confirm_subtasks' => 1]],
        'stale subtasks' => [['confirm_tasks' => 2, 'confirm_subtasks' => 0]],
        'missing' => [[]],
        'not numbers' => [['confirm_tasks' => 'two', 'confirm_subtasks' => 'one']],
    ]);

    it('still redirects back with errors when the request is not JSON', function () {
        ['project' => $project, 'user' => $owner] = dialogProject();

        $this->actingAs($owner)->delete(route('projects.destroy', $project), ['confirm_tasks' => 9, 'confirm_subtasks' => 9, 'current_password' => 'password'])->assertSessionHasErrors('confirm_tasks');

        expect(Project::find($project->id))->not->toBeNull();
    });

    it('refuses to delete an active item even with matching counts', function () {
        [$team, $owner] = teamWithMember('owner');
        [$project, $projectOwner] = projectWithMember('owner');

        $this->actingAs($owner)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertForbidden();
        $this->actingAs($projectOwner)->deleteJson(route('projects.destroy', $project), ['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])->assertForbidden();

        expect(Team::find($team->id))->not->toBeNull()->and(Project::find($project->id))->not->toBeNull();
    });

    it('refuses a team delete by an admin and a project delete by a member', function () {
        ['team' => $team, 'owner' => $admin] = dialogTeam('admin');
        ['project' => $project, 'user' => $member] = dialogProject('member');

        $this->actingAs($admin)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => 3, 'confirm_subtasks' => 2, 'current_password' => 'password'])->assertForbidden();
        $this->actingAs($member)->deleteJson(route('projects.destroy', $project), ['confirm_tasks' => 2, 'confirm_subtasks' => 1, 'current_password' => 'password'])->assertForbidden();

        expect(Team::find($team->id))->not->toBeNull()->and(Project::find($project->id))->not->toBeNull();
    });

    it('answers 404 to non-members', function () {
        ['team' => $team] = dialogTeam();
        ['project' => $project] = dialogProject();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->deleteJson(route('teams.destroy', $team), ['confirm_tasks' => 3, 'confirm_subtasks' => 2, 'current_password' => 'password'])->assertNotFound();
        $this->actingAs($stranger)->deleteJson(route('projects.destroy', $project), ['confirm_tasks' => 2, 'confirm_subtasks' => 1, 'current_password' => 'password'])->assertNotFound();
    });
});

it('hands the dialog the id and name as a valid event payload, quotes included', function () {
    [$team, $owner] = teamWithMember('owner', Team::factory()->create(['name' => 'Ana\'s "Crew"', 'archived_at' => now()]));

    $html = $this->actingAs($owner)->get(route('teams.index'))->getContent();

    expect($html)->toContain("counted-delete', {&quot;id&quot;:{$team->id},&quot;name&quot;:&quot;Ana&#039;s \\&quot;Crew\\&quot;&quot;}");
});
