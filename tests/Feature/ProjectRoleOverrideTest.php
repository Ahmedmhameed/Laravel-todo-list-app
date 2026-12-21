<?php

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * P2-18 (Q3, Q17, Q29, G12): project role overrides on top of the team default.
 */

/**
 * A team with one person per role, a plain member to act on, and a project created by the
 * team owner (who keeps the project owner role through their own row).
 *
 * @return array{team: Team, project: Project, owner: User, admin: User, member: User, viewer: User, target: User}
 */
function overrideWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    [, $target] = teamWithMember('member', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    ProjectMember::create(['project_id' => $project->id, 'user_id' => $owner->id, 'role' => 'owner']);

    return compact('team', 'project', 'owner', 'admin', 'member', 'viewer', 'target');
}

function setProjectRole(User $actor, Project $project, User $target, string $role)
{
    return test()->actingAs($actor)->patch(route('projects.members.update', [$project, $target->id]), ['role' => $role]);
}

function removeProjectOverride(User $actor, Project $project, User $target)
{
    return test()->actingAs($actor)->delete(route('projects.members.destroy', [$project, $target->id]));
}

function projectRoleOf(Project $project, User $user): ?MemberRole
{
    return Project::find($project->id)->roleFor($user);
}

describe('who may set which role', function () {
    it('lets the project owner set admin, member and viewer', function (string $role) {
        $w = overrideWorld();

        setProjectRole($w['owner'], $w['project'], $w['target'], $role)->assertSessionHasNoErrors()->assertRedirect();

        expect(projectRoleOf($w['project'], $w['target']))->toBe(MemberRole::from($role))
            ->and(ProjectMember::where('user_id', $w['target']->id)->value('role'))->toBe($role);
    })->with(['admin', 'member', 'viewer']);

    it('lets an admin set member and viewer', function (string $role) {
        $w = overrideWorld();

        setProjectRole($w['admin'], $w['project'], $w['target'], $role)->assertSessionHasNoErrors();

        expect(projectRoleOf($w['project'], $w['target']))->toBe(MemberRole::from($role));
    })->with(['member', 'viewer']);

    it('refuses an admin who sets someone admin', function () {
        $w = overrideWorld();

        setProjectRole($w['admin'], $w['project'], $w['target'], 'admin')->assertForbidden();

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse();
    });

    it('refuses members and viewers', function (string $actor) {
        $w = overrideWorld();

        setProjectRole($w[$actor], $w['project'], $w['target'], 'viewer')->assertForbidden();
        removeProjectOverride($w[$actor], $w['project'], $w['target'])->assertForbidden();

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse();
    })->with(['member', 'viewer']);

    it('does not let anyone assign the owner role', function (string $actor) {
        $w = overrideWorld();

        setProjectRole($w[$actor], $w['project'], $w['target'], 'owner')->assertSessionHasErrors('role');
        setProjectRole($w[$actor], $w['project'], $w['target'], 'nobody')->assertSessionHasErrors('role');

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse();
    })->with(['owner', 'admin']);

    it('lets only the project owner change an existing project admin', function () {
        $w = overrideWorld();
        ProjectMember::create(['project_id' => $w['project']->id, 'user_id' => $w['target']->id, 'role' => 'admin']);

        setProjectRole($w['admin'], $w['project'], $w['target'], 'member')->assertForbidden();
        removeProjectOverride($w['admin'], $w['project'], $w['target'])->assertForbidden();
        expect(projectRoleOf($w['project'], $w['target']))->toBe(MemberRole::Admin);

        setProjectRole($w['owner'], $w['project'], $w['target'], 'member')->assertSessionHasNoErrors();
        expect(projectRoleOf($w['project'], $w['target']))->toBe(MemberRole::Member);
    });

    it('treats a team admin as a project admin the same way', function () {
        $w = overrideWorld();
        [, $otherAdmin] = teamWithMember('admin', $w['team']);

        setProjectRole($w['admin'], $w['project'], $otherAdmin, 'viewer')->assertForbidden();
        setProjectRole($w['owner'], $w['project'], $otherAdmin, 'viewer')->assertSessionHasNoErrors();
    });

    it('never changes your own role, the project creator or the team owner', function () {
        $w = overrideWorld();
        [, $creator] = teamWithMember('member', $w['team']);
        $project = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $creator->id]);
        ProjectMember::create(['project_id' => $project->id, 'user_id' => $creator->id, 'role' => 'owner']);

        setProjectRole($w['admin'], $w['project'], $w['admin'], 'viewer')->assertForbidden();
        setProjectRole($w['owner'], $w['project'], $w['owner'], 'viewer')->assertForbidden();
        setProjectRole($w['owner'], $project, $creator, 'viewer')->assertForbidden();
        removeProjectOverride($w['owner'], $project, $creator)->assertForbidden();
        setProjectRole($w['admin'], $project, $w['owner'], 'viewer')->assertForbidden();

        expect(projectRoleOf($project, $creator))->toBe(MemberRole::Owner)
            ->and(projectRoleOf($project, $w['owner']))->toBe(MemberRole::Owner);
    });

    it('gives the reason of each denial through the policy', function () {
        $w = overrideWorld();
        $gate = fn (User $user, string $ability, array $args) => Gate::forUser($user)->inspect($ability, [$w['project'], ...$args]);

        expect($gate($w['member'], 'setMemberRole', [$w['target']])->message())->toBe(DenialReason::NeedsManager->message())
            ->and($gate($w['admin'], 'setMemberRole', [$w['target'], 'admin'])->message())->toBe(DenialReason::OnlyProjectOwnerSetsAdmins->message())
            ->and($gate($w['admin'], 'setMemberRole', [$w['admin']])->message())->toBe(DenialReason::OwnProjectRole->message())
            ->and($gate($w['admin'], 'setMemberRole', [$w['owner']])->message())->toBe(DenialReason::ProjectOwnerKeepsRole->message())
            ->and($gate($w['owner'], 'setMemberRole', [User::factory()->create()])->message())->toBe(DenialReason::NotTeamMember->message())
            ->and($gate($w['owner'], 'setMemberRole', [$w['target'], 'viewer'])->allowed())->toBeTrue()
            ->and($gate($w['owner'], 'removeMemberOverride', [$w['target']])->allowed())->toBeTrue();
    });
});

