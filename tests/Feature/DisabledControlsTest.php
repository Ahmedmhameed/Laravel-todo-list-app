<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;

/**
 * Q26: a control the user cannot use is rendered disabled with the reason, never removed.
 * Every control carries `data-ability` (the policy ability), `data-target` (the record) and
 * `data-allowed`, so the markup can be inspected without depending on the styling.
 */

/**
 * @return list<array{target: string|null, allowed: bool, disabled: bool, reason: string|null, described: bool}>
 */
function controlsIn(string $html, string $ability): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
    $xpath = new DOMXPath($dom);

    $controls = [];

    foreach ($xpath->query('//*[@data-ability="'.$ability.'"]') as $wrapper) {
        $control = $xpath->query('.//*[@data-ability-control]', $wrapper)->item(0);
        $describedBy = $control?->getAttribute('aria-describedby');
        $reason = $describedBy ? $xpath->query('.//*[@id="'.$describedBy.'"]', $wrapper)->item(0) : null;

        $controls[] = [
            'target' => $wrapper->getAttribute('data-target'),
            'allowed' => $wrapper->getAttribute('data-allowed') === 'true',
            'disabled' => $control !== null && ($control->hasAttribute('disabled') || $control->getAttribute('aria-disabled') === 'true'),
            'reason' => $reason !== null ? trim(preg_replace('/\s+/', ' ', $reason->textContent)) : null,
            'described' => $control !== null && $describedBy !== '' && $reason !== null,
        ];
    }

    return $controls;
}

/**
 * @return array{target: string|null, allowed: bool, disabled: bool, reason: string|null, described: bool}
 */
function controlFor(string $html, string $ability, string $target): array
{
    $matches = collect(controlsIn($html, $ability))->where('target', $target)->values();

    expect($matches)->toHaveCount(1, "expected exactly one {$ability} control for {$target}");

    return $matches->first();
}

function expectEnabled(array $control): void
{
    expect($control['allowed'])->toBeTrue()
        ->and($control['disabled'])->toBeFalse()
        ->and($control['reason'])->toBeNull();
}

function expectDisabledWith(array $control, DenialReason $reason): void
{
    expect($control['allowed'])->toBeFalse()
        ->and($control['disabled'])->toBeTrue()
        ->and($control['described'])->toBeTrue()
        ->and($control['reason'])->toBe($reason->message());
}

dataset('roles', ['owner', 'admin', 'member', 'viewer']);

describe('x-ability-button', function () {
    function renderAbility(User $user, string $ability, mixed $model): string
    {
        test()->actingAs($user);

        return Blade::render('<x-ability-button :ability="$ability" :model="$model">Do it</x-ability-button>', compact('ability', 'model'));
    }

    it('renders a team control for every role and ability, disabled with the reason when denied', function (string $role, string $ability, bool $archived) {
        [$team, $user] = teamWithMember($role, Team::factory()->create(['archived_at' => $archived ? now() : null]));
        $html = renderAbility($user, $ability, $team);
        $control = controlFor($html, $ability, "team:{$team->id}");

        expect($html)->toContain('Do it');

        $response = Gate::forUser($user)->inspect($ability, $team);

        $response->allowed() ? expectEnabled($control) : expect($control['disabled'])->toBeTrue()
            ->and($control['reason'])->toBe($response->message())
            ->and($control['described'])->toBeTrue();
    })->with('roles')->with(['update', 'archive', 'restore', 'delete', 'createProject'])->with([false, true]);

    it('renders a project control for every role and ability, disabled with the reason when denied', function (string $role, string $ability, bool $archived) {
        [$project, $user] = projectWithMember($role, Project::factory()->create(['archived_at' => $archived ? now() : null]));
        $html = renderAbility($user, $ability, $project);
        $control = controlFor($html, $ability, "project:{$project->id}");
        $response = Gate::forUser($user)->inspect($ability, $project);

        $response->allowed() ? expectEnabled($control) : expect($control['disabled'])->toBeTrue()
            ->and($control['reason'])->toBe($response->message())
            ->and($control['described'])->toBeTrue();
    })->with('roles')->with(['update', 'archive', 'restore', 'delete', 'createTask'])->with([false, true]);

    it('renders the archive and restore controls with the exact expected state', function () {
        [$team, $owner] = teamWithMember('owner');

        expectEnabled(controlFor(renderAbility($owner, 'archive', $team), 'archive', "team:{$team->id}"));
        expectDisabledWith(controlFor(renderAbility($owner, 'restore', $team), 'restore', "team:{$team->id}"), DenialReason::NotArchived);

        $team->forceFill(['archived_at' => now()])->save();
        $team = $team->fresh();

        expectDisabledWith(controlFor(renderAbility($owner, 'archive', $team), 'archive', "team:{$team->id}"), DenialReason::TeamArchived);
        expectEnabled(controlFor(renderAbility($owner, 'restore', $team), 'restore', "team:{$team->id}"));
    });

    it('is any-of for a list of records and says so when the list is empty', function () {
        [$viewerTeam, $user] = teamWithMember('viewer');
        [$memberTeam] = teamWithMember('member', null, $user);

        expectDisabledWith(controlFor(renderAbility($user, 'createProject', collect([$viewerTeam])), 'createProject', 'any'), DenialReason::ViewerReadOnly);
        expectEnabled(controlFor(renderAbility($user, 'createProject', collect([$viewerTeam, $memberTeam])), 'createProject', 'any'));
        expectDisabledWith(controlFor(renderAbility($user, 'createProject', collect()), 'createProject', 'any'), DenialReason::NoTeam);
    });

    it('never drops the control and does not leave a click handler on a disabled one', function () {
        [$team, $viewer] = teamWithMember('viewer');

        $this->actingAs($viewer);
        $html = Blade::render('<x-ability-button ability="update" :model="$team" @click="boom()" data-id="7">Edit</x-ability-button>', ['team' => $team]);

        expect($html)->toContain('Edit')->toContain('data-id="7"')->not->toContain('boom()')->toContain('disabled');
    });

    it('keeps the click handler on an enabled control', function () {
        [$team, $owner] = teamWithMember('owner');

        $this->actingAs($owner);
        $html = Blade::render('<x-ability-button ability="update" :model="$team" @click="go()">Edit</x-ability-button>', ['team' => $team]);

        expect($html)->toContain('go()')->not->toContain('aria-disabled');
    });
});

