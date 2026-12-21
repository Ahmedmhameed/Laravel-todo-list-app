<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'avatar' => null,
            'owner_id' => User::factory(),
            'color' => fake()->hexColor(),
            'is_personal' => false,
        ];
    }

    /**
     * Gives the team the default categories (G15), as a team made through TeamService has.
     * Off by default: five inserts per team add up over a thousand tests.
     */
    public function withDefaultCategories(): static
    {
        return $this->afterCreating(fn (Team $team) => $team->seedDefaultCategories());
    }

    public function personal(): static
    {
        return $this->state([
            'is_personal' => true,
        ]);
    }
}
