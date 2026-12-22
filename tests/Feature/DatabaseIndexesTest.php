<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * P3-04: the indexes for foreign keys and list filters exist, on SQLite and PostgreSQL.
 */
const INDEXES_MIGRATION = 'migrations/2026_12_22_130000_add_indexes_for_foreign_keys_and_list_filters.php';

dataset('added indexes', function () {
    $tables = [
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

    foreach ($tables as $table => $indexes) {
        foreach ($indexes as $columns) {
            yield $table.' ('.implode(', ', $columns).')' => [$table, $columns];
        }
    }
});

function hasIndexOn(string $table, array $columns): bool
{
    return collect(Schema::getIndexes($table))->contains(fn (array $index): bool => $index['columns'] === $columns);
}

it('has the index', function (string $table, array $columns) {
    expect(hasIndexOn($table, $columns))->toBeTrue();
})->with('added indexes');

it('leaves no foreign key without an index that starts with its column', function () {
    $missing = [];

    foreach (Schema::getTableListing(schemaQualified: false) as $table) {
        $leading = collect(Schema::getIndexes($table))->map(fn (array $index): string => $index['columns'][0]);

        foreach (Schema::getForeignKeys($table) as $key) {
            if (! $leading->contains($key['columns'][0])) {
                $missing[] = $table.'.'.$key['columns'][0];
            }
        }
    }

    expect($missing)->toBe([]);
});

it('rolls back and runs again without losing rows', function () {
    $user = User::factory()->create();
    Task::factory()->create(['user_id' => $user->id]);
    $counts = fn (): array => collect(['users', 'tasks', 'projects', 'teams'])->map(fn (string $table): int => DB::table($table)->count())->all();
    $before = $counts();
    $migration = require database_path(INDEXES_MIGRATION);

    $migration->down();
    expect(hasIndexOn('tasks', ['status']))->toBeFalse()->and($counts())->toBe($before);

    $migration->up();
    expect(hasIndexOn('tasks', ['status']))->toBeTrue()->and($counts())->toBe($before);
});
