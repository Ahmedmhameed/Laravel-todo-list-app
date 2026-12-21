<?php

use App\Enums\MemberRole;
use App\Models\Invitation;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;

/**
 * P2-04 (Q6, Q7): accepting and declining. Single use, email must match, expiry, archive,
 * and the membership never loses a higher role.
 */
function pendingInvitation(array $state = [], ?User $for = null): array
{
    $team = $state['team'] ?? Team::factory()->create();
    unset($state['team']);
    $user = $for ?? User::factory()->create();
    $invitation = app(TeamService::class)->invite($team, $state['email'] ?? $user->email, $team->owner, $state['role'] ?? 'member');
    unset($state['email'], $state['role']);

    if ($state !== []) {
        $invitation->forceFill($state)->save();
    }

    return [$invitation, $user, $team];
}

describe('the accept link (Q7)', function () {
    it('shows the invitation to the logged-in user whose email matches', function () {
        [$invitation, $user, $team] = pendingInvitation();

        $this->actingAs($user)->get(route('invitations.show', $invitation->plainToken))->assertOk()
            ->assertSee(e($team->name), false)->assertSee(route('invitations.accept', $invitation), false);
    });

    it('matches the email regardless of case', function () {
        $user = User::factory()->create(['email' => 'Mixed@Example.com']);
        [$invitation] = pendingInvitation(['email' => 'mixed@example.com'], $user);

        $this->actingAs($user)->get(route('invitations.show', $invitation->plainToken))->assertOk();
    });

    it('refuses with a clear message when the account email differs', function () {
        [$invitation] = pendingInvitation(['email' => 'invited@example.com']);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('invitations.show', $invitation->plainToken))
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHas('error', 'This invitation was sent to invited@example.com. Log in or register with that address to accept it.');

        $this->actingAs($stranger)->post(route('invitations.accept', $invitation))->assertNotFound();
        expect($invitation->team->members()->where('users.id', $stranger->id)->exists())->toBeFalse();
    });

    it('sends a guest to the login page, and an unknown token gets 404', function () {
        [$invitation] = pendingInvitation();

        $this->get(route('invitations.show', $invitation->plainToken))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('invitations.show', 'no-such-token'))->assertNotFound();
    });

    it('redirects an unverified user to the verification notice', function () {
        $user = User::factory()->unverified()->create();
        [$invitation] = pendingInvitation([], $user);

        $this->actingAs($user)->get(route('invitations.show', $invitation->plainToken))->assertRedirect(route('verification.notice'));
        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertRedirect(route('verification.notice'));
        expect($invitation->fresh()->accepted_at)->toBeNull();
    });
});