describe('the floor (Q29)', function () {
    it('lets a team member narrowed to viewer still open the project', function (string $teamRole) {
        $w = overrideWorld();
        [, $person] = teamWithMember($teamRole, $w['team']);

        setProjectRole($w['owner'], $w['project'], $person, 'viewer')->assertSessionHasNoErrors();

        $this->actingAs($person)->get(route('projects.show', $w['project']))->assertOk();
        $this->actingAs($person)->get(route('dashboard.project-workspace', $w['project']))->assertOk();
        expect(projectRoleOf($w['project'], $person))->toBe(MemberRole::Viewer);
    })->with(['admin', 'member']);

    it('has no way to narrow below viewer', function (string $role) {
        $w = overrideWorld();

        setProjectRole($w['owner'], $w['project'], $w['target'], $role)->assertSessionHasErrors('role');

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse()
            ->and(projectRoleOf($w['project'], $w['target']))->not->toBeNull();
    })->with(['none', 'guest', 'excluded', '']);

    it('keeps viewer access for every team member whatever the overrides are', function () {
        $w = overrideWorld();
        foreach (['target', 'member', 'viewer', 'admin'] as $key) {
            if ($key !== 'viewer') {
                setProjectRole($w['owner'], $w['project'], $w[$key], 'viewer');
            }
        }

        foreach (['target', 'member', 'viewer', 'admin'] as $key) {
            $this->actingAs($w[$key])->get(route('projects.show', $w['project']))->assertOk();
            expect(projectRoleOf($w['project'], $w[$key]))->not->toBeNull();
        }
    });
});

describe('only team members', function () {
    it('refuses a person outside the team with a clear message', function () {
        $w = overrideWorld();
        $stranger = User::factory()->create();

        setProjectRole($w['owner'], $w['project'], $stranger, 'member')
            ->assertSessionHasErrors(['member' => DenialReason::NotTeamMember->message()]);

        expect(ProjectMember::where('user_id', $stranger->id)->exists())->toBeFalse();
    });

    it('refuses it in the service too, for any caller', function () {
        $w = overrideWorld();

        expect(fn () => app(ProjectService::class)->addMember($w['project'], User::factory()->create(), 'member'))
            ->toThrow(ValidationException::class);
    });

    it('answers 404 for a user id that does not exist', function () {
        $w = overrideWorld();

        $this->actingAs($w['owner'])->patch(route('projects.members.update', [$w['project'], 999999]), ['role' => 'member'])->assertNotFound();
    });

    it('drops the override when the person leaves the team (P1-11)', function () {
        $w = overrideWorld();
        setProjectRole($w['owner'], $w['project'], $w['target'], 'viewer');

        app(TeamService::class)->leave($w['team'], $w['target']);

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse();
    });
});

describe('removing the override', function () {
    it('returns the person to the team default', function (string $teamRole, string $override) {
        $w = overrideWorld();
        [, $person] = teamWithMember($teamRole, $w['team']);
        setProjectRole($w['owner'], $w['project'], $person, $override);

        removeProjectOverride($w['owner'], $w['project'], $person)->assertSessionHasNoErrors()->assertRedirect();

        expect(projectRoleOf($w['project'], $person))->toBe(MemberRole::from($teamRole))
            ->and(ProjectMember::where('user_id', $person->id)->exists())->toBeFalse();
    })->with([['member', 'viewer'], ['viewer', 'member'], ['member', 'admin']]);

    it('lets an admin remove a member or viewer override', function () {
        $w = overrideWorld();
        setProjectRole($w['owner'], $w['project'], $w['target'], 'viewer');

        removeProjectOverride($w['admin'], $w['project'], $w['target'])->assertSessionHasNoErrors();

        expect(projectRoleOf($w['project'], $w['target']))->toBe(MemberRole::Member);
    });

    it('says so when there is no override', function () {
        $w = overrideWorld();

        removeProjectOverride($w['owner'], $w['project'], $w['target'])->assertSessionHasErrors('member');
    });
});

