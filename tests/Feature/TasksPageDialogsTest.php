<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

/**
 * Walkthrough bug 3: the task dialogs must live inside the x-data root of the page, or the
 * buttons that open them change state the dialogs never see.
 */
function tasksPageXpath(string $html): DOMXPath
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return new DOMXPath($dom);
}

it('keeps every dialog and the new task button inside the taskPage root', function (string $view) {
    $user = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
    Task::factory()->create(['user_id' => $user->id, 'project_id' => $project->id]);

    $html = $this->actingAs($user)->get(route('tasks.index', ['view' => $view]))->assertOk()->getContent();
    $xpath = tasksPageXpath($html);

    $roots = elementsAt($xpath, '//*[@x-data="taskPage()"]');
    expect($roots)->toHaveCount(1);

    foreach (['createOpen', 'editOpen', 'deleteOpen', 'detailsOpen'] as $flag) {
        $all = elementsAt($xpath, '//*[@x-show="'.$flag.'"]')->length;
        $inside = elementsAt($xpath, '//*[@x-data="taskPage()"]//*[@x-show="'.$flag.'"]')->length;

        expect($all)->toBeGreaterThan(0)->and($inside)->toBe($all, "dialog {$flag} sits outside the taskPage root");
    }

    expect(elementsAt($xpath, '//*[@x-data="taskPage()"]//*[@data-ability="create" or @data-ability="createTask"]')->length)->toBeGreaterThan(0);
})->with(['list', 'board', 'table']);

it('has exactly one x-data root for the page content', function () {
    $user = User::factory()->create();
    $html = $this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();

    expect(tasksPageXpath($html)->query('//*[@x-data="taskPage()"]/*[self::main]')->length)->toBe(1);
});
