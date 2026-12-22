<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;

/**
 * Walkthrough bugs 7, 9 and 11: the top-bar Create Task button follows the create ability and
 * opens the dialog, the task dialog preselects the current project, and the project dialog
 * preselects the team and shows its validation error.
 *
 * @return DOMNodeList<DOMElement>
 */
function createEntryNodes(string $html, string $query): DOMNodeList
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return elementsAt(new DOMXPath($dom), $query);
}

function createEntryTeamAs(string $role): array
{
    $team = Team::factory()->create();
    [, $user] = teamWithMember($role, $team, $role === 'owner' ? $team->owner : null);

    return [$team, $user];
}

describe('top-bar Create Task', function () {
    it('is an enabled ability button wired to the create dialog on every dashboard page', function (string $route) {
        $user = User::factory()->create();

        $html = $this->actingAs($user)->get(route($route))->assertOk()->getContent();
        $button = createEntryNodes($html, '//header//*[@data-ability="create"]')->item(0);

        expect($button)->not->toBeNull()
            ->and($button->getAttribute('data-allowed'))->toBe('true')
            ->and($html)->toContain('open-task-create');
    })->with(['dashboard.index', 'tasks.index', 'projects.index', 'teams.index']);

    it('is disabled with the reason for a viewer on a project page and enabled for others', function (string $role, bool $allowed) {
        [$team, $user] = createEntryTeamAs($role);
        $project = Project::factory()->create(['team_id' => $team->id]);

        $html = $this->actingAs($user)->get(route('projects.show', $project))->assertOk()->getContent();
        $wrapper = createEntryNodes($html, '//header//*[@data-ability="createTask"]')->item(0);

        expect($wrapper->getAttribute('data-allowed'))->toBe($allowed ? 'true' : 'false');

        if (! $allowed) {
            expect(trim(createEntryNodes($html, '//header//*[@data-ability="createTask"]//span[@id]')->item(0)->textContent))
                ->toBe(DenialReason::ViewerReadOnly->message());
            expect(createEntryNodes($html, '//header//*[@data-ability="createTask"]//button[@disabled]')->length)->toBe(1);
        }
    })->with([['owner', true], ['admin', true], ['member', true], ['viewer', false]]);

    it('is handled by the pages that own a create dialog', function (string $url) {
        $user = User::factory()->create();
        $html = $this->actingAs($user)->get($url)->assertOk()->getContent();

        expect($html)->toContain('@open-task-create.window.prevent');
    })->with(fn () => ['/tasks']);

    it('is handled on the project page', function () {
        [$team, $user] = createEntryTeamAs('member');
        $project = Project::factory()->create(['team_id' => $team->id]);

        expect($this->actingAs($user)->get(route('projects.show', $project))->getContent())->toContain('@open-task-create.window.prevent');
    });

    it('opens the create dialog on /tasks when asked with ?create=1', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('tasks.index', ['create' => 1]))->assertSee('createOpen: true', false);
        $this->actingAs($user)->get(route('tasks.index'))->assertSee('createOpen: false', false)->assertDontSee('createOpen: true', false);
    });
});

describe('task dialog on a project page', function () {
    it('preselects the project', function () {
        [$team, $user] = createEntryTeamAs('member');
        $project = Project::factory()->create(['team_id' => $team->id]);

        $html = $this->actingAs($user)->get(route('projects.show', $project))->getContent();

        $selected = createEntryNodes($html, '//select[@name="project_id"]/option[@selected]');
        expect($selected)->toHaveCount(1)->and($selected->item(0)->getAttribute('value'))->toBe((string) $project->id);
    });

    it('keeps Independent as the default on /tasks', function () {
        $user = User::factory()->create();
        Project::factory()->create(['created_by' => $user->id, 'team_id' => Team::factory()->create(['owner_id' => $user->id])->id]);

        $html = $this->actingAs($user)->get(route('tasks.index'))->getContent();

        expect(createEntryNodes($html, '//*[@x-show="createOpen"]//select[@name="project_id"]/option[@selected]'))->toHaveCount(0);
    });
});

describe('project dialog', function () {
    it('preselects the team when opened from the team page', function () {
        [$team, $user] = createEntryTeamAs('owner');

        $html = $this->actingAs($user)->get(route('teams.show', $team))->getContent();

        $selected = createEntryNodes($html, '//select[@name="team_id"]/option[@selected]');
        expect($selected)->toHaveCount(1)->and($selected->item(0)->getAttribute('value'))->toBe((string) $team->id);
    });

    it('does not preselect a team on the projects page', function () {
        [, $user] = createEntryTeamAs('owner');

        $html = $this->actingAs($user)->get(route('projects.index'))->getContent();

        expect(createEntryNodes($html, '//select[@name="team_id"]/option[@selected]'))->toHaveCount(0);
    });

    it('shows the team error next to the field and reopens the dialog', function () {
        [$team, $user] = createEntryTeamAs('owner');

        $page = $this->actingAs($user)->from(route('projects.index'))->followingRedirects()
            ->post(route('projects.store'), ['name' => 'No team'])->assertOk();

        $html = $page->getContent();
        $error = createEntryNodes($html, '//select[@name="team_id"]/ancestor::div[contains(@class,"space-y-1.5")][1]//p[contains(@class,"text-error")]');

        expect($error)->toHaveCount(1)->and(trim($error->item(0)->textContent))->toBe('Choose a team for the project.')
            ->and($html)->toContain('createOpen: true')
            ->and(Project::where('name', 'No team')->exists())->toBeFalse();
    });

    it('keeps the typed name and the chosen team after an error', function () {
        [$team, $user] = createEntryTeamAs('owner');

        $html = $this->actingAs($user)->from(route('projects.index'))->followingRedirects()
            ->post(route('projects.store'), ['team_id' => $team->id])->getContent();

        expect($html)->toContain('The name field is required.');
        expect(createEntryNodes($html, '//select[@name="team_id"]/option[@selected]')->item(0)?->getAttribute('value'))->toBe((string) $team->id);
    });
});
