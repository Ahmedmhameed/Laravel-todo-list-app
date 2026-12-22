<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;

/**
 * G41: the project list of the task dialogs, and what a save does with a task's project.
 *
 * @return array{team: Team, owner: User, admin: User, member: User, mine: Project, other: Project, foreign: Project}
 */
function choiceScenario(): array
{
    [$team, $owner] = teamWithMember('owner');
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);

    // Neither project was created by the member, and nobody added them to one by name.
    $mine = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id, 'name' => 'Alpha']);
    $other = Project::factory()->create(['team_id' => $team->id, 'created_by' => $admin->id, 'name' => 'Beta']);
    $foreign = Project::factory()->create(['name' => 'Elsewhere']);

    return compact('team', 'owner', 'admin', 'member', 'mine', 'other', 'foreign');
}

/** @param  array<string, mixed>  $overrides */
function choiceForm(array $overrides = []): array
{
    return array_merge(['title' => 'Edited', 'status' => 'backlog', 'priority' => 'low'], $overrides);
}

/**
 * The options of the project select of one task dialog.
 *
 * @return array<int|string, array{label: string, disabled: bool}>
 */
function projectOptions(string $html, string $dialog): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
    $xpath = new DOMXPath($dom);
    $options = [];

    foreach (elementsAt($xpath, '//select[@data-project-choice="'.$dialog.'"]/option') as $option) {
        $options[$option->getAttribute('value')] = [
            'label' => trim($option->textContent),
            'disabled' => $option->hasAttribute('disabled') || $option->hasAttribute(':disabled'),
        ];
    }

    return $options;
}

describe('the project list', function () {
    it('holds every project of the member\'s teams in both dialogs', function (string $dialog) {
        $s = choiceScenario();

        $html = $this->actingAs($s['member'])->get(route('tasks.index'))->assertOk()->getContent();
        $options = projectOptions($html, $dialog);

        expect(array_keys($options))->toEqualCanonicalizing(['', $s['mine']->id, $s['other']->id])
            ->and($options[$s['other']->id])->toBe(['label' => 'Beta', 'disabled' => false]);
    })->with(['create', 'edit']);

    it('is the same on a project page', function (string $dialog) {
        $s = choiceScenario();

        $html = $this->actingAs($s['member'])->get(route('projects.show', $s['mine']))->assertOk()->getContent();

        expect(array_keys(projectOptions($html, $dialog)))->toEqualCanonicalizing(['', $s['mine']->id, $s['other']->id]);
    })->with(['create', 'edit']);

    it('lists a project the user cannot add tasks to as disabled, with the reason', function () {
        $s = choiceScenario();
        [, $viewer] = teamWithMember('viewer', $s['team']);
        $s['other']->forceFill(['archived_at' => now()])->save();

        $html = $this->actingAs($viewer)->get(route('tasks.index'))->assertOk()->getContent();
        $options = projectOptions($html, 'create');

        expect($options[$s['mine']->id])->toBe(['label' => 'Alpha (read-only)', 'disabled' => true])
            ->and($options[$s['other']->id])->toBe(['label' => 'Beta (archived)', 'disabled' => true]);
    });

    it('leaves out a team the user was removed from, even for a project they created', function () {
        $s = choiceScenario();
        $s['other']->forceFill(['created_by' => $s['member']->id])->save();
        app(TeamService::class)->removeMember($s['team'], $s['member'], $s['owner']);

        $html = $this->actingAs($s['member'])->get(route('tasks.index'))->assertOk()->getContent();

        expect(array_keys(projectOptions($html, 'create')))->toBe(['']);
    });

    it('keeps a current project that is not listed, read-only and by name', function () {
        $s = choiceScenario();

        $html = $this->actingAs($s['member'])->get(route('tasks.index'))->assertOk()->getContent();

        expect($html)->toContain('data-project-locked')
            ->toContain('x-text="editTask.project_name"')
            ->toContain('name="project_id" :value="editTask.project_id"');
    });
});

describe('saving', function () {
    it('keeps the project when nothing changed', function (string $role) {
        $s = choiceScenario();
        $task = projectTask($s['other']);

        $this->actingAs($s[$role])
            ->put(route('tasks.update', $task), choiceForm(['project_id' => $task->project_id]))
            ->assertSessionHasNoErrors();

        expect($task->refresh()->project_id)->toBe($s['other']->id);
    })->with(['owner', 'admin', 'member']);

    it('keeps a project the user cannot view, and refuses their save', function (array $sent) {
        $s = choiceScenario();
        $task = projectTask($s['foreign']);
        $task->update(['status' => 'backlog']);
        $outsider = User::factory()->create();
        $task->assignees()->attach($outsider->id, ['assigned_at' => now(), 'assigned_by' => $s['owner']->id]);

        $this->actingAs($outsider)
            ->put(route('tasks.update', $task), choiceForm(['status' => 'in_progress', ...array_map(fn () => $task->project_id, $sent)]))
            ->assertNotFound();

        expect($task->refresh()->project_id)->toBe($s['foreign']->id)
            ->and($task->status->value)->toBe('backlog');
    })->with([
        'project sent' => [['project_id' => true]],
        'project not sent' => [[]],
    ]);

    it('makes a task independent when someone who can edit it chooses that', function () {
        $s = choiceScenario();
        $task = projectTask($s['other']);

        $this->actingAs($s['member'])
            ->put(route('tasks.update', $task), choiceForm(['project_id' => '']))
            ->assertSessionHasNoErrors();

        expect($task->refresh()->project_id)->toBeNull();
    });

    it('refuses a project change, with a message, from someone who cannot edit the task', function (string $target) {
        $s = choiceScenario();
        $task = projectTask($s['other']);
        [, $viewer] = teamWithMember('viewer', $s['team']);
        $task->assignees()->attach($viewer->id, ['assigned_at' => now(), 'assigned_by' => $s['owner']->id]);

        $this->actingAs($viewer)->from(route('tasks.index'))
            ->put(route('tasks.update', $task), choiceForm(['project_id' => $target === '' ? '' : $s[$target]->id]))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHasErrors(['project_id' => 'Only someone who can edit this task can change its project.']);

        expect($task->refresh()->project_id)->toBe($s['other']->id)
            ->and($task->title)->not->toBe('Edited');
    })->with(['to Independent' => '', 'to another project' => 'mine']);

    it('refuses a project of another team', function () {
        $s = choiceScenario();
        $task = projectTask($s['other']);

        $this->actingAs($s['member'])->from(route('tasks.index'))
            ->put(route('tasks.update', $task), choiceForm(['project_id' => $s['foreign']->id]))
            ->assertSessionHasErrors(['project_id' => 'You cannot add tasks to this project.']);

        expect($task->refresh()->project_id)->toBe($s['other']->id);
    });

    it('shows the refusal on the page it returns to', function () {
        $s = choiceScenario();
        $task = projectTask($s['other']);

        $this->actingAs($s['member'])->from(route('tasks.index'))->followingRedirects()
            ->put(route('tasks.update', $task), choiceForm(['project_id' => $s['foreign']->id]))
            ->assertSee('data-flash', false)
            ->assertSee('You cannot add tasks to this project.');
    });
});
