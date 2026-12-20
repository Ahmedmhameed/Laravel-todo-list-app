<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

it('ignores a forged user_id when creating a task', function () {
    $user = User::factory()->create();
    $victim = User::factory()->create();

    $this->actingAs($user)->post(route('tasks.store'), [
        'title' => 'Forged owner', 'status' => 'backlog', 'priority' => 'low', 'user_id' => $victim->id,
    ])->assertSessionHasNoErrors();

    expect(Task::where('title', 'Forged owner')->value('user_id'))->toBe($user->id);
});

it('ignores a forged completed_at and user_id when updating a task', function () {
    $user = User::factory()->create();
    $victim = User::factory()->create();
    $task = Task::factory()->personal()->create(['user_id' => $user->id, 'completed_at' => null, 'status' => 'backlog']);

    $this->actingAs($user)->put(route('tasks.update', $task), [
        'title' => 'Updated', 'status' => 'backlog', 'priority' => 'low',
        'user_id' => $victim->id, 'completed_at' => now()->toDateTimeString(),
    ]);

    expect($task->fresh()->user_id)->toBe($user->id)
        ->and($task->fresh()->completed_at)->toBeNull();
});

it('ignores a forged owner_id when creating a team', function () {
    $user = User::factory()->create();
    $victim = User::factory()->create();

    $this->actingAs($user)->post(route('teams.store'), ['name' => 'Forged team', 'owner_id' => $victim->id]);

    expect(Team::where('name', 'Forged team')->value('owner_id'))->toBe($user->id);
});

it('ignores a forged owner_id when updating a team', function () {
    [$team, $owner] = teamWithMember('owner');
    $other = User::factory()->create();

    $this->actingAs($owner)->put(route('teams.update', $team), ['name' => 'Renamed', 'owner_id' => $other->id]);

    expect($team->fresh()->owner_id)->toBe($owner->id);
});

it('ignores a forged created_by and archived_at on projects', function () {
    [$team, $member] = teamWithMember('member');
    $victim = User::factory()->create();

    $this->actingAs($member)->post(route('projects.store'), [
        'team_id' => $team->id, 'name' => 'Forged project', 'created_by' => $victim->id, 'archived_at' => now()->toDateTimeString(),
    ]);

    $project = Project::where('name', 'Forged project')->first();

    expect($project->created_by)->toBe($member->id)
        ->and($project->archived_at)->toBeNull();
});
