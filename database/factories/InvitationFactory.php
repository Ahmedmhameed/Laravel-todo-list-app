<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),

            'email' => fake()->unique()->safeEmail(),

            'role' => fake()->randomElement([
                'admin',
                'member',
                'viewer',
            ]),

            'token' => Invitation::hashToken(Str::random(40)),

            'expires_at' => now()->addDays(7),

            'accepted_at' => null,

            'invited_by' => User::factory(),
        ];
    }

    public function accepted(): static
    {
        return $this->state([
            'accepted_at' => now(),
        ]);
    }

    public function expired(): static
    {
        return $this->state([
            'expires_at' => now()->subDay(),
        ]);
    }
}
