<?php

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TeamService;

/**
 * G43: activity of a project or a team shows only to its current members, authors included.
 */

/**
 * The admin has written one entry of each kind: on a task, on the project and on the team alone.
 *
 * @return array{team: Team, owner: User, admin: User, project: Project, task: Task}
 */
function g43World(): array
{
    [$team, $owner] = teamWithMember('owner');
    [, $admin] = teamWithMember('admin', $team);
    $project = app(ProjectService::class)->create($owner, $team, ['name' => 'Zephyr plan']);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $owner->id, 'title' => 'Zephyr task', 'status' => 'backlog']);
    ActivityLog::query()->delete();

    test()->actingAs($admin)->patchJson(route('tasks.status', $task), ['status' => 'review'])->assertOk();
    app(ProjectService::class)->update($project, ['name' => 'Zephyr plan two'], $admin);
    app(TeamService::class)->update($team, ['name' => 'Zephyr crew'], $admin);

    return compact('team', 'owner', 'admin', 'project', 'task');
}

/** @return array<int, string> the actions on the user's activity page, sorted */
function g43Actions(User $user, array $filters = []): array
{
    $page = test()->actingAs($user)->get(route('dashboard.activity', $filters))->assertOk();

    return $page->viewData('entries')->pluck('action')->sort()->values()->all();
}

it('hides a removed member\'s own entries of the project and of its tasks, without deleting them', function () {
    $w = g43World();
    $stored = ActivityLog::query()->count();

    app(TeamService::class)->removeMember($w['team'], $w['admin'], $w['owner']);

    expect(g43Actions($w['admin']))->not->toContain('task.status_changed')->not->toContain('project.updated');
    $this->get(route('dashboard.activity'))->assertDontSee('Zephyr plan')->assertDontSee('Zephyr task');
    expect(ActivityLog::query()->count())->toBeGreaterThanOrEqual($stored)
        ->and(ActivityLog::query()->where('user_id', $w['admin']->id)->count())->toBe(3);
});

it('hides a member\'s own team entries once they leave the team', function () {
    $w = g43World();
    $this->actingAs($w['admin'])->post(route('tasks.store'), ['title' => 'Mine alone', 'status' => 'backlog', 'priority' => 'low'])->assertSessionHasNoErrors();

    expect(g43Actions($w['admin']))->toContain('team.updated');

    $this->actingAs($w['admin'])->post(route('teams.leave', $w['team']))->assertSessionHasNoErrors();

    expect(ActivityLog::query()->where('action', 'member.left')->value('user_id'))->toBe($w['admin']->id)
        ->and(g43Actions($w['admin']))->toBe(['task.created']);
});

it('hides an entry when its own project, or the project its task is in now, is out of reach', function () {
    $w = g43World();
    [$other, $otherOwner] = teamWithMember('owner');
    teamWithMember('member', $other, $w['admin']);
    $elsewhere = app(ProjectService::class)->create($otherOwner, $other, ['name' => 'Borealis']);
    $movedAway = Task::factory()->create(['project_id' => $w['project']->id, 'user_id' => $w['owner']->id]);
    $movedIn = Task::factory()->create(['project_id' => $elsewhere->id, 'user_id' => $otherOwner->id]);
    $wasIndependent = Task::factory()->create(['project_id' => null, 'user_id' => $w['admin']->id]);
    ActivityLog::query()->delete();

    foreach ([$movedAway, $movedIn, $wasIndependent] as $task) {
        $this->actingAs($w['admin'])->patchJson(route('tasks.status', $task), ['status' => 'completed'])->assertOk();
    }

    $movedAway->forceFill(['project_id' => $elsewhere->id])->save();
    $movedIn->forceFill(['project_id' => $w['project']->id])->save();
    $wasIndependent->forceFill(['project_id' => $w['project']->id])->save();
    app(TeamService::class)->removeMember($w['team'], $w['admin'], $w['owner']);

    expect(g43Actions($w['admin']))->not->toContain('task.status_changed');
});

it('still shows a current member their own entries', function () {
    $w = g43World();

    expect(g43Actions($w['admin']))->toBe(['project.updated', 'task.status_changed', 'team.updated'])
        ->and(g43Actions($w['admin'], ['project_id' => $w['project']->id]))->toBe(['project.updated', 'task.status_changed']);
});

it('shows the owner and an admin every entry of the projects they can access', function (string $role) {
    $w = g43World();
    [, $reader] = $role === 'owner' ? [$w['team'], $w['owner']] : teamWithMember('admin', $w['team']);
    app(TeamService::class)->removeMember($w['team'], $w['admin'], $w['owner']);

    expect(g43Actions($reader, ['project_id' => $w['project']->id]))->toBe(['project.updated', 'task.status_changed']);
})->with(['owner', 'admin']);
