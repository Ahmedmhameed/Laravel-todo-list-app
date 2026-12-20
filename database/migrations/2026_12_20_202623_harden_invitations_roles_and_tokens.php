<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Invitations use the same four roles as team and project members
     * (reviewer becomes viewer). Tokens are stored as a SHA-256 hash, are unique
     * and every invitation gets an expiry (seven days after creation when it had none).
     */
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->string('role_next')->default('member');
        });

        DB::table('invitations')->update([
            'role_next' => DB::raw("CASE role WHEN 'reviewer' THEN 'viewer' ELSE role END"),
        ]);

        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->renameColumn('role_next', 'role');
        });

        DB::table('invitations')->orderBy('id')->each(function (object $invitation): void {
            DB::table('invitations')->where('id', $invitation->id)->update([
                'token' => hash('sha256', $invitation->token),
                'expires_at' => $invitation->expires_at
                    ?? Carbon::parse($invitation->created_at)->addDays(7),
            ]);
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->unique('token');
        });
    }

    /**
     * Token hashes cannot be turned back into plain tokens, so they stay hashed.
     */
    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->enum('role_previous', ['member', 'admin', 'reviewer', 'owner'])->default('member');
        });

        DB::table('invitations')->update([
            'role_previous' => DB::raw("CASE role WHEN 'viewer' THEN 'reviewer' ELSE role END"),
        ]);

        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->renameColumn('role_previous', 'role');
        });
    }
};
