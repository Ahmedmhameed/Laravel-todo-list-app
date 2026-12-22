<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

/**
 * Create a team and give an existing or new user the requested team role.
 *
 * @return array{0: Team, 1: User}
 */
function teamWithMember(string $role, ?Team $team = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $team ??= Team::factory()->create(['owner_id' => $role === 'owner' ? $user->id : User::factory()]);

    $team->members()->syncWithoutDetaching([$user->id => ['role' => $role, 'joined_at' => now()]]);

    return [$team, $user];
}

/**
 * Create a project inside a team and attach the user with an explicit project role.
 */
function projectWithMember(string $role, ?Project $project = null, ?User $user = null): array
{
    $user ??= User::factory()->create();
    $project ??= Project::factory()->create();

    $project->members()->syncWithoutDetaching([$user->id => ['role' => $role]]);

    return [$project, $user];
}

/**
 * A project task created by another user, so ownership never leaks into role checks.
 */
function projectTask(Project $project, ?User $creator = null): Task
{
    return Task::factory()->create([
        'project_id' => $project->id,
        'user_id' => $creator->id ?? User::factory()->create()->id,
    ]);
}

/**
 * An XPath query whose matches are elements, as every query in these tests is.
 *
 * @return DOMNodeList<DOMElement>
 */
function elementsAt(DOMXPath $xpath, string $query, ?DOMNode $context = null): DOMNodeList
{
    /** @var DOMNodeList<DOMElement> */
    return $xpath->query($query, $context);
}

/**
 * Inspect the markup of a rendered page for x-ability-button controls (Q26).
 *
 * @return list<array{target: string|null, allowed: bool, disabled: bool, reason: string|null, described: bool}>
 */
function controlsIn(string $html, string $ability): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
    $xpath = new DOMXPath($dom);

    $controls = [];

    // The top bar repeats the create-task control on every page (walkthrough 7); the page's own controls are counted here.
    foreach (elementsAt($xpath, '//*[@data-ability="'.$ability.'"][not(ancestor::header)]') as $wrapper) {
        $control = elementsAt($xpath, './/*[@data-ability-control]', $wrapper)->item(0);
        $describedBy = $control?->getAttribute('aria-describedby');
        $reason = $describedBy ? elementsAt($xpath, './/*[@id="'.$describedBy.'"]', $wrapper)->item(0) : null;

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

/**
 * A team roster for the member management tests (P2-03): one user per role, plus a second admin and member.
 *
 * One user per role, plus a second admin and a second member, in one team.
 *
 * @return array{team: Team, owner: User, admin: User, admin2: User, member: User, member2: User, viewer: User}
 */
function roster(bool $archived = false): array
{
    $roster = ['team' => Team::factory()->create(['archived_at' => $archived ? now() : null])];
    $roster['owner'] = $roster['team']->owner;

    teamWithMember('owner', $roster['team'], $roster['owner']);

    foreach (['admin' => 'admin', 'admin2' => 'admin', 'member' => 'member', 'member2' => 'member', 'viewer' => 'viewer'] as $key => $role) {
        [, $roster[$key]] = teamWithMember($role, $roster['team']);
    }

    return $roster;
}

function roleOf(Team $team, User $user): ?string
{
    return DB::table('team_members')->where('team_id', $team->id)->where('user_id', $user->id)->value('role');
}
