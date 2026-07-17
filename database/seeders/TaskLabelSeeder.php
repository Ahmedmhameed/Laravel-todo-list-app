<?php

namespace Database\Seeders;

use App\Models\TaskLabel;
use Illuminate\Database\Seeder;

class TaskLabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TaskLabel::factory()->count(10)->create();
    }
}
