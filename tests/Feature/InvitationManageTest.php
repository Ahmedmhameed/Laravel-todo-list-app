<?php

use App\Enums\DenialReason;
use App\Mail\TeamInvitationMail;
use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Illuminate\Support\Facades\Mail;

/**
 * P2-04 (Q22, Q28, G4): resend, revoke and the pending list.
 */
function manageTeamAs(string $role, string $invitedRole = 'member'): array
{
    $team = Team::factory()->create();
    [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);
    $invitation = app(TeamService::class)->invite($team, 'guest@example.com', $team->owner, $invitedRole);

    return [$team, $user, $invitation];
}

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(function () {
    $this->travelTo('2026-06-17 12:00:00');
    Mail::fake();
});

describe('resend', function () {
    it('creates a new token, resets the expiry and mails the new link; the old link stops working', function (string $role) {
        [$team, $user, $invitation] = manageTeamAs($role);
        $oldToken = $invitation->plainToken;
        $invitation->forceFill(['expires_at' => now()->addHour()])->save();
        $oldHash = $invitation->token;

        $this->actingAs($user)->post(route('teams.invitations.resend', [$team, $invitation]))->assertSessionHasNoErrors()->assertRedirect();

        $fresh = $invitation->fresh();
        $newUrl = null;
        Mail::assertQueued(TeamInvitationMail::class, function (TeamInvitationMail $mail) use (&$newUrl): bool {
            $newUrl = $mail->acceptUrl;

            return $mail->hasTo('guest@example.com');
        });

        expect($fresh->token)->not->toBe($oldHash)
            ->and($fresh->expires_at->between(now()->addDays(7)->subMinute(), now()->addDays(7)->addMinute()))->toBeTrue()
            ->and(Invitation::findByPlainToken($oldToken))->toBeNull()
            ->and(Invitation::findByPlainToken(basename($newUrl))?->id)->toBe($invitation->id);

        $guest = User::factory()->create(['email' => 'guest@example.com']);
        $this->actingAs($guest)->get(route('invitations.show', $oldToken))->assertNotFound();
        $this->actingAs($guest)->get(route('invitations.show', basename($newUrl)))->assertOk();
    })->with(['owner', 'admin']);

    it('revives an expired invitation', function () {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $invitation->forceFill(['expires_at' => now()->subDay()])->save();

        $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $invitation]))->assertSessionHasNoErrors();

        expect($invitation->fresh()->isExpired())->toBeFalse();
    });

    it('refuses members and viewers', function (string $role) {
        [$team, $user, $invitation] = manageTeamAs($role);

        $this->actingAs($user)->post(route('teams.invitations.resend', [$team, $invitation]))->assertForbidden();

        Mail::assertNothingOutgoing();
    })->with(['member', 'viewer']);

    it('lets only the owner resend an admin invitation', function () {
        [$team, $admin, $invitation] = manageTeamAs('admin', 'admin');

        $this->actingAs($admin)->post(route('teams.invitations.resend', [$team, $invitation]))->assertForbidden();
        $this->actingAs($team->owner)->post(route('teams.invitations.resend', [$team, $invitation]))->assertSessionHasNoErrors();
    });

    it('refuses accepted, revoked and declined invitations', function (array $state) {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $invitation->forceFill($state)->save();

        $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $invitation]))->assertSessionHasErrors('invitation');

        Mail::assertNothingOutgoing();
    })->with([
        'accepted' => fn () => ['accepted_at' => now()],
        'revoked' => fn () => ['revoked_at' => now()],
        'declined' => fn () => ['declined_at' => now()],
    ]);

    it('refuses an archived team', function () {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $team->forceFill(['archived_at' => now()])->save();

        $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $invitation]))->assertForbidden();
    });
});

describe('revoke', function () {
    it('lets owner and admin revoke a pending invitation, and the link stops working', function (string $role) {
        [$team, $user, $invitation] = manageTeamAs($role);

        $this->actingAs($user)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertSessionHasNoErrors()->assertRedirect();

        expect($invitation->fresh()->revoked_at)->not->toBeNull();
        $guest = User::factory()->create(['email' => 'guest@example.com']);
        $this->actingAs($guest)->post(route('invitations.accept', $invitation))->assertSessionHas('error');
        expect($team->members()->where('users.id', $guest->id)->exists())->toBeFalse();
    })->with(['owner', 'admin']);

    it('cannot revoke an accepted invitation', function () {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $invitation->forceFill(['accepted_at' => now()])->save();

        $this->actingAs($owner)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertSessionHasErrors('invitation');

        expect($invitation->fresh()->revoked_at)->toBeNull();
    });

    it('refuses members and viewers, and an admin on an admin invitation', function () {
        [$team, $member, $invitation] = manageTeamAs('member');
        [, $viewer] = teamWithMember('viewer', $team);
        [, $admin] = teamWithMember('admin', $team);
        $adminInvite = app(TeamService::class)->invite($team, 'boss@example.com', $team->owner, 'admin');

        $this->actingAs($member)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertForbidden();
        $this->actingAs($viewer)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertForbidden();
        $this->actingAs($admin)->delete(route('teams.invitations.revoke', [$team, $adminInvite]))->assertForbidden();
        $this->actingAs($team->owner)->delete(route('teams.invitations.revoke', [$team, $adminInvite]))->assertSessionHasNoErrors();

        expect($invitation->fresh()->revoked_at)->toBeNull();
    });

    it('refuses an archived team', function () {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $team->forceFill(['archived_at' => now()])->save();

        $this->actingAs($owner)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertForbidden();

        expect($invitation->fresh()->revoked_at)->toBeNull();
    });
});

