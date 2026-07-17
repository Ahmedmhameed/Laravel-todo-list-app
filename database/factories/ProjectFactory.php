<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'created_by' => User::factory(),

            'name' => fake()->words(2, true),
            'slug' => fake()->unique()->slug(),

            'description' => fake()->paragraph(),

            'color' => fake()->hexColor(),

            'icon' => fake()->randomElement([
                'folder',
                'rocket',
                'code',
                'briefcase',
            ]),

            'status' => fake()->randomElement([
                'planning',
                'active',
                'on_hold',
                'completed',
            ]),

            'start_date' => fake()->dateTimeBetween('-2 months'),

            'due_date' => fake()->dateTimeBetween('+1 month', '+6 months'),

            'completed_at' => null,

            'archived_at' => null,
        ];
    }

    public function planning(): static
    {
        return $this->state(['status' => 'planning']);
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function completed(): static
    {
        return $this->state([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function archived(): static
    {
        return $this->state([
            'archived_at' => now(),
        ]);
    }
}
