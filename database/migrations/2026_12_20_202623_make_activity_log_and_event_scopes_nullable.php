<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Independent tasks and personal events have no project or team, so the
     * scope columns of the activity log and the calendar must allow NULL.
     */
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->change();
            $table->foreignId('project_id')->nullable()->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->change();
            $table->foreignId('project_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable(false)->change();
            $table->foreignId('project_id')->nullable(false)->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable(false)->change();
            $table->foreignId('project_id')->nullable(false)->change();
        });
    }
};
