<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * G30: `tasks.due_date` is a calendar date. Existing values keep the date part of what is
 * stored; the time of day is dropped and does not come back on rollback.
 *
 * Changing a column rebuilds `tasks` on SQLite, which would cascade-delete every child row and
 * cannot be guarded inside a transaction. On SQLite this therefore runs outside a transaction
 * with foreign keys off, as `restrict_project_delete_on_tasks_table` does.
 */
return new class extends Migration
{
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    public function up(): void
    {
        $this->withoutCascades(function (): void {
            Schema::table('tasks', fn (Blueprint $table) => $table->date('due_date')->nullable()->change());

            // SQLite keeps the old text when a column changes type; PostgreSQL converts it.
            if (DB::getDriverName() === 'sqlite') {
                DB::update('update tasks set due_date = date(due_date) where due_date is not null');
            }
        });
    }

    public function down(): void
    {
        $this->withoutCascades(function (): void {
            Schema::table('tasks', fn (Blueprint $table) => $table->dateTime('due_date')->nullable()->change());
        });
    }

    private function withoutCascades(Closure $change): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            $change();
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }
    }
};
