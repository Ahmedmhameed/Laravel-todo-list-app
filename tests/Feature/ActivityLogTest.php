<?php

use App\Models\ActivityLog;
use App\Models\Checklist;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TeamService;

/**
 * P2-10 (F27, D2, G19): what the activity log records, and who sees it.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User}
 */
function activityWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null, 'title' => 'Design login', 'status' => 'backlog']);
    ActivityLog::query()->delete();

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer');
}

function onlyEntry(string $action): ActivityLog
{
    $rows = ActivityLog::where('action', $action)->get();
    expect($rows)->toHaveCount(1);

    return $rows->first();
}

describe('tasks', function () {
    it('writes one entry for create, with the actor and the scope', function () {
        $w = activityWorld();

        $this->actingAs($w['member'])->post(route('tasks.store'), ['title' => 'Brand new', 'status' => 'backlog', 'priority' => 'medium', 'project_id' => $w['project']->id])->assertSessionHasNoErrors();

        $entry = onlyEntry('task.created');
        expect(ActivityLog::count())->toBe(1)
            ->and($entry->user_id)->toBe($w['member']->id)->and($entry->team_id)->toBe($w['team']->id)->and($entry->project_id)->toBe($w['project']->id)
            ->and($entry->task_id)->toBe(Task::where('title', 'Brand new')->value('id'))->and($entry->properties['title'])->toBe('Brand new');
    });

    it('records a personal task with no team and no project (D2)', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('tasks.store'), ['title' => 'Mine alone', 'status' => 'backlog', 'priority' => 'medium'])->assertSessionHasNoErrors();

        $entry = onlyEntry('task.created');
        expect($entry->team_id)->toBeNull()->and($entry->project_id)->toBeNull()->and($entry->user_id)->toBe($user->id);
    });

    it('writes one entry for an edit, and none when nothing changed', function () {
        $w = activityWorld();
        $form = ['title' => 'Design login', 'status' => 'backlog', 'priority' => $w['task']->priority->value];

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), [...$form, 'priority' => $w['task']->priority->value])->assertSessionHasNoErrors();
        expect(ActivityLog::count())->toBe(0);

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), [...$form, 'title' => 'Design the login'])->assertSessionHasNoErrors();

        $entry = onlyEntry('task.updated');
        expect(ActivityLog::count())->toBe(1)->and($entry->properties['fields'])->toBe(['title'])->and($entry->properties['title'])->toBe('Design the login');
    });

    it('writes one status entry with from and to', function () {
        $w = activityWorld();

        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'completed'])->assertOk();

        $entry = onlyEntry('task.status_changed');
        expect(ActivityLog::count())->toBe(1)->and($entry->properties)->toMatchArray(['from' => 'backlog', 'to' => 'completed', 'title' => 'Design login'])
            ->and($entry->user_id)->toBe($w['member']->id)->and($entry->project_id)->toBe($w['project']->id);
    });

    it('writes nothing when the status does not change', function () {
        $w = activityWorld();

        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'backlog'])->assertOk();

        expect(ActivityLog::count())->toBe(0);
    });

    it('writes an edit and a status entry for one form that changes both', function () {
        $w = activityWorld();

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), ['title' => 'Renamed', 'status' => 'review', 'priority' => $w['task']->priority->value])->assertSessionHasNoErrors();

        expect(ActivityLog::orderBy('id')->pluck('action')->sort()->values()->all())->toBe(['task.status_changed', 'task.updated']);
    });

    it('writes one entry each for delete and restore, the subtasks riding along unrecorded', function () {
        $w = activityWorld();
        Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => $w['task']->id]);

        $this->actingAs($w['owner'])->delete(route('tasks.destroy', $w['task']))->assertRedirect();
        expect(ActivityLog::where('action', 'task.deleted')->count())->toBe(1)->and(ActivityLog::count())->toBe(1);

        $this->actingAs($w['owner'])->post(route('tasks.restore', $w['task']))->assertRedirect();
        expect(ActivityLog::where('action', 'task.restored')->count())->toBe(1)->and(ActivityLog::count())->toBe(2)
            ->and(onlyEntry('task.restored')->task_id)->toBe($w['task']->id);
    });

    it('writes one entry per assignment and per removal', function () {
        $w = activityWorld();
        $form = ['title' => 'Design login', 'status' => 'backlog', 'priority' => $w['task']->priority->value];

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), [...$form, 'assignee_ids' => [$w['admin']->id, $w['viewer']->id]])->assertSessionHasNoErrors();
        expect(ActivityLog::where('action', 'task.assigned')->count())->toBe(2)->and(ActivityLog::count())->toBe(2);

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), [...$form, 'assignee_ids' => [$w['admin']->id]])->assertSessionHasNoErrors();
        $removed = onlyEntry('task.unassigned');
        expect(ActivityLog::count())->toBe(3)->and($removed->properties['assignee'])->toBe($w['viewer']->name);
    });

    it('writes an entry for a comment, by an observer, with the author', function () {
        $w = activityWorld();

        $this->actingAs($w['viewer'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'Looks good'])->assertSessionHasNoErrors();

        $entry = onlyEntry('comment.created');
        expect(ActivityLog::count())->toBe(1)->and($entry->user_id)->toBe($w['viewer']->id)->and($entry->task_id)->toBe($w['task']->id)->and($entry->project_id)->toBe($w['project']->id);
    });

    it('writes nothing for small changes: checklist order, ticks, labels', function () {
        $w = activityWorld();
        $a = Checklist::factory()->create(['task_id' => $w['task']->id, 'order' => 1, 'completed' => false]);
        $b = Checklist::factory()->create(['task_id' => $w['task']->id, 'order' => 2, 'completed' => false]);

        $this->actingAs($w['member'])->post(route('tasks.checklist.move', [$w['task'], $b]), ['direction' => 'up'])->assertSessionHasNoErrors();
        $this->actingAs($w['member'])->post(route('tasks.checklist.toggle', [$w['task'], $a]), ['completed' => 1])->assertSessionHasNoErrors();
        $this->actingAs($w['member'])->post(route('tasks.checklist.store', $w['task']), ['title' => 'New step'])->assertSessionHasNoErrors();

        expect(ActivityLog::count())->toBe(0);
    });

    it('writes nothing for a refused change', function () {
        $w = activityWorld();

        $this->actingAs($w['viewer'])->patchJson(route('tasks.status', $w['task']), ['status' => 'completed'])->assertForbidden();
        $this->actingAs($w['viewer'])->delete(route('tasks.destroy', $w['task']))->assertForbidden();

        expect(ActivityLog::count())->toBe(0);
    });
});

