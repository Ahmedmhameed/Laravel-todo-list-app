<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssignmentsCancelled;
use App\Services\TeamService;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * A team with two projects and a member who sits in both, plus a second team
 * whose data must never be touched.
 *
 * @return array{team: Team, projects: array<int, Project>, member: User, other: Project}
 */
function teamWithMemberInProjects(): array
{
    [$team] = teamWithMember('owner');
    [, $member] = teamWithMember('member', $team);
    $projects = Project::factory()->count(2)->create(['team_id' => $team->id]);

    foreach ($projects as $project) {
        projectWithMember('member', $project, $member);
    }

    [$otherTeam] = teamWithMember('owner');
    teamWithMember('member', $otherTeam, $member);
    $other = Project::factory()->create(['team_id' => $otherTeam->id]);
    projectWithMember('member', $other, $member);

    return ['team' => $team, 'projects' => $projects->all(), 'member' => $member, 'other' => $other];
}

function assignTo(Task $task, User $user): void
{
    $task->assignees()->attach($user->id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);
}

beforeEach(fn () => Notification::fake());

it('removes project memberships in that team only', function (string $method) {
    ['team' => $team, 'projects' => $projects, 'member' => $member, 'other' => $other] = teamWithMemberInProjects();

    app(TeamService::class)->{$method}($team, $member);

    foreach ($projects as $project) {
        expect($project->members()->where('users.id', $member->id)->exists())->toBeFalse();
    }
    expect($other->members()->where('users.id', $member->id)->exists())->toBeTrue()
        ->and($team->members()->where('users.id', $member->id)->exists())->toBeFalse()
        ->and($other->team->members()->where('users.id', $member->id)->exists())->toBeTrue();
})->with(['removeMember', 'leave']);

it('keeps other people memberships in the same team', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    [, $colleague] = teamWithMember('member', $team);
    projectWithMember('member', $projects[0], $colleague);

    app(TeamService::class)->removeMember($team, $member);

    expect($projects[0]->members()->where('users.id', $colleague->id)->exists())->toBeTrue();
});

it('cancels assignments in the team projects only', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member, 'other' => $other] = teamWithMemberInProjects();
    $colleague = User::factory()->create();

    $inFirst = projectTask($projects[0]);
    $inSecond = projectTask($projects[1]);
    $subtask = Task::factory()->create(['project_id' => $projects[0]->id, 'parent_task_id' => $inFirst->id]);
    $trashed = projectTask($projects[1]);
    $trashed->delete();
    $elsewhere = projectTask($other);
    $independent = Task::factory()->personal()->create();

    foreach ([$inFirst, $inSecond, $subtask, $trashed, $elsewhere, $independent] as $task) {
        assignTo($task, $member);
    }
    assignTo($inFirst, $colleague);

    app(TeamService::class)->removeMember($team, $member);

    $remaining = DB::table('task_assignments')->where('user_id', $member->id)->pluck('task_id')->all();

    expect($remaining)->toEqualCanonicalizing([$elsewhere->id, $independent->id])
        ->and(DB::table('task_assignments')->where('task_id', $inFirst->id)->where('user_id', $colleague->id)->exists())->toBeTrue();
});

it('leaves every task in place with its creator and project', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $created = Task::factory()->create(['project_id' => $projects[0]->id, 'user_id' => $member->id]);
    $assigned = projectTask($projects[1]);
    assignTo($assigned, $member);
    $before = Task::withTrashed()->count();

    app(TeamService::class)->removeMember($team, $member);

    expect(Task::withTrashed()->count())->toBe($before)
        ->and($created->fresh()->user_id)->toBe($member->id)
        ->and($created->fresh()->project_id)->toBe($projects[0]->id)
        ->and($created->fresh()->trashed())->toBeFalse()
        ->and($assigned->fresh()->project_id)->toBe($projects[1]->id)
        ->and($assigned->fresh()->trashed())->toBeFalse();
});

