<?php

use App\Models\Project;
use App\Models\Task;

/**
 * G48: creating a task in a project you cannot use is 403 before the form is validated, whether
 * the form is empty or complete.
 */
beforeEach(function () {
    $this->roster = roster();
    $this->project = Project::factory()->create([
        'team_id' => $this->roster['team']->id,
        'created_by' => $this->roster['owner']->id,
    ]);
    $this->form = ['title' => 'New', 'status' => 'backlog', 'priority' => 'low', 'project_id' => $this->project->id];
});

it('refuses someone who only views the project, however complete the form is', function (string $case) {
    $user = $this->roster['viewer'];

    if ($case === 'narrowed to viewer on this project') {
        $user = $this->roster['member'];
        $this->project->memberships()->updateOrCreate(['user_id' => $user->id], ['role' => 'viewer']);
    }

    if ($case === 'archived project') {
        $user = $this->roster['owner'];
        $this->project->forceFill(['archived_at' => now()])->save();
    }

    $this->actingAs($user)->postJson(route('tasks.store'), ['project_id' => $this->project->id])->assertForbidden();
    $this->actingAs($user)->postJson(route('tasks.store'), $this->form)->assertForbidden();

    expect(Task::count())->toBe(0);
})->with(['team viewer', 'narrowed to viewer on this project', 'archived project']);
