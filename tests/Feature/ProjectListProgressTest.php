<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\ProgressService;

/**
 * Walkthrough bug 5: the projects list and the project page show the same G11 progress.
 */
function projectWithProgress(User $user, int $done, int $open, int $subtasksDone = 0): Project
{
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id]);
    $tasks = Task::factory()->count($open)->create(['user_id' => $user->id, 'project_id' => $project->id, 'status' => 'backlog']);
    Task::factory()->count($done)->create(['user_id' => $user->id, 'project_id' => $project->id, 'status' => 'completed']);
    Task::factory()->count($subtasksDone)->create(['user_id' => $user->id, 'project_id' => $project->id, 'status' => 'completed', 'parent_task_id' => $tasks->first()?->id]);
    Task::factory()->create(['user_id' => $user->id, 'project_id' => $project->id, 'status' => 'completed'])->delete();

    return $project;
}

it('shows on the list the same percentage the project page shows', function () {
    $user = User::factory()->create();
    $project = projectWithProgress($user, done: 1, open: 3, subtasksDone: 2);

    $list = $this->actingAs($user)->get(route('projects.index'))->assertOk();
    $page = $this->actingAs($user)->get(route('dashboard.project-workspace', $project))->assertOk();

    expect($page->viewData('progress')['percent'])->toBe(25);
    expect(preg_replace('/\s+/', ' ', $list->getContent()))->toContain('4 Tasks');
    $list->assertSee('25%')->assertSee('style="width: 25%"', false);
    $page->assertSee('25%');
});

it('shows 0% for a project without tasks and 100% when all are done', function () {
    $user = User::factory()->create();
    $empty = projectWithProgress($user, done: 0, open: 0);
    $done = projectWithProgress($user, done: 2, open: 0);

    $html = $this->actingAs($user)->get(route('projects.index'))->getContent();

    expect($html)->toContain('style="width: 0%"')->and($html)->toContain('style="width: 100%"');
});

it('reads the progress through ProgressService for every listed project', function () {
    $user = User::factory()->create();
    $a = projectWithProgress($user, done: 1, open: 1);
    $b = projectWithProgress($user, done: 1, open: 3);

    $listed = $this->actingAs($user)->get(route('projects.index'))->viewData('projects')->getCollection()->keyBy('id');
    $service = app(ProgressService::class);

    expect($service->forListedProject($listed[$a->id]))->toBe($service->forProject($a))
        ->and($service->forListedProject($listed[$b->id]))->toBe($service->forProject($b));
});