describe('teams page', function () {
    it('shows edit and delete on every team card for every role', function (string $role) {
        [$team, $user] = teamWithMember($role);

        $html = $this->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();
        $manager = in_array($role, ['owner', 'admin'], true);

        $edit = controlFor($html, 'update', "team:{$team->id}");
        $manager ? expectEnabled($edit) : expectDisabledWith($edit, DenialReason::NeedsManager);
        expectDisabledWith(controlFor($html, 'delete', "team:{$team->id}"), DenialReason::ArchiveFirst);
    })->with('roles');

    it('shows the archive reason on the write control of an archived team, and hard delete to the owner only', function (string $role) {
        [$team, $user] = teamWithMember($role, Team::factory()->create(['archived_at' => now()]));

        $html = $this->actingAs($user)->get(route('teams.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'update', "team:{$team->id}"), DenialReason::TeamArchived);
        $delete = controlFor($html, 'delete', "team:{$team->id}");
        $role === 'owner' ? expectEnabled($delete) : expectDisabledWith($delete, DenialReason::OwnerOnly);
    })->with('roles');
});

describe('projects page', function () {
    it('shows edit and delete on every project card for every role', function (string $role) {
        [$project, $user] = projectWithMember($role);

        $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();
        $manager = in_array($role, ['owner', 'admin'], true);

        $edit = controlFor($html, 'update', "project:{$project->id}");
        $manager ? expectEnabled($edit) : expectDisabledWith($edit, DenialReason::NeedsManager);
        expectDisabledWith(controlFor($html, 'delete', "project:{$project->id}"), DenialReason::ArchiveFirst);
    })->with('roles');

    it('shows the archive reason on every write control of an archived project', function (string $role) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());

        $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'update', "project:{$project->id}"), DenialReason::ProjectArchived);
        $delete = controlFor($html, 'delete', "project:{$project->id}");
        in_array($role, ['owner', 'admin'], true) ? expectEnabled($delete) : expectDisabledWith($delete, DenialReason::NeedsManager);
    })->with('roles');

    it('shows the team archive reason on a project inside an archived team', function (string $role) {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $user] = projectWithMember($role, Project::factory()->create(['team_id' => $team->id]));

        $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'update', "project:{$project->id}"), DenialReason::ProjectTeamArchived);
    })->with('roles');

    it('shows the new project control for every role, disabled for a viewer', function (string $role) {
        [, $user] = teamWithMember($role);

        $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();
        $control = controlFor($html, 'createProject', 'any');

        $role === 'viewer' ? expectDisabledWith($control, DenialReason::ViewerReadOnly) : expectEnabled($control);
    })->with('roles');

    it('shows the new project control disabled with the archive reason when every team is archived', function () {
        [, $user] = teamWithMember('owner', Team::factory()->create(['archived_at' => now()]));

        $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'createProject', 'any'), DenialReason::TeamArchived);
    });

    it('shows the new project control disabled when the user has no team', function () {
        $html = $this->actingAs(User::factory()->create())->get(route('projects.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'createProject', 'any'), DenialReason::NoTeam);
    });
});

