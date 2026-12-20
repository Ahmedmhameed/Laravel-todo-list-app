<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SQLite cannot turn foreign keys off inside a transaction, and dropping a
     * foreign-key column makes it rebuild `tasks`, which would cascade-delete
     * every child row (assignments, comments, checklists). On SQLite this
     * migration therefore runs outside a transaction.
     */
    public function __construct()
    {
        $this->withinTransaction = DB::getDriverName() !== 'sqlite';
    }

    /**
     * A task has many assignees through task_assignments. Any legacy single
     * assignee is copied there (credited to the task creator) before the column
     * is dropped. The copy is written after the drop, from memory, and skips
     * pairs that already exist.
     */
    public function up(): void
    {
        $legacy = DB::table('tasks')
            ->whereNotNull('assignee_id')
            ->get(['id', 'assignee_id', 'user_id']);

        $isSqlite = DB::getDriverName() === 'sqlite';

        if ($isSqlite) {
            Schema::disableForeignKeyConstraints();
        }

        try {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropConstrainedForeignId('assignee_id');
            });
        } finally {
            if ($isSqlite) {
                Schema::enableForeignKeyConstraints();
            }
        }

        $now = now();

        $rows = $legacy
            ->reject(fn (object $task): bool => DB::table('task_assignments')
                ->where('task_id', $task->id)
                ->where('user_id', $task->assignee_id)
                ->exists())
            ->map(fn (object $task): array => [
                'task_id' => $task->id,
                'user_id' => $task->assignee_id,
                'assigned_by' => $task->user_id,
                'assigned_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->values();

        foreach ($rows->chunk(500) as $chunk) {
            DB::table('task_assignments')->insert($chunk->all());
        }
    }

    /**
     * Restores an empty nullable column. Assignments are not copied back.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }
};
