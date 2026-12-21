<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Changing a foreign key rebuilds the table on SQLite, which cannot be guarded inside a
     * transaction. On SQLite this migration therefore runs outside a transaction with
     * foreign keys off, as `restrict_user_delete_on_tasks_and_teams` does.
     */
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    /**
     * Comments and activity log entries outlive their author (G9): the author column is
     * nullable and set to NULL when the user is deleted.
     */
    public function up(): void
    {
        foreach (['task_comments', 'activity_logs'] as $tableName) {
            $this->changeUserForeignKey($tableName, setNull: true);
        }
    }

    /**
     * Entries whose author is gone cannot satisfy the NOT NULL column again, so they are
     * deleted on the way back.
     */
    public function down(): void
    {
        foreach (['task_comments', 'activity_logs'] as $tableName) {
            DB::table($tableName)->whereNull('user_id')->delete();

            $this->changeUserForeignKey($tableName, setNull: false);
        }
    }

    private function changeUserForeignKey(string $tableName, bool $setNull): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            Schema::table($tableName, function (Blueprint $table) use ($setNull) {
                $table->unsignedBigInteger('user_id')->nullable($setNull)->change();
            });

            Schema::table($tableName, function (Blueprint $table) use ($setNull) {
                $foreign = $table->foreign('user_id')->references('id')->on('users');

                $setNull ? $foreign->nullOnDelete() : $foreign->cascadeOnDelete();
            });
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }
    }
};
