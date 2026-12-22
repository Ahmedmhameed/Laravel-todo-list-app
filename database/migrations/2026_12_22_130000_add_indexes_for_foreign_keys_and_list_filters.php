<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * P3-04: neither PostgreSQL nor SQLite indexes a foreign key by itself, and the lists filter and
 * sort on a few more columns. Only indexes are added, so SQLite rebuilds no table and the
 * cascade caveat in docs/07 does not apply. Columns that already lead a unique or plain index
 * (task_labels.task_id, task_watchers.task_id, categories.team_id, passkeys.user_id) are left.
 */
return new class extends Migration
{
    /**
     * @var array<string, list<list<string>>>
     */
    private const INDEXES = [
        'activity_logs' => [['team_id', 'created_at'], ['user_id'], ['project_id'], ['task_id']],
        'checklists' => [['task_id']],
        'events' => [['team_id'], ['project_id'], ['created_by']],
        'invitations' => [['team_id'], ['invited_by']],
        'labels' => [['team_id']],
        'notifications' => [['notifiable_id', 'read_at']],
        'project_members' => [['project_id'], ['user_id']],
        'projects' => [['team_id'], ['created_by']],
        'task_assignments' => [['task_id'], ['user_id'], ['assigned_by']],
        'task_comments' => [['task_id'], ['user_id'], ['parent_id']],
        'task_labels' => [['label_id']],
        'task_watchers' => [['user_id']],
        'tasks' => [['user_id'], ['project_id'], ['category_id'], ['parent_task_id'], ['status'], ['due_date']],
        'team_members' => [['team_id'], ['user_id']],
        'teams' => [['owner_id']],
        'user_settings' => [['user_id']],
    ];

    public function up(): void
    {
        foreach (self::INDEXES as $tableName => $indexes) {
            Schema::table($tableName, function (Blueprint $table) use ($indexes) {
                foreach ($indexes as $columns) {
                    $table->index($columns);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::INDEXES as $tableName => $indexes) {
            Schema::table($tableName, function (Blueprint $table) use ($indexes) {
                foreach ($indexes as $columns) {
                    $table->dropIndex($columns);
                }
            });
        }
    }
};
