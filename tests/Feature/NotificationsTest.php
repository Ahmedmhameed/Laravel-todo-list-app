<?php

use App\Mail\TeamInvitationMail;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskAssignmentsCancelled;
use App\Notifications\TaskCommented;
use App\Notifications\TaskStatusChanged;
use App\Notifications\TeamInvitationReceived;
use App\Services\NotificationDispatcher;
use App\Services\TaskService;
use App\Services\TeamService;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * P2-11 (F28, G20): in-app and email notifications for assignment, comments, status changes
 * and team invitations, the bell, and the notifications page.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, member: User, viewer: User, assignee: User, watcher: User}
 */
function notifyWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    [, $assignee] = teamWithMember('member', $team);
    [, $watcher] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null, 'title' => 'Ship it', 'status' => 'backlog']);
    $task->assignees()->attach($assignee->id, ['assigned_by' => $owner->id]);
    $task->watchers()->attach($watcher->id);

    return compact('team', 'project', 'task', 'owner', 'member', 'viewer', 'assignee', 'watcher');
}

function giveNotification(User $user, string $kind = 'status', array $state = []): DatabaseNotification
{
    $notification = new TaskStatusChanged($state['task_id'] ?? Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null])->id, $state['title'] ?? 'Some task', 'Someone', 'review');
    $notification->id = (string) Str::uuid();
    $user->notify($notification);
    $row = $user->notifications()->findOrFail($notification->id);

    if (isset($state['read'])) {
        $row->markAsRead();
    }

    return $row;
}

describe('assignment', function () {
    it('notifies the assignee by database and mail, once, with the open link', function () {
        Notification::fake();
        $w = notifyWorld();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), ['title' => 'Ship it', 'status' => 'backlog', 'priority' => $w['task']->priority->value, 'assignee_ids' => [$w['assignee']->id, $w['viewer']->id]])->assertSessionHasNoErrors();

        Notification::assertSentToTimes($w['viewer'], TaskAssigned::class, 1);
        Notification::assertNotSentTo($w['assignee'], TaskAssigned::class);
        Notification::assertNotSentTo($w['owner'], TaskAssigned::class);
        Notification::assertSentTo($w['viewer'], TaskAssigned::class, function (TaskAssigned $notification, array $channels) use ($w) {
            $mail = $notification->toMail($w['viewer']);

            return $channels === ['database', 'mail'] && $mail->actionUrl === route('notifications.open', $notification->id)
                && str_contains($mail->subject, 'Ship it') && $notification->toArray($w['viewer'])['task_id'] === $w['task']->id;
        });
    });

    it('notifies nobody who assigns themselves', function () {
        Notification::fake();
        $w = notifyWorld();

        app(TaskService::class)->assignUser($w['task'], $w['member'], $w['member']);
        $this->actingAs($w['member']);
        app(TaskService::class)->assignUser($w['task'], $w['owner']);

        Notification::assertNotSentTo($w['member'], TaskAssigned::class);
        Notification::assertSentTo($w['owner'], TaskAssigned::class);
    });

    it('creates the database row and the unread count for real', function () {
        $w = notifyWorld();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), ['title' => 'Ship it', 'status' => 'backlog', 'priority' => $w['task']->priority->value, 'assignee_ids' => [$w['assignee']->id, $w['viewer']->id]])->assertSessionHasNoErrors();

        $row = $w['viewer']->notifications()->firstOrFail();
        expect($w['viewer']->unreadNotifications()->count())->toBe(1)->and($row->data['kind'])->toBe('task')->and($row->data['task_id'])->toBe($w['task']->id)->and($row->data['message'])->toContain('Ship it');
    });
});

describe('comments', function () {
    it('notify assignees and watchers except the author', function () {
        Notification::fake();
        $w = notifyWorld();

        $this->actingAs($w['member'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'Hello'])->assertSessionHasNoErrors();

        Notification::assertSentToTimes($w['assignee'], TaskCommented::class, 1);
        Notification::assertSentToTimes($w['watcher'], TaskCommented::class, 1);
        Notification::assertNotSentTo($w['member'], TaskCommented::class);
        Notification::assertNotSentTo($w['owner'], TaskCommented::class);
        Notification::assertNotSentTo($w['viewer'], TaskCommented::class);
    });

    it('do not notify the author who is also the assignee, and send to a person once when they assign and watch', function () {
        Notification::fake();
        $w = notifyWorld();
        $w['task']->watchers()->attach($w['assignee']->id);

        $this->actingAs($w['assignee'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'Mine'])->assertSessionHasNoErrors();
        Notification::assertNotSentTo($w['assignee'], TaskCommented::class);
        Notification::assertSentToTimes($w['watcher'], TaskCommented::class, 1);

        $this->actingAs($w['member'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'Again'])->assertSessionHasNoErrors();
        Notification::assertSentToTimes($w['assignee'], TaskCommented::class, 1);
    });
});

