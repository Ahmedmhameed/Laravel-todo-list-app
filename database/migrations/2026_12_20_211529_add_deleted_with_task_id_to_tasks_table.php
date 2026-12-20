<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same SQLite precaution as the assignee_id drop: touching columns on `tasks`
     * can rebuild the table there, which must not run inside a transaction.
     */
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    /**
     * Marks a task that was soft-deleted because its parent was (Q20). Restoring a
     * parent restores exactly the subtasks carrying its id, so a subtask deleted
     * earlier on its own stays deleted. Plain indexed column, no foreign key.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('deleted_with_task_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropIndex(['deleted_with_task_id']);
            });

            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('deleted_with_task_id');
            });
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }
    }
};
