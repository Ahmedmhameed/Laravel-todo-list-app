<?php

use App\Models\Task;
use App\Models\User;
use App\Services\ActivityRecorder;
use Dom\HTMLDocument;
use Illuminate\Database\QueryException;

/**
 * G47: removing an assignee saves. A multiple select with nothing chosen sends nothing, so the
 * edit form says that the list was submitted.
 */
beforeEach(function () {
    [$this->team, $this->owner] = teamWithMember('owner');
    [, $this->member] = teamWithMember('member', $this->team);
    [$this->project] = projectWithMember('owner', null, $this->owner);
    $this->project->update(['team_id' => $this->team->id]);
    $this->task = Task::factory()->create(['project_id' => $this->project->id, 'user_id' => $this->owner->id, 'title' => 'Kept']);
    $this->task->assignees()->attach($this->member, ['assigned_by' => $this->owner->id, 'assigned_at' => now()]);
});

/**
 * What the Edit Task form sends once the only assignee has been deselected.
 */
function unassignAll(Task $task, array $extra = []): array
{
    return ['title' => $task->title, 'assignee_ids' => '', ...$extra];
}

it('tells the server that the assignee list was submitted, even when it is empty', function () {
    $html = $this->actingAs($this->owner)->get(route('dashboard.tasks'))->assertOk()->getContent();
    $select = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('select[x-model="editTask.assignee_ids"]');
    $marker = $select->closest('form')->querySelector('input[type="hidden"][name="assignee_ids"]');

    expect($marker)->not->toBeNull()
        ->and($marker->getAttribute('value'))->toBe('')
        // A later `assignee_ids[]` must win, so the marker comes first.
        ->and(strpos($html, 'name="assignee_ids" value=""'))->toBeLessThan(strrpos($html, 'x-model="editTask.assignee_ids"'))
        // Assignees the list does not offer are never dropped by an unrelated save.
        ->and($marker->getAttribute(':disabled'))->toContain('editTask.assignee_ids');
});

it('removes the only assignee and says the task was updated', function () {
    $this->actingAs($this->owner)->put(route('tasks.update', $this->task), unassignAll($this->task))
        ->assertSessionHasNoErrors()->assertSessionHas('status', 'Task updated.');

    expect($this->task->assignees()->count())->toBe(0);
});

it('keeps the assignees when the update does not mention them', function () {
    $this->actingAs($this->owner)->put(route('tasks.update', $this->task), ['status' => 'review'])->assertSessionHasNoErrors();

    expect($this->task->assignees()->pluck('users.id')->all())->toBe([$this->member->id]);
});

it('keeps the assignee and says so when the update is refused', function () {
    $this->actingAs($this->owner)->from(route('dashboard.tasks'))
        ->put(route('tasks.update', $this->task), unassignAll($this->task, ['title' => '']))
        ->assertRedirect(route('dashboard.tasks'))
        ->assertSessionMissing('status')
        ->assertSessionHas('error', fn (string $message): bool => str_contains($message, 'not saved') && str_contains($message, 'assignees are unchanged'));

    expect($this->task->assignees()->count())->toBe(1);
    $this->get(route('dashboard.tasks'))->assertSee('assignees are unchanged');
});

it('keeps the assignee and says so when the database refuses the save', function () {
    $this->partialMock(ActivityRecorder::class)->shouldReceive('task')
        ->andThrow(new QueryException('testing', 'insert', [], new Exception('disk full')));

    $this->actingAs($this->owner)->from(route('dashboard.tasks'))
        ->put(route('tasks.update', $this->task), unassignAll($this->task))
        ->assertRedirect(route('dashboard.tasks'))
        ->assertSessionMissing('status')
        ->assertSessionHas('error', fn (string $message): bool => str_contains($message, 'assignees are unchanged') && ! str_contains($message, 'disk full'));

    expect($this->task->assignees()->count())->toBe(1);
});

it('offers yourself as an assignee even without a team', function () {
    $loner = User::factory()->create(['name' => 'Lone Wolf']);

    $html = $this->actingAs($loner)->get(route('dashboard.tasks'))->getContent();
    $select = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('select[x-model="editTask.assignee_ids"]');

    expect($select->textContent)->toContain('Lone Wolf');
});
