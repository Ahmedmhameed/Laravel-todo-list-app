<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

/**
 * Walkthrough group 4 (items 12 to 20): small defects in labels, badges, colors, titles,
 * messages and the disabled-control reason.
 */
function polishNodes(string $html, string $query): DOMNodeList
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return (new DOMXPath($dom))->query($query);
}

describe('12 disabled controls keep the reason out of the row', function () {
    it('renders the reason as a tooltip, still described and still in the markup', function () {
        $team = Team::factory()->create();
        [, $viewer] = teamWithMember('viewer', $team);
        $project = Project::factory()->create(['team_id' => $team->id]);

        $html = $this->actingAs($viewer)->get(route('projects.show', $project))->assertOk()->getContent();
        $reason = polishNodes($html, '//*[@data-ability="createTask"][not(ancestor::header)]//span[@id]')->item(0);

        expect($reason)->not->toBeNull()
            ->and(trim($reason->textContent))->toBe(DenialReason::ViewerReadOnly->message())
            ->and($reason->getAttribute('role'))->toBe('tooltip')
            ->and($reason->getAttribute('class'))->toContain('absolute')->toContain('hidden')->toContain('group-hover/ability:block')
            ->and(polishNodes($html, '//*[@data-ability="createTask"][not(ancestor::header)]//button[@aria-describedby="'.$reason->getAttribute('id').'"]'))->toHaveCount(1);
    });

    it('leaves nothing in the flow of the row for an enabled control', function () {
        $team = Team::factory()->create();
        [, $member] = teamWithMember('member', $team);
        $project = Project::factory()->create(['team_id' => $team->id]);

        $html = $this->actingAs($member)->get(route('projects.show', $project))->getContent();

        expect(polishNodes($html, '//*[@data-ability="createTask"][not(ancestor::header)]//span[@role="tooltip"]'))->toHaveCount(0);
    });
});

describe('13 one status badge on the project page', function () {
    it('shows only Archived on an archived project', function () {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        $project = Project::factory()->archived()->create(['team_id' => $team->id, 'status' => 'active']);

        $html = $this->actingAs($owner)->get(route('projects.show', $project))->getContent();

        expect(polishNodes($html, '//*[@data-project-status-badge]'))->toHaveCount(1)
            ->and(trim(polishNodes($html, '//*[@data-project-status-badge]')->item(0)->textContent))->toBe('Archived');
    });

    it('shows the status of an active project', function () {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        $project = Project::factory()->create(['team_id' => $team->id, 'status' => 'on_hold', 'archived_at' => null]);

        $html = $this->actingAs($owner)->get(route('projects.show', $project))->getContent();

        expect(polishNodes($html, '//*[@data-project-status-badge]'))->toHaveCount(1)
            ->and(trim(polishNodes($html, '//*[@data-project-status-badge]')->item(0)->textContent))->toBe('on hold');
    });
});

describe('14 csrf meta', function () {
    it('is on every dashboard page', function (string $route) {
        $html = $this->actingAs(User::factory()->create())->get(route($route))->assertOk()->getContent();

        expect(polishNodes($html, '//meta[@name="csrf-token"]'))->toHaveCount(1);
    })->with(['dashboard.index', 'tasks.index', 'projects.index', 'teams.index', 'dashboard.settings', 'dashboard.reports', 'dashboard.search']);
});

describe('15 buttons that used an undefined class', function () {
    it('defines gradient-button so the label is readable', function (string $route) {
        $html = test()->get(route($route))->assertOk()->getContent();

        expect($html)->toContain('gradient-button')->toMatch('/\.gradient-button\s*\{[^}]*background/');
    })->with(['password.request']);
});

describe('16 titles', function () {
    it('ends every page title with Apex Task, in the same pattern', function (string $route) {
        $html = $this->actingAs(User::factory()->create())->get(route($route))->assertOk()->getContent();
        preg_match('/<title>(.*?)<\/title>/s', $html, $title);

        expect($title[1])->toMatch('/^[A-Za-z ]+ \| Apex Task$/');
    })->with(['dashboard.index', 'tasks.index', 'projects.index', 'teams.index', 'dashboard.settings', 'dashboard.reports', 'dashboard.search', 'dashboard.calendar', 'dashboard.activity', 'dashboard.notifications', 'trash.index']);

    it('uses the same pattern on project and team pages', function () {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        $project = Project::factory()->create(['team_id' => $team->id, 'name' => 'Apollo']);

        expect($this->actingAs($owner)->get(route('projects.show', $project))->getContent())->toContain('<title>Apollo | Apex Task</title>')
            ->and($this->actingAs($owner)->get(route('teams.show', $team))->getContent())->toContain('<title>'.e($team->name).' | Apex Task</title>');
    });
});

