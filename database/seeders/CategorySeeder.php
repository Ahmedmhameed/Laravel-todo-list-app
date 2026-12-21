<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::query()->each(fn (Team $team) => $team->seedDefaultCategories());
    }
}
