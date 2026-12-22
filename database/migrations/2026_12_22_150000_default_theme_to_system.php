<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * P3-02, G29: the theme defaults to `system`. `light` was the old column default and the theme
 * had no effect until now, so a stored `light` was never a choice anyone saw; those rows move to
 * `system` too. SQLite rebuilds `user_settings` to change a default. No table refers to it, so
 * nothing cascades.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->string('theme')->default('system')->change();
        });

        DB::table('user_settings')->where('theme', 'light')->update(['theme' => 'system']);
    }

    public function down(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->string('theme')->default('light')->change();
        });
    }
};
