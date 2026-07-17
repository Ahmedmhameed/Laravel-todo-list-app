<?php

namespace Database\Seeders;

use App\Models\TaskWatcher;
use Illuminate\Database\Seeder;

class TaskWatcherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TaskWatcher::factory()->count(8)->create();
    }
}
