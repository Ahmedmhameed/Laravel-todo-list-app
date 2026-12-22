<?php

use App\Exceptions\LastOwnerException;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

/**
 * P2-03 (Q5, Q18, Q22, Q29): role change, removal, leave and ownership transfer on the team page.
 * Adding people is not here: it goes through invitations (P2-04, Q6).
 */
beforeEach(fn () => Notification::fake());

describe('change role', function () {
    dataset('role changes', [
        'owner makes an admin a member' => ['owner', 'admin2', 'member', true],
        'owner makes an admin a viewer' => ['owner', 'admin2', 'viewer', true],
        'owner makes a member an admin' => ['owner', 'member2', 'admin', true],
        'owner makes a viewer a member' => ['owner', 'viewer', 'member', true],
        'owner makes a member a viewer' => ['owner', 'member', 'viewer', true],
        'admin makes a member a viewer' => ['admin', 'member', 'viewer', true],
        'admin makes a viewer a member' => ['admin', 'viewer', 'member', true],
        'admin cannot make an admin' => ['admin', 'member', 'admin', false],
        'admin cannot change another admin' => ['admin', 'admin2', 'member', false],
        'admin cannot change the owner' => ['admin', 'owner', 'member', false],
        'admin cannot change themself' => ['admin', 'admin', 'member', false],
        'owner cannot change themself' => ['owner', 'owner', 'member', false],
        'member cannot change a viewer' => ['member', 'viewer', 'member', false],
        'member cannot change a member' => ['member', 'member2', 'viewer', false],
        'viewer cannot change a member' => ['viewer', 'member', 'viewer', false],
    ]);

    it('applies the role rules through the route', function (string $actor, string $target, string $newRole, bool $allowed) {
        $roster = roster();
        $before = roleOf($roster['team'], $roster[$target]);

        $response = $this->actingAs($roster[$actor])->patch(route('teams.members.update', [$roster['team'], $roster[$target]->id]), ['role' => $newRole]);

        if ($allowed) {
            $response->assertRedirect()->assertSessionHas('status');
            expect(roleOf($roster['team'], $roster[$target]))->toBe($newRole);
        } else {
            $response->assertForbidden();
            expect(roleOf($roster['team'], $roster[$target]))->toBe($before);
        }
    })->with('role changes');

    it('refuses to set the owner role or an unknown role, which only a transfer does', function (string $role) {
        $roster = roster();

        $this->actingAs($roster['owner'])->patch(route('teams.members.update', [$roster['team'], $roster['member']->id]), ['role' => $role])->assertSessionHasErrors('role');

        expect(roleOf($roster['team'], $roster['member']))->toBe('member');
    })->with(['owner', 'superuser', '']);

    it('keeps the team owner and a sole owner in place', function () {
        $roster = roster();

        foreach (['admin', 'member', 'viewer'] as $actor) {
            $this->actingAs($roster[$actor])->patch(route('teams.members.update', [$roster['team'], $roster['owner']->id]), ['role' => 'viewer'])->assertForbidden();
        }

        $this->actingAs($roster['owner'])->patch(route('teams.members.update', [$roster['team'], $roster['owner']->id]), ['role' => 'admin'])->assertForbidden();

        expect(roleOf($roster['team'], $roster['owner']))->toBe('owner')->and($roster['team']->fresh()->owner_id)->toBe($roster['owner']->id);
    });

    it('lets an owner demote a co-owner and hands the recorded ownership on when that was the recorded owner', function () {
        $roster = roster();
        teamWithMember('owner', $roster['team'], $roster['admin']);

        $this->actingAs($roster['admin'])->patch(route('teams.members.update', [$roster['team'], $roster['owner']->id]), ['role' => 'member'])->assertRedirect();

        expect(roleOf($roster['team'], $roster['owner']))->toBe('member')->and($roster['team']->fresh()->owner_id)->toBe($roster['admin']->id);
    });

    it('shows the last-owner guard as a message, not an error page, if the service refuses', function () {
        $roster = roster();
        $this->partialMock(TeamService::class, fn ($mock) => $mock->shouldReceive('updateMemberRole')->andThrow(new LastOwnerException));

        $this->actingAs($roster['owner'])->patch(route('teams.members.update', [$roster['team'], $roster['member']->id]), ['role' => 'viewer'])
            ->assertRedirect()->assertSessionHasErrors('role');
    });

    it('answers 404 to non-members and for a person who is not in the team', function () {
        $roster = roster();

        $this->actingAs(User::factory()->create())->patch(route('teams.members.update', [$roster['team'], $roster['member']->id]), ['role' => 'viewer'])->assertNotFound();
        $this->actingAs($roster['owner'])->patch(route('teams.members.update', [$roster['team'], User::factory()->create()->id]), ['role' => 'viewer'])->assertNotFound();
    });
});