describe('tasks page', function () {
    it('shows edit and delete on every task for every role', function (string $role) {
        [$project, $user] = projectWithMember($role);
        $task = projectTask($project);

        $html = $this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();

        $edit = controlsIn($html, 'update');
        $delete = controlsIn($html, 'delete');

        expect($edit)->not->toBeEmpty()->and($delete)->not->toBeEmpty()
            ->and(collect($edit)->pluck('target')->unique()->all())->toBe(["task:{$task->id}"])
            ->and(collect($delete)->pluck('target')->unique()->all())->toBe(["task:{$task->id}"]);

        foreach ($edit as $control) {
            $role === 'viewer' ? expectDisabledWith($control, DenialReason::ViewerReadOnly) : expectEnabled($control);
        }

        foreach ($delete as $control) {
            match ($role) {
                'viewer' => expectDisabledWith($control, DenialReason::ViewerReadOnly),
                'member' => expectDisabledWith($control, DenialReason::MemberOwnTasksOnly),
                default => expectEnabled($control),
            };
        }
    })->with('roles');

    it('lets a member delete their own task and shows an independent own task as editable', function () {
        [$project, $member] = projectWithMember('member');
        $own = projectTask($project, $member);
        $personal = Task::factory()->personal()->create(['user_id' => $member->id]);

        $html = $this->actingAs($member)->get(route('tasks.index'))->assertOk()->getContent();

        expect(collect(controlsIn($html, 'delete'))->every(fn (array $c): bool => $c['allowed']))->toBeTrue()
            ->and(collect(controlsIn($html, 'delete'))->pluck('target')->unique()->sort()->values()->all())->toBe(collect(["task:{$own->id}", "task:{$personal->id}"])->sort()->values()->all());
    });

    it('shows the archive reason on every write control of a task in an archived project', function (string $role) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());
        $task = projectTask($project, $user);

        $html = $this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();

        foreach (['update', 'delete'] as $ability) {
            $controls = collect(controlsIn($html, $ability))->where('target', "task:{$task->id}");

            expect($controls)->not->toBeEmpty();
            $controls->each(fn (array $control) => expectDisabledWith($control, DenialReason::ProjectArchived));
        }
    })->with('roles');

    it('shows the team archive reason on tasks of a project in an archived team', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $owner] = projectWithMember('owner', Project::factory()->create(['team_id' => $team->id]));
        $task = projectTask($project, $owner);

        $html = $this->actingAs($owner)->get(route('tasks.index'))->assertOk()->getContent();

        collect(controlsIn($html, 'update'))->where('target', "task:{$task->id}")
            ->each(fn (array $control) => expectDisabledWith($control, DenialReason::ProjectTeamArchived));
    });

    it('shows the new task control, scoped to a project it follows the project rule', function (string $role) {
        [$project, $user] = projectWithMember($role);

        $global = controlFor($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), 'create', 'task');
        expectEnabled($global);

        $scoped = controlFor($this->actingAs($user)->get(route('tasks.index', ['project_id' => $project->id]))->assertOk()->getContent(), 'createTask', "project:{$project->id}");
        $role === 'viewer' ? expectDisabledWith($scoped, DenialReason::ViewerReadOnly) : expectEnabled($scoped);
    })->with('roles');

    it('shows the archive reason on the new task control of an archived project', function () {
        [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());

        $html = $this->actingAs($owner)->get(route('tasks.index', ['project_id' => $project->id]))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'createTask', "project:{$project->id}"), DenialReason::ProjectArchived);
    });
});

describe('non-members (Q26)', function () {
    it('still get 404 for records they cannot see', function () {
        $team = Team::factory()->create();
        $project = Project::factory()->create();
        $task = projectTask($project);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('teams.show', $team))->assertNotFound();
        $this->actingAs($stranger)->get(route('projects.show', $project))->assertNotFound();
        $this->actingAs($stranger)->get(route('tasks.show', $task))->assertNotFound();
    });

    it('never see a control for a record they cannot load', function () {
        $team = Team::factory()->create();
        $project = Project::factory()->create();
        $task = projectTask($project);
        $stranger = User::factory()->create();

        foreach (['teams.index' => ['update' => "team:{$team->id}", 'delete' => "team:{$team->id}"], 'projects.index' => ['update' => "project:{$project->id}", 'delete' => "project:{$project->id}"], 'tasks.index' => ['update' => "task:{$task->id}", 'delete' => "task:{$task->id}"]] as $route => $controls) {
            $html = $this->actingAs($stranger)->get(route($route))->assertOk()->getContent();

            foreach ($controls as $ability => $target) {
                expect(collect(controlsIn($html, $ability))->where('target', $target))->toBeEmpty();
            }
        }
    });

    it('lose the controls as soon as they are removed from the team', function () {
        [$team, $member] = teamWithMember('member');

        expect(controlsIn($this->actingAs($member)->get(route('teams.index'))->getContent(), 'update'))->toHaveCount(1);

        $team->members()->detach($member->id);

        expect(controlsIn($this->actingAs($member)->get(route('teams.index'))->getContent(), 'update'))->toBeEmpty();
        $this->actingAs($member)->get(route('teams.show', $team))->assertNotFound();
    });
});
