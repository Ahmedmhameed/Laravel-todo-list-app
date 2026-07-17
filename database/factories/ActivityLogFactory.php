<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'team_id' => Team::factory(),

            'project_id' => Project::factory(),

            'task_id' => Task::factory(),

            'action' => fake()->randomElement([
                'created',
                'updated',
                'deleted',
                'assigned',
                'completed',
            ]),

            'description' => fake()->sentence(),

            'properties' => [],
        ];
    }
}
