<?php

use App\Mail\TeamInvitationMail;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskCommented;
use App\Notifications\TaskStatusChanged;
use App\Services\TaskService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * G58: every email the app sends goes through the queue, tried three times 60 seconds apart,
 * so no request waits for a send.
 */
function mailsSent(): int
{
    $transport = Mail::mailer()->getSymfonyTransport();

    return $transport instanceof ArrayTransport ? $transport->messages()->count() : throw new LogicException('Tests use the array transport.');
}

/**
 * The queued mail job for a notification class, after checking there is exactly one.
 *
 * @param  class-string  $notification
 */
function queuedMailNotification(string $notification): SendQueuedNotifications
{
    $jobs = Queue::pushed(
        SendQueuedNotifications::class,
        fn (SendQueuedNotifications $job): bool => $job->notification instanceof $notification && $job->channels === ['mail'],
    );

    expect($jobs)->toHaveCount(1);

    return $jobs->first();
}

function expectThreeTries(SendQueuedMailable|SendQueuedNotifications $job): void
{
    expect($job->tries)->toBe(3)
        ->and($job->backoff())->toBe(60);
}

describe('each email is queued, not sent during the request', function () {
    beforeEach(fn () => Queue::fake());

    it('queues the invitation mail, on inviting and on resending', function () {
        [$team, $owner] = teamWithMember('owner');

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'new@example.com', 'role' => 'member']);
        $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $team->invitations()->sole()]));

        Queue::assertPushed(SendQueuedMailable::class, 2);
        Queue::assertPushed(SendQueuedMailable::class, function (SendQueuedMailable $job): bool {
            expectThreeTries($job);

            return $job->mailable instanceof TeamInvitationMail && $job->mailable->hasTo('new@example.com');
        });
        expect(mailsSent())->toBe(0);
    });

    it('queues the verification mail on registration', function () {
        $this->post('/register', ['name' => 'New Person', 'email' => 'new@example.com', 'password' => 'password-123', 'password_confirmation' => 'password-123'])
            ->assertRedirect();

        expectThreeTries(queuedMailNotification(VerifyEmail::class));
        expect(mailsSent())->toBe(0);
    });

    it('queues the verification mail on asking for it again', function () {
        $this->actingAs(User::factory()->unverified()->create())->post('/email/verification-notification');

        expectThreeTries(queuedMailNotification(VerifyEmail::class));
        expect(mailsSent())->toBe(0);
    });

    it('queues the password reset mail', function () {
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

        expectThreeTries(queuedMailNotification(ResetPassword::class));
        expect(mailsSent())->toBe(0);
    });

    it('queues each task notification mail', function (string $class, array $arguments) {
        User::factory()->create()->notify(new $class(...$arguments));

        expectThreeTries(queuedMailNotification($class));
        expect(mailsSent())->toBe(0);
    })->with([
        'assigned' => [TaskAssigned::class, [1, 'A task', 'Sam']],
        'commented' => [TaskCommented::class, [1, 'A task', 'Sam']],
        'status changed' => [TaskStatusChanged::class, [1, 'A task', 'Sam', 'completed']],
    ]);
});

describe('on the database queue', function () {
    beforeEach(fn () => config(['queue.default' => 'database']));

    it('writes the bell notification at once and sends the mail when the worker runs', function () {
        $project = Project::factory()->create();
        [, $owner] = teamWithMember('owner', $project->team, $project->team->owner);
        [, $member] = teamWithMember('member', $project->team);
        $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $owner->id]);

        app(TaskService::class)->assignUser($task, $member, $owner);

        expect($member->notifications()->count())->toBe(1)
            ->and(DB::table('jobs')->count())->toBe(1)
            ->and(mailsSent())->toBe(0);

        $this->artisan('queue:work', ['--once' => true]);

        expect(mailsSent())->toBe(1)
            ->and(DB::table('jobs')->count())->toBe(0)
            ->and($member->notifications()->count())->toBe(1);
    });

    it('does not leave a usable token readable in the queued job', function (string $kind) {
        [$team, $owner] = teamWithMember('owner');

        if ($kind === 'invitation') {
            $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'new@example.com', 'role' => 'member']);
        } else {
            $this->post('/forgot-password', ['email' => $owner->email]);
        }

        $command = json_decode(DB::table('jobs')->value('payload'))->data->command;

        expect($command)->not->toContain('invitations/')
            ->not->toContain('s:5:"token"');
    })->with(['invitation', 'password reset']);
});

it('says the invitation is queued, on inviting and on resending', function () {
    Mail::fake();
    [$team, $owner] = teamWithMember('owner');

    $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'new@example.com', 'role' => 'member'])
        ->assertSessionHas('status', 'Invitation queued.');
    $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $team->invitations()->sole()]))
        ->assertSessionHas('status', 'Invitation queued.');
});

it('keeps a mail that still fails after three tries in failed_jobs', function (string $kind) {
    config(['queue.default' => 'database', 'mail.default' => 'broken', 'mail.mailers.broken' => ['transport' => 'broken']]);
    Mail::extend('broken', fn (): AbstractTransport => new class extends AbstractTransport
    {
        protected function doSend(SentMessage $message): void
        {
            throw new TransportException('The mail server is down.');
        }

        public function __toString(): string
        {
            return 'broken://';
        }
    });
    [$team, $owner] = teamWithMember('owner');
    // G56: with the clock stopped, "not due yet" does not depend on how fast the test runs.
    $this->freezeSecond();

    if ($kind === 'invitation') {
        // The request does not wait for the send, so a dead mail server does not fail it.
        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'new@example.com', 'role' => 'member'])
            ->assertSessionHas('status', 'Invitation queued.');
    } else {
        $owner->notify(new TaskAssigned(1, 'A task', 'Sam'));
    }

    foreach ([1, 2] as $try) {
        $this->artisan('queue:work', ['--once' => true]);

        expect(DB::table('jobs')->value('attempts'))->toEqual($try)
            ->and(DB::table('failed_jobs')->count())->toBe(0);

        // Not due again until the 60 seconds have passed.
        $this->travel(59)->seconds();
        $this->artisan('queue:work', ['--once' => true]);
        expect(DB::table('jobs')->value('attempts'))->toEqual($try);
        $this->travel(2)->seconds();
    }

    $this->artisan('queue:work', ['--once' => true]);

    expect(DB::table('jobs')->count())->toBe(0)
        ->and(DB::table('failed_jobs')->count())->toBe(1)
        ->and(DB::table('failed_jobs')->value('exception'))->toContain('The mail server is down.');
})->with(['invitation', 'task notification']);