describe('routes of a team the user does not belong to', function () {
    it('answer 404', function () {
        [$team, , $invitation] = manageTeamAs('owner');
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->post(route('teams.invitations.resend', [$team, $invitation]))->assertNotFound();
        $this->actingAs($outsider)->delete(route('teams.invitations.revoke', [$team, $invitation]))->assertNotFound();
        $this->actingAs($outsider)->post(route('teams.invitations.store', $team), ['email' => 'a@example.com', 'role' => 'member'])->assertNotFound();
    });

    it('answer 404 when the invitation belongs to another team', function () {
        [$team, $owner] = manageTeamAs('owner');
        $foreign = Invitation::factory()->create();

        $this->actingAs($owner)->post(route('teams.invitations.resend', [$team, $foreign]))->assertNotFound();
        $this->actingAs($owner)->delete(route('teams.invitations.revoke', [$team, $foreign]))->assertNotFound();
    });
});

describe('the pending list on the team page', function () {
    it('shows email, role and status for every invitation', function () {
        [$team, $owner, $pending] = manageTeamAs('owner');
        $team->invitations()->createMany([
            ['email' => 'expired@example.com', 'role' => 'viewer', 'token' => Invitation::hashToken('a'), 'expires_at' => now()->subDay(), 'invited_by' => $owner->id],
            ['email' => 'accepted@example.com', 'role' => 'member', 'token' => Invitation::hashToken('b'), 'expires_at' => now()->addDay(), 'accepted_at' => now(), 'invited_by' => $owner->id],
            ['email' => 'revoked@example.com', 'role' => 'member', 'token' => Invitation::hashToken('c'), 'expires_at' => now()->addDay(), 'revoked_at' => now(), 'invited_by' => $owner->id],
        ]);

        $html = $this->actingAs($owner)->get(route('teams.show', $team))->assertOk()->getContent();

        foreach ([['guest@example.com', 'pending'], ['expired@example.com', 'expired'], ['accepted@example.com', 'accepted'], ['revoked@example.com', 'revoked']] as [$email, $status]) {
            expect($html)->toMatch('/data-invitation-row="[0-9]+"[^>]*data-invitation-status="'.$status.'"(?:(?!data-invitation-row).)*?'.preg_quote($email, '/').'/s');
        }
    });

    it('has resend and revoke ability buttons, disabled with the reason where denied', function () {
        [$team, $admin, $adminInvite] = manageTeamAs('admin', 'admin');
        $memberInvite = app(TeamService::class)->invite($team, 'm@example.com', $team->owner, 'member');

        $html = $this->actingAs($admin)->get(route('teams.show', $team))->getContent();

        expectEnabled(controlFor($html, 'resendInvitation', "invitation:{$memberInvite->id}"));
        expectEnabled(controlFor($html, 'revokeInvitation', "invitation:{$memberInvite->id}"));
        expectDisabledWith(controlFor($html, 'resendInvitation', "invitation:{$adminInvite->id}"), DenialReason::AdminsManagedByOwner);
        expectDisabledWith(controlFor($html, 'revokeInvitation', "invitation:{$adminInvite->id}"), DenialReason::AdminsManagedByOwner);
    });

    it('offers no controls on an accepted invitation, and hides the list from members and viewers', function (string $role) {
        [$team, $user, $invitation] = manageTeamAs($role);

        $html = $this->actingAs($user)->get(route('teams.show', $team))->getContent();

        expect($html)->not->toContain('guest@example.com')->not->toContain('data-invitation-row');
    })->with(['member', 'viewer']);

    it('does not offer resend or revoke on an accepted invitation', function () {
        [$team, $owner, $invitation] = manageTeamAs('owner');
        $invitation->forceFill(['accepted_at' => now()])->save();

        $html = $this->actingAs($owner)->get(route('teams.show', $team))->getContent();

        expect(controlsIn($html, 'resendInvitation'))->toBe([])->and(controlsIn($html, 'revokeInvitation'))->toBe([]);
    });
});

describe('statuses', function () {
    it('names pending, expired, accepted, revoked and declined, with precedence', function () {
        expect(Invitation::factory()->make()->status())->toBe('pending')
            ->and(Invitation::factory()->expired()->make()->status())->toBe('expired')
            ->and(Invitation::factory()->accepted()->make()->status())->toBe('accepted')
            ->and(Invitation::factory()->make(['revoked_at' => now()])->status())->toBe('revoked')
            ->and(Invitation::factory()->make(['declined_at' => now()])->status())->toBe('declined')
            ->and(Invitation::factory()->expired()->make(['revoked_at' => now()])->status())->toBe('revoked');
    });
});
