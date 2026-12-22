<?php

use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Facades\DB;

/**
 * G29: the database keeps UTC, people see and type times in their own timezone.
 */
beforeEach(fn () => $this->travelTo('2026-12-15 12:00:00'));

function inZone(User $user, string $timezone): User
{
    UserSetting::updateOrCreate(['user_id' => $user->id], ['timezone' => $timezone]);

    return $user->fresh();
}

/**
 * A team whose owner is in Gaza (UTC+2 in December), with an admin in New York (UTC-5) and a
 * member left on UTC, and one project.
 *
 * @return array{team: Team, project: Project, gaza: User, newYork: User, utc: User}
 */
function zoneWorld(): array
{
    $gaza = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $gaza->id]);
    $newYork = User::factory()->create();
    $utc = User::factory()->create();
    $team->members()->attach($newYork, ['role' => 'admin', 'joined_at' => now()]);
    $team->members()->attach($utc, ['role' => 'member', 'joined_at' => now()]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $gaza->id]);

    return ['team' => $team, 'project' => $project, 'gaza' => inZone($gaza, 'Asia/Gaza'), 'newYork' => inZone($newYork, 'America/New_York'), 'utc' => $utc];
}

function zoneTask(array $world, array $attributes = []): Task
{
    return Task::factory()->create([
        'project_id' => $world['project']->id,
        'user_id' => $world['gaza']->id,
        'parent_task_id' => null,
        'status' => 'backlog',
        ...$attributes,
    ]);
}

function stored(string $table, int $id, string $column): ?string
{
    return DB::table($table)->where('id', $id)->value($column);
}

/**
 * @return array<string, mixed>
 */
function eventForm(array $world, string $date, string $from, string $to): array
{
    return ['scope' => 'team:'.$world['team']->id, 'title' => 'Late call', 'start_date' => $date, 'start_time' => $from, 'end_date' => $date, 'end_time' => $to];
}

/**
 * The HTML of one day cell of the calendar.
 */
function dayCell(string $html, string $day): string
{
    $from = strpos($html, 'data-calendar-day="'.$day.'"');
    expect($from)->not->toBeFalse();
    $to = strpos($html, 'data-calendar-day="', $from + 20);

    return substr($html, $from, ($to ?: strlen($html)) - $from);
}

describe('events', function () {
    it('stores a typed time as UTC', function (string $who, string $start, string $end) {
        $w = zoneWorld();

        $this->actingAs($w[$who])->post(route('events.store'), eventForm($w, '2026-12-15', '00:30', '01:30'))->assertSessionHasNoErrors();

        $event = Event::sole();
        expect(stored('events', $event->id, 'start'))->toBe($start)->and(stored('events', $event->id, 'end'))->toBe($end);
    })->with([
        'Asia/Gaza' => ['gaza', '2026-12-14 22:30:00', '2026-12-14 23:30:00'],
        'America/New_York' => ['newYork', '2026-12-15 05:30:00', '2026-12-15 06:30:00'],
        'UTC' => ['utc', '2026-12-15 00:30:00', '2026-12-15 01:30:00'],
    ]);

    it('round-trips between two timezones', function () {
        $w = zoneWorld();
        $this->actingAs($w['gaza'])->post(route('events.store'), eventForm($w, '2026-12-15', '00:30', '01:30'));
        $event = Event::sole();

        $gaza = $this->get(route('dashboard.calendar', ['date' => '2026-12-15']))->getContent();
        expect(dayCell($gaza, '2026-12-15'))->toContain('00:30 Late call');

        $newYork = $this->actingAs($w['newYork'])->get(route('dashboard.calendar', ['date' => '2026-12-15']))->getContent();
        expect(dayCell($newYork, '2026-12-14'))->toContain('17:30 Late call')
            ->and(dayCell($newYork, '2026-12-15'))->not->toContain('Late call');

        $this->get(route('events.show', $event))
            ->assertSee('value="2026-12-14"', false)->assertSee('value="17:30"', false)->assertSee('value="18:30"', false);

        // Saving what the dialog shows leaves the moment alone.
        $this->patch(route('events.update', $event), eventForm($w, '2026-12-14', '17:30', '18:30'))->assertSessionHasNoErrors();
        expect(stored('events', $event->id, 'start'))->toBe('2026-12-14 22:30:00');

        $this->patch(route('events.update', $event), eventForm($w, '2026-12-14', '18:00', '19:00'))->assertSessionHasNoErrors();
        $this->actingAs($w['gaza'])->get(route('events.show', $event))->assertSee('value="01:00"', false)->assertSee('value="2026-12-15"', false);
    });

    it('keeps an all day event on its date for everyone', function () {
        $w = zoneWorld();
        $this->actingAs($w['gaza'])->post(route('events.store'), [...eventForm($w, '2026-12-15', '09:00', '10:00'), 'all_day' => '1'])->assertSessionHasNoErrors();

        expect(stored('events', Event::sole()->id, 'start'))->toBe('2026-12-15 00:00:00');

        foreach (['gaza', 'newYork', 'utc'] as $who) {
            $html = $this->actingAs($w[$who])->get(route('dashboard.calendar', ['date' => '2026-12-15']))->getContent();

            expect(dayCell($html, '2026-12-15'))->toContain('Late call')
                ->and(dayCell($html, '2026-12-14'))->not->toContain('Late call')
                ->and(dayCell($html, '2026-12-16'))->not->toContain('Late call');
        }
    });
});

