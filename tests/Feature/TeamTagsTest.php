<?php

use App\Enums\DenialReason;
use App\Models\Category;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Illuminate\Support\Facades\DB;

/**
 * P2-07 (Q9, G15, F12, F16): labels and categories per team, tagging tasks, filters.
 */

/**
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User}
 */
function tagWorld(): array
{
    $team = Team::factory()->withDefaultCategories()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null, 'category_id' => null]);

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer');
}

function tagForm(Task $task, array $extra = []): array
{
    return ['title' => $task->title, 'status' => $task->status->value, 'priority' => $task->priority->value, ...$extra];
}

describe('default categories (G15)', function () {
    it('does not seed them through the factory unless asked', function () {
        expect(Team::factory()->create()->categories()->count())->toBe(0)
            ->and(Team::factory()->withDefaultCategories()->create()->categories()->count())->toBe(count(Category::DEFAULT_SET));
    });

    it('seeds the default set for a team made with the state', function () {
        $team = Team::factory()->withDefaultCategories()->create();

        expect($team->categories()->pluck('name')->sort()->values()->all())->toBe(collect(Category::DEFAULT_SET)->keys()->sort()->values()->all());
    });

    it('seeds it through the team service too, and only once', function () {
        $team = app(TeamService::class)->create(User::factory()->create(), ['name' => 'Fresh team']);

        expect($team->categories()->count())->toBe(count(Category::DEFAULT_SET));
        $team->seedDefaultCategories();
        expect($team->categories()->count())->toBe(count(Category::DEFAULT_SET));
    });

    it('seeds the five defaults for a team created through the app', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('teams.store'), ['name' => 'Created in the app'])->assertSessionHasNoErrors();

        expect(Team::where('name', 'Created in the app')->firstOrFail()->categories()->pluck('name')->sort()->values()->all())
            ->toBe(collect(Category::DEFAULT_SET)->keys()->sort()->values()->all());
    });

    it('keeps categories of different teams apart, with the same names allowed', function () {
        $a = Team::factory()->withDefaultCategories()->create();
        $b = Team::factory()->withDefaultCategories()->create();

        expect($a->categories->pluck('id')->intersect($b->categories->pluck('id')))->toBeEmpty()
            ->and($a->categories->pluck('name')->all())->toEqualCanonicalizing($b->categories->pluck('name')->all());
    });
});

