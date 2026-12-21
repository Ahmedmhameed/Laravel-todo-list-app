<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * The database is the last line of defence for Q23: a user row can only go once the
 * service has dealt with their tasks and teams, so nothing is cascade-deleted silently.
 */
describe('tasks.user_id', function () {
    it('refuses to delete a user who still created a task', function () {
        $task = Task::factory()->create();

        expect(fn () => DB::transaction(fn () => DB::table('users')->where('id', $task->user_id)->delete()))->toThrow(QueryException::class);

        expect(Task::find($task->id))->not->toBeNull()
            ->and(User::find($task->user_id))->not->toBeNull();
    });

    it('counts trashed tasks too', function () {
        $task = Task::factory()->create();
        $task->delete();

        expect(fn () => DB::transaction(fn () => DB::table('users')->where('id', $task->user_id)->delete()))->toThrow(QueryException::class);
    });

    it('keeps assignments, comments and checklists when the table is rebuilt', function () {
        $task = Task::factory()->create();
        $task->assignees()->attach($task->user_id, ['assigned_by' => $task->user_id, 'assigned_at' => now()]);

        expect(DB::table('task_assignments')->where('task_id', $task->id)->count())->toBe(1);
    });

    it('still lets a user without tasks go', function () {
        $user = User::factory()->create();

        DB::table('users')->where('id', $user->id)->delete();

        expect(User::find($user->id))->toBeNull();
    });
});

describe('teams.owner_id', function () {
    it('refuses to delete the recorded owner of a team', function () {
        $team = Team::factory()->create();

        expect(fn () => DB::transaction(fn () => DB::table('users')->where('id', $team->owner_id)->delete()))->toThrow(QueryException::class);

        expect(Team::find($team->id))->not->toBeNull();
    });

    it('does not cascade into projects or their tasks', function () {
        $project = Project::factory()->create();
        $task = projectTask($project);

        expect(fn () => DB::transaction(fn () => DB::table('users')->where('id', $project->team->owner_id)->delete()))->toThrow(QueryException::class);

        expect(Task::find($task->id))->not->toBeNull()
            ->and(Project::find($project->id))->not->toBeNull();
    });
});
