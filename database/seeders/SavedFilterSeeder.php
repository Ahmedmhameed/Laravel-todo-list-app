<?php

namespace Database\Seeders;

use App\Models\SavedFilter;
use Illuminate\Database\Seeder;

class SavedFilterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SavedFilter::factory()->count(5)->create();
    }
}
