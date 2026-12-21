<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Changing a foreign key on `tasks` or `teams` rebuilds the table on SQLite, which
     * would cascade-delete every child row (assignments, comments, projects) and cannot be
     * guarded inside a transaction. On SQLite this migration therefore runs outside a
     * transaction with foreign keys off, as `restrict_project_delete_on_tasks_table` does.
     */
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    /**
     * Deleting a user never silently deletes their tasks or their teams (Q23). The
     * database refuses the delete while a task they created or a team they are the
     * recorded owner of still points at them, so the account deletion service has to
     * reassign, transfer or delete those first.
     */
    public function up(): void
    {
        $this->changeForeignKey('tasks', 'user_id', restrict: true);
        $this->changeForeignKey('teams', 'owner_id', restrict: true);
    }

    public function down(): void
    {
        $this->changeForeignKey('tasks', 'user_id', restrict: false);
        $this->changeForeignKey('teams', 'owner_id', restrict: false);
    }

    private function changeForeignKey(string $tableName, string $column, bool $restrict): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            Schema::table($tableName, function (Blueprint $table) use ($column) {
                $table->dropForeign([$column]);
            });

            Schema::table($tableName, function (Blueprint $table) use ($column, $restrict) {
                $foreign = $table->foreign($column)->references('id')->on('users');

                $restrict ? $foreign->restrictOnDelete() : $foreign->cascadeOnDelete();
            });
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }
    }
};
