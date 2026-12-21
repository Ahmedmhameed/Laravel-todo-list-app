<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * P2-04: an invitation can be revoked by a manager or declined by the invited person.
     * Both end it for good, like acceptance.
     */
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dateTime('revoked_at')->nullable()->after('accepted_at');
            $table->dateTime('declined_at')->nullable()->after('revoked_at');
            $table->index(['email', 'team_id']);
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['email', 'team_id']);
            $table->dropColumn(['revoked_at', 'declined_at']);
        });
    }
};
