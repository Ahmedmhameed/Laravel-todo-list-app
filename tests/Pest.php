<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/**
 * Create a team and give an existing or new user the requested team role.
 *
 * @return array{0: Team, 1: User}
 */
function teamWithMember(string $role, ?Team $team = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $team ??= Team::factory()->create(['owner_id' => $role === 'owner' ? $user->id : User::factory()]);

    $team->members()->syncWithoutDetaching([$user->id => ['role' => $role, 'joined_at' => now()]]);

    return [$team, $user];
}

/**
 * Create a project inside a team and attach the user with an explicit project role.
 */
function projectWithMember(string $role, ?Project $project = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $project ??= Project::factory()->create();

    $project->members()->syncWithoutDetaching([$user->id => ['role' => $role]]);

    return [$project, $user];
}

/**
 * A project task created by another user, so ownership never leaks into role checks.
 */
function projectTask(Project $project, ?User $creator = null): Task
{
    return Task::factory()->create([
        'project_id' => $project->id,
        'user_id' => $creator?->id ?? User::factory()->create()->id,
    ]);
}