describe('accepting', function () {
    it('adds the membership with the invited role and marks the invitation accepted', function (string $role) {
        [$invitation, $user, $team] = pendingInvitation(['role' => $role]);

        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertRedirect(route('teams.show', $team));

        expect($team->fresh()->roleFor($user))->toBe(MemberRole::from($role))
            ->and($invitation->fresh()->accepted_at)->not->toBeNull();
    })->with(['admin', 'member', 'viewer']);

    it('is single use', function () {
        [$invitation, $user, $team] = pendingInvitation();

        $this->actingAs($user)->post(route('invitations.accept', $invitation));
        $team->members()->detach($user->id);
        $team->forgetRoleCache();

        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertSessionHas('error');
        $this->actingAs($user)->get(route('invitations.show', $invitation->plainToken))->assertSessionHas('error');

        expect($team->members()->where('users.id', $user->id)->exists())->toBeFalse();
    });

    it('refuses declined, revoked and expired invitations', function (array $state) {
        [$invitation, $user, $team] = pendingInvitation($state);

        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertSessionHas('error');
        $this->actingAs($user)->get(route('invitations.show', $invitation->plainToken))->assertSessionHas('error');

        expect($team->members()->where('users.id', $user->id)->exists())->toBeFalse()
            ->and($invitation->fresh()->accepted_at)->toBeNull();
    })->with([
        'declined' => fn () => ['declined_at' => now()],
        'revoked' => fn () => ['revoked_at' => now()],
        'expired' => fn () => ['expires_at' => now()->subSecond()],
    ]);

    it('refuses an archived team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        $user = User::factory()->create();
        $invitation = Invitation::factory()->create(['team_id' => $team->id, 'email' => $user->email, 'role' => 'member']);

        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertSessionHas('error');

        expect($team->members()->where('users.id', $user->id)->exists())->toBeFalse()->and($invitation->fresh()->accepted_at)->toBeNull();
    });

    it('never lowers the role of an existing member, and may raise it', function (string $current, string $invited, string $expected) {
        [$invitation, $user, $team] = pendingInvitation(['role' => $invited]);
        teamWithMember($current, $team, $user);
        $team->forgetRoleCache();

        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertRedirect();

        expect($team->fresh()->roleFor($user))->toBe(MemberRole::from($expected))->and($invitation->fresh()->accepted_at)->not->toBeNull();
    })->with([['admin', 'viewer', 'admin'], ['member', 'viewer', 'member'], ['viewer', 'member', 'member'], ['member', 'admin', 'admin']]);

    it('keeps the owner an owner', function () {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        $invitation = Invitation::factory()->create(['team_id' => $team->id, 'email' => $owner->email, 'role' => 'viewer']);

        $this->actingAs($owner)->post(route('invitations.accept', $invitation))->assertRedirect();

        expect($team->fresh()->roleFor($owner))->toBe(MemberRole::Owner);
    });
});

describe('declining', function () {
    it('marks it declined and cannot be used afterwards', function () {
        [$invitation, $user, $team] = pendingInvitation();

        $this->actingAs($user)->post(route('invitations.decline', $invitation))->assertRedirect(route('dashboard.index'));

        expect($invitation->fresh()->declined_at)->not->toBeNull()->and($team->members()->where('users.id', $user->id)->exists())->toBeFalse();
        $this->actingAs($user)->post(route('invitations.accept', $invitation))->assertSessionHas('error');
    });

    it('answers 404 to another account, so the invited address does not leak', function () {
        [$invitation] = pendingInvitation(['email' => 'someone@example.com']);

        $this->actingAs(User::factory()->create())->post(route('invitations.decline', $invitation))->assertNotFound();

        expect($invitation->fresh()->declined_at)->toBeNull();
    });
});

describe('the dashboard banner', function () {
    it('lists pending invitations for the account email with accept and decline', function () {
        [$invitation, $user, $team] = pendingInvitation();
        pendingInvitation(['email' => 'other@example.com']);
        pendingInvitation(['expires_at' => now()->subDay()], $user);

        $html = $this->actingAs($user)->get(route('dashboard.index'))->assertOk()->getContent();

        expect($html)->toContain('data-invitation-banner')->toContain(e($team->name))
            ->and(substr_count($html, 'data-invitation="'))->toBe(1)
            ->and($html)->toContain(route('invitations.accept', $invitation))->toContain(route('invitations.decline', $invitation))
            ->and($html)->not->toContain('other@example.com');
    });

    it('is absent without pending invitations, and after accepting', function () {
        [$invitation, $user] = pendingInvitation();

        $this->actingAs($user)->post(route('invitations.accept', $invitation));

        $this->actingAs($user)->get(route('dashboard.index'))->assertOk()->assertDontSee('data-invitation-banner', false);
        $this->actingAs(User::factory()->create())->get(route('dashboard.index'))->assertDontSee('data-invitation-banner', false);
    });

    it('shows the refusal message as a flash', function () {
        [$invitation] = pendingInvitation(['email' => 'invited@example.com']);

        $this->actingAs(User::factory()->create())->followingRedirects()->get(route('invitations.show', $invitation->plainToken))
            ->assertSee('data-flash', false)->assertSee('Log in or register with that address');
    });
});
