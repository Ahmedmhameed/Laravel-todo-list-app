<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function assigneeMigration(): object
{
    $files = glob(database_path('migrations/*_drop_assignee_id_from_tasks_table.php'));
    expect($files)->toHaveCount(1);

    return require $files[0];
}

it('drops the legacy assignee_id column', function () {
    expect(Schema::hasColumn('tasks', 'assignee_id'))->toBeFalse();
});

it('removes the single assignee relation and its fillable entry', function () {
    $task = new Task;

    expect((new ReflectionClass($task))->hasMethod('assignee'))->toBeFalse()
        ->and($task->getFillable())->not->toContain('assignee_id');
});

it('keeps the many-to-many assignees working', function () {
    $task = Task::factory()->personal()->create();
    $users = User::factory()->count(2)->create();

    $task->assignees()->attach($users->mapWithKeys(fn (User $u) => [$u->id => ['assigned_by' => $task->user_id, 'assigned_at' => now()]]));

    expect($task->assignees()->count())->toBe(2);
});

it('moves legacy assignee_id values into task_assignments', function () {
    $migration = assigneeMigration();
    $migration->down();

    $creator = User::factory()->create();
    $assignee = User::factory()->create();
    $alreadyAssigned = User::factory()->create();
    $loose = Task::factory()->personal()->create(['user_id' => $creator->id]);
    $duplicate = Task::factory()->personal()->create(['user_id' => $creator->id]);
    $unassigned = Task::factory()->personal()->create(['user_id' => $creator->id]);

    DB::table('tasks')->where('id', $loose->id)->update(['assignee_id' => $assignee->id]);
    DB::table('tasks')->where('id', $duplicate->id)->update(['assignee_id' => $alreadyAssigned->id]);
    DB::table('task_assignments')->insert([
        'task_id' => $duplicate->id, 'user_id' => $alreadyAssigned->id, 'assigned_by' => $creator->id,
        'assigned_at' => '2026-01-01 00:00:00', 'created_at' => now(), 'updated_at' => now(),
    ]);

    $migration->up();

    expect(Schema::hasColumn('tasks', 'assignee_id'))->toBeFalse();

    $moved = DB::table('task_assignments')->where('task_id', $loose->id)->get();
    expect($moved)->toHaveCount(1)
        ->and($moved[0]->user_id)->toBe($assignee->id)
        ->and($moved[0]->assigned_by)->toBe($creator->id)
        ->and($moved[0]->assigned_at)->not->toBeNull();

    expect(DB::table('task_assignments')->where('task_id', $duplicate->id)->count())->toBe(1)
        ->and(DB::table('task_assignments')->where('task_id', $unassigned->id)->count())->toBe(0);
});

it('rolls back to a nullable assignee_id column', function () {
    $migration = assigneeMigration();
    $migration->down();

    expect(Schema::hasColumn('tasks', 'assignee_id'))->toBeTrue();

    $migration->up();
});

it('shows the first assignee on the task page', function () {
    $user = User::factory()->create();
    $assignee = User::factory()->create(['name' => 'Zelda Assigned']);
    $task = Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Has an assignee']);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)
        ->get(route('tasks.index'))
        ->assertOk()
        ->assertSee('Has an assignee')
        ->assertSee('Zelda Assigned');
});

it('renders tasks that have no assignee', function () {
    $user = User::factory()->create();
    Task::factory()->personal()->create(['user_id' => $user->id, 'title' => 'Nobody yet']);

    $this->actingAs($user)->get(route('tasks.index'))->assertOk()->assertSee('Nobody yet');
});
