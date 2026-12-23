<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * G30: a due date is a calendar date, the same day for everyone.
 */
const DUE_MIGRATION = 'database/migrations/2026_12_22_160000_make_task_due_date_a_date.php';

/**
 * @return array{team: Team, project: Project, gaza: User, utc: User}
 */
function dueDateWorld(): array
{
    $gaza = User::factory()->create();
    UserSetting::create(['user_id' => $gaza->id, 'timezone' => 'Asia/Gaza']);
    $utc = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $gaza->id]);
    $team->members()->attach($utc, ['role' => 'admin', 'joined_at' => now()]);

    return ['team' => $team, 'project' => Project::factory()->create(['team_id' => $team->id, 'created_by' => $gaza->id]), 'gaza' => $gaza->fresh(), 'utc' => $utc];
}

function datedTask(array $world, string $due): Task
{
    return Task::factory()->create([
        'project_id' => $world['project']->id, 'user_id' => $world['gaza']->id, 'parent_task_id' => null,
        'status' => 'backlog', 'due_date' => $due,
    ]);
}

it('shows the same date in Gaza and in UTC', function () {
    // Already the 23rd in Gaza, still the 22nd in UTC.
    $this->travelTo('2026-12-22 23:00:00');
    $w = dueDateWorld();
    $task = datedTask($w, '2026-12-22');
    // G56: the factory takes the start date from the real clock, and the page shows it.
    $task->update(['start_date' => '2026-12-01']);

    expect(DB::table('tasks')->where('id', $task->id)->value('due_date'))->toBe('2026-12-22');
    $this->actingAs($w['gaza'])->get(route('tasks.index'))->assertSee('Dec 1, 2026');

    foreach (['gaza', 'utc'] as $who) {
        $this->actingAs($w[$who])->get(route('tasks.index'))->assertSee('Dec 22')->assertDontSee('Dec 21');
        $this->get(route('projects.show', $w['project']))->assertSee('Dec 22, 2026');
        $calendar = $this->get(route('dashboard.calendar', ['date' => '2026-12-22']))->getContent();
        $cell = substr($calendar, strpos($calendar, 'data-calendar-day="2026-12-22"'));
        expect(substr($cell, 0, strpos($cell, 'data-calendar-day="2026-12-23"')))->toContain('data-calendar-task="'.$task->id.'"');
    }

    // It is yesterday in Gaza and still today in UTC.
    expect($this->actingAs($w['gaza'])->get(route('tasks.index'))->viewData('listTasks')->get('overdue'))->toHaveCount(1)
        ->and($this->actingAs($w['utc'])->get(route('tasks.index'))->viewData('listTasks')->get('today'))->toHaveCount(1);
});

it('is overdue for both when it was due yesterday', function () {
    $this->travelTo('2026-12-22 12:00:00');
    $w = dueDateWorld();
    $task = datedTask($w, '2026-12-21');

    foreach (['gaza', 'utc'] as $who) {
        $response = $this->actingAs($w[$who])->get(route('tasks.index'));

        expect($response->viewData('listTasks')->get('overdue')->pluck('id')->all())->toBe([$task->id])
            ->and($task->fresh()->isOverdue())->toBeTrue()
            ->and(Task::query()->overdue()->count())->toBe(1)
            ->and($this->get(route('dashboard.index'))->viewData('overdueTasks'))->toBe(1);
    }
});

it('takes a date and nothing else from the forms', function (string $typed, bool $accepted) {
    $w = dueDateWorld();
    $response = $this->actingAs($w['gaza'])->post(route('tasks.store'), [
        'title' => 'Typed', 'status' => 'backlog', 'priority' => 'low', 'project_id' => $w['project']->id, 'due_date' => $typed,
    ]);

    $accepted ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('due_date');
    expect(Task::count())->toBe($accepted ? 1 : 0);

    if ($accepted) {
        expect(DB::table('tasks')->value('due_date'))->toBe($typed);
    }
})->with([
    'a day' => ['2026-12-22', true],
    'a day and a time' => ['2026-12-22 14:30', false],
    'words' => ['next week', false],
]);

it('keeps the date part of existing values and every row, on SQLite', function () {
    // A file database of its own: the table rebuild must be tried outside a transaction.
    $file = tempnam(sys_get_temp_dir(), 'due');
    $default = DB::getDefaultConnection();
    config(['database.connections.probe' => ['driver' => 'sqlite', 'database' => $file, 'prefix' => '', 'foreign_key_constraints' => true]]);

    try {
        DB::setDefaultConnection('probe');
        Artisan::call('migrate', ['--database' => 'probe']);
        Artisan::call('migrate:rollback', ['--database' => 'probe', '--path' => DUE_MIGRATION]);

        $user = DB::table('users')->insertGetId(['name' => 'A', 'email' => 'a@example.com', 'password' => 'x']);
        $task = DB::table('tasks')->insertGetId(['user_id' => $user, 'title' => 'Late evening', 'due_date' => '2026-12-14 22:00:00']);
        DB::table('tasks')->insert(['user_id' => $user, 'title' => 'No date', 'parent_task_id' => $task]);
        DB::table('task_assignments')->insert(['task_id' => $task, 'user_id' => $user, 'assigned_by' => $user, 'assigned_at' => '2026-12-01 00:00:00']);
        DB::table('task_comments')->insert(['task_id' => $task, 'user_id' => $user, 'comment' => 'Kept']);

        Artisan::call('migrate', ['--database' => 'probe', '--path' => DUE_MIGRATION]);

        expect(DB::table('tasks')->orderBy('id')->pluck('due_date')->all())->toBe(['2026-12-14', null])
            ->and(DB::table('task_assignments')->count())->toBe(1)
            ->and(DB::table('task_comments')->count())->toBe(1)
            ->and(Schema::getColumnType('tasks', 'due_date'))->toBe('date')
            ->and(collect(Schema::getIndexes('tasks'))->pluck('columns')->all())->toContain(['due_date'], ['status'])
            ->and(fn () => DB::table('tasks')->insert(['user_id' => 999, 'title' => 'Orphan']))->toThrow(QueryException::class);
    } finally {
        DB::setDefaultConnection($default);
        DB::purge('probe');
        @unlink($file);
    }
});

it('keeps the date part of existing values on PostgreSQL', function () {
    $migration = require base_path(DUE_MIGRATION);
    $task = Task::factory()->personal()->create();
    $migration->down();
    DB::table('tasks')->where('id', $task->id)->update(['due_date' => '2026-12-14 22:00:00']);

    $migration->up();

    expect(DB::table('tasks')->where('id', $task->id)->value('due_date'))->toBe('2026-12-14')
        ->and(Schema::getColumnType('tasks', 'due_date'))->toBe('date');
})->skip(fn (): bool => DB::getDriverName() !== 'pgsql', 'PostgreSQL only; SQLite has its own case');
