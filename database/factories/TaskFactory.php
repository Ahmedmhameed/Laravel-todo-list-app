<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'project_id' => fake()->boolean(70)
                ? Project::factory()
                : null,

            'parent_task_id' => null,

            'title' => fake()->sentence(4),

            'description' => fake()->paragraph(),

            'status' => fake()->randomElement([
                'backlog',
                'in_progress',
                'review',
                'completed',
            ]),

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
                'critical',
            ]),

            'start_date' => fake()->dateTimeBetween('-2 weeks'),

            'due_date' => fake()->dateTimeBetween('+1 day', '+1 month'),

            'estimated_hours' => fake()->numberBetween(1, 40),

            'completed_at' => null,
        ];
    }

    public function personal(): static
    {
        return $this->state([
            'project_id' => null,
        ]);
    }

    public function project(): static
    {
        return $this->state([
            'project_id' => Project::factory(),
        ]);
    }

    public function completed(): static
    {
        return $this->state([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state([
            'due_date' => now()->subDays(1),
        ]);
    }

    public function urgent(): static
    {
        return $this->state([
            'priority' => 'critical',
        ]);
    }

    public function todo(): static
    {
        return $this->state(['status' => 'backlog']);
    }

    public function inProgress(): static
    {
        return $this->state(['status' => 'in_progress']);
    }

    public function review(): static
    {
        return $this->state(['status' => 'review']);
    }

    public function done(): static
    {
        return $this->state(['status' => 'completed']);
    }
}
