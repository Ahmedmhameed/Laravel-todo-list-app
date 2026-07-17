<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(10)->create();

        $demoUser = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        $personalTeam = Team::factory()->personal()->create([
            'name' => 'Personal',
            'owner_id' => $demoUser->id,
        ]);

        $demoUser->teams()->attach($personalTeam->id, ['role' => 'owner', 'joined_at' => now()]);

        $personalProject = Project::factory()->create([
            'team_id' => $personalTeam->id,
            'created_by' => $demoUser->id,
            'name' => 'My Personal Project',
        ]);

        Task::factory()->create([
            'user_id' => $demoUser->id,
            'project_id' => $personalProject->id,
            'title' => 'Overdue task',
            'status' => 'in_progress',
            'priority' => 'high',
            'due_date' => now()->subDays(2)->startOfDay(),
            'start_date' => now()->subDays(5)->startOfDay(),
        ]);

        Task::factory()->create([
            'user_id' => $demoUser->id,
            'project_id' => $personalProject->id,
            'title' => 'Review design mockups',
            'status' => 'in_progress',
            'priority' => 'medium',
            'due_date' => now()->startOfDay(),
            'start_date' => now()->subDays(1)->startOfDay(),
        ]);

        Task::factory()->create([
            'user_id' => $demoUser->id,
            'project_id' => $personalProject->id,
            'title' => 'Update documentation',
            'status' => 'backlog',
            'priority' => 'low',
            'due_date' => now()->startOfDay(),
            'start_date' => now()->startOfDay(),
        ]);

        foreach (range(1, 7) as $daysAhead) {
            Task::factory()->create([
                'user_id' => $demoUser->id,
                'project_id' => $personalProject->id,
                'title' => 'Task due in '.$daysAhead.' day'.($daysAhead > 1 ? 's' : ''),
                'status' => $daysAhead <= 2 ? 'in_progress' : 'backlog',
                'priority' => fake()->randomElement(['low', 'medium', 'high']),
                'due_date' => now()->addDays($daysAhead)->startOfDay(),
                'start_date' => now()->startOfDay(),
            ]);
        }

        $teamSizes = [2, 4, 6];

        foreach ($teamSizes as $index => $size) {
            $team = Team::factory()->create([
                'name' => 'Team '.($index + 1),
                'owner_id' => $demoUser->id,
            ]);

            $team->members()->attach($demoUser->id, ['role' => 'owner', 'joined_at' => now()]);

            $extraUsers = User::factory()->count($size - 1)->create();
            foreach ($extraUsers as $user) {
                $team->members()->attach($user->id, ['role' => 'member', 'joined_at' => now()]);
            }

            Project::factory()->create([
                'name' => 'Project for Team '.($index + 1),
                'team_id' => $team->id,
                'created_by' => $demoUser->id,
            ]);
        }
    }
}