describe('projects and teams', function () {
    it('writes one entry for each project action', function () {
        $w = activityWorld();
        $projects = app(ProjectService::class);
        $this->actingAs($w['owner']);

        $project = $projects->create($w['owner'], $w['team'], ['name' => 'Fresh project']);
        expect(ActivityLog::where('action', 'project.created')->count())->toBe(1)->and(ActivityLog::count())->toBe(1);

        $projects->update($project, ['name' => 'Fresh project 2']);
        $projects->archive($project, $w['owner']);
        $projects->restore($project->fresh(), $w['owner']);
        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['project.created', 'project.updated', 'project.archived', 'project.restored']);

        $entry = onlyEntry('project.archived');
        expect($entry->team_id)->toBe($w['team']->id)->and($entry->project_id)->toBe($project->id)->and($entry->user_id)->toBe($w['owner']->id)->and($entry->task_id)->toBeNull();
    });

    it('writes one entry for each team action', function () {
        $user = User::factory()->create();
        $teams = app(TeamService::class);
        $this->actingAs($user);

        $team = $teams->create($user, ['name' => 'Entry team']);
        $teams->update($team, ['description' => 'New text']);
        $teams->archive($team, $user);
        $teams->restore($team->fresh(), $user);

        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['team.created', 'team.updated', 'team.archived', 'team.restored'])
            ->and(ActivityLog::orderBy('id')->pluck('team_id')->unique()->all())->toBe([$team->id])->and(ActivityLog::whereNotNull('project_id')->count())->toBe(0);
    });

    it('writes member added, role changed, removed, left and ownership transferred, once each', function () {
        $w = activityWorld();
        $teams = app(TeamService::class);
        $newcomer = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($w['owner']);

        $teams->addMember($w['team'], $newcomer, 'member', $w['owner']);
        $teams->updateMemberRole($w['team'], $newcomer, 'viewer', $w['owner']);
        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['member.added', 'member.role_changed']);

        $teams->removeMember($w['team'], $newcomer, $w['owner']);
        $teams->addMember($w['team'], $other, 'member', $w['owner']);
        $this->actingAs($other);
        $teams->leave($w['team'], $other);
        $this->actingAs($w['owner']);
        $teams->transferOwnership($w['team']->fresh(), $w['admin'], $w['owner']);

        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['member.added', 'member.role_changed', 'member.removed', 'member.added', 'member.left', 'ownership.transferred'])
            ->and(ActivityLog::where('action', 'ownership.transferred')->first()->properties['to'])->toBe($w['admin']->name)
            ->and(ActivityLog::where('action', 'member.role_changed')->first()->properties)->toMatchArray(['member' => $newcomer->name, 'role' => 'viewer']);
    });

    it('writes project role overrides as role changes in the project scope', function () {
        $w = activityWorld();
        $this->actingAs($w['owner']);

        app(ProjectService::class)->setMemberRole($w['project'], $w['member'], 'viewer', $w['owner']);
        app(ProjectService::class)->removeMemberOverride($w['project']->fresh(), $w['member'], $w['owner']);

        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['member.role_changed', 'member.role_changed'])
            ->and(ActivityLog::orderBy('id')->first()->project_id)->toBe($w['project']->id);
    });

    it('writes invitation sent, resent, revoked, accepted and declined, once each, and no extra member entry on accept', function () {
        $w = activityWorld();
        $teams = app(TeamService::class);
        $this->actingAs($w['owner']);

        $invitation = $teams->invite($w['team'], 'new.person@example.com', $w['owner']);
        $teams->resendInvitation($invitation, $w['owner']);
        $teams->revokeInvitation($invitation->fresh(), $w['owner']);
        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['invitation.sent', 'invitation.resent', 'invitation.revoked']);

        $guest = User::factory()->create(['email' => 'guest.one@example.com']);
        $accepted = $teams->invite($w['team'], $guest->email, $w['owner']);
        $this->actingAs($guest);
        $teams->acceptInvitation($accepted->fresh(), $guest);
        $declining = User::factory()->create(['email' => 'guest.two@example.com']);
        $this->actingAs($w['owner']);
        $declined = $teams->invite($w['team'], $declining->email, $w['owner']);
        $this->actingAs($declining);
        $teams->declineInvitation($declined->fresh(), $declining);

        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['invitation.sent', 'invitation.resent', 'invitation.revoked', 'invitation.sent', 'invitation.accepted', 'invitation.sent', 'invitation.declined'])
            ->and(ActivityLog::where('action', 'invitation.accepted')->first()->user_id)->toBe($guest->id);
    });

    it('does not record the owner joining a new team as a separate member entry', function () {
        $user = User::factory()->create();
        $this->actingAs($user);

        app(TeamService::class)->create($user, ['name' => 'Solo']);

        expect(ActivityLog::orderBy('id')->pluck('action')->all())->toBe(['team.created']);
    });
});

