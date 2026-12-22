<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * P3-05, Q14: `notification_settings` never held more than an id and timestamps, and the
 * notification toggles live in `user_settings`. Nothing refers to the table, so SQLite
 * rebuilds nothing and the cascade caveat in docs/07 does not apply.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('notification_settings');
    }

    public function down(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
