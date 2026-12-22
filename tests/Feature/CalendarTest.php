<?php

use App\Enums\DenialReason;
use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * P2-13 (F25, G22): the calendar page (month and week, filters, task due dates) and events
 * (create, edit, delete) with their rights.
 */
beforeEach(fn () => $this->travelTo('2026-12-15 10:00:00'));

/**
 * One user per role, a project of the team, and a task and a project event due on 2026-12-16.
 *
 * @return array{team: Team, project: Project, task: Task, event: Event, owner: User, admin: User, admin2: User, member: User, member2: User, viewer: User}
 */
function calendarWorld(): array
{
    $roster = roster();
    $project = Project::factory()->create(['team_id' => $roster['team']->id, 'created_by' => $roster['owner']->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $roster['member']->id, 'parent_task_id' => null, 'title' => 'Ship the calendar', 'due_date' => '2026-12-16', 'status' => 'backlog']);
    $event = calendarEvent($roster['team'], $roster['member'], $project, ['title' => 'Planning']);

    return [...$roster, 'project' => $project, 'task' => $task, 'event' => $event];
}

/**
 * @param  array<string, mixed>  $state
 */
function calendarEvent(?Team $team, User $creator, ?Project $project = null, array $state = []): Event
{
    return Event::factory()->create([
        'team_id' => $team?->id,
        'project_id' => $project?->id,
        'created_by' => $creator->id,
        'start' => '2026-12-16 09:00:00',
        'end' => '2026-12-16 10:00:00',
        'all_day' => false,
        ...$state,
    ]);
}

/**
 * @return array<string, mixed>
 */
function eventInput(array $state = []): array
{
    return [
        'title' => 'Demo day',
        'description' => 'Show the work',
        'start_date' => '2026-12-17',
        'start_time' => '14:00',
        'end_date' => '2026-12-17',
        'end_time' => '15:30',
        ...$state,
    ];
}

/**
 * The ids shown in each day cell, keyed by date.
 *
 * @return array<string, list<int>>
 */
function calendarCells(string $html, string $kind): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
    $xpath = new DOMXPath($dom);
    $cells = [];

    foreach (elementsAt($xpath, '//*[@data-calendar-day]') as $day) {
        $ids = [];

        foreach (elementsAt($xpath, './/*[@data-calendar-'.$kind.']', $day) as $chip) {
            $ids[] = (int) $chip->getAttribute('data-calendar-'.$kind);
        }

        $cells[$day->getAttribute('data-calendar-day')] = $ids;
    }

    return $cells;
}

/**
 * @return list<int>
 */
function shownOnCalendar(string $html, string $kind): array
{
    return collect(calendarCells($html, $kind))->flatten()->unique()->sort()->values()->all();
}