it('notifies each task creator once with all the affected tasks', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $creatorA = User::factory()->create();
    $creatorB = User::factory()->create();

    $a1 = projectTask($projects[0], $creatorA);
    $a2 = projectTask($projects[1], $creatorA);
    $b1 = projectTask($projects[0], $creatorB);
    $own = projectTask($projects[0], $member);
    foreach ([$a1, $a2, $b1, $own] as $task) {
        assignTo($task, $member);
    }

    app(TeamService::class)->removeMember($team, $member);

    Notification::assertSentToTimes($creatorA, TaskAssignmentsCancelled::class, 1);
    Notification::assertSentToTimes($creatorB, TaskAssignmentsCancelled::class, 1);
    Notification::assertNotSentTo($member, TaskAssignmentsCancelled::class);
    Notification::assertCount(2);

    Notification::assertSentTo($creatorA, TaskAssignmentsCancelled::class, function (TaskAssignmentsCancelled $n) use ($creatorA, $a1, $a2, $member, $team) {
        $data = $n->toArray($creatorA);

        return $data['reason'] === 'removed'
            && $data['team_id'] === $team->id
            && $data['member_id'] === $member->id
            && collect($data['tasks'])->pluck('id')->sort()->values()->all() === collect([$a1->id, $a2->id])->sort()->values()->all();
    });
});

it('uses the reason "left" when the member leaves', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $creator = User::factory()->create();
    assignTo(projectTask($projects[0], $creator), $member);

    app(TeamService::class)->leave($team, $member);

    Notification::assertSentTo($creator, TaskAssignmentsCancelled::class, fn (TaskAssignmentsCancelled $n) => $n->toArray($creator)['reason'] === 'left');
});

it('does not notify about soft-deleted tasks or when nothing was cancelled', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $creator = User::factory()->create();
    $trashed = projectTask($projects[0], $creator);
    assignTo($trashed, $member);
    $trashed->delete();

    app(TeamService::class)->removeMember($team, $member);

    Notification::assertNothingSent();
    expect(DB::table('task_assignments')->where('user_id', $member->id)->count())->toBe(0);
});

it('stores the notification in the database for the creator', function () {
    Notification::swap(new ChannelManager(app()));
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $creator = User::factory()->create();
    $task = projectTask($projects[0], $creator);
    assignTo($task, $member);

    app(TeamService::class)->removeMember($team, $member);

    $stored = $creator->notifications()->first();

    expect($stored)->not->toBeNull()
        ->and($stored->type)->toBe(TaskAssignmentsCancelled::class)
        ->and($stored->data['tasks'][0]['id'])->toBe($task->id)
        ->and($stored->data['member_name'])->toBe($member->name);
});

it('is a no-op for someone who is not in the team', function () {
    ['team' => $team] = teamWithMemberInProjects();
    $outsider = User::factory()->create();

    app(TeamService::class)->removeMember($team, $outsider);

    Notification::assertNothingSent();
});

it('does nothing the second time', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    $creator = User::factory()->create();
    assignTo(projectTask($projects[0], $creator), $member);

    app(TeamService::class)->removeMember($team, $member);
    app(TeamService::class)->removeMember($team, $member);

    Notification::assertSentToTimes($creator, TaskAssignmentsCancelled::class, 1);
});

it('rolls everything back when the cascade fails', function () {
    ['team' => $team, 'projects' => $projects, 'member' => $member] = teamWithMemberInProjects();
    assignTo(projectTask($projects[0]), $member);

    DB::listen(function ($query) {
        if (str_contains($query->sql, 'delete from "team_members"') || str_contains($query->sql, 'delete from `team_members`')) {
            throw new RuntimeException('boom');
        }
    });

    expect(fn () => app(TeamService::class)->removeMember($team, $member))->toThrow(RuntimeException::class);

    expect($projects[0]->members()->where('users.id', $member->id)->exists())->toBeTrue()
        ->and(DB::table('task_assignments')->where('user_id', $member->id)->count())->toBe(1);
});