describe('remove member', function () {
    dataset('removals', [
        'owner removes an admin' => ['owner', 'admin2', true],
        'owner removes a member' => ['owner', 'member', true],
        'owner removes a viewer' => ['owner', 'viewer', true],
        'admin removes a member' => ['admin', 'member', true],
        'admin removes a viewer' => ['admin', 'viewer', true],
        'admin cannot remove an admin' => ['admin', 'admin2', false],
        'admin cannot remove the owner' => ['admin', 'owner', false],
        'admin cannot remove themself' => ['admin', 'admin', false],
        'owner cannot remove themself' => ['owner', 'owner', false],
        'member cannot remove a viewer' => ['member', 'viewer', false],
        'viewer cannot remove a member' => ['viewer', 'member', false],
    ]);

    it('applies the removal rules through the route', function (string $actor, string $target, bool $allowed) {
        $roster = roster();

        $response = $this->actingAs($roster[$actor])->delete(route('teams.members.destroy', [$roster['team'], $roster[$target]->id]));

        if ($allowed) {
            $response->assertRedirect()->assertSessionHas('status');
            expect(roleOf($roster['team'], $roster[$target]))->toBeNull();
        } else {
            $response->assertForbidden();
            expect(roleOf($roster['team'], $roster[$target]))->not->toBeNull();
        }
    })->with('removals');

    it('cancels their project memberships and assignments in this team only and keeps the tasks (Q18, P1-11)', function () {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);
        projectWithMember('member', $project, $roster['member']);
        $task = projectTask($project, $roster['owner']);
        $task->assignees()->attach($roster['member']->id, ['assigned_by' => $roster['owner']->id, 'assigned_at' => now()]);
        $independent = Task::factory()->personal()->create(['user_id' => $roster['owner']->id]);
        $independent->assignees()->attach($roster['member']->id, ['assigned_by' => $roster['owner']->id, 'assigned_at' => now()]);

        $this->actingAs($roster['admin'])->delete(route('teams.members.destroy', [$roster['team'], $roster['member']->id]))->assertRedirect();

        expect(DB::table('project_members')->where('user_id', $roster['member']->id)->count())->toBe(0)
            ->and(DB::table('task_assignments')->where('task_id', $task->id)->count())->toBe(0)
            ->and(DB::table('task_assignments')->where('task_id', $independent->id)->count())->toBe(1)
            ->and(Task::find($task->id))->not->toBeNull();
    });

    it('hands the recorded ownership to another owner when the recorded owner is removed by a co-owner', function () {
        $roster = roster();
        teamWithMember('owner', $roster['team'], $roster['admin']);

        $this->actingAs($roster['admin'])->delete(route('teams.members.destroy', [$roster['team'], $roster['owner']->id]))->assertRedirect();

        expect($roster['team']->fresh()->owner_id)->toBe($roster['admin']->id)->and(roleOf($roster['team'], $roster['owner']))->toBeNull();
    });

    it('never removes the only owner, whoever asks', function (string $actor) {
        $roster = roster();

        $this->actingAs($roster[$actor])->delete(route('teams.members.destroy', [$roster['team'], $roster['owner']->id]))->assertForbidden();

        expect(roleOf($roster['team'], $roster['owner']))->toBe('owner')->and($roster['team']->fresh()->owner_id)->toBe($roster['owner']->id);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('shows the last-owner guard as a message, not an error page, if the service refuses', function () {
        $roster = roster();
        $this->partialMock(TeamService::class, fn ($mock) => $mock->shouldReceive('removeMember')->andThrow(new LastOwnerException));

        $this->actingAs($roster['owner'])->delete(route('teams.members.destroy', [$roster['team'], $roster['member']->id]))
            ->assertRedirect()->assertSessionHasErrors('member');
    });

    it('answers 404 to non-members and for a person who is not in the team', function () {
        $roster = roster();

        $this->actingAs(User::factory()->create())->delete(route('teams.members.destroy', [$roster['team'], $roster['member']->id]))->assertNotFound();
        $this->actingAs($roster['owner'])->delete(route('teams.members.destroy', [$roster['team'], User::factory()->create()->id]))->assertNotFound();
    });
});

describe('leave', function () {
    it('lets admins, members and viewers leave and takes their access away', function (string $role) {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);
        projectWithMember('member', $project, $roster[$role]);

        $this->actingAs($roster[$role])->post(route('teams.leave', $roster['team']))->assertRedirect(route('teams.index'))->assertSessionHas('status');

        expect(roleOf($roster['team'], $roster[$role]))->toBeNull()
            ->and(DB::table('project_members')->where('user_id', $roster[$role]->id)->count())->toBe(0);
        $this->actingAs($roster[$role])->get(route('teams.show', $roster['team']))->assertNotFound();
    })->with(['admin', 'member', 'viewer']);

    it('refuses the owner, who must transfer first, and changes nothing', function () {
        $roster = roster();

        $this->actingAs($roster['owner'])->post(route('teams.leave', $roster['team']))->assertForbidden();

        expect(roleOf($roster['team'], $roster['owner']))->toBe('owner');
    });

    it('lets the old owner leave after a transfer', function () {
        $roster = roster();
        $this->actingAs($roster['owner'])->post(route('teams.transfer', $roster['team']), ['user_id' => $roster['member']->id, 'current_password' => 'password'])->assertRedirect();

        $this->actingAs($roster['owner'])->post(route('teams.leave', $roster['team']))->assertRedirect(route('teams.index'));

        expect(roleOf($roster['team'], $roster['owner']))->toBeNull()->and($roster['team']->fresh()->owner_id)->toBe($roster['member']->id);
    });

    it('answers 404 to non-members', function () {
        $this->actingAs(User::factory()->create())->post(route('teams.leave', roster()['team']))->assertNotFound();
    });
});

