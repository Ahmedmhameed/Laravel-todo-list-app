<?php

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

/**
 * P2-03: the members list on the team page and its controls (Q26). Every action is an
 * ability button, so a person without the right sees it disabled with the reason.
 */
beforeEach(fn () => Notification::fake());

describe('team page', function () {
    /**
     * The reason a person with `$actorRole` has for not acting on `$targetRole`, or null when allowed.
     */
    function memberActionReason(string $actorRole, string $targetRole, bool $self, bool $archived): ?DenialReason
    {
        return match (true) {
            $archived => DenialReason::TeamArchived,
            ! in_array($actorRole, ['owner', 'admin'], true) => DenialReason::NeedsManager,
            $self => DenialReason::CannotActOnSelf,
            $actorRole === 'owner' => null,
            in_array($targetRole, ['member', 'viewer'], true) => null,
            $targetRole === 'owner' => DenialReason::OwnerIsProtected,
            default => DenialReason::AdminsManagedByOwner,
        };
    }

    it('lists every member with the role of each', function () {
        $roster = roster();

        $html = $this->actingAs($roster['viewer'])->get(route('teams.show', $roster['team']))->assertOk()->getContent();

        foreach (['owner' => 'owner', 'admin' => 'admin', 'admin2' => 'admin', 'member' => 'member', 'member2' => 'member', 'viewer' => 'viewer'] as $key => $role) {
            expect($html)->toContain('data-member-row="'.$roster[$key]->id.'"')->toContain('data-member-role="'.$role.'"')->toContain(e($roster[$key]->name));
        }
    });

    it('renders role change, remove and transfer for every member, enabled or disabled with the reason', function (string $actor, bool $archived) {
        $roster = roster($archived);
        $html = $this->actingAs($roster[$actor])->get(route('teams.show', $roster['team']))->assertOk()->getContent();
        $actorRole = str_replace('2', '', $actor);

        foreach (['owner', 'admin', 'admin2', 'member', 'member2', 'viewer'] as $target) {
            $targetRole = str_replace('2', '', $target);
            $key = 'member:'.$roster[$target]->id;
            $reason = memberActionReason($actorRole, $targetRole, $actor === $target, $archived);

            foreach (['changeRole', 'removeMember'] as $ability) {
                $control = controlFor($html, $ability, $key);
                $reason === null ? expectEnabled($control) : expectDisabledWith($control, $reason);
            }

            if ($actor !== $target) {
                $transfer = controlFor($html, 'transferOwnership', $key);
                $expected = match (true) {
                    $archived => DenialReason::TeamArchived,
                    $actorRole !== 'owner' => DenialReason::OwnerOnly,
                    default => null,
                };
                $expected === null ? expectEnabled($transfer) : expectDisabledWith($transfer, $expected);
            }
        }

        expect(collect(controlsIn($html, 'transferOwnership'))->pluck('target')->all())->not->toContain('member:'.$roster[$actor]->id);
    })->with(['owner', 'admin', 'member', 'viewer'])->with([false, true]);

    it('renders leave for the current user: enabled except for the owner and on an archived team', function (string $actor, bool $archived) {
        $roster = roster($archived);
        $html = $this->actingAs($roster[$actor])->get(route('teams.show', $roster['team']))->assertOk()->getContent();

        $leave = controlFor($html, 'leave', "team:{$roster['team']->id}");

        match (true) {
            $archived => expectDisabledWith($leave, DenialReason::TeamArchived),
            $actor === 'owner' => expectDisabledWith($leave, DenialReason::OwnerMustTransfer),
            default => expectEnabled($leave),
        };
    })->with(['owner', 'admin', 'member', 'viewer'])->with([false, true]);

    it('offers the admin role only to the owner', function () {
        $roster = roster();

        $asOwner = $this->actingAs($roster['owner'])->get(route('teams.show', $roster['team']))->getContent();
        $asAdmin = $this->actingAs($roster['admin'])->get(route('teams.show', $roster['team']))->getContent();

        expect($asOwner)->not->toContain('<option value="admin" disabled')
            ->and($asAdmin)->toContain('<option value="admin" disabled');
    });

    it('answers 404 to non-members and shows no member controls for teams they cannot load', function () {
        $roster = roster();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('teams.show', $roster['team']))->assertNotFound();

        $html = $this->actingAs($stranger)->get(route('teams.index'))->assertOk()->getContent();

        foreach (['changeRole', 'removeMember', 'transferOwnership', 'leave'] as $ability) {
            expect(controlsIn($html, $ability))->toBeEmpty();
        }
    });

    it('treats a recorded owner without a membership row as owner', function () {
        $team = Team::factory()->create();
        teamWithMember('member', $team);

        $html = $this->actingAs($team->owner)->get(route('teams.show', $team))->assertOk()->getContent();

        expect($html)->toContain('data-member-row="'.$team->owner_id.'"')->toContain('data-member-role="owner"');
        expect(MemberRole::Owner->value)->toBe('owner');
    });

    it('offers no way to keep one member out of one project from the team page, and the only project member routes are the P2-18 role overrides (G12)', function () {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);

        $html = $this->actingAs($roster['owner'])->get(route('teams.show', $roster['team']))->assertOk()->getContent();

        expect($html)->not->toContain('exclude')->not->toContain('Exclude');
        expect(collect(Route::getRoutes()->getRoutes())->map->uri()->filter(fn (string $uri): bool => str_contains($uri, 'members') && str_contains($uri, 'projects'))->values()->all())
            ->toBe(['projects/{project}/members/{member}', 'projects/{project}/members/{member}']);
    });
});
