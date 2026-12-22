<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * P2-12 (G21): one watch per person and task, and the creator and assignees of existing tasks
 * become watchers. A creator who is no longer in the team of a project task gets no watch, as
 * leaving a team removes watches. Adding an index does not rebuild the table on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('task_watchers')
            ->whereNotIn('id', DB::table('task_watchers')->selectRaw('min(id)')->groupBy('task_id', 'user_id'))
            ->delete();

        Schema::table('task_watchers', function (Blueprint $table) {
            $table->unique(['task_id', 'user_id']);
        });

        $now = now();

        $creators = DB::table('tasks')
            ->leftJoin('projects', 'projects.id', '=', 'tasks.project_id')
            ->leftJoin('teams', 'teams.id', '=', 'projects.team_id')
            ->where(fn ($query) => $query
                ->whereNull('tasks.project_id')
                ->orWhereColumn('teams.owner_id', 'tasks.user_id')
                ->orWhereExists(fn ($members) => $members->from('team_members')
                    ->whereColumn('team_members.team_id', 'projects.team_id')
                    ->whereColumn('team_members.user_id', 'tasks.user_id')))
            ->select('tasks.id as task_id', 'tasks.user_id');

        $assignees = DB::table('task_assignments')->select('task_id', 'user_id');

        foreach ([$creators, $assignees] as $defaults) {
            DB::table('task_watchers')->insertOrIgnoreUsing(
                ['task_id', 'user_id', 'created_at', 'updated_at'],
                $defaults->selectRaw('?, ?', [$now, $now]),
            );
        }
    }

    public function down(): void
    {
        Schema::table('task_watchers', function (Blueprint $table) {
            $table->dropUnique(['task_id', 'user_id']);
        });
    }
};