describe('views', function () {
    it('shows a month of whole weeks by default, with tasks and events on their day', function () {
        $w = calendarWorld();

        $html = $this->actingAs($w['member'])->get(route('dashboard.calendar'))->assertOk()->assertSee('December 2026')->getContent();
        $days = array_keys(calendarCells($html, 'task'));

        expect($days[0])->toBe('2026-11-29')
            ->and(end($days))->toBe('2027-01-02')
            ->and(count($days))->toBe(35)
            ->and(calendarCells($html, 'task')['2026-12-16'])->toBe([$w['task']->id])
            ->and(calendarCells($html, 'event')['2026-12-16'])->toBe([$w['event']->id]);
    });

    it('shows one week from Sunday to Saturday', function () {
        $w = calendarWorld();

        $html = $this->actingAs($w['member'])->get(route('dashboard.calendar', ['view' => 'week']))->assertOk()->getContent();

        expect(array_keys(calendarCells($html, 'task')))->toBe(['2026-12-13', '2026-12-14', '2026-12-15', '2026-12-16', '2026-12-17', '2026-12-18', '2026-12-19'])
            ->and(calendarCells($html, 'task')['2026-12-16'])->toBe([$w['task']->id]);
    });

    it('moves to another period with the date parameter', function () {
        $w = calendarWorld();

        $html = $this->actingAs($w['member'])->get(route('dashboard.calendar', ['date' => '2027-02-10']))->assertOk()->assertSee('February 2027')->getContent();

        expect(shownOnCalendar($html, 'task'))->toBe([])
            ->and($html)->toContain('date=2027-01-01')->toContain('date=2027-03-01');
    });

    it('shows a multi-day event on every day it covers', function () {
        $w = calendarWorld();
        $long = calendarEvent($w['team'], $w['owner'], null, ['start' => '2026-11-20 09:00', 'end' => '2026-12-01 09:00']);

        $cells = calendarCells($this->actingAs($w['member'])->get(route('dashboard.calendar'))->getContent(), 'event');

        expect($cells['2026-11-29'])->toContain($long->id)
            ->and($cells['2026-12-01'])->toContain($long->id)
            ->and($cells['2026-12-02'])->not->toContain($long->id);
    });

    it('rejects an unknown view or a malformed date', function (array $query) {
        $this->actingAs(User::factory()->create())->from(route('dashboard.calendar'))
            ->get(route('dashboard.calendar', $query))->assertSessionHasErrors();
    })->with([[['view' => 'year']], [['date' => 'tomorrow-ish']]]);

    it('leaves out tasks without a due date and trashed tasks', function () {
        $w = calendarWorld();
        projectTask($w['project'], $w['owner'])->update(['due_date' => null]);
        $trashed = projectTask($w['project'], $w['owner']);
        $trashed->update(['due_date' => '2026-12-16']);
        $trashed->delete();

        expect(shownOnCalendar($this->actingAs($w['owner'])->get(route('dashboard.calendar'))->getContent(), 'task'))->toBe([$w['task']->id]);
    });
});

describe('visibility', function () {
    it('shows each role the tasks and events it can see, and no others', function (string $role) {
        $w = calendarWorld();
        $other = calendarWorld();
        $stranger = User::factory()->create();
        Task::factory()->create(['user_id' => $stranger->id, 'project_id' => null, 'parent_task_id' => null, 'due_date' => '2026-12-16']);
        calendarEvent(null, $stranger);
        $own = Task::factory()->create(['user_id' => $w[$role]->id, 'project_id' => null, 'parent_task_id' => null, 'due_date' => '2026-12-18']);

        $html = $this->actingAs($w[$role])->get(route('dashboard.calendar'))->assertOk()->getContent();

        expect(shownOnCalendar($html, 'task'))->toBe([$w['task']->id, $own->id])
            ->and(shownOnCalendar($html, 'event'))->toBe([$w['event']->id])
            ->and($other['task']->id)->not->toBeIn(shownOnCalendar($html, 'task'));
    })->with('roles');

    it('shows a personal event to its owner only', function () {
        $w = calendarWorld();
        $personal = calendarEvent(null, $w['member'], null, ['title' => 'Dentist']);

        expect(shownOnCalendar($this->actingAs($w['member'])->get(route('dashboard.calendar'))->getContent(), 'event'))->toContain($personal->id);

        foreach (['owner', 'admin', 'viewer'] as $role) {
            $this->actingAs($w[$role])->get(route('dashboard.calendar'))->assertDontSee('Dentist');
            $this->actingAs($w[$role])->get(route('events.show', $personal))->assertNotFound();
            $this->actingAs($w[$role])->patch(route('events.update', $personal), eventInput())->assertNotFound();
            $this->actingAs($w[$role])->delete(route('events.destroy', $personal))->assertNotFound();
        }

        expect($personal->fresh()->title)->toBe('Dentist');
    });

    it('stops showing a team\'s events to a removed member', function () {
        $w = calendarWorld();
        $w['team']->members()->detach($w['member']->id);
        $w['team']->forgetRoleCache();

        $this->actingAs($w['member'])->get(route('events.show', $w['event']))->assertNotFound();
    });
});