describe('managing labels and categories', function () {
    it('lets owner and admin create, rename, recolour and delete, and members and viewers not', function (string $who, bool $allowed) {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Old', 'color' => '#111111']);
        $category = Category::factory()->create(['team_id' => $w['team']->id, 'name' => 'Old cat', 'color' => '#111111']);
        $status = fn ($r) => $allowed ? $r->assertSessionHasNoErrors()->assertRedirect() : $r->assertForbidden();
        $user = $w[$who];

        $status($this->actingAs($user)->post(route('teams.labels.store', $w['team']), ['name' => 'Bug', 'color' => '#ff0000']));
        $status($this->actingAs($user)->patch(route('teams.labels.update', [$w['team'], $label]), ['name' => 'Renamed', 'color' => '#00ff00']));
        $status($this->actingAs($user)->post(route('teams.categories.store', $w['team']), ['name' => 'Ops', 'color' => '#0000ff']));
        $status($this->actingAs($user)->patch(route('teams.categories.update', [$w['team'], $category]), ['name' => 'Renamed cat', 'color' => '#00ff00']));

        expect($label->fresh()->name)->toBe($allowed ? 'Renamed' : 'Old')->and($label->fresh()->color)->toBe($allowed ? '#00ff00' : '#111111')
            ->and($category->fresh()->name)->toBe($allowed ? 'Renamed cat' : 'Old cat')
            ->and(Label::where('name', 'Bug')->exists())->toBe($allowed)->and(Category::where('name', 'Ops')->exists())->toBe($allowed);

        $status($this->actingAs($user)->delete(route('teams.labels.destroy', [$w['team'], $label])));
        $status($this->actingAs($user)->delete(route('teams.categories.destroy', [$w['team'], $category])));
        expect(Label::whereKey($label->id)->exists())->toBe(! $allowed)->and(Category::whereKey($category->id)->exists())->toBe(! $allowed);
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

    it('validates name and colour, and keeps names unique inside the team', function () {
        $w = tagWorld();
        Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Taken']);
        $other = Team::factory()->create();

        $this->actingAs($w['owner'])->post(route('teams.labels.store', $w['team']), ['name' => '', 'color' => '#ff0000'])->assertSessionHasErrors('name');
        $this->actingAs($w['owner'])->post(route('teams.labels.store', $w['team']), ['name' => 'X', 'color' => 'red'])->assertSessionHasErrors('color');
        $this->actingAs($w['owner'])->post(route('teams.labels.store', $w['team']), ['name' => 'Taken', 'color' => '#ff0000'])->assertSessionHasErrors('name');
        $this->actingAs($w['owner'])->post(route('teams.categories.store', $w['team']), ['name' => $w['team']->categories->first()->name, 'color' => '#ff0000'])->assertSessionHasErrors('name');
        Label::factory()->create(['team_id' => $other->id, 'name' => 'Shared name']);
        $this->actingAs($w['owner'])->post(route('teams.labels.store', $w['team']), ['name' => 'Shared name', 'color' => '#ff0000'])->assertSessionHasNoErrors();
    });

    it('answers 404 for a label or category of another team', function () {
        $w = tagWorld();
        $foreign = Label::factory()->create();
        $foreignCategory = Category::factory()->create();

        $this->actingAs($w['owner'])->patch(route('teams.labels.update', [$w['team'], $foreign]), ['name' => 'x', 'color' => '#ffffff'])->assertNotFound();
        $this->actingAs($w['owner'])->delete(route('teams.labels.destroy', [$w['team'], $foreign]))->assertNotFound();
        $this->actingAs($w['owner'])->patch(route('teams.categories.update', [$w['team'], $foreignCategory]), ['name' => 'x', 'color' => '#ffffff'])->assertNotFound();
        $this->actingAs($w['owner'])->delete(route('teams.categories.destroy', [$w['team'], $foreignCategory]))->assertNotFound();
    });

    it('refuses every change on an archived team', function (string $who) {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $category = $w['team']->categories()->first();
        $w['team']->forceFill(['archived_at' => now()])->save();
        $user = $w[$who];

        $this->actingAs($user)->post(route('teams.labels.store', $w['team']), ['name' => 'New', 'color' => '#ff0000'])->assertForbidden();
        $this->actingAs($user)->patch(route('teams.labels.update', [$w['team'], $label]), ['name' => 'New', 'color' => '#ff0000'])->assertForbidden();
        $this->actingAs($user)->delete(route('teams.labels.destroy', [$w['team'], $label]))->assertForbidden();
        $this->actingAs($user)->post(route('teams.categories.store', $w['team']), ['name' => 'New', 'color' => '#ff0000'])->assertForbidden();
        $this->actingAs($user)->patch(route('teams.categories.update', [$w['team'], $category]), ['name' => 'New', 'color' => '#ff0000'])->assertForbidden();
        $this->actingAs($user)->delete(route('teams.categories.destroy', [$w['team'], $category]))->assertForbidden();

        expect(Label::whereKey($label->id)->exists())->toBeTrue()->and(Category::whereKey($category->id)->exists())->toBeTrue();
        $this->actingAs($user)->get(route('teams.tags.index', $w['team']))->assertOk();
    })->with(['owner', 'admin']);
});

describe('non-members', function () {
    it('get 404 on every label and category route', function () {
        $w = tagWorld();
        $outsider = User::factory()->create();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $category = $w['team']->categories()->first();
        $body = ['name' => 'x', 'color' => '#ffffff'];

        $this->actingAs($outsider)->get(route('teams.tags.index', $w['team']))->assertNotFound();
        $this->actingAs($outsider)->post(route('teams.labels.store', $w['team']), $body)->assertNotFound();
        $this->actingAs($outsider)->patch(route('teams.labels.update', [$w['team'], $label]), $body)->assertNotFound();
        $this->actingAs($outsider)->delete(route('teams.labels.destroy', [$w['team'], $label]))->assertNotFound();
        $this->actingAs($outsider)->post(route('teams.categories.store', $w['team']), $body)->assertNotFound();
        $this->actingAs($outsider)->patch(route('teams.categories.update', [$w['team'], $category]), $body)->assertNotFound();
        $this->actingAs($outsider)->delete(route('teams.categories.destroy', [$w['team'], $category]))->assertNotFound();

        expect(Label::whereKey($label->id)->exists())->toBeTrue();
    });

    it('redirect guests to login', function () {
        $w = tagWorld();

        $this->get(route('teams.tags.index', $w['team']))->assertRedirect(route('login'));
    });
});

describe('the management page', function () {
    it('lists the labels and categories to every role', function (string $who) {
        $w = tagWorld();
        Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Visible label', 'color' => '#abcdef']);

        $html = $this->actingAs($w[$who])->get(route('teams.tags.index', $w['team']))->assertOk()->assertSee('Visible label')->assertSee('#abcdef')->getContent();

        foreach ($w['team']->categories as $category) {
            expect($html)->toContain(e($category->name));
        }
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('has ability buttons: enabled for owner and admin, with the reason for member and viewer', function (string $who, bool $allowed) {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $category = $w['team']->categories()->first();

        $html = $this->actingAs($w[$who])->get(route('teams.tags.index', $w['team']))->getContent();

        foreach (['label-create:'.$w['team']->id, 'category-create:'.$w['team']->id, 'label-save:'.$label->id, 'label-delete:'.$label->id, 'category-save:'.$category->id, 'category-delete:'.$category->id] as $target) {
            $control = controlFor($html, 'manageTags', $target);
            $allowed ? expectEnabled($control) : expectDisabledWith($control, DenialReason::NeedsManager);
        }
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

    it('shows the archive reason on an archived team', function () {
        $w = tagWorld();
        $w['team']->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($w['owner'])->get(route('teams.tags.index', $w['team']))->getContent();

        expectDisabledWith(controlFor($html, 'manageTags', 'label-create:'.$w['team']->id), DenialReason::TeamArchived);
    });

    it('is linked from the team page', function () {
        $w = tagWorld();

        $this->actingAs($w['member'])->get(route('teams.show', $w['team']))->assertOk()->assertSee(route('teams.tags.index', $w['team']));
    });
});

describe('tagging a task (G15)', function () {
    it('lets owner, admin and member set a category and labels from the task team; viewers are refused', function (string $who, bool $allowed) {
        $w = tagWorld();
        $category = $w['team']->categories()->first();
        $labels = Label::factory()->count(2)->create(['team_id' => $w['team']->id]);

        $response = $this->actingAs($w[$who])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['category_id' => $category->id, 'label_ids' => $labels->pluck('id')->all()]));

        $allowed ? $response->assertSessionHasNoErrors() : $response->assertForbidden();
        expect($w['task']->fresh()->category_id)->toBe($allowed ? $category->id : null)
            ->and($w['task']->labels()->pluck('labels.id')->sort()->values()->all())->toBe($allowed ? $labels->pluck('id')->sort()->values()->all() : []);
    })->with([['owner', true], ['admin', true], ['member', true], ['viewer', false]]);

    it('removes labels when the list shrinks and leaves them alone when the field is not sent', function () {
        $w = tagWorld();
        $labels = Label::factory()->count(2)->create(['team_id' => $w['team']->id]);
        $w['task']->labels()->attach($labels->pluck('id'));

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), tagForm($w['task']))->assertSessionHasNoErrors();
        expect($w['task']->labels()->count())->toBe(2);

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['label_ids' => [$labels[0]->id]]))->assertSessionHasNoErrors();
        expect($w['task']->labels()->pluck('labels.id')->all())->toBe([$labels[0]->id]);

        $this->actingAs($w['member'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['label_ids' => ['']]))->assertSessionHasNoErrors();
        expect($w['task']->labels()->count())->toBe(0);
    });

    it('refuses a label or category of another team', function () {
        $w = tagWorld();
        $foreignLabel = Label::factory()->create();
        $foreignCategory = Category::factory()->create();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['label_ids' => [$foreignLabel->id]]))->assertSessionHasErrors('label_ids.0');
        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['category_id' => $foreignCategory->id]))->assertSessionHasErrors('category_id');

        expect($w['task']->labels()->count())->toBe(0)->and($w['task']->fresh()->category_id)->toBeNull();
    });

    it('refuses labels and a category on creation outside the team too, and accepts them inside', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $foreign = Label::factory()->create();
        $category = $w['team']->categories()->first();
        $base = ['title' => 'Tagged new', 'status' => 'backlog', 'priority' => 'medium', 'project_id' => $w['project']->id];

        $this->actingAs($w['member'])->post(route('tasks.store'), [...$base, 'label_ids' => [$foreign->id]])->assertSessionHasErrors('label_ids.0');
        $this->actingAs($w['member'])->post(route('tasks.store'), [...$base, 'label_ids' => [$label->id], 'category_id' => $category->id])->assertSessionHasNoErrors();

        $task = Task::where('title', 'Tagged new')->firstOrFail();
        expect($task->labels()->pluck('labels.id')->all())->toBe([$label->id])->and($task->category_id)->toBe($category->id);
    });

    it('offers no team tags on an independent task', function () {
        $w = tagWorld();
        $task = Task::factory()->create(['user_id' => $w['member']->id, 'project_id' => null, 'parent_task_id' => null, 'category_id' => null]);
        $label = Label::factory()->create(['team_id' => $w['team']->id]);

        $this->actingAs($w['member'])->put(route('tasks.update', $task), tagForm($task, ['label_ids' => [$label->id]]))->assertSessionHasErrors('label_ids.0');
        $this->actingAs($w['member'])->put(route('tasks.update', $task), tagForm($task, ['category_id' => $w['team']->categories()->first()->id]))->assertSessionHasErrors('category_id');
    });

    it('does not let an assignee who cannot edit change the tags', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $w['task']->assignees()->attach($w['viewer']->id, ['assigned_by' => $w['owner']->id]);

        $this->actingAs($w['viewer'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['label_ids' => [$label->id], 'category_id' => $w['team']->categories()->first()->id]))->assertSessionHasNoErrors();

        expect($w['task']->labels()->count())->toBe(0)->and($w['task']->fresh()->category_id)->toBeNull();
    });

    it('refuses tag changes on an archived project or team', function (string $what) {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['label_ids' => [$label->id]]))->assertForbidden();

        expect($w['task']->labels()->count())->toBe(0);
    })->with(['project', 'team']);

    it('drops the tags when the task moves to a project of another team', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $w['task']->labels()->attach($label->id);
        $w['task']->update(['category_id' => $w['team']->categories()->first()->id]);
        $otherTeam = Team::factory()->create(['owner_id' => $w['owner']->id]);
        $otherProject = Project::factory()->create(['team_id' => $otherTeam->id, 'created_by' => $w['owner']->id]);

        $this->actingAs($w['owner'])->put(route('tasks.update', $w['task']), tagForm($w['task'], ['project_id' => $otherProject->id]))->assertSessionHasNoErrors();

        expect($w['task']->fresh()->project_id)->toBe($otherProject->id)->and($w['task']->fresh()->category_id)->toBeNull()->and($w['task']->labels()->count())->toBe(0);
    });
});

