<?php

use App\Enums\MemberRole;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Invitation;
use App\Models\Label;
use App\Models\Task;
use App\Models\TaskLabel;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(fn () => $this->travelTo('2026-06-17 12:00:00'));

function migrationWithSuffix(string $suffix): object
{
    $files = glob(database_path("migrations/*_{$suffix}.php"));
    expect($files)->toHaveCount(1);

    return require $files[0];
}

describe('D1: task_labels pivot', function () {
    it('has pivot columns and no leftover label columns', function () {
        expect(Schema::hasColumns('task_labels', ['task_id', 'label_id']))->toBeTrue()
            ->and(Schema::hasColumn('task_labels', 'name'))->toBeFalse()
            ->and(Schema::hasColumn('task_labels', 'team_id'))->toBeFalse();
    });

    it('attaches labels to tasks and back', function () {
        $task = Task::factory()->personal()->create();
        $label = Label::factory()->create();

        $task->labels()->attach($label->id);

        expect($task->labels()->pluck('labels.id')->all())->toBe([$label->id])
            ->and($label->tasks()->pluck('tasks.id')->all())->toBe([$task->id]);
    });

    it('refuses to tag the same task with the same label twice', function () {
        $task = Task::factory()->personal()->create();
        $label = Label::factory()->create();

        $task->labels()->attach($label->id);

        expect(fn () => $task->labels()->attach($label->id))->toThrow(QueryException::class);
    });

    it('removes pivot rows when the task or label is deleted for good', function () {
        $task = Task::factory()->personal()->create();
        $label = Label::factory()->create();
        $task->labels()->attach($label->id);

        $label->delete();

        expect(DB::table('task_labels')->count())->toBe(0);
    });

    it('builds a task label through its factory', function () {
        $pivot = TaskLabel::factory()->create();

        expect($pivot->task_id)->not->toBeNull()
            ->and($pivot->label_id)->not->toBeNull();
    });
});

describe('D2/D3: activity logs and events without a project or team', function () {
    it('logs activity for an independent task', function () {
        $user = User::factory()->create();
        $task = Task::factory()->personal()->create(['user_id' => $user->id]);

        $log = ActivityLog::factory()->create([
            'user_id' => $user->id, 'team_id' => null, 'project_id' => null, 'task_id' => $task->id,
        ]);

        expect($log->fresh()->team_id)->toBeNull()
            ->and($log->fresh()->project_id)->toBeNull();
    });

    it('stores events with no project and with no team', function () {
        $teamOnly = Event::factory()->create(['project_id' => null]);
        $personal = Event::factory()->create(['project_id' => null, 'team_id' => null]);

        expect($teamOnly->fresh()->project_id)->toBeNull()
            ->and($personal->fresh()->team_id)->toBeNull();
    });

    it('still enforces the foreign keys when a value is given', function (string $table, string $column) {
        $id = match ($table) {
            'activity_logs' => ActivityLog::factory()->create()->id,
            'events' => Event::factory()->create()->id,
            default => throw new InvalidArgumentException($table),
        };

        expect(fn () => DB::table($table)->where('id', $id)->update([$column => 999999]))
            ->toThrow(QueryException::class);
    })->with([
        'activity_logs.team_id' => ['activity_logs', 'team_id'],
        'activity_logs.project_id' => ['activity_logs', 'project_id'],
        'events.team_id' => ['events', 'team_id'],
        'events.project_id' => ['events', 'project_id'],
    ]);
});

describe('D4: one role enum for invitations', function () {
    it('casts invitation roles to MemberRole', function () {
        $invitation = Invitation::factory()->create(['role' => 'viewer']);

        expect($invitation->fresh()->role)->toBe(MemberRole::Viewer);
    });

    it('only produces valid member roles from the factory', function () {
        $roles = Invitation::factory()->count(20)->create()->pluck('role')->map->value->unique();

        expect($roles->diff(array_column(MemberRole::cases(), 'value')))->toBeEmpty();
    });

    it('no longer accepts the old reviewer role as a MemberRole', function () {
        expect(array_column(MemberRole::cases(), 'value'))->not->toContain('reviewer');
    });
});

