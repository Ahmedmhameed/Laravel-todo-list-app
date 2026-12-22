<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Services\TeamService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use RuntimeException;

/**
 * Demo data for a local look at the app (P4-06). Run it by name:
 * `php artisan db:seed --class=DemoSeeder`. DatabaseSeeder does not call it.
 * The accounts have the password "password", so it refuses to run in production.
 */
class DemoSeeder extends Seeder
{
    private const OWNER_EMAIL = 'owner@demo.example';

    /**
     * @throws RuntimeException in production
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoSeeder does not run in production: its accounts have a known password.');
        }

        if (User::query()->where('email', self::OWNER_EMAIL)->exists()) {
            $this->command?->warn('The demo data is already there.');

            return;
        }

        $owner = $this->account('Olivia Owner', self::OWNER_EMAIL);
        $admin = $this->account('Adam Admin', 'admin@demo.example');
        $member = $this->account('Mona Member', 'member@demo.example');

        $teams = app(TeamService::class);
        $team = $teams->create($owner, ['name' => 'Demo Studio', 'description' => 'Sample data for trying the app.']);
        $teams->addMember($team, $admin, 'admin');
        $teams->addMember($team, $member, 'member');

        $projects = app(ProjectService::class);
        $website = $projects->create($owner, $team, ['name' => 'Website redesign', 'description' => 'New public site.', 'status' => 'active']);
        $mobile = $projects->create($admin, $team, ['name' => 'Mobile app', 'description' => 'First release.', 'status' => 'active']);

        $this->tasks($team, $website, $mobile, $owner, $admin, $member);

        $start = Date::now()->addDays(2)->setTime(10, 0);

        Event::create([
            'team_id' => $team->id,
            'project_id' => $website->id,
            'created_by' => $owner->id,
            'title' => 'Design review',
            'description' => 'Walk through the new home page.',
            'start' => $start,
            'end' => $start->copy()->addHour(),
            'all_day' => false,
        ]);
    }

    private function account(string $name, string $email): User
    {
        $user = User::create(['name' => $name, 'email' => $email, 'password' => 'password']);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function tasks(Team $team, Project $website, Project $mobile, User $owner, User $admin, User $member): void
    {
        $labels = collect(['design' => '#8b5cf6', 'backend' => '#0ea5e9', 'urgent' => '#ef4444'])
            ->map(fn (string $color, string $name) => $team->labels()->create(['name' => $name, 'color' => $color]));

        // Title, project, status, priority, due in days, assignee, label, completed days ago.
        $rows = [
            ['Draft the sitemap', $website, 'completed', 'medium', -12, $member, 'design', 14],
            ['Choose the colour palette', $website, 'completed', 'low', -6, $admin, 'design', 6],
            ['Build the home page', $website, 'in_progress', 'high', 3, $member, 'design', null],
            ['Write the contact form', $website, 'backlog', 'medium', 10, $member, 'backend', null],
            ['Fix the broken footer links', $website, 'in_progress', 'critical', -2, $owner, 'urgent', null],
            ['Review the sign-in screen', $mobile, 'review', 'high', 0, $admin, 'design', null],
            ['Set up the API', $mobile, 'completed', 'high', -3, $admin, 'backend', 2],
            ['Plan push notifications', $mobile, 'backlog', 'low', 21, $owner, 'backend', null],
        ];

        $service = app(TaskService::class);
        $tasks = [];

        foreach ($rows as [$title, $project, $status, $priority, $due, $assignee, $label, $completedAgo]) {
            $task = $service->create($owner, [
                'project_id' => $project->id,
                'title' => $title,
                'status' => $status,
                'priority' => $priority,
                'due_date' => today()->addDays($due)->toDateString(),
            ]);

            // Spread the history so the dashboard and report charts have a shape.
            if ($completedAgo !== null) {
                $task->forceFill(['created_at' => now()->subDays($completedAgo + 4), 'completed_at' => now()->subDays($completedAgo)])->save();
            }

            $service->syncAssignees($task, [$assignee->id], $owner);
            $task->labels()->attach($labels[$label]->id);
            $tasks[$title] = $task;
        }

        $this->discussion($tasks['Build the home page'], $member, $admin);
    }

    private function discussion(Task $task, User $member, User $admin): void
    {
        $task->update(['description' => 'Hero, feature list and footer, following the agreed palette.']);
        $task->checklist()->createMany([
            ['title' => 'Hero section', 'completed' => true, 'order' => 1],
            ['title' => 'Feature list', 'completed' => false, 'order' => 2],
        ]);

        $question = $task->comments()->create(['user_id' => $member->id, 'comment' => 'The hero is ready. Should the feature list have icons?']);
        $task->comments()->create(['user_id' => $admin->id, 'parent_id' => $question->id, 'comment' => 'Yes, the same set as the app.']);
    }
}
