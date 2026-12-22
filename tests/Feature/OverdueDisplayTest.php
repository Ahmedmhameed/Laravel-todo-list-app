<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;

/**
 * G27: the Tasks page group and every red due date follow the one overdue rule (G26).
 */
beforeEach(fn () => $this->travelTo('2026-12-15 12:00:00'));

dataset('due cases', [
    'due today' => ['2026-12-15', 'backlog', 'today', false],
    'due yesterday' => ['2026-12-14', 'in_progress', 'overdue', true],
    'completed past due' => ['2026-12-01', 'completed', 'completed_earlier', false],
    'completed today' => ['2026-12-15', 'completed', 'today', false],
    'due tomorrow' => ['2026-12-16', 'backlog', 'upcoming', false],
]);

/**
 * @return array{0: Team, 1: Project, 2: Task}
 */
function dueWorld(string $due, string $status): array
{
    $team = Team::factory()->create();
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id]);
    $task = Task::factory()->create([
        'project_id' => $project->id,
        'user_id' => $team->owner_id,
        'parent_task_id' => null,
        'due_date' => $due,
        'status' => $status,
    ]);

    return [$team, $project, $task];
}

/**
 * The class attribute of every element showing this task's due date.
 *
 * @return list<string>
 */
function dueClasses(string $html, Task $task): array
{
    preg_match_all('/<(?:div|span)\b(?=[^>]*\sdata-due="'.$task->id.'")[^>]*?\sclass="([^"]*)"/', $html, $matches);

    return $matches[1];
}

it('puts the task in one group and reddens it only when overdue', function (string $due, string $status, string $group, bool $red) {
    [$team, $project, $task] = dueWorld($due, $status);

    $response = $this->actingAs($team->owner)->get(route('tasks.index'))->assertOk();
    $groups = $response->viewData('listTasks')->filter(fn ($tasks) => $tasks->contains($task))->keys()->all();

    expect($groups)->toBe([$group]);

    // The list, board and table views on the Tasks page, then the project page.
    $rows = dueClasses($response->getContent(), $task);
    $workspace = dueClasses($this->get(route('projects.show', $project))->assertOk()->getContent(), $task);

    // The list view shows a "Completed" badge instead of the date.
    expect($rows)->toHaveCount($status === 'completed' ? 2 : 3)->and($workspace)->toHaveCount(1);

    foreach ([...$rows, ...$workspace] as $class) {
        expect(str_contains($class, 'text-error'))->toBe($red);
    }

    expect($task->isOverdue())->toBe($red)
        ->and(Task::query()->overdue()->exists())->toBe($red)
        ->and($this->get(route('dashboard.index'))->viewData('overdueTasks'))->toBe((int) $red);
})->with('due cases');

it('lets no view decide overdue by itself', function () {
    $offenders = collect(File::allFiles(resource_path('views')))
        ->reject(fn ($file): bool => $file->getRelativePathname() === 'tasks/index.blade.php')
        ->filter(fn ($file): bool => preg_match('/due_date->(isPast|lt|lessThan)\b/', $file->getContents()) === 1)
        ->map(fn ($file): string => $file->getRelativePathname())
        ->values()
        ->all();

    expect($offenders)->toBe([]);
});
