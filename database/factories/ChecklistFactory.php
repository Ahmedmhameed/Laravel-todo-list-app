<?php

namespace Database\Factories;

use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Checklist>
 */
class ChecklistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),

            'title' => fake()->sentence(),

            'completed' => fake()->boolean(),

            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