describe('D5: hashed, unique, expiring invitation tokens', function () {
    it('stores only a hash of the token and returns the plain token once', function () {
        [$team, $owner] = teamWithMember('owner');

        $invitation = app(TeamService::class)->invite($team, 'new@example.com', $owner, 'member');

        expect($invitation->plainToken)->toBeString()->toHaveLength(40)
            ->and($invitation->token)->not->toBe($invitation->plainToken)
            ->and($invitation->token)->toBe(Invitation::hashToken($invitation->plainToken))
            ->and(DB::table('invitations')->where('token', $invitation->plainToken)->exists())->toBeFalse();
    });

    it('expires an invitation after seven days by default', function () {
        [$team, $owner] = teamWithMember('owner');

        $invitation = app(TeamService::class)->invite($team, 'new@example.com', $owner);

        expect($invitation->expires_at->between(now()->addDays(7)->subMinute(), now()->addDays(7)->addMinute()))->toBeTrue()
            ->and($invitation->isExpired())->toBeFalse()
            ->and($invitation->role)->toBe(MemberRole::Member);
    });

    it('finds an invitation by its plain token only', function () {
        [$team, $owner] = teamWithMember('owner');
        $invitation = app(TeamService::class)->invite($team, 'new@example.com', $owner);

        expect(Invitation::findByPlainToken($invitation->plainToken)?->id)->toBe($invitation->id)
            ->and(Invitation::findByPlainToken($invitation->token))->toBeNull()
            ->and(Invitation::findByPlainToken('nope'))->toBeNull();
    });

    it('reports expired and accepted states', function () {
        expect(Invitation::factory()->expired()->create()->isExpired())->toBeTrue()
            ->and(Invitation::factory()->accepted()->create()->isAccepted())->toBeTrue()
            ->and(Invitation::factory()->create()->isExpired())->toBeFalse();
    });

    it('enforces a unique token', function () {
        $first = Invitation::factory()->create();

        expect(fn () => Invitation::factory()->create(['token' => $first->token]))->toThrow(QueryException::class);
    });

    it('does not serialize the token hash', function () {
        expect(Invitation::factory()->create()->toArray())->not->toHaveKey('token');
    });

    it('upgrades legacy rows: hashes tokens, maps reviewer to viewer, backfills expiry', function () {
        $migration = migrationWithSuffix('harden_invitations_roles_and_tokens');
        $migration->down();

        $team = Team::factory()->create();
        $inviter = User::factory()->create();
        $base = ['team_id' => $team->id, 'invited_by' => $inviter->id, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00'];
        DB::table('invitations')->insert([
            $base + ['email' => 'a@example.com', 'role' => 'reviewer', 'token' => 'legacy-plain-a', 'expires_at' => null],
            $base + ['email' => 'b@example.com', 'role' => 'admin', 'token' => 'legacy-plain-b', 'expires_at' => '2026-02-01 00:00:00'],
        ]);

        $migration->up();

        $a = Invitation::where('email', 'a@example.com')->first();
        $b = Invitation::where('email', 'b@example.com')->first();

        expect($a->role)->toBe(MemberRole::Viewer)
            ->and($a->token)->toBe(Invitation::hashToken('legacy-plain-a'))
            ->and($a->expires_at->toDateString())->toBe('2026-01-08')
            ->and($b->role)->toBe(MemberRole::Admin)
            ->and($b->expires_at->toDateString())->toBe('2026-02-01');
    });
});

it('seeds the whole database on the current schema', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Task::count())->toBeGreaterThan(0)
        ->and(DB::table('task_labels')->count())->toBeGreaterThanOrEqual(0);
});