describe('deleting a label or category', function () {
    it('detaches it from every task and leaves the tasks in place', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $category = Category::factory()->create(['team_id' => $w['team']->id]);
        $tasks = Task::factory()->count(2)->create(['project_id' => $w['project']->id, 'parent_task_id' => null, 'category_id' => $category->id]);
        $tasks->each(fn (Task $task) => $task->labels()->attach($label->id));

        $this->actingAs($w['admin'])->delete(route('teams.labels.destroy', [$w['team'], $label]))->assertRedirect();
        $this->actingAs($w['admin'])->delete(route('teams.categories.destroy', [$w['team'], $category]))->assertRedirect();

        expect(Task::whereIn('id', $tasks->pluck('id'))->count())->toBe(2)
            ->and(DB::table('task_labels')->whereIn('task_id', $tasks->pluck('id'))->count())->toBe(0)
            ->and(Task::whereIn('id', $tasks->pluck('id'))->whereNotNull('category_id')->count())->toBe(0);
    });
});

describe('filters on the tasks list', function () {
    it('returns the tasks with the label, and only visible ones', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id]);
        $tagged = Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null, 'title' => 'Tagged alpha one']);
        $plain = Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null, 'title' => 'Plain beta two']);
        $tagged->labels()->attach($label->id);
        $outsider = User::factory()->create();

        $this->actingAs($w['viewer'])->get(route('tasks.index', ['label_id' => $label->id]))->assertOk()->assertSee('Tagged alpha one')->assertDontSee('Plain beta two');
        $this->actingAs($outsider)->get(route('tasks.index', ['label_id' => $label->id]))->assertOk()->assertDontSee('Tagged alpha one');
        expect($plain->exists)->toBeTrue();
    });

    it('returns the tasks with the category, and only visible ones', function () {
        $w = tagWorld();
        $category = $w['team']->categories()->first();
        Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null, 'title' => 'Categorised gamma', 'category_id' => $category->id]);
        Task::factory()->create(['project_id' => $w['project']->id, 'parent_task_id' => null, 'title' => 'Uncategorised delta', 'category_id' => null]);
        $outsider = User::factory()->create();

        $this->actingAs($w['member'])->get(route('tasks.index', ['category_id' => $category->id]))->assertOk()->assertSee('Categorised gamma')->assertDontSee('Uncategorised delta');
        $this->actingAs($outsider)->get(route('tasks.index', ['category_id' => $category->id]))->assertOk()->assertDontSee('Categorised gamma');
    });

    it('combines both filters and offers them in the filter bar from the user\'s own teams only', function () {
        $w = tagWorld();
        $mine = Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Mine label']);
        $foreign = Label::factory()->create(['name' => 'Foreign label']);

        $html = $this->actingAs($w['member'])->get(route('tasks.index', ['label_id' => $mine->id]))->getContent();

        expect($html)->toContain('name="label_id"')->toContain('name="category_id"')->toContain('Mine label')->not->toContain('Foreign label');
        expect($foreign->exists)->toBeTrue();
    });
});

describe('chips', function () {
    it('show the labels on the task row and in the dialog data', function () {
        $w = tagWorld();
        $label = Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Chip label', 'color' => '#123abc']);
        $w['task']->labels()->attach($label->id);

        foreach ([route('tasks.index'), route('projects.show', $w['project'])] as $url) {
            $html = $this->actingAs($w['member'])->get($url)->assertOk()->getContent();
            expect($html)->toContain('data-label-chip')->toContain('Chip label')->toContain('#123abc')->toContain('label_ids');
        }
    });

    it('offers only the task team tags in the dialogs', function () {
        $w = tagWorld();
        Label::factory()->create(['team_id' => $w['team']->id, 'name' => 'Own team label']);
        Label::factory()->create(['name' => 'Elsewhere label']);

        $html = $this->actingAs($w['member'])->get(route('tasks.index'))->getContent();

        expect($html)->toContain('Own team label')->not->toContain('Elsewhere label');
    });
});
