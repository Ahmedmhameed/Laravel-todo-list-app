<?php

use App\Models\Invitation;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskAssignmentsCancelled;
use App\Notifications\TeamInvitationReceived;
use App\Services\TeamService;
use Illuminate\Notifications\DatabaseNotification;

/**
 * G52: a notification naming a team, project or task the user can no longer see is left out of
 * the bell and the notifications page. The row is kept, and opening it is no 404 page.
 */
beforeEach(function () {
    [$this->team, $this->user] = teamWithMember('member', Team::factory()->create(['name' => 'Hidden Harbour']));
    $project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->team->owner_id]);
    $task = projectTask($project, $this->team->owner);

    $this->user->notify(new TaskAssigned($task->id, 'Secret berth plan', 'Olive'));
    $this->user->notify(new TaskAssignmentsCancelled($this->team->id, $this->team->name, 1, 'Sam Sailor', 'left', []));
    $this->user->notify(new TeamInvitationReceived($this->team->id, $this->team->name, 'Olive'));
    $this->actingAs($this->user);
});

function removeFromTeam(object $test): void
{
    app(TeamService::class)->removeMember($test->team, $test->user, $test->team->owner);
}

it('lists them while the user is a member', function () {
    $this->get(route('dashboard.notifications'))->assertSee('Secret berth plan')->assertSee('Sam Sailor')
        ->assertSee('data-unread-count="3"', false);
});

it('lists none of them on the page or in the bell after removal', function (array $query) {
    removeFromTeam($this);

    $this->get(route('dashboard.notifications', $query))->assertOk()
        ->assertDontSee('Secret berth plan')->assertDontSee('Sam Sailor')->assertDontSee('Hidden Harbour')
        ->assertDontSee('data-unread-count', false)->assertDontSee('data-bell-item', false);

    expect(DatabaseNotification::count())->toBe(3);
})->with([[[]], [['filter' => 'unread']]]);

it('sends an opened one back to the list with a message, leaving the row as it was', function () {
    removeFromTeam($this);

    foreach ($this->user->notifications()->get() as $notification) {
        $this->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('dashboard.notifications'))
            ->assertSessionHas('status', 'That notification is no longer available.');

        expect($notification->fresh()->read_at)->toBeNull();
    }
});

it('marks only the listed ones as read', function () {
    removeFromTeam($this);

    $this->post(route('notifications.read-all'));

    expect($this->user->unreadNotifications()->count())->toBe(3);
});

it('keeps a pending invitation to the user', function () {
    $invited = User::factory()->create();
    Invitation::factory()->create(['team_id' => $this->team->id, 'email' => $invited->email]);
    $invited->notify(new TeamInvitationReceived($this->team->id, $this->team->name, 'Olive'));

    $this->actingAs($invited)->get(route('dashboard.notifications'))->assertSee('invited you to join Hidden Harbour');
    $this->get(route('notifications.open', $invited->notifications()->sole()->id))->assertRedirect(route('dashboard.index'));
});