describe('what is kept', function () {
    it('keeps the entries when a project is archived, and removes them with a hard-deleted project', function () {
        $w = activityWorld();
        $projects = app(ProjectService::class);
        $this->actingAs($w['owner']);
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review']);
        $this->actingAs($w['owner']);

        $projects->archive($w['project'], $w['owner']);
        expect(ActivityLog::where('project_id', $w['project']->id)->count())->toBe(2);

        $impact = $projects->deletionImpact($w['project']->fresh());
        $projects->delete($w['project']->fresh(), ['tasks' => $impact->tasks, 'subtasks' => $impact->subtasks], $w['owner']);

        expect(ActivityLog::where('project_id', $w['project']->id)->count())->toBe(0)
            ->and(ActivityLog::where('action', 'project.deleted')->count())->toBe(1)
            ->and(ActivityLog::where('action', 'project.deleted')->first()->project_id)->toBeNull()
            ->and(ActivityLog::where('action', 'project.deleted')->first()->team_id)->toBe($w['team']->id);
    });

    it('takes the entries of a hard-deleted team with it', function () {
        $w = activityWorld();
        $teams = app(TeamService::class);
        $this->actingAs($w['owner']);
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review']);
        $this->actingAs($w['owner']);
        $teams->archive($w['team'], $w['owner']);

        $impact = $teams->deletionImpact($w['team']->fresh());
        $teams->delete($w['team']->fresh(), ['tasks' => $impact->tasks, 'subtasks' => $impact->subtasks], $w['owner']);

        expect(ActivityLog::where('team_id', $w['team']->id)->count())->toBe(0)->and(ActivityLog::where('action', 'team.deleted')->count())->toBe(1);
    });

    it('keeps an entry when its author is deleted, with no author (G9)', function () {
        $w = activityWorld();
        $author = User::factory()->create();
        teamWithMember('member', $w['team'], $author);
        $this->actingAs($author)->patchJson(route('tasks.status', $w['task']), ['status' => 'review'])->assertOk();

        $author->delete();

        $entry = onlyEntry('task.status_changed');
        expect($entry->user_id)->toBeNull()->and($entry->actorName())->toBe('deleted user');
    });
});

