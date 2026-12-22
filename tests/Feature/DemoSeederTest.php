<?php

use App\Enums\TaskStatus;
use App\Models\Event;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * P4-06: demo data for a local look at the app. It runs only when asked for, never in production.
 */
beforeEach(fn () => Mail::fake());

it('creates one team with three members and their roles', function () {
    $this->seed(DemoSeeder::class);

    $team = Team::sole();
    $roles = $team->members()->get()->mapWithKeys(fn (User $user) => [$user->email => $team->roleFor($user)?->value]);

    expect($roles->all())->toEqualCanonicalizing([
        'owner@demo.example' => 'owner',
        'admin@demo.example' => 'admin',
        'member@demo.example' => 'member',
    ])->and(User::count())->toBe(3);
});

it('gives verified accounts with the local password', function () {
    $this->seed(DemoSeeder::class);

    foreach (User::all() as $user) {
        expect(Hash::check('password', $user->password))->toBeTrue()
            ->and($user->email_verified_at)->not->toBeNull();
    }
});

it('creates two projects, a task in every status, comments, one event and labels', function () {
    $this->seed(DemoSeeder::class);

    expect(Project::count())->toBe(2)
        ->and(Task::query()->distinct()->pluck('status')->map(fn (TaskStatus $status) => $status->value)->all())
        ->toEqualCanonicalizing(array_column(TaskStatus::cases(), 'value'))
        ->and(TaskComment::count())->toBeGreaterThanOrEqual(2)
        ->and(Event::count())->toBe(1)
        ->and(Label::count())->toBeGreaterThanOrEqual(3)
        ->and(Task::query()->has('labels')->count())->toBeGreaterThan(0)
        ->and(Task::query()->has('assignees')->count())->toBeGreaterThan(0);
});

it('lets a demo account open the main pages', function () {
    $this->seed(DemoSeeder::class);
    $owner = User::query()->where('email', 'owner@demo.example')->sole();

    foreach (['dashboard.index', 'tasks.index', 'dashboard.calendar'] as $route) {
        $this->actingAs($owner)->get(route($route))->assertOk();
    }
});

it('does nothing when run a second time', function () {
    $this->seed(DemoSeeder::class);
    $tasks = Task::count();

    $this->seed(DemoSeeder::class);

    expect(Team::count())->toBe(1)->and(Task::count())->toBe($tasks);
});

it('refuses to run in production and writes nothing', function () {
    $this->app->detectEnvironment(fn (): string => 'production');

    expect(fn () => (new DemoSeeder)->run())->toThrow(RuntimeException::class, 'production')
        ->and(User::count())->toBe(0)
        ->and(Team::count())->toBe(0);
});

it('is not part of the default seeding', function () {
    expect(file_get_contents(database_path('seeders/DatabaseSeeder.php')))->not->toContain('DemoSeeder');
});