describe('status changes', function () {
    it('notify assignees and watchers except the one who changed it', function () {
        Notification::fake();
        $w = notifyWorld();

        $this->actingAs($w['assignee'])->patchJson(route('tasks.status', $w['task']), ['status' => 'completed'])->assertOk();

        Notification::assertSentToTimes($w['watcher'], TaskStatusChanged::class, 1);
        Notification::assertNotSentTo($w['assignee'], TaskStatusChanged::class);
        Notification::assertNotSentTo($w['member'], TaskStatusChanged::class);
        Notification::assertSentTo($w['watcher'], TaskStatusChanged::class, fn (TaskStatusChanged $n) => $n->toArray($w['watcher'])['message'] === $w['assignee']->name.' moved Ship it to Completed.');
    });

    it('send nothing when the status does not change', function () {
        Notification::fake();
        $w = notifyWorld();

        $this->actingAs($w['owner'])->patchJson(route('tasks.status', $w['task']), ['status' => 'backlog'])->assertOk();

        Notification::assertNothingSent();
    });

    it('send nothing for a field edit that is not a status change', function () {
        Notification::fake();
        $w = notifyWorld();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), ['title' => 'Renamed', 'status' => 'backlog', 'priority' => $w['task']->priority->value])->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    });
});

describe('who may be told', function () {
    it('skips a removed member', function () {
        Notification::fake();
        $w = notifyWorld();
        app(TeamService::class)->removeMember($w['team'], $w['watcher'], $w['owner']);

        $this->actingAs($w['member'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'After removal'])->assertSessionHasNoErrors();
        $this->actingAs($w['owner'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review'])->assertOk();

        Notification::assertNotSentTo($w['watcher'], TaskCommented::class);
        Notification::assertNotSentTo($w['watcher'], TaskStatusChanged::class);
        Notification::assertSentTo($w['assignee'], TaskCommented::class);
    });

    it('skips everyone on an archived project or team', function (string $what) {
        Notification::fake();
        $w = notifyWorld();
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();
        $dispatcher = app(NotificationDispatcher::class);

        $dispatcher->taskStatusChanged($w['task']->fresh(), 'backlog', 'review', $w['owner']);
        $dispatcher->taskAssigned($w['task']->fresh(), $w['viewer'], $w['owner']);
        $dispatcher->taskCommented($w['task']->fresh(), $w['owner']);

        Notification::assertNothingSent();
    })->with(['project', 'team']);

    it('sends an independent task notification to its creator and assignees only', function () {
        Notification::fake();
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $other = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog']);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);
        $task->watchers()->attach($other->id);

        $this->actingAs($creator)->patchJson(route('tasks.status', $task), ['status' => 'review'])->assertOk();

        Notification::assertSentTo($assignee, TaskStatusChanged::class);
        Notification::assertNotSentTo($other, TaskStatusChanged::class);
    });
});

describe('invitations', function () {
    it('notify an existing account in the app, and the invitation mail stays the only email', function () {
        Notification::fake();
        Mail::fake();
        $w = notifyWorld();
        $guest = User::factory()->create(['email' => 'already.here@example.com']);

        $this->actingAs($w['owner'])->post(route('teams.invitations.store', $w['team']), ['email' => 'Already.Here@example.com', 'role' => 'member'])->assertSessionHasNoErrors();

        Notification::assertSentToTimes($guest, TeamInvitationReceived::class, 1);
        Notification::assertSentTo($guest, TeamInvitationReceived::class, function (TeamInvitationReceived $n, array $channels) use ($guest) {
            return $channels === ['database'] && $n->toArray($guest)['kind'] === 'invitation';
        });
        Mail::assertQueued(TeamInvitationMail::class, 1);
    });

    it('notify nobody when the address has no account', function () {
        Notification::fake();
        Mail::fake();
        $w = notifyWorld();

        $this->actingAs($w['owner'])->post(route('teams.invitations.store', $w['team']), ['email' => 'nobody@example.com', 'role' => 'member'])->assertSessionHasNoErrors();

        Notification::assertNothingSent();
        Mail::assertQueued(TeamInvitationMail::class, 1);
    });
});

describe('the bell', function () {
    it('shows the unread count and the latest notifications on every page', function () {
        $user = User::factory()->create();
        foreach (range(1, 7) as $i) {
            giveNotification($user, 'status', ['title' => 'Task number '.$i]);
        }
        giveNotification($user, 'status', ['read' => true, 'title' => 'Already read one']);

        $html = $this->actingAs($user)->get(route('dashboard.index'))->assertOk()->getContent();

        expect($html)->toContain('data-unread-count="7"')->toContain('data-bell-item')
            ->and(substr_count($html, 'data-bell-item'))->toBe(5)
            ->and($html)->toContain(route('dashboard.notifications'))->not->toContain('w-2 h-2 bg-error rounded-full border-2 border-surface');
    });

    it('shows no badge without unread notifications', function () {
        $user = User::factory()->create();
        giveNotification($user, 'status', ['read' => true]);

        $html = $this->actingAs($user)->get(route('dashboard.index'))->getContent();

        expect($html)->not->toContain('data-unread-count="')->toContain('No new notifications');
    });

    it('caps a large count at 99+', function () {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null]);
        foreach (range(1, 101) as $i) {
            DatabaseNotification::create(['id' => (string) Str::uuid(), 'type' => TaskStatusChanged::class, 'notifiable_type' => User::class, 'notifiable_id' => $user->id, 'data' => ['kind' => 'task', 'task_id' => $task->id, 'message' => 'x']]);
        }

        expect($this->actingAs($user)->get(route('dashboard.index'))->getContent())->toContain('99+');
    });
});