describe('archived projects and teams (Q27)', function () {
    it('refuse every change', function (string $what) {
        $w = overrideWorld();
        setProjectRole($w['owner'], $w['project'], $w['viewer'], 'member');
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();

        foreach (['owner', 'admin'] as $actor) {
            setProjectRole($w[$actor], $w['project'], $w['target'], 'viewer')->assertForbidden();
            removeProjectOverride($w[$actor], $w['project'], $w['viewer'])->assertForbidden();
        }

        expect(ProjectMember::where('user_id', $w['target']->id)->exists())->toBeFalse()
            ->and(ProjectMember::where('user_id', $w['viewer']->id)->value('role'))->toBe('member');
    })->with(['project', 'team']);

    it('shows the archive reason on the controls', function (string $what, DenialReason $reason) {
        $w = overrideWorld();
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'setMemberRole', 'member:'.$w['target']->id), $reason);
    })->with([['project', DenialReason::ProjectArchived], ['team', DenialReason::ProjectTeamArchived]]);
});

describe('non-members', function () {
    it('get 404 on the project and its member routes', function () {
        $w = overrideWorld();
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->get(route('projects.show', $w['project']))->assertNotFound();
        setProjectRole($outsider, $w['project'], $w['target'], 'viewer')->assertNotFound();
        removeProjectOverride($outsider, $w['project'], $w['target'])->assertNotFound();
    });
});

describe('the members list on the project page', function () {
    it('shows from team and overridden', function () {
        $w = overrideWorld();
        setProjectRole($w['owner'], $w['project'], $w['viewer'], 'member');

        $html = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->getContent();

        $row = function (User $user) use ($html): string {
            $from = strpos($html, 'data-member-row="'.$user->id.'"');
            $next = strpos($html, 'data-member-row="', $from + 1);

            return preg_replace('/\s+/', ' ', substr($html, $from, ($next ?: strlen($html)) - $from));
        };
        expect($row($w['viewer']))->toContain('overridden')->not->toContain('from team')
            ->and($row($w['target']))->toContain('from team')->not->toContain('overridden');
        expect(substr_count($html, 'data-role-source="project"'))->toBe(2);
    });

    it('has role controls for owner and admin, disabled with the reason where denied', function () {
        $w = overrideWorld();
        ProjectMember::create(['project_id' => $w['project']->id, 'user_id' => $w['viewer']->id, 'role' => 'admin']);

        $html = $this->actingAs($w['admin'])->get(route('projects.show', $w['project']))->getContent();

        expectEnabled(controlFor($html, 'setMemberRole', 'member:'.$w['target']->id));
        expectDisabledWith(controlFor($html, 'setMemberRole', 'member:'.$w['viewer']->id), DenialReason::OnlyProjectOwnerSetsAdmins);
        expectDisabledWith(controlFor($html, 'setMemberRole', 'member:'.$w['admin']->id), DenialReason::OwnProjectRole);
        expectDisabledWith(controlFor($html, 'setMemberRole', 'member:'.$w['owner']->id), DenialReason::ProjectOwnerKeepsRole);
    });

    it('offers admin in the role list to the project owner only', function () {
        $w = overrideWorld();

        $ownerHtml = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->getContent();
        $adminHtml = $this->actingAs($w['admin'])->get(route('projects.show', $w['project']))->getContent();

        $row = fn (string $html) => substr($html, strpos($html, 'data-member-row="'.$w['target']->id.'"'), 2500);
        $firstSelect = fn (string $html) => substr($row($html), 0, strpos($row($html), '</select>'));

        expect($firstSelect($ownerHtml))->toContain('data-project-role-option="admin"')
            ->and($firstSelect($adminHtml))->not->toContain('data-project-role-option="admin"')
            ->and($firstSelect($adminHtml))->toContain('data-project-role-option="viewer"');
    });

    it('shows no controls to members and viewers', function (string $actor) {
        $w = overrideWorld();

        $html = $this->actingAs($w[$actor])->get(route('projects.show', $w['project']))->assertOk()->getContent();

        expect(controlsIn($html, 'setMemberRole'))->toBe([])->and(controlsIn($html, 'removeMemberOverride'))->toBe([]);
    })->with(['member', 'viewer']);

    it('offers removal only where there is an override to remove', function () {
        $w = overrideWorld();
        setProjectRole($w['owner'], $w['project'], $w['viewer'], 'member');

        $html = $this->actingAs($w['owner'])->get(route('projects.show', $w['project']))->getContent();

        expect(collect(controlsIn($html, 'removeMemberOverride'))->pluck('target')->all())->toContain('member:'.$w['viewer']->id)->not->toContain('member:'.$w['target']->id);
        expectEnabled(controlFor($html, 'removeMemberOverride', 'member:'.$w['viewer']->id));
    });
});