describe('due dates', function () {
    it('shows a task due at 00:30 in Gaza on the right day for each viewer', function () {
        $w = zoneWorld();
        $task = zoneTask($w, ['due_date' => '2026-12-14 22:30:00']);

        foreach (['gaza' => ['2026-12-15', 'Dec 15'], 'utc' => ['2026-12-14', 'Dec 14']] as $who => [$day, $label]) {
            $calendar = $this->actingAs($w[$who])->get(route('dashboard.calendar', ['date' => '2026-12-15']))->getContent();
            expect(dayCell($calendar, $day))->toContain('data-calendar-task="'.$task->id.'"');

            $this->get(route('tasks.index'))->assertSee($label);
            $this->get(route('projects.show', $w['project']))->assertSee($label.', 2026');
        }

        expect($this->actingAs($w['gaza'])->get(route('tasks.index'))->viewData('listTasks')->get('today')->pluck('id')->all())->toBe([$task->id])
            ->and($this->actingAs($w['utc'])->get(route('tasks.index'))->viewData('listTasks')->get('overdue')->pluck('id')->all())->toBe([$task->id]);
    });

    it('counts overdue by the viewer\'s today, the same on the dashboard and the report', function () {
        $w = zoneWorld();
        zoneTask($w, ['due_date' => '2026-12-14 22:30:00']);

        foreach (['gaza' => 0, 'utc' => 1] as $who => $expected) {
            $report = $this->actingAs($w[$who])->get(route('teams.reports', $w['team']))->getContent();

            expect($this->get(route('dashboard.index'))->viewData('overdueTasks'))->toBe($expected)
                ->and($report)->toContain('data-overdue-count="'.$expected.'"');
        }
    });

    it('reads an entered date in the user\'s timezone', function () {
        $w = zoneWorld();

        $this->actingAs($w['gaza'])->post(route('tasks.store'), [
            'title' => 'Entered in Gaza', 'status' => 'backlog', 'priority' => 'low', 'project_id' => $w['project']->id, 'due_date' => '2026-12-15',
        ])->assertSessionHasNoErrors();
        $task = Task::query()->where('title', 'Entered in Gaza')->sole();

        expect(stored('tasks', $task->id, 'due_date'))->toBe('2026-12-14 22:00:00');

        $this->post(route('tasks.subtasks.store', $task), ['title' => 'Child', 'due_date' => '2026-12-16'])->assertSessionHasNoErrors();
        expect(stored('tasks', Task::query()->where('title', 'Child')->sole()->id, 'due_date'))->toBe('2026-12-15 22:00:00');
    });

    it('leaves the moment alone when someone elsewhere saves the date they were shown', function () {
        $w = zoneWorld();
        $task = zoneTask($w, ['due_date' => '2026-12-14 22:00:00']);
        $form = ['title' => 'Renamed', 'status' => 'backlog', 'priority' => 'low'];

        $this->actingAs($w['newYork'])->put(route('tasks.update', $task), [...$form, 'due_date' => '2026-12-14'])->assertSessionHasNoErrors();
        expect(stored('tasks', $task->id, 'due_date'))->toBe('2026-12-14 22:00:00');

        $this->put(route('tasks.update', $task), [...$form, 'due_date' => '2026-12-20'])->assertSessionHasNoErrors();
        expect(stored('tasks', $task->id, 'due_date'))->toBe('2026-12-20 05:00:00');

        $this->put(route('tasks.update', $task), [...$form, 'due_date' => ''])->assertSessionHasNoErrors();
        expect(stored('tasks', $task->id, 'due_date'))->toBeNull();
    });
});