describe('transfer ownership', function () {
    it('hands the team to an existing member and makes the old owner an admin', function (string $target) {
        $roster = roster();

        $this->actingAs($roster['owner'])->post(route('teams.transfer', $roster['team']), ['user_id' => $roster[$target]->id, 'current_password' => 'password'])->assertRedirect()->assertSessionHas('status');

        expect($roster['team']->fresh()->owner_id)->toBe($roster[$target]->id)
            ->and(roleOf($roster['team'], $roster[$target]))->toBe('owner')
            ->and(roleOf($roster['team'], $roster['owner']))->toBe('admin');
    })->with(['admin', 'member', 'viewer']);

    it('is owner only', function (string $actor) {
        $roster = roster();

        $this->actingAs($roster[$actor])->post(route('teams.transfer', $roster['team']), ['user_id' => $roster['member2']->id, 'current_password' => 'password'])->assertForbidden();

        expect($roster['team']->fresh()->owner_id)->toBe($roster['owner']->id);
    })->with(['admin', 'member', 'viewer']);

    it('refuses a target who is not a member, or the owner themself, and changes nothing', function () {
        $roster = roster();

        $this->actingAs($roster['owner'])->post(route('teams.transfer', $roster['team']), ['user_id' => User::factory()->create()->id, 'current_password' => 'password'])->assertSessionHasErrors('user_id');
        $this->actingAs($roster['owner'])->post(route('teams.transfer', $roster['team']), ['user_id' => $roster['owner']->id, 'current_password' => 'password'])->assertForbidden();
        $this->actingAs($roster['owner'])->post(route('teams.transfer', $roster['team']), ['current_password' => 'password'])->assertSessionHasErrors('user_id');

        expect($roster['team']->fresh()->owner_id)->toBe($roster['owner']->id)->and(roleOf($roster['team'], $roster['owner']))->toBe('owner');
    });

    it('answers 404 to non-members', function () {
        $roster = roster();

        $this->actingAs(User::factory()->create())->post(route('teams.transfer', $roster['team']), ['user_id' => $roster['member']->id, 'current_password' => 'password'])->assertNotFound();
    });
});