describe('filters', function () {
    it('narrows tasks and events to a team or a project', function () {
        $w = calendarWorld();
        $second = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);
        $secondTask = projectTask($second, $w['owner']);
        $secondTask->update(['due_date' => '2026-12-17']);
        $teamEvent = calendarEvent($w['team'], $w['owner']);
        calendarEvent(null, $w['owner']);
        Task::factory()->create(['user_id' => $w['owner']->id, 'project_id' => null, 'parent_task_id' => null, 'due_date' => '2026-12-17']);

        $byTeam = $this->actingAs($w['owner'])->get(route('dashboard.calendar', ['team_id' => $w['team']->id]))->getContent();
        $byProject = $this->actingAs($w['owner'])->get(route('dashboard.calendar', ['project_id' => $w['project']->id]))->getContent();

        expect(shownOnCalendar($byTeam, 'task'))->toBe([$w['task']->id, $secondTask->id])
            ->and(shownOnCalendar($byTeam, 'event'))->toBe([$w['event']->id, $teamEvent->id])
            ->and(shownOnCalendar($byProject, 'task'))->toBe([$w['task']->id])
            ->and(shownOnCalendar($byProject, 'event'))->toBe([$w['event']->id]);
    });

    it('answers 404 to a non-member filtering by a team or project', function () {
        $w = calendarWorld();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('dashboard.calendar', ['team_id' => $w['team']->id]))->assertNotFound();
        $this->actingAs($stranger)->get(route('dashboard.calendar', ['project_id' => $w['project']->id]))->assertNotFound();
    });
});

describe('creating events', function () {
    it('lets owner, admin and member create a team or project event', function (string $role, string $scope) {
        $w = calendarWorld();

        $this->actingAs($w[$role])->post(route('events.store'), eventInput(['scope' => $scope.':'.$w[$scope]->id]))->assertRedirect()->assertSessionHasNoErrors();

        $event = Event::query()->where('title', 'Demo day')->sole();
        expect($event->created_by)->toBe($w[$role]->id)
            ->and($event->team_id)->toBe($w['team']->id)
            ->and($event->project_id)->toBe($scope === 'project' ? $w['project']->id : null)
            ->and($event->start->format('Y-m-d H:i'))->toBe('2026-12-17 14:00')
            ->and($event->end->format('Y-m-d H:i'))->toBe('2026-12-17 15:30')
            ->and($event->all_day)->toBeFalse();
    })->with(['owner', 'admin', 'member'])->with(['team', 'project']);

    it('refuses a viewer', function (string $scope) {
        $w = calendarWorld();

        $this->actingAs($w['viewer'])->post(route('events.store'), eventInput(['scope' => $scope.':'.$w[$scope]->id]))->assertForbidden();
        expect(Event::query()->where('title', 'Demo day')->exists())->toBeFalse();
    })->with(['team', 'project']);

    it('follows the project role over the team role', function () {
        $w = calendarWorld();
        $w['project']->members()->attach($w['member']->id, ['role' => 'viewer']);
        $w['project']->members()->attach($w['viewer']->id, ['role' => 'member']);

        $this->actingAs($w['member'])->post(route('events.store'), eventInput(['scope' => 'project:'.$w['project']->id]))->assertForbidden();
        $this->actingAs($w['viewer'])->post(route('events.store'), eventInput(['scope' => 'project:'.$w['project']->id]))->assertRedirect();
    });

    it('lets anyone create a personal event', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('events.store'), eventInput(['scope' => 'personal']))->assertRedirect()->assertSessionHasNoErrors();

        $event = Event::query()->sole();
        expect($event->team_id)->toBeNull()->and($event->project_id)->toBeNull()->and($event->created_by)->toBe($user->id);
    });

    it('covers whole days for an all day event', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('events.store'), eventInput(['scope' => 'personal', 'all_day' => '1', 'start_time' => '', 'end_time' => '', 'end_date' => '2026-12-18']))->assertSessionHasNoErrors();

        $event = Event::query()->sole();
        expect($event->all_day)->toBeTrue()
            ->and($event->start->format('Y-m-d H:i'))->toBe('2026-12-17 00:00')
            ->and($event->end->format('Y-m-d H:i'))->toBe('2026-12-18 23:59');
    });

    it('validates the input', function (array $state, string $field) {
        $this->actingAs(User::factory()->create())->post(route('events.store'), eventInput(['scope' => 'personal', ...$state]))->assertSessionHasErrors($field);
        expect(Event::query()->count())->toBe(0);
    })->with([
        'title' => [['title' => ''], 'title'],
        'scope' => [['scope' => 'team:abc'], 'scope'],
        'end before start day' => [['end_date' => '2026-12-16'], 'end_date'],
        'end before start time' => [['end_time' => '13:00'], 'end_time'],
        'time needed' => [['start_time' => ''], 'start_time'],
    ]);

    it('answers 404 to a non-member', function (string $scope) {
        $w = calendarWorld();

        $this->actingAs(User::factory()->create())->post(route('events.store'), eventInput(['scope' => $scope.':'.$w[$scope]->id]))->assertNotFound();
    })->with(['team', 'project']);
});

