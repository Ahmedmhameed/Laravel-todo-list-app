<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * An archived team is read-only for everyone until an owner or admin restores it (Q24, Q27).
     */
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropIndex(['archived_at']);
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('archived_at');
        });
    }
};
