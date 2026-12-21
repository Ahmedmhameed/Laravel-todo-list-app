<?php

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;

/**
 * Walkthrough bug 2: an empty Progress field never reaches the column as NULL.
 */
function progressTaskForm(array $overrides = []): array
{
    return array_merge(['title' => 'Plain task', 'status' => 'backlog', 'priority' => 'medium'], $overrides);
}

it('creates a task with the title only and a progress of 0', function (mixed $progress) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('tasks.store'), progressTaskForm(['progress_percentage' => $progress]))->assertSessionHasNoErrors()->assertRedirect();

    expect(Task::where('title', 'Plain task')->firstOrFail()->progress_percentage)->toBe(0);
})->with([[null], [''], ['0']]);

it('creates a task when the progress field is not sent at all', function () {
    $this->actingAs(User::factory()->create())->post(route('tasks.store'), progressTaskForm())->assertSessionHasNoErrors();

    expect(Task::firstWhere('title', 'Plain task')->progress_percentage)->toBe(0);
});

it('keeps a progress that was sent', function () {
    $this->actingAs(User::factory()->create())->post(route('tasks.store'), progressTaskForm(['progress_percentage' => 40]));

    expect(Task::firstWhere('title', 'Plain task')->progress_percentage)->toBe(40);
});

it('defaults the progress in the service too', function () {
    $task = app(TaskService::class)->create(User::factory()->create(), ['title' => 'Service task', 'status' => 'backlog', 'priority' => 'low', 'progress_percentage' => null]);

    expect($task->fresh()->progress_percentage)->toBe(0);
});

it('does not wipe the progress when an update sends it empty', function (mixed $progress) {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'progress_percentage' => 55]);

    $this->actingAs($user)->put(route('tasks.update', $task), ['title' => $task->title, 'status' => $task->status->value, 'priority' => $task->priority->value, 'progress_percentage' => $progress])
        ->assertSessionHasNoErrors();

    expect($task->fresh()->progress_percentage)->toBe(55);
})->with([[null], ['']]);