describe('archived team (Q27)', function () {
    it('refuses every member action for every role and changes nothing', function (string $actor) {
        $roster = roster(archived: true);
        $team = $roster['team'];
        $me = $roster[$actor];
        $before = DB::table('team_members')->where('team_id', $team->id)->pluck('role', 'user_id')->all();

        $this->actingAs($me)->patch(route('teams.members.update', [$team, $roster['member2']->id]), ['role' => 'viewer'])->assertForbidden();
        $this->actingAs($me)->delete(route('teams.members.destroy', [$team, $roster['member2']->id]))->assertForbidden();
        $this->actingAs($me)->post(route('teams.leave', $team))->assertForbidden();
        $this->actingAs($me)->post(route('teams.transfer', $team), ['user_id' => $roster['member2']->id, 'current_password' => 'password'])->assertForbidden();

        expect(DB::table('team_members')->where('team_id', $team->id)->pluck('role', 'user_id')->all())->toBe($before)
            ->and($team->fresh()->owner_id)->toBe($roster['owner']->id);
    })->with(['owner', 'admin', 'member', 'viewer']);
});

describe('team floor (Q29)', function () {
    it('keeps viewer access to every project of the team for every role', function (string $role) {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);

        $this->actingAs($roster[$role])->get(route('projects.show', $project))->assertOk();
    })->with(['admin', 'member', 'viewer']);

    it('keeps access after a role change to viewer, and ends it only when the member leaves the team', function () {
        $roster = roster();
        $project = Project::factory()->create(['team_id' => $roster['team']->id]);

        $this->actingAs($roster['owner'])->patch(route('teams.members.update', [$roster['team'], $roster['member']->id]), ['role' => 'viewer'])->assertRedirect();
        $this->actingAs($roster['member'])->get(route('projects.show', $project))->assertOk();

        $this->actingAs($roster['owner'])->delete(route('teams.members.destroy', [$roster['team'], $roster['member']->id]))->assertRedirect();
        $this->actingAs($roster['member'])->get(route('projects.show', $project))->assertNotFound();
    });
});

describe('adding people', function () {
    it('has no direct add-member route: people join through invitations (P2-04)', function () {
        $roster = roster();

        foreach ([['post', "teams/{$roster['team']->id}/members"], ['put', "teams/{$roster['team']->id}/members"]] as [$method, $uri]) {
            expect($this->actingAs($roster['owner'])->{$method}($uri, ['email' => 'new@example.com', 'role' => 'member'])->status())->toBeIn([404, 405]);
        }

        expect(Route::has('teams.members.store'))->toBeFalse()->and(DB::table('team_members')->where('team_id', $roster['team']->id)->count())->toBe(6);
    });
});
