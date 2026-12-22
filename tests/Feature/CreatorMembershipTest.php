<?php

use App\Enums\MemberRole;
use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Services\TeamService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * G42: creating a project gives no role on it. A member made the project, so they hold the owner
 * role through the membership written at creation, and lose everything with their team membership.
 *
 * @return array{team: Team, owner: User, creator: User, project: Project, task: Task, own: Task, event: Event}
 */
function creatorScenario(): array
{
    [$team, $owner] = teamWithMember('owner');
    [, $creator] = teamWithMember('member', $team);

    $project = app(ProjectService::class)->create($creator, $team, ['name' => 'Zephyr plan']);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $owner->id, 'title' => 'Zephyr task', 'status' => 'backlog']);
    $own = Task::factory()->create(['project_id' => $project->id, 'user_id' => $creator->id, 'title' => 'Zephyr own task', 'status' => 'backlog']);
    $event = Event::factory()->create(['team_id' => $team->id, 'project_id' => $project->id, 'created_by' => $creator->id, 'title' => 'Zephyr event']);

    return compact('team', 'owner', 'creator', 'project', 'task', 'own', 'event');
}

/** @param  array<string, mixed>  $s */
function g42RemoveCreator(array $s): void
{
    app(TeamService::class)->removeMember($s['team'], $s['creator'], $s['owner']);
}

/** @return array<string, mixed> */
function g42EventForm(array $overrides = []): array
{
    return array_merge(['title' => 'Changed', 'start_date' => '2026-12-28', 'start_time' => '09:00', 'end_date' => '2026-12-28', 'end_time' => '10:00'], $overrides);
}

/**
 * Every route of the project and of what belongs to it.
 *
 * @param  array<string, mixed>  $s
 * @return array<string, Closure(TestCase): TestResponse>
 */
function projectRequests(array $s): array
{
    ['project' => $project, 'team' => $team, 'event' => $event] = $s;
    $requests = [
        'project page' => fn ($t) => $t->get(route('projects.show', $project)),
        'dashboard project page' => fn ($t) => $t->get(route('dashboard.project-workspace', $project)),
        'tasks by project id' => fn ($t) => $t->get(route('tasks.index', ['project_id' => $project->id])),
        'tasks by project slug' => fn ($t) => $t->get(route('tasks.index', ['project_slug' => $project->slug])),
        'deletion impact' => fn ($t) => $t->getJson(route('projects.deletion-impact', $project)),
        'project update' => fn ($t) => $t->put(route('projects.update', $project), ['name' => 'Changed']),
        'project archive' => fn ($t) => $t->post(route('projects.archive', $project)),
        'event show' => fn ($t) => $t->get(route('events.show', $event)),
        'event update' => fn ($t) => $t->patch(route('events.update', $event), g42EventForm()),
        'event delete' => fn ($t) => $t->delete(route('events.destroy', $event)),
        'event create' => fn ($t) => $t->post(route('events.store'), g42EventForm(['scope' => 'project:'.$project->id])),
        'report' => fn ($t) => $t->get(route('teams.reports', $team)),
        'report export' => fn ($t) => $t->get(route('teams.reports.export', $team)),
    ];

    foreach (['task' => $s['task'], 'own task' => $s['own']] as $label => $task) {
        $requests += [
            "$label calendar" => fn ($t) => $t->get(route('calendar.task', $task)),
            "$label comments" => fn ($t) => $t->get(route('tasks.comments.index', $task)),
            "$label watchers" => fn ($t) => $t->get(route('tasks.watchers.index', $task)),
            "$label subtasks" => fn ($t) => $t->get(route('tasks.subtasks.index', $task)),
            "$label checklist" => fn ($t) => $t->get(route('tasks.checklist.index', $task)),
            "$label move preview" => fn ($t) => $t->getJson(route('tasks.move-preview', $task)),
            "$label update" => fn ($t) => $t->put(route('tasks.update', $task), ['title' => 'Changed']),
            "$label status" => fn ($t) => $t->patch(route('tasks.status', $task), ['status' => 'completed']),
            "$label comment" => fn ($t) => $t->post(route('tasks.comments.store', $task), ['body' => 'Hello']),
            "$label watch" => fn ($t) => $t->post(route('tasks.watch', $task)),
            "$label subtask" => fn ($t) => $t->post(route('tasks.subtasks.store', $task), ['title' => 'Sub']),
            "$label checklist item" => fn ($t) => $t->post(route('tasks.checklist.store', $task), ['title' => 'Item']),
            "$label delete" => fn ($t) => $t->delete(route('tasks.destroy', $task)),
        ];
    }

    return $requests;
}

it('gives a creator who is still a member their membership role and no more', function (string $role) {
    $s = creatorScenario();
    $s['project']->members()->detach($s['creator']->id);
    $s['team']->members()->updateExistingPivot($s['creator']->id, ['role' => $role]);
    $project = Project::findOrFail($s['project']->id);

    expect($project->roleFor($s['creator']))->toBe(MemberRole::from($role));
    $this->actingAs($s['creator'])->put(route('projects.update', $project), ['name' => 'Changed'])->assertForbidden();
})->with(['member', 'viewer']);

it('gives a creator the owner role of their project membership while they are a member', function () {
    $s = creatorScenario();

    expect($s['project']->roleFor($s['creator']))->toBe(MemberRole::Owner);
});