describe('the page', function () {
    it('shows entries newest first with the actor and the action in plain words', function () {
        $w = activityWorld();
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'completed']);

        $html = $this->actingAs($w['viewer'])->get(route('dashboard.activity'))->assertOk()->getContent();
        $flat = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html)));

        expect($flat)->toContain($w['member']->name.' moved Design login to Completed');
    });

    it('shows "deleted user" for a deleted author and keeps the entry', function () {
        $w = activityWorld();
        $author = User::factory()->create();
        teamWithMember('member', $w['team'], $author);
        $this->actingAs($author)->patchJson(route('tasks.status', $w['task']), ['status' => 'review']);
        $author->delete();

        $flat = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($this->actingAs($w['viewer'])->get(route('dashboard.activity'))->getContent())));

        expect($flat)->toContain('deleted user moved Design login to Review');
    });

    it('shows a user the entries of the teams, projects and tasks they can see, and nothing else', function () {
        $w = activityWorld();
        $stranger = User::factory()->create();
        $otherTeam = Team::factory()->create();
        $otherProject = Project::factory()->create(['team_id' => $otherTeam->id, 'created_by' => $otherTeam->owner_id]);
        $hidden = Task::factory()->create(['project_id' => $otherProject->id, 'user_id' => $otherTeam->owner_id, 'parent_task_id' => null, 'title' => 'Secret plan']);
        $this->actingAs($otherTeam->owner)->patchJson(route('tasks.status', $hidden), ['status' => 'review'])->assertOk();
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review'])->assertOk();

        $visible = $this->actingAs($w['viewer'])->get(route('dashboard.activity'))->assertOk()->getContent();
        $none = $this->actingAs($stranger)->get(route('dashboard.activity'))->assertOk()->getContent();

        expect($visible)->toContain('Design login')->not->toContain('Secret plan')
            ->and($none)->not->toContain('Design login')->not->toContain('Secret plan');
    });

    it('shows a removed member no more of the team entries, only their own', function () {
        $w = activityWorld();
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review']);
        $this->actingAs($w['owner'])->patchJson(route('tasks.status', $w['task']), ['status' => 'completed']);
        expect(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($this->actingAs($w['viewer'])->get(route('dashboard.activity'))->getContent()))))->toContain('Design login');

        app(TeamService::class)->removeMember($w['team'], $w['viewer'], $w['owner']);

        $flat = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($this->actingAs($w['viewer'])->get(route('dashboard.activity'))->getContent())));
        expect($flat)->not->toContain('moved Design login');
    });

    it('shows a personal task entries only to its creator and assignees', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $stranger = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null, 'title' => 'Private chore', 'status' => 'backlog']);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);
        $this->actingAs($creator)->patchJson(route('tasks.status', $task), ['status' => 'review'])->assertOk();

        foreach ([$creator, $assignee] as $who) {
            expect($this->actingAs($who)->get(route('dashboard.activity'))->getContent())->toContain('Private chore');
        }
        expect($this->actingAs($stranger)->get(route('dashboard.activity'))->getContent())->not->toContain('Private chore');
    });

    it('filters by team, project and action type', function () {
        $w = activityWorld();
        $second = Project::factory()->create(['team_id' => $w['team']->id, 'created_by' => $w['owner']->id]);
        $other = Task::factory()->create(['project_id' => $second->id, 'user_id' => $w['member']->id, 'parent_task_id' => null, 'title' => 'Second project task', 'status' => 'backlog']);
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $w['task']), ['status' => 'review']);
        $this->actingAs($w['member'])->patchJson(route('tasks.status', $other), ['status' => 'review']);
        $this->actingAs($w['member'])->post(route('tasks.comments.store', $w['task']), ['comment' => 'Hello']);
        $page = fn (array $query) => $this->actingAs($w['member'])->get(route('dashboard.activity', $query))->assertOk()->getContent();

        expect($page(['project_id' => $second->id]))->toContain('Second project task')->not->toContain('moved Design login')
            ->and($page(['project_id' => $w['project']->id]))->toContain('moved Design login')->not->toContain('Second project task')
            ->and($page(['team_id' => $w['team']->id]))->toContain('Second project task')->toContain('moved Design login')
            ->and($page(['type' => 'comment']))->toContain('commented on Design login')->not->toContain('moved Design login')
            ->and($page(['type' => 'task']))->toContain('moved Design login')->not->toContain('commented on');
    });

    it('answers 404 for a team or project the user cannot see', function () {
        $w = activityWorld();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('dashboard.activity', ['team_id' => $w['team']->id]))->assertNotFound();
        $this->actingAs($stranger)->get(route('dashboard.activity', ['project_id' => $w['project']->id]))->assertNotFound();
        $this->actingAs($w['member'])->get(route('dashboard.activity', ['team_id' => 999999]))->assertNotFound();
    });

    it('ignores an unknown action type with a validation error', function () {
        $w = activityWorld();

        $this->actingAs($w['member'])->get(route('dashboard.activity', ['type' => 'nonsense']))->assertSessionHasErrors('type');
    });

    it('paginates, newest first', function () {
        $w = activityWorld();
        foreach (range(1, 25) as $i) {
            ActivityLog::create(['user_id' => $w['member']->id, 'team_id' => $w['team']->id, 'project_id' => $w['project']->id, 'task_id' => $w['task']->id, 'action' => 'task.updated', 'properties' => ['title' => '[E'.$i.']', 'fields' => ['title']], 'created_at' => now()->subMinutes(30 - $i)]);
        }

        $first = $this->actingAs($w['member'])->get(route('dashboard.activity'))->assertOk();
        $second = $this->actingAs($w['member'])->get(route('dashboard.activity', ['page' => 2]))->assertOk();

        expect($first->getContent())->toContain('[E25]')->not->toContain('[E5]')->and($first->viewData('entries')->total())->toBe(25)
            ->and($first->viewData('entries')->count())->toBe(20)->and($second->viewData('entries')->count())->toBe(5)
            ->and($second->getContent())->toContain('[E1]');
    });

    it('needs a login', function () {
        $this->get(route('dashboard.activity'))->assertRedirect(route('login'));
    });
});
