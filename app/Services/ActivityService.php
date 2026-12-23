<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Which activity entries a user may see (P2-10, G19): their own, plus the entries of the teams
 * and projects they can see, plus those of the tasks they can see. A personal task has no team
 * or project, so only the task scope reaches it: its creator and assignees. Trashed tasks keep
 * their entries visible to the people who could see the task.
 *
 * G43 comes first, for the author too: an entry of a project, of a project's task or of a team
 * shows only while the user has access to it. Every screen that lists activity reads this query.
 */
class ActivityService
{
    /**
     * Filter name => action patterns.
     *
     * @var array<string, array<int, string>>
     */
    public const TYPES = [
        'task' => ['task.%'],
        'comment' => ['comment.%'],
        'project' => ['project.%'],
        'team' => ['team.%'],
        'member' => ['member.%', 'ownership.%'],
        'invitation' => ['invitation.%'],
    ];

    public function __construct(
        private readonly TaskService $tasks,
        private readonly ProjectService $projects,
        private readonly TeamService $teams,
    ) {}

    /**
     * @return Builder<ActivityLog>
     */
    public function queryForUser(User $user): Builder
    {
        $teamIds = $this->teams->queryForUser($user)->select('teams.id');
        $projectIds = $this->projects->queryForUser($user)->select('projects.id');
        $taskIds = $this->tasks->queryForUser($user)->withTrashed()->select('tasks.id');

        // The tasks that are now in a project the user has no access to.
        $closedTaskIds = Task::query()->withTrashed()
            ->whereNotNull('project_id')
            ->whereNotIn('project_id', Project::query()->accessibleBy($user)->select('projects.id'))
            ->select('tasks.id');

        return ActivityLog::query()
            ->where(fn (Builder $query) => $query->whereNull('project_id')->orWhereIn('project_id', $projectIds))
            ->where(fn (Builder $query) => $query->whereNull('task_id')->orWhereNotIn('task_id', $closedTaskIds))
            ->where(fn (Builder $query) => $query->whereNull('team_id')->orWhereIn('team_id', $teamIds))
            ->where(function (Builder $query) use ($user, $teamIds, $projectIds, $taskIds): void {
                $query->where('user_id', $user->id)
                    ->orWhereIn('task_id', $taskIds)
                    ->orWhere(fn (Builder $scope) => $scope->whereNull('task_id')->where(fn (Builder $level) => $level
                        ->whereIn('project_id', $projectIds)
                        ->orWhere(fn (Builder $team) => $team->whereNull('project_id')->whereIn('team_id', $teamIds))));
            });
    }
}
