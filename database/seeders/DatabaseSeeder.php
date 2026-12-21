<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TeamSeeder::class,
            CategorySeeder::class,
            TeamMemberSeeder::class,
            ProjectSeeder::class,
            ProjectMemberSeeder::class,
            TaskSeeder::class,
            TaskAssignmentSeeder::class,
            TaskCommentSeeder::class,
            ChecklistSeeder::class,
            LabelSeeder::class,
            TaskLabelSeeder::class,
            EventSeeder::class,
            ActivityLogSeeder::class,
            InvitationSeeder::class,
            UserSettingSeeder::class,
            TaskWatcherSeeder::class,
            SavedFilterSeeder::class,
            NotificationSettingSeeder::class,
        ]);
    }
}
