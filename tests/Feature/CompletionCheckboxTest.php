<?php

use App\Enums\DenialReason;
use App\Enums\TaskStatus;
use App\Models\Project;

/**
 * The list's completion checkbox follows the change-status rule (Q26, G16): someone who may not
 * change the status sees it disabled with the reason, and the server refuses them anyway.
 */
beforeEach(function () {
    [$this->team, $this->owner] = teamWithMember('owner');
    [, $this->viewer] = teamWithMember('viewer', $this->team);
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'created_by' => $this->owner->id]);
    $this->task = projectTask($this->project, $this->owner);
    $this->task->update(['status' => 'backlog']);
});

function checkboxFor(mixed $test, mixed $user): array
{
    $html = $test->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent();

    return controlFor($html, 'updateProgress', 'complete:'.$test->task->id);
}

it('is enabled for someone who may change the status', function () {
    expectEnabled(checkboxFor($this, $this->owner));
});

it('is disabled for a viewer, with the reason', function () {
    expectDisabledWith(checkboxFor($this, $this->viewer), DenialReason::ViewerReadOnly);
});

it('is disabled in an archived project, with the reason', function () {
    $this->project->forceFill(['archived_at' => now()])->save();

    expectDisabledWith(checkboxFor($this, $this->owner), DenialReason::ProjectArchived);
});

it('refuses a request sent by hand', function (bool $archived, string $who) {
    if ($archived) {
        $this->project->forceFill(['archived_at' => now()])->save();
    }

    $this->actingAs($this->{$who})->put(route('tasks.update', $this->task), ['status' => 'completed'])->assertForbidden();

    expect($this->task->fresh()->status)->toBe(TaskStatus::Backlog);
})->with([
    'a viewer' => [false, 'viewer'],
    'the owner in an archived project' => [true, 'owner'],
]);
