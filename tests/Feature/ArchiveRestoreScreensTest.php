<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;

/**
 * P2-16 (Q24, Q27): the archive and restore screens. Archive is one button on an active team
 * or project, restore replaces it on an archived one. Owners and admins only, through the
 * existing abilities.
 */
function isManager(string $role): bool
{
    return in_array($role, ['owner', 'admin'], true);
}

describe('team routes', function () {
    it('lets owners and admins archive and restore, and refuses members and viewers', function (string $role) {
        [$team, $user] = teamWithMember($role);

        $archive = $this->actingAs($user)->post(route('teams.archive', $team));

        if (isManager($role)) {
            $archive->assertRedirect()->assertSessionHas('status');
            expect($team->fresh()->isArchived())->toBeTrue();
            $this->actingAs($user)->post(route('teams.restore', $team))->assertRedirect()->assertSessionHas('status');
            expect($team->fresh()->isArchived())->toBeFalse();
        } else {
            $archive->assertForbidden();
            expect($team->fresh()->isArchived())->toBeFalse();

            $team->forceFill(['archived_at' => now()])->save();
            $this->actingAs($user)->post(route('teams.restore', $team))->assertForbidden();
            expect($team->fresh()->isArchived())->toBeTrue();
        }
    })->with('roles');

    it('refuses to archive an archived team and to restore an active one', function () {
        [$team, $owner] = teamWithMember('owner');

        $this->actingAs($owner)->post(route('teams.restore', $team))->assertForbidden();
        $this->actingAs($owner)->post(route('teams.archive', $team))->assertRedirect();
        $archivedAt = $team->fresh()->archived_at;
        $this->actingAs($owner)->post(route('teams.archive', $team))->assertForbidden();

        expect($team->fresh()->archived_at->equalTo($archivedAt))->toBeTrue();
    });

    it('keeps projects archived on their own archived when the team is restored (P1-15)', function () {
        [$team, $owner] = teamWithMember('owner');
        $own = Project::factory()->archived()->create(['team_id' => $team->id]);
        $other = Project::factory()->create(['team_id' => $team->id]);

        $this->actingAs($owner)->post(route('teams.archive', $team))->assertRedirect();

        expect($own->fresh()->isArchived())->toBeTrue()->and($other->fresh()->isArchived())->toBeTrue()->and($other->fresh()->isArchivedItself())->toBeFalse();

        $this->actingAs($owner)->post(route('teams.restore', $team))->assertRedirect();

        expect($own->fresh()->isArchivedItself())->toBeTrue()->and($own->fresh()->isArchived())->toBeTrue()
            ->and($other->fresh()->isArchived())->toBeFalse();
    });

    it('answers 404 to non-members and changes nothing', function (string $route) {
        $team = Team::factory()->create(['archived_at' => $route === 'teams.restore' ? now() : null]);

        $this->actingAs(User::factory()->create())->post(route($route, $team))->assertNotFound();

        expect($team->fresh()->isArchived())->toBe($route === 'teams.restore');
    })->with(['teams.archive', 'teams.restore']);
});

describe('project routes', function () {
    it('lets owners and admins archive and restore, and refuses members and viewers', function (string $role) {
        [$project, $user] = projectWithMember($role);

        $archive = $this->actingAs($user)->post(route('projects.archive', $project));

        if (isManager($role)) {
            $archive->assertRedirect()->assertSessionHas('status');
            expect($project->fresh()->isArchived())->toBeTrue();
            $this->actingAs($user)->post(route('projects.restore', $project))->assertRedirect()->assertSessionHas('status');
            expect($project->fresh()->isArchived())->toBeFalse();
        } else {
            $archive->assertForbidden();
            expect($project->fresh()->isArchived())->toBeFalse();

            $project->forceFill(['archived_at' => now()])->save();
            $this->actingAs($user)->post(route('projects.restore', $project))->assertForbidden();
            expect($project->fresh()->isArchived())->toBeTrue();
        }
    })->with('roles');

    it('refuses to restore a project while its team is archived', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create(['team_id' => $team->id]));

        $this->actingAs($owner)->post(route('projects.restore', $project))->assertForbidden();

        expect($project->fresh()->isArchivedItself())->toBeTrue();
    });

    it('answers 404 to non-members and changes nothing', function (string $route) {
        $project = Project::factory()->create(['archived_at' => $route === 'projects.restore' ? now() : null]);

        $this->actingAs(User::factory()->create())->post(route($route, $project))->assertNotFound();

        expect($project->fresh()->isArchivedItself())->toBe($route === 'projects.restore');
    })->with(['projects.archive', 'projects.restore']);
});