describe('reading', function () {
    it('opens a task notification: marks it read and shows the task dialog', function () {
        $w = notifyWorld();
        $notification = giveNotification($w['member'], 'status', ['task_id' => $w['task']->id, 'title' => 'Ship it']);

        $this->actingAs($w['member'])->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('dashboard.project-workspace', $w['project']))->assertSessionHas('open_task', $w['task']->id)->assertSessionHas('open_task_payload');

        expect($notification->fresh()->read_at)->not->toBeNull();
    });

    it('goes back to the list for a task the user can no longer see, and leaves it unread', function () {
        $w = notifyWorld();
        $notification = giveNotification($w['watcher'], 'status', ['task_id' => $w['task']->id, 'title' => 'Ship it']);
        app(TeamService::class)->removeMember($w['team'], $w['watcher'], $w['owner']);

        $this->actingAs($w['watcher'])->get(route('notifications.open', $notification->id))->assertRedirect(route('dashboard.notifications'));

        expect($notification->fresh()->read_at)->toBeNull();
    });

    it('goes back to the list for a deleted task', function () {
        $w = notifyWorld();
        $notification = giveNotification($w['member'], 'status', ['task_id' => $w['task']->id]);
        $w['task']->delete();

        $this->actingAs($w['member'])->get(route('notifications.open', $notification->id))->assertRedirect(route('dashboard.notifications'));
    });

    it('sends an invitation notification to the dashboard banner', function () {
        $user = User::factory()->create();
        $invitation = Invitation::factory()->create(['email' => $user->email]);
        $user->notify(new TeamInvitationReceived($invitation->team_id, 'Team Rocket', 'Jessie'));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)->get(route('notifications.open', $notification->id))->assertRedirect(route('dashboard.index'));

        expect($notification->fresh()->read_at)->not->toBeNull();
    });

    it('opens the older assignments-cancelled notification at the team, if the user can still see it', function () {
        $w = notifyWorld();
        $w['member']->notify(new TaskAssignmentsCancelled($w['team']->id, $w['team']->name, $w['viewer']->id, $w['viewer']->name, 'left', [['id' => $w['task']->id, 'title' => 'Ship it']]));
        $notification = $w['member']->notifications()->firstOrFail();

        $this->actingAs($w['member'])->get(route('notifications.open', $notification->id))->assertRedirect(route('dashboard.team-workspace', $w['team']));
        $this->actingAs($w['member'])->get(route('dashboard.notifications'))->assertOk()->assertSee($w['viewer']->name);

        app(TeamService::class)->removeMember($w['team'], $w['member'], $w['owner']);
        $this->actingAs($w['member'])->get(route('notifications.open', $notification->id))->assertRedirect(route('dashboard.notifications'));
    });

    it('never opens or changes somebody else\'s notification', function () {
        $w = notifyWorld();
        $theirs = giveNotification($w['member']);

        $this->actingAs($w['owner'])->get(route('notifications.open', $theirs->id))->assertNotFound();
        $this->actingAs($w['owner'])->patch(route('notifications.read', $theirs->id))->assertNotFound();

        expect($theirs->fresh()->read_at)->toBeNull();
    });

    it('marks one as read without leaving the page', function () {
        $user = User::factory()->create();
        $one = giveNotification($user);
        $two = giveNotification($user);

        $this->actingAs($user)->from(route('dashboard.notifications'))->patch(route('notifications.read', $one->id))->assertRedirect(route('dashboard.notifications'));

        expect($one->fresh()->read_at)->not->toBeNull()->and($two->fresh()->read_at)->toBeNull();
    });

    it('marks all as read, and only mine', function () {
        $user = User::factory()->create();
        $other = User::factory()->create();
        giveNotification($user);
        giveNotification($user);
        $theirs = giveNotification($other);

        $this->actingAs($user)->post(route('notifications.read-all'))->assertRedirect();

        expect($user->unreadNotifications()->count())->toBe(0)->and($theirs->fresh()->read_at)->toBeNull();
    });

    it('needs a login', function () {
        $this->get(route('dashboard.notifications'))->assertRedirect(route('login'));
        $this->post(route('notifications.read-all'))->assertRedirect(route('login'));
    });
});

