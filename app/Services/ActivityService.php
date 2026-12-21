<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Which activity entries a user may see (P2-10, G19): their own, plus the entries of the teams
 * and projects they can see, plus those of the tasks they can see. A personal task has no team
 * or project, so only the task scope reaches it: its creator and assignees. Trashed tasks keep
 * their entries visible to the people who could see the task.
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

        return ActivityLog::query()->where(function (Builder $query) use ($user, $teamIds, $projectIds, $taskIds): void {
            $query->where('user_id', $user->id)
                ->orWhereIn('task_id', $taskIds)
                ->orWhere(fn (Builder $scope) => $scope->whereNull('task_id')->where(fn (Builder $level) => $level
                    ->whereIn('project_id', $projectIds)
                    ->orWhere(fn (Builder $team) => $team->whereNull('project_id')->whereIn('team_id', $teamIds))));
        });
    }
}