it('answers a removed creator with 404 on the project and everything under it', function () {
    $s = creatorScenario();
    g42RemoveCreator($s);
    $this->actingAs($s['creator']);

    foreach (projectRequests($s) as $label => $request) {
        expect($request($this)->status())->toBe(404, $label);
    }

    expect($s['project']->fresh()->name)->toBe('Zephyr plan')
        ->and($s['event']->fresh()->title)->toBe('Zephyr event')
        ->and($s['task']->fresh()->title)->toBe('Zephyr task')
        ->and($s['own']->fresh()->title)->toBe('Zephyr own task')
        ->and($s['own']->fresh()->status->value)->not->toBe('completed')
        ->and($s['own']->comments()->count() + $s['own']->checklist()->count() + $s['own']->subtasks()->count())->toBe(0);
});

it('refuses a task a removed creator tries to add to the project', function () {
    $s = creatorScenario();
    g42RemoveCreator($s);

    $this->actingAs($s['creator'])
        ->post(route('tasks.store'), ['title' => 'Slipped in', 'status' => 'backlog', 'priority' => 'low', 'project_id' => $s['project']->id])
        ->assertSessionHasErrors('project_id');

    expect(Task::query()->where('title', 'Slipped in')->exists())->toBeFalse();
});

it('shows a removed creator none of the project\'s tasks, even with a leftover assignment', function () {
    $s = creatorScenario();
    g42RemoveCreator($s);
    $s['task']->assignees()->attach($s['creator']->id, ['assigned_at' => now(), 'assigned_by' => $s['owner']->id]);

    expect(app(TaskService::class)->queryForUser($s['creator'])->count())->toBe(0)
        ->and(app(ProjectService::class)->queryForUser($s['creator'])->count())->toBe(0)
        ->and($s['creator']->can('view', $s['task']->fresh()))->toBeFalse()
        ->and($s['creator']->can('updateProgress', $s['task']->fresh()))->toBeFalse()
        ->and(app(TaskService::class)->assignableUsers($s['owner'], $s['project'])->whereKey($s['creator']->id)->exists())->toBeFalse();
});

it('gives nothing to a project membership left behind by someone outside the team', function () {
    $s = creatorScenario();
    g42RemoveCreator($s);

    $project = Project::findOrFail($s['project']->id);

    expect(fn () => app(ProjectService::class)->addMember($project, $s['creator'], 'admin'))
        ->toThrow(ValidationException::class);

    $s['project']->members()->attach($s['creator']->id, ['role' => 'owner']);

    expect(Project::findOrFail($s['project']->id)->roleFor($s['creator']))->toBeNull();
    $this->actingAs($s['creator'])->get(route('projects.show', $s['project']))->assertNotFound();
});

it('refuses changes from a creator who was demoted to viewer on the project', function () {
    $s = creatorScenario();
    $s['project']->members()->updateExistingPivot($s['creator']->id, ['role' => 'viewer']);
    $this->actingAs($s['creator']);

    $this->put(route('projects.update', $s['project']), ['name' => 'Changed'])->assertForbidden();
    $this->put(route('tasks.update', $s['own']), ['title' => 'Changed'])->assertForbidden();
    $this->delete(route('tasks.destroy', $s['own']))->assertForbidden();
    $this->patch(route('events.update', $s['event']), g42EventForm())->assertForbidden();
    $this->delete(route('events.destroy', $s['event']))->assertForbidden();
    $this->post(route('events.store'), g42EventForm(['scope' => 'project:'.$s['project']->id]))->assertForbidden();

    expect($s['project']->fresh()->name)->toBe('Zephyr plan')
        ->and($s['own']->fresh()->title)->toBe('Zephyr own task')
        ->and($s['event']->fresh()->title)->toBe('Zephyr event');
});

it('keeps full rights for a team owner who did not create the project', function () {
    $s = creatorScenario();
    g42RemoveCreator($s);
    $this->actingAs($s['owner']);

    expect(Project::findOrFail($s['project']->id)->roleFor($s['owner']))->toBe(MemberRole::Owner);

    $this->get(route('projects.show', $s['project']))->assertOk();
    $this->put(route('projects.update', $s['project']), ['name' => 'Renamed'])->assertSessionHasNoErrors()->assertRedirect();
    $this->patch(route('events.update', $s['event']), g42EventForm())->assertSessionHasNoErrors()->assertRedirect();
    $this->delete(route('tasks.destroy', $s['own']))->assertRedirect();
    $this->post(route('projects.archive', $s['project']))->assertRedirect();

    expect($s['event']->fresh()->title)->toBe('Changed')
        ->and($s['project']->fresh()->created_by)->toBe($s['creator']->id);
});

it('shows nothing of the project to a removed creator in search or through avatars', function () {
    Storage::fake('local');
    $s = creatorScenario();
    Storage::disk('local')->put('avatars/ownerpicture.png', 'x');
    $s['owner']->forceFill(['avatar_path' => 'avatars/ownerpicture.png'])->save();
    $avatar = route('avatars.show', 'ownerpicture.png');

    $this->actingAs($s['creator'])->get($avatar)->assertOk();
    g42RemoveCreator($s);

    $this->get($avatar)->assertNotFound();
    $this->get(route('dashboard.search', ['q' => 'Zephyr']))->assertOk()
        ->assertDontSee('Zephyr plan')->assertDontSee('Zephyr task')->assertDontSee('Zephyr own task')->assertDontSee('Zephyr event');
    $this->get(route('dashboard.index'))->assertOk()->assertDontSee('Zephyr own task');
});