describe('the notifications page', function () {
    it('lists my notifications newest first, and nobody else\'s', function () {
        $user = User::factory()->create();
        $other = User::factory()->create();
        giveNotification($user, 'status', ['title' => 'First one']);
        $this->travel(5)->minutes();
        giveNotification($user, 'status', ['title' => 'Second one']);
        giveNotification($other, 'status', ['title' => 'Not for me']);

        $html = $this->actingAs($user)->get(route('dashboard.notifications'))->assertOk()->getContent();

        expect($html)->toContain('Second one')->toContain('First one')->not->toContain('Not for me')
            ->and(strpos($html, 'Second one'))->toBeLessThan(strpos($html, 'First one'));
    });

    it('filters unread ones', function () {
        $user = User::factory()->create();
        giveNotification($user, 'status', ['title' => 'Read already', 'read' => true]);
        giveNotification($user, 'status', ['title' => 'Still unread']);

        $all = $this->actingAs($user)->get(route('dashboard.notifications'))->getContent();
        $unread = $this->actingAs($user)->get(route('dashboard.notifications', ['filter' => 'unread']))->getContent();

        expect($all)->toContain('Read already')->toContain('Still unread')
            ->and($unread)->toContain('Still unread')->not->toContain('Read already');
    });

    it('paginates 20 per page', function () {
        $user = User::factory()->create();
        foreach (range(1, 25) as $i) {
            giveNotification($user, 'status', ['title' => '[N'.$i.']']);
        }

        $first = $this->actingAs($user)->get(route('dashboard.notifications'))->assertOk();
        $second = $this->actingAs($user)->get(route('dashboard.notifications', ['page' => 2]))->assertOk();

        expect($first->viewData('notifications')->total())->toBe(25)->and($first->viewData('notifications')->count())->toBe(20)->and($second->viewData('notifications')->count())->toBe(5);
    });

    it('shows an empty state', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard.notifications'))->assertOk()->assertSee('No notifications');
    });

    it('has a mark-all button and a link on each row to the open route', function () {
        $user = User::factory()->create();
        $notification = giveNotification($user);

        $html = $this->actingAs($user)->get(route('dashboard.notifications'))->getContent();

        expect($html)->toContain(route('notifications.read-all'))->toContain(route('notifications.open', $notification->id))->toContain(route('notifications.read', $notification->id));
    });
});

describe('the overdue banner', function () {
    // G56: a fixed Wednesday noon, so no date here depends on when the test runs.
    beforeEach(fn () => $this->travelTo('2026-06-17 12:00:00'));

    it('shows on the dashboard while tasks are overdue, with a link to them', function () {
        $user = User::factory()->create();
        Task::factory()->count(2)->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'backlog', 'due_date' => now()->subDays(3)]);

        $html = $this->actingAs($user)->get(route('dashboard.index'))->getContent();

        expect($html)->toContain('data-overdue-banner')->toContain('2 overdue tasks');
    });

    it('is absent when nothing is overdue', function () {
        $user = User::factory()->create();
        Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'parent_task_id' => null, 'status' => 'completed', 'completed_at' => now(), 'due_date' => now()->subDays(3)]);

        expect($this->actingAs($user)->get(route('dashboard.index'))->getContent())->not->toContain('data-overdue-banner');
    });
});
