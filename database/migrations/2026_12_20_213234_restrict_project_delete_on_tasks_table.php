<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Changing a foreign key on `tasks` rebuilds the table on SQLite, which would
     * cascade-delete every child row (assignments, comments, checklists) and cannot be
     * guarded inside a transaction. On SQLite this migration therefore runs outside a
     * transaction with foreign keys off, as `drop_assignee_id_from_tasks_table` does.
     */
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    /**
     * Deleting a project or team never turns its tasks into independent tasks (Q24).
     * The database refuses the delete while tasks still point at the project, so the
     * services delete the tasks first, after the counted confirmation.
     */
    public function up(): void
    {
        $this->changeProjectForeignKey(restrict: true);
    }

    public function down(): void
    {
        $this->changeProjectForeignKey(restrict: false);
    }

    private function changeProjectForeignKey(bool $restrict): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropForeign(['project_id']);
            });

            Schema::table('tasks', function (Blueprint $table) use ($restrict) {
                $foreign = $table->foreign('project_id')->references('id')->on('projects');

                $restrict ? $foreign->restrictOnDelete() : $foreign->nullOnDelete();
            });
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }
    }
};
