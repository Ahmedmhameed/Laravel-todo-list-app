<?php

use App\Enums\DenialReason;
use App\Mail\TeamInvitationMail;
use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

/**
 * P2-04 (Q6, Q22, D5): sending invitations from the team page.
 */
function inviteTeamAs(string $role): array
{
    $team = Team::factory()->create();
    [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);

    return [$team, $user];
}

function sentInvitationToken(string $email): string
{
    $url = '';
    Mail::assertQueued(TeamInvitationMail::class, function (TeamInvitationMail $mail) use ($email, &$url): bool {
        if ($mail->hasTo($email)) {
            $url = $mail->acceptUrl;
        }

        return $mail->hasTo($email);
    });

    return basename($url);
}

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(function () {
    $this->travelTo('2026-06-17 12:00:00');
    Mail::fake();
});

describe('who may invite which role', function () {
    it('lets the owner invite an admin, a member and a viewer', function (string $invited) {
        [$team, $owner] = inviteTeamAs('owner');

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => "{$invited}@example.com", 'role' => $invited])
            ->assertSessionHasNoErrors()->assertRedirect();

        expect(Invitation::where('email', "{$invited}@example.com")->firstOrFail()->role->value)->toBe($invited);
    })->with(['admin', 'member', 'viewer']);

    it('lets an admin invite a member and a viewer', function (string $invited) {
        [$team, $admin] = inviteTeamAs('admin');

        $this->actingAs($admin)->post(route('teams.invitations.store', $team), ['email' => "{$invited}@example.com", 'role' => $invited])
            ->assertSessionHasNoErrors();

        expect(Invitation::where('email', "{$invited}@example.com")->exists())->toBeTrue();
    })->with(['member', 'viewer']);

    it('refuses an admin inviting an admin, and nobody invites an owner', function () {
        [$team, $admin] = inviteTeamAs('admin');

        $this->actingAs($admin)->post(route('teams.invitations.store', $team), ['email' => 'a@example.com', 'role' => 'admin'])->assertForbidden();
        $this->actingAs($team->owner)->post(route('teams.invitations.store', $team), ['email' => 'o@example.com', 'role' => 'owner'])->assertSessionHasErrors('role');

        expect(Invitation::count())->toBe(0);
        Mail::assertNothingOutgoing();
    });

    it('refuses a member and a viewer', function (string $role) {
        [$team, $user] = inviteTeamAs($role);

        $this->actingAs($user)->post(route('teams.invitations.store', $team), ['email' => 'x@example.com', 'role' => 'member'])->assertForbidden();

        expect(Invitation::count())->toBe(0);
        Mail::assertNothingOutgoing();
    })->with(['member', 'viewer']);

    it('answers 404 to someone outside the team', function () {
        $team = Team::factory()->create();

        $this->actingAs(User::factory()->create())->post(route('teams.invitations.store', $team), ['email' => 'x@example.com', 'role' => 'member'])->assertNotFound();
    });

    it('refuses an archived team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);

        $this->actingAs($team->owner)->post(route('teams.invitations.store', $team), ['email' => 'x@example.com', 'role' => 'member'])->assertForbidden();

        expect(Invitation::count())->toBe(0);
    });

    it('validates the email and the role', function () {
        [$team, $owner] = inviteTeamAs('owner');

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'nope', 'role' => 'wizard'])->assertSessionHasErrors(['email', 'role']);
    });
});

