<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use Illuminate\Support\Facades\Schema;

/**
 * P3-05: the pages nobody linked to are gone. The owner asks, so a 404 is not about access.
 */
it('returns 404 for a removed page', function (Closure $url) {
    $team = Team::factory()->create();
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id]);
    $task = Task::factory()->create(['user_id' => $team->owner_id, 'project_id' => $project->id]);

    $this->actingAs($team->owner)->get($url($team, $project, $task))->assertNotFound();
})->with([
    'tasks create' => [fn () => '/tasks/create'],
    'task page' => [fn ($team, $project, $task) => "/tasks/{$task->id}"],
    'task edit' => [fn ($team, $project, $task) => "/tasks/{$task->id}/edit"],
    'projects create' => [fn () => '/projects/create'],
    'project edit' => [fn ($team, $project) => "/projects/{$project->id}/edit"],
    'teams create' => [fn () => '/teams/create'],
    'team edit' => [fn ($team) => "/teams/{$team->id}/edit"],
]);

it('returns 404, not a database error, for an id that is not a number', function (string $url) {
    $this->actingAs(Team::factory()->create()->owner)->get($url)->assertNotFound();
})->with(['/teams/abc', '/projects/abc', '/tasks/abc/comments', '/events/abc', '/dashboard/teams/abc', '/dashboard/projects/abc']);

it('has no notification settings table any more', function () {
    expect(Schema::hasTable('notification_settings'))->toBeFalse()
        ->and(Schema::hasTable('user_settings'))->toBeTrue();

    $migration = require database_path('migrations/2026_12_22_140000_drop_notification_settings_table.php');
    $migration->down();
    expect(Schema::hasTable('notification_settings'))->toBeTrue();
    $migration->up();
    expect(Schema::hasTable('notification_settings'))->toBeFalse();
});