describe('17 team member flash', function () {
    it('reads "is now a member" and shows near the top of the page', function (string $role, string $phrase) {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        [, $target] = teamWithMember($role === 'member' ? 'viewer' : 'member', $team);

        $page = $this->actingAs($owner)->from(route('teams.show', $team))->followingRedirects()
            ->patch(route('teams.members.update', [$team, $target->id]), ['role' => $role])->assertOk();
        $html = $page->getContent();

        expect($html)->toContain(e($target->name)." is now {$phrase}.");
        expect(strpos($html, 'data-flash'))->toBeLessThan(strpos($html, 'data-team-page'))
            ->and(substr_count($html, "is now {$phrase}."))->toBe(1);
    })->with([['member', 'a member'], ['viewer', 'a viewer'], ['admin', 'an admin']]);

    it('shows a flash from any redirect on a dashboard page', function () {
        $user = User::factory()->create();

        $html = $this->actingAs($user)->withSession(['status' => 'Project created.'])->get(route('projects.index'))->getContent();

        expect($html)->toContain('data-flash')->toContain('Project created.');
    });
});

describe('18 owner row', function () {
    it('shows Owner in the role select of the owner row and keeps it from being submitted as a role', function () {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        teamWithMember('member', $team);

        $html = $this->actingAs($owner)->get(route('teams.show', $team))->getContent();
        $row = polishNodes($html, '//*[@data-member-role="owner"]//select[@name="role"]/option[@selected]');

        expect($row)->toHaveCount(1)->and(trim($row->item(0)->textContent))->toBe('Owner')
            ->and(polishNodes($html, '//*[@data-member-role="owner"]//select[@name="role"]')->item(0)->hasAttribute('disabled'))->toBeTrue();
    });

    it('keeps the admin, member and viewer rows as they were', function (string $role) {
        $team = Team::factory()->create();
        [, $owner] = teamWithMember('owner', $team, $team->owner);
        teamWithMember($role, $team);

        $html = $this->actingAs($owner)->get(route('teams.show', $team))->getContent();
        $selected = polishNodes($html, '//*[@data-member-role="'.$role.'"]//select[@name="role"]/option[@selected]');

        expect($selected)->toHaveCount(1)->and($selected->item(0)->getAttribute('value'))->toBe($role);
    })->with(['admin', 'member', 'viewer']);
});

describe('19 delete reasons', function () {
    it('tells team members and admins that only the owner deletes, and the owner to archive first', function (string $role, DenialReason $reason) {
        [$team, $user] = teamWithMember($role);

        expect(Gate::forUser($user)->inspect('delete', $team)->message())->toBe($reason->message());
    })->with([['owner', DenialReason::ArchiveFirst], ['admin', DenialReason::OwnerOnlyDeletes], ['member', DenialReason::OwnerOnlyDeletes], ['viewer', DenialReason::OwnerOnlyDeletes]]);

    it('says Only the owner can delete', function () {
        expect(DenialReason::OwnerOnlyDeletes->message())->toBe('Only the owner can delete.');
    });

    it('tells project members and viewers that only owners and admins delete', function (string $role, DenialReason $reason) {
        [$project, $user] = projectWithMember($role);

        expect(Gate::forUser($user)->inspect('delete', $project)->message())->toBe($reason->message());
    })->with([['owner', DenialReason::ArchiveFirst], ['admin', DenialReason::ArchiveFirst], ['member', DenialReason::NeedsManager], ['viewer', DenialReason::NeedsManager]]);
});

describe('20 icon font', function () {
    it('preloads the icon font and blocks instead of swapping, so icon names never show as text', function () {
        $html = $this->actingAs(User::factory()->create())->get(route('dashboard.index'))->getContent();

        expect(polishNodes($html, '//link[@rel="preload"][@as="style"][contains(@href,"Material+Symbols")]'))->toHaveCount(1)
            ->and(polishNodes($html, '//link[@rel="stylesheet"][contains(@href,"Material+Symbols")]'))->toHaveCount(1)
            ->and(polishNodes($html, '//link[@rel="preconnect"][contains(@href,"fonts.gstatic.com")]'))->toHaveCount(1)
            ->and($html)->toContain('display=block')->not->toContain('display=swap');
    });
});