describe('the invitation', function () {
    it('expires in seven days and mails the accept link once to the right address', function () {
        [$team, $owner] = inviteTeamAs('owner');

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'New.Person@Example.com', 'role' => 'member']);

        $invitation = Invitation::firstOrFail();
        $token = sentInvitationToken('new.person@example.com');

        Mail::assertQueued(TeamInvitationMail::class, 1);
        expect($invitation->email)->toBe('new.person@example.com')
            ->and($invitation->expires_at->between(now()->addDays(7)->subMinute(), now()->addDays(7)->addMinute()))->toBeTrue()
            ->and($invitation->invited_by)->toBe($owner->id)
            ->and($invitation->team_id)->toBe($team->id)
            ->and(Invitation::findByPlainToken($token)?->id)->toBe($invitation->id);

        Mail::assertQueued(TeamInvitationMail::class, fn (TeamInvitationMail $mail) => $mail->acceptUrl === route('invitations.show', $token) && $mail->hasTo('new.person@example.com'));
    });

    it('stores only the SHA-256 hash, never the raw token', function () {
        [$team, $owner] = inviteTeamAs('owner');

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'hash@example.com', 'role' => 'member']);
        $token = sentInvitationToken('hash@example.com');

        $row = DB::table('invitations')->first();
        expect($row->token)->toBe(hash('sha256', $token))->not->toBe($token);

        $dump = json_encode(collect(DB::select('select * from invitations'))->all());
        expect($dump)->not->toContain($token);

        foreach (['activity_logs', 'notifications', 'jobs', 'sessions', 'cache'] as $table) {
            if (Schema::hasTable($table)) {
                expect(json_encode(DB::table($table)->get()))->not->toContain($token);
            }
        }
    });

    it('has a unique token index', function () {
        $hash = Invitation::hashToken('same');
        Invitation::factory()->create(['token' => $hash]);

        expect(fn () => Invitation::factory()->create(['token' => $hash]))->toThrow(QueryException::class);
    });

    it('refuses a second pending invitation to the same email for the same team, with a message', function () {
        [$team, $owner] = inviteTeamAs('owner');
        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'dup@example.com', 'role' => 'member']);

        $response = $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'DUP@example.com', 'role' => 'viewer']);

        $response->assertSessionHasErrors(['email' => 'There is already a pending invitation for dup@example.com.']);
        expect(Invitation::count())->toBe(1);
        Mail::assertQueued(TeamInvitationMail::class, 1);
    });

    it('allows the same email for another team, and again once the first is expired or revoked', function () {
        [$team, $owner] = inviteTeamAs('owner');
        $other = Team::factory()->create();
        Invitation::factory()->expired()->create(['team_id' => $team->id, 'email' => 'again@example.com']);
        Invitation::factory()->create(['team_id' => $team->id, 'email' => 'revoked@example.com', 'revoked_at' => now()]);
        Invitation::factory()->create(['team_id' => $other->id, 'email' => 'again@example.com']);

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'again@example.com', 'role' => 'member'])->assertSessionHasNoErrors();
        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => 'revoked@example.com', 'role' => 'member'])->assertSessionHasNoErrors();
    });

    it('refuses to invite someone who is already a member', function () {
        [$team, $owner] = inviteTeamAs('owner');
        [, $member] = teamWithMember('member', $team);

        $this->actingAs($owner)->post(route('teams.invitations.store', $team), ['email' => $member->email, 'role' => 'viewer'])->assertSessionHasErrors('email');

        expect(Invitation::count())->toBe(0);
    });
});

describe('the invite form on the team page', function () {
    it('is an ability button that is enabled for owner and admin and disabled with the reason for the others', function (string $role, bool $allowed) {
        [$team, $user] = inviteTeamAs($role);

        $html = $this->actingAs($user)->get(route('teams.show', $team))->assertOk()->getContent();
        $control = controlFor($html, 'invite', "team:{$team->id}");

        $allowed ? expectEnabled($control) : expectDisabledWith($control, DenialReason::NeedsManager);
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

    it('offers the admin role to the owner only', function () {
        [$team, $owner] = inviteTeamAs('owner');
        [, $admin] = teamWithMember('admin', $team);

        $ownerHtml = $this->actingAs($owner)->get(route('teams.show', $team))->getContent();
        $adminHtml = $this->actingAs($admin)->get(route('teams.show', $team))->getContent();

        expect($ownerHtml)->toContain('data-invite-role="admin"')->and($adminHtml)->not->toContain('data-invite-role="admin"')
            ->and($adminHtml)->toContain('data-invite-role="member"')->toContain('data-invite-role="viewer"');
    });

    it('shows the archive reason on an archived team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);

        $html = $this->actingAs($team->owner)->get(route('teams.show', $team))->getContent();

        expectDisabledWith(controlFor($html, 'invite', "team:{$team->id}"), DenialReason::TeamArchived);
    });
});
