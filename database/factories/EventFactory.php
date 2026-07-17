<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('+1 day', '+30 days');

        return [
            'team_id' => Team::factory(),

            'project_id' => Project::factory(),

            'created_by' => User::factory(),

            'title' => fake()->sentence(),

            'description' => fake()->paragraph(),

            'start' => $start,

            'end' => fake()->dateTimeBetween($start, '+60 days'),

            'all_day' => fake()->boolean(),
        ];
    }

    public function allDay(): static
    {
        return $this->state([
            'all_day' => true,
        ]);
    }
}
