<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_perform_full_task_lifecycle(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk();

        $this->actingAs($user)
            ->post(route('tasks.store'), [
                'title' => 'Ship the v2 release',
                'description' => 'Coordinate launch',
                'status' => 'backlog',
                'priority' => 'high',
                'due_date' => now()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('tasks.index'));

        $task = $user->tasks()->latest()->first();
        $this->assertNotNull($task);
        $this->assertSame('Ship the v2 release', $task->title);

        $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'title' => 'Ship the v2 release (updated)',
                'status' => 'completed',
                'priority' => 'high',
            ])
            ->assertRedirect(route('tasks.index'));

        $task->refresh();
        $this->assertSame(TaskStatus::Completed, $task->status);
        $this->assertNotNull($task->completed_at);

        $this->actingAs($user)
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertNotNull($user->tasks()->withTrashed()->find($task->id));
    }

    public function test_authenticated_user_can_create_team_and_project(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('teams.store'), [
                'name' => 'Platform Team',
                'description' => 'Core engineering',
            ])
            ->assertRedirect(route('teams.index'));

        $team = Team::where('owner_id', $user->id)->latest()->first();
        $this->assertNotNull($team);
        $this->assertTrue($team->members()->where('users.id', $user->id)->exists());

        $this->actingAs($user)
            ->post(route('projects.store'), [
                'team_id' => $team->id,
                'name' => 'Apex Dashboard',
                'status' => 'active',
            ])
            ->assertRedirect(route('projects.index'));

        $project = $team->projects()->latest()->first();
        $this->assertNotNull($project);
        $this->assertSame('apex-dashboard', $project->slug);
        $this->assertTrue($project->members()->where('users.id', $user->id)->exists());
    }
}
