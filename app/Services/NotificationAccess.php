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
     * The user's notifications that may be shown, newest first, as a query to page or update.
     *
     * @return MorphMany<DatabaseNotification, User>
     */
    public function queryForUser(User $user): MorphMany
    {
        $all = $user->notifications()->get();

        return $user->notifications()->whereNotIn('id', $all->diff($this->visible($user, $all))->pluck('id'));
    }

    /**
     * The unread ones that may be shown, for the bell, which is on every page: one query when
     * there are none, and no look-up for a kind of record no notification names.
     *
     * @return Collection<int, DatabaseNotification>
     */
    public function unreadForUser(User $user): Collection
    {
        return $this->visible($user, $user->unreadNotifications()->get());
    }

    /**
     * The one filter.
     *
     * @param  Collection<int, DatabaseNotification>  $notifications
     * @return Collection<int, DatabaseNotification>
     */
    private function visible(User $user, Collection $notifications): Collection
    {
        $named = fn (string $key): array => $notifications->pluck("data.{$key}")->filter()->unique()->values()->all();

        $taskIds = $named('task_id') === [] ? collect() : $this->tasks->queryForUser($user)->whereKey($named('task_id'))->pluck('tasks.id')->flip();
        $projectIds = $named('project_id') === [] ? collect() : $this->projects->queryForUser($user)->whereKey($named('project_id'))->pluck('projects.id')->flip();
        $teamIds = $named('team_id') === [] ? collect() : $this->teams->queryForUser($user)->whereKey($named('team_id'))->pluck('teams.id')->flip();

        // Someone invited is not in the team yet, so their pending invitation stays.
        $invitedTo = $named('team_id') === [] ? collect() : Invitation::query()->pending()
            ->whereRaw('lower(email) = ?', [mb_strtolower($user->email)])
            ->pluck('team_id')->flip();

        return $notifications->filter(function (DatabaseNotification $notification) use ($taskIds, $projectIds, $teamIds, $invitedTo): bool {
            $data = $notification->data;
            $invitation = NotificationPresenter::kind($notification) === 'invitation';

            return (! isset($data['task_id']) || $taskIds->has($data['task_id']))
                && (! isset($data['project_id']) || $projectIds->has($data['project_id']))
                && (! isset($data['team_id']) || $teamIds->has($data['team_id']) || ($invitation && $invitedTo->has($data['team_id'])));
        })->values();
    }
}
