<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;

/**
 * Which of a user's notifications may be shown (G52): the ones naming nothing they have lost.
 * The visibility scopes are those the activity log reads (G43). Rows are only left out of the
 * query, never changed. The data column is text, so its ids are read in PHP.
 */
class NotificationAccess
{
    public function __construct(
        private readonly TaskService $tasks,
        private readonly ProjectService $projects,
        private readonly TeamService $teams,
    ) {}

    /**
     * The user's notifications that may be shown, newest first.
     *
     * @return MorphMany<DatabaseNotification, User>
     */
    public function queryForUser(User $user): MorphMany
    {
        return $user->notifications()->whereNotIn('id', $this->hiddenIds($user));
    }

    /**
     * @return Collection<int, string>
     */
    private function hiddenIds(User $user): Collection
    {
        $all = $user->notifications()->get(['id', 'type', 'data', 'created_at']);

        $taskIds = $this->tasks->queryForUser($user)->whereKey($all->pluck('data.task_id')->filter()->all())->pluck('tasks.id')->flip();
        $projectIds = $this->projects->queryForUser($user)->whereKey($all->pluck('data.project_id')->filter()->all())->pluck('projects.id')->flip();
        $teamIds = $this->teams->queryForUser($user)->whereKey($all->pluck('data.team_id')->filter()->all())->pluck('teams.id')->flip();

        // Someone invited is not in the team yet, so their pending invitation stays.
        $invitedTo = Invitation::query()->pending()
            ->whereRaw('lower(email) = ?', [mb_strtolower($user->email)])
            ->pluck('team_id')->flip();

        return $all->reject(function (DatabaseNotification $notification) use ($taskIds, $projectIds, $teamIds, $invitedTo): bool {
            $data = $notification->data;
            $invitation = NotificationPresenter::kind($notification) === 'invitation';

            return (! isset($data['task_id']) || $taskIds->has($data['task_id']))
                && (! isset($data['project_id']) || $projectIds->has($data['project_id']))
                && (! isset($data['team_id']) || $teamIds->has($data['team_id']) || ($invitation && $invitedTo->has($data['team_id'])));
        })->pluck('id')->values();
    }
}