describe('editing and deleting events', function () {
    it('lets the creator, an owner and an admin edit and delete', function (string $role) {
        $w = calendarWorld();

        $this->actingAs($w[$role])->patch(route('events.update', $w['event']), eventInput(['title' => 'Moved']))->assertRedirect()->assertSessionHasNoErrors();
        expect($w['event']->fresh()->title)->toBe('Moved')
            ->and($w['event']->fresh()->project_id)->toBe($w['project']->id)
            ->and($w['event']->fresh()->created_by)->toBe($w['member']->id);

        $this->actingAs($w[$role])->delete(route('events.destroy', $w['event']))->assertRedirect();
        expect(Event::find($w['event']->id))->toBeNull();
    })->with(['member', 'owner', 'admin']);

    it('refuses another member and a viewer', function (string $role) {
        $w = calendarWorld();

        $this->actingAs($w[$role])->patch(route('events.update', $w['event']), eventInput())->assertForbidden();
        $this->actingAs($w[$role])->delete(route('events.destroy', $w['event']))->assertForbidden();

        expect($w['event']->fresh()->title)->toBe('Planning');
    })->with(['member2', 'viewer']);

    it('refuses a creator who was demoted to viewer (G23)', function (string $kind, string $where) {
        $w = calendarWorld();
        $event = $kind === 'team' ? calendarEvent($w['team'], $w['member']) : $w['event'];

        $where === 'team'
            ? $w['team']->members()->updateExistingPivot($w['member']->id, ['role' => 'viewer'])
            : $w['project']->members()->attach($w['member']->id, ['role' => 'viewer']);

        $this->actingAs($w['member'])->patch(route('events.update', $event), eventInput())->assertForbidden();
        $this->actingAs($w['member'])->delete(route('events.destroy', $event))->assertForbidden();
        expect($event->fresh())->not->toBeNull()->title->not->toBe('Demo day');

        $html = $this->actingAs($w['member'])->get(route('events.show', $event))->assertOk()->getContent();

        foreach (['update', 'delete'] as $ability) {
            expectDisabledWith(controlFor($html, $ability, 'event:'.$event->id), DenialReason::ViewerReadOnly);
        }

        $this->actingAs($w['owner'])->patch(route('events.update', $event), eventInput())->assertRedirect();
    })->with([
        'team event, team viewer' => ['team', 'team'],
        'project event, team viewer' => ['project', 'team'],
        'project event, project viewer' => ['project', 'project'],
    ]);

    it('lets the owner of a personal event change and delete it', function () {
        $user = User::factory()->create();
        $event = calendarEvent(null, $user);

        $this->actingAs($user)->patch(route('events.update', $event), eventInput(['title' => 'Mine']))->assertRedirect();
        expect($event->fresh()->title)->toBe('Mine');
        $this->actingAs($user)->delete(route('events.destroy', $event))->assertRedirect();
        expect(Event::find($event->id))->toBeNull();
    });

    it('answers 404 to a non-member on every event route', function () {
        $w = calendarWorld();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('events.show', $w['event']))->assertNotFound();
        $this->actingAs($stranger)->patch(route('events.update', $w['event']), eventInput())->assertNotFound();
        $this->actingAs($stranger)->delete(route('events.destroy', $w['event']))->assertNotFound();
    });

    it('shows each role the save and delete controls with the reason when denied', function (string $role, bool $denied) {
        $w = calendarWorld();

        $html = $this->actingAs($w[$role])->get(route('events.show', $w['event']))->assertOk()->getContent();

        foreach (['update', 'delete'] as $ability) {
            $control = controlFor($html, $ability, 'event:'.$w['event']->id);
            $denied ? expectDisabledWith($control, DenialReason::EventCreatorOrManager) : expectEnabled($control);
        }
    })->with([
        'owner' => ['owner', false],
        'admin' => ['admin', false],
        'creator' => ['member', false],
        'other member' => ['member2', true],
        'viewer' => ['viewer', true],
    ]);
});

