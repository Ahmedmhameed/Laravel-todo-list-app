<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * G15 (Q9): categories belong to a team and have a colour. Every existing global category is
 * copied to each team, the tasks of a project point at their team's copy, independent tasks
 * lose their category (an independent task has no team), and the global rows go.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->foreignId('team_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('color', 9)->default('#6366f1')->after('description');
        });

        $globals = DB::table('categories')->whereNull('team_id')->get();
        $now = now();

        foreach (DB::table('teams')->pluck('id') as $teamId) {
            foreach ($globals as $global) {
                $copyId = DB::table('categories')->insertGetId([
                    'team_id' => $teamId,
                    'name' => $global->name,
                    'description' => $global->description,
                    'color' => '#6366f1',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('tasks')
                    ->where('category_id', $global->id)
                    ->whereIn('project_id', DB::table('projects')->where('team_id', $teamId)->select('id'))
                    ->update(['category_id' => $copyId]);
            }
        }

        DB::table('tasks')->whereIn('category_id', $globals->pluck('id'))->update(['category_id' => null]);
        DB::table('categories')->whereNull('team_id')->delete();

        Schema::table('categories', function (Blueprint $table) {
            $table->unique(['team_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['team_id', 'name']);
            $table->dropConstrainedForeignId('team_id');
            $table->dropColumn('color');
        });
    }
};