describe('other times', function () {
    it('shows comment and activity times in the viewer\'s timezone', function () {
        $w = zoneWorld();
        $task = zoneTask($w);
        $this->actingAs($w['utc'])->post(route('tasks.comments.store', $task), ['comment' => 'Noon UTC']);

        foreach (['gaza' => '14:00', 'newYork' => '07:00', 'utc' => '12:00'] as $who => $time) {
            $this->actingAs($w[$who])->get(route('tasks.comments.index', $task))->assertSee('Dec 15, 2026 '.$time);
            $this->get(route('dashboard.activity'))->assertSee('Dec 15, 2026 '.$time);
        }
    });

    it('shows the time of a notification in the viewer\'s timezone', function () {
        $w = zoneWorld();
        $task = zoneTask($w, ['user_id' => $w['utc']->id]);
        $task->assignees()->attach($w['gaza'], ['assigned_by' => $w['utc']->id, 'assigned_at' => now()]);
        $this->actingAs($w['utc'])->post(route('tasks.comments.store', $task), ['comment' => 'Ping']);

        $this->actingAs($w['gaza'])->get(route('dashboard.notifications'))->assertSee('Dec 15, 2026 14:00');
    });

    it('counts a completion on the viewer\'s day in the weekly chart', function () {
        $w = zoneWorld();
        // Monday 23:00 UTC is already Tuesday in Gaza.
        zoneTask($w, ['status' => 'completed', 'completed_at' => '2026-12-14 23:00:00']);

        foreach (['gaza' => 'Tue', 'utc' => 'Mon'] as $who => $day) {
            $week = $this->actingAs($w[$who])->get(route('dashboard.index'))->viewData('weeklyCompletion');

            expect(collect($week)->firstWhere('percentage', 100)['day'])->toBe($day);
        }
    });

    it('takes the report range as days in the viewer\'s timezone', function () {
        $w = zoneWorld();
        zoneTask($w, ['title' => 'Done late', 'status' => 'completed', 'completed_at' => '2026-12-14 23:00:00']);
        $range = ['from' => '2026-12-15', 'to' => '2026-12-15'];

        $this->actingAs($w['gaza'])->get(route('teams.reports', [$w['team'], ...$range]))->assertSee('Done late')->assertSee('Dec 15, 2026');
        $this->actingAs($w['utc'])->get(route('teams.reports', [$w['team'], ...$range]))->assertDontSee('Done late');
    });

    it('lets no view format a moment by itself', function () {
        $offenders = collect(File::allFiles(resource_path('views')))
            ->filter(fn ($file): bool => preg_match('/(created_at|edited_at|completed_at|deleted_at|expires_at|due_date|->start|->end)\??->(format|toDateString)\(/', str_replace('$project->due_date', '', str_replace('$project->start_date', '', $file->getContents()))) === 1)
            ->map(fn ($file): string => $file->getRelativePathname())
            ->values()
            ->all();

        expect($offenders)->toBe([]);
    });
});

describe('the setting', function () {
    it('defaults to UTC and offers every PHP timezone', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard.settings'))->assertOk()
            ->assertSee('<option value="UTC" selected', false)->assertSee('value="Asia/Gaza"', false)->assertSee('value="America/New_York"', false);
    });

    it('refuses an invalid timezone with a message', function (string $timezone) {
        $user = inZone(User::factory()->create(), 'Asia/Gaza');
        $form = ['first_name' => 'A', 'email' => $user->email, 'timezone' => $timezone];

        $this->actingAs($user)->from(route('dashboard.settings'))->post(route('dashboard.settings.update'), $form)
            ->assertRedirect(route('dashboard.settings'))->assertSessionHasErrors('timezone');

        expect($user->settings()->value('timezone'))->toBe('Asia/Gaza');
        $this->get(route('dashboard.settings'))->assertSee('timezone');
    })->with(['Mars/Olympus', 'gaza', '+02:00']);

    it('changes only the user\'s own timezone and theme, whatever their role', function (string $role) {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $team->members()->attach($user, ['role' => $role, 'joined_at' => now()]);
        $other = inZone(User::factory()->create(), 'Europe/Paris');
        $team->members()->attach($other, ['role' => 'member', 'joined_at' => now()]);

        $this->actingAs($user)->post(route('dashboard.settings.update'), [
            'first_name' => 'A', 'email' => $user->email, 'timezone' => 'Asia/Gaza', 'theme' => 'dark', 'user_id' => $other->id,
        ])->assertSessionHasNoErrors();

        expect($user->settings()->first()->only('timezone', 'theme'))->toBe(['timezone' => 'Asia/Gaza', 'theme' => 'dark'])
            ->and($other->settings()->first()->timezone)->toBe('Europe/Paris')
            ->and($other->settings()->first()->theme)->toBe('system');
    })->with(['owner', 'admin', 'member', 'viewer']);
});