describe('archived', function () {
    it('shows the tasks and events of an archived project but refuses every write', function (string $what, DenialReason $reason) {
        $w = calendarWorld();
        $w[$what]->forceFill(['archived_at' => now()])->save();

        foreach (['owner', 'admin', 'member', 'viewer'] as $role) {
            $html = $this->actingAs($w[$role])->get(route('dashboard.calendar'))->assertOk()->getContent();
            expect(shownOnCalendar($html, 'task'))->toBe([$w['task']->id])
                ->and(shownOnCalendar($html, 'event'))->toBe([$w['event']->id])
                ->and($html)->toContain('data-archived');

            $this->actingAs($w[$role])->post(route('events.store'), eventInput(['scope' => 'project:'.$w['project']->id]))->assertForbidden();
            $this->actingAs($w[$role])->patch(route('events.update', $w['event']), eventInput())->assertForbidden();
            $this->actingAs($w[$role])->delete(route('events.destroy', $w['event']))->assertForbidden();

            $fragment = $this->actingAs($w[$role])->get(route('events.show', $w['event']))->getContent();
            expectDisabledWith(controlFor($fragment, 'update', 'event:'.$w['event']->id), $reason);
        }

        $filtered = $this->actingAs($w['owner'])->get(route('dashboard.calendar', ['project_id' => $w['project']->id]))->getContent();
        expectDisabledWith(controlFor($filtered, 'create', 'event'), $reason);
        expect($w['event']->fresh()->title)->toBe('Planning');
    })->with([
        'project' => ['project', DenialReason::ProjectArchived],
        'team' => ['team', DenialReason::ProjectTeamArchived],
    ]);
});

describe('new event control', function () {
    it('is enabled without a filter and follows the filtered team or project', function (string $role, string $filter, bool $allowed) {
        $w = calendarWorld();

        $plain = $this->actingAs($w[$role])->get(route('dashboard.calendar'))->getContent();
        expectEnabled(controlFor($plain, 'create', 'event'));

        $html = $this->actingAs($w[$role])->get(route('dashboard.calendar', [$filter.'_id' => $w[$filter]->id]))->getContent();
        $control = controlFor($html, 'create', 'event');
        $allowed ? expectEnabled($control) : expectDisabledWith($control, DenialReason::ViewerReadOnly);
    })->with([
        ['owner', 'team', true], ['admin', 'team', true], ['member', 'team', true], ['viewer', 'team', false],
        ['owner', 'project', true], ['admin', 'project', true], ['member', 'project', true], ['viewer', 'project', false],
    ]);

    it('lists a scope the user cannot create in as a disabled option with the reason', function () {
        $w = calendarWorld();

        $this->actingAs($w['viewer'])->get(route('dashboard.calendar'))->assertOk()
            ->assertSee('value="team:'.$w['team']->id.'" disabled', false)
            ->assertSee(DenialReason::ViewerReadOnly->message());
    });
});

describe('opening a task', function () {
    it('leads to the task dialog for someone who can see it, and 404 otherwise', function () {
        $w = calendarWorld();

        $this->actingAs($w['viewer'])->get(route('calendar.task', $w['task']))
            ->assertRedirect(route('dashboard.project-workspace', $w['project']->id))->assertSessionHas('open_task', $w['task']->id);
        $this->actingAs(User::factory()->create())->get(route('calendar.task', $w['task']))->assertNotFound();
    });
});