describe('team page', function () {
    it('shows a single archive button on an active team, enabled for owners and admins', function (string $role) {
        [$team, $user] = teamWithMember($role);

        $html = $this->actingAs($user)->get(route('teams.show', $team))->assertOk()->getContent();

        $archive = controlFor($html, 'archive', "team:{$team->id}");
        isManager($role) ? expectEnabled($archive) : expectDisabledWith($archive, DenialReason::NeedsManager);
        expect(controlsIn($html, 'restore'))->toBeEmpty()
            ->and($html)->not->toContain('data-archived-banner');
    })->with('roles');

    it('shows the archived banner with the reason and who can restore, and restore instead of archive', function (string $role) {
        [$team, $user] = teamWithMember($role, Team::factory()->create(['archived_at' => now()]));

        $html = $this->actingAs($user)->get(route('teams.show', $team))->assertOk()->getContent();

        expect($html)->toContain('data-archived-banner="team"')
            ->toContain(e(DenialReason::TeamArchived->message()))
            ->toContain('Only owners and admins can restore it.');

        $restore = controlFor($html, 'restore', "team:{$team->id}");
        isManager($role) ? expectEnabled($restore) : expectDisabledWith($restore, DenialReason::NeedsManager);
        expect(controlsIn($html, 'archive'))->toBeEmpty();
    })->with('roles');

    it('shows the archive control on each card of the teams page, and restore on an archived one', function (string $role) {
        [$active, $user] = teamWithMember($role);
        [$archived] = teamWithMember($role, Team::factory()->create(['archived_at' => now()]), $user);

        $html = $this->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();

        $archive = controlFor($html, 'archive', "team:{$active->id}");
        $restore = controlFor($html, 'restore', "team:{$archived->id}");

        isManager($role) ? expectEnabled($archive) : expectDisabledWith($archive, DenialReason::NeedsManager);
        isManager($role) ? expectEnabled($restore) : expectDisabledWith($restore, DenialReason::NeedsManager);
        expect(collect(controlsIn($html, 'archive'))->pluck('target')->all())->toBe(["team:{$active->id}"])
            ->and(collect(controlsIn($html, 'restore'))->pluck('target')->all())->toBe(["team:{$archived->id}"]);
    })->with('roles');
});

describe('project page', function () {
    it('shows a single archive button on an active project', function (string $role) {
        [$project, $user] = projectWithMember($role);

        $html = $this->actingAs($user)->get(route('projects.show', $project))->assertOk()->getContent();

        $archive = controlFor($html, 'archive', "project:{$project->id}");
        isManager($role) ? expectEnabled($archive) : expectDisabledWith($archive, DenialReason::NeedsManager);
        expect(controlsIn($html, 'restore'))->toBeEmpty()->and($html)->not->toContain('data-archived-banner');
    })->with('roles');

    it('shows the archived banner and restore on an archived project', function (string $role) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

        $html = $this->actingAs($user)->get(route('projects.show', $project))->assertOk()->getContent();

        expect($html)->toContain('data-archived-banner="project"')
            ->toContain(e(DenialReason::ProjectArchived->message()))
            ->toContain('Only owners and admins can restore it.');

        $restore = controlFor($html, 'restore', "project:{$project->id}");
        isManager($role) ? expectEnabled($restore) : expectDisabledWith($restore, DenialReason::NeedsManager);
        expect(controlsIn($html, 'archive'))->toBeEmpty();
    })->with('roles');

    it('names the team as the reason when a project is archived by its team, and offers no restore', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $owner] = projectWithMember('owner', Project::factory()->create(['team_id' => $team->id]));

        $html = $this->actingAs($owner)->get(route('projects.show', $project))->assertOk()->getContent();

        expect($html)->toContain('data-archived-banner="project"')->toContain(e(DenialReason::ProjectTeamArchived->message()));
        expectDisabledWith(controlFor($html, 'restore', "project:{$project->id}"), DenialReason::ProjectTeamArchived);
    });

    it('shows archive and restore on the project cards', function () {
        [$active, $owner] = projectWithMember('owner');
        [$archived] = projectWithMember('owner', Project::factory()->archived()->create(), $owner);

        $html = $this->actingAs($owner)->get(route('projects.index'))->assertOk()->getContent();

        expectEnabled(controlFor($html, 'archive', "project:{$active->id}"));
        expectEnabled(controlFor($html, 'restore', "project:{$archived->id}"));
    });
});

describe('non-members', function () {
    it('get 404 on the pages and see no lifecycle controls for records they cannot load', function () {
        $team = Team::factory()->create();
        $project = Project::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('teams.show', $team))->assertNotFound();
        $this->actingAs($stranger)->get(route('projects.show', $project))->assertNotFound();

        foreach (['teams.index', 'projects.index'] as $route) {
            $html = $this->actingAs($stranger)->get(route($route))->assertOk()->getContent();

            expect(controlsIn($html, 'archive'))->toBeEmpty()->and(controlsIn($html, 'restore'))->toBeEmpty();
        }
    });
});
