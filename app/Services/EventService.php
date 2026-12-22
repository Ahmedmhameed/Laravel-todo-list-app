<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class EventService
{
    public function __construct(private readonly TeamService $teams, private readonly ProjectService $projects) {}

    /**
     * Every event the user may see (G22): their own personal events, the events of their
     * teams, and the events of the projects they can access.
     *
     * @return Builder<Event>
     */
    public function queryForUser(User $user): Builder
    {
        return Event::query()->where(fn (Builder $query) => $query
            ->where(fn (Builder $personal) => $personal
                ->whereNull('team_id')
                ->whereNull('project_id')
                ->where('created_by', $user->id))
            ->orWhere(fn (Builder $team) => $team
                ->whereNull('project_id')
                ->whereIn('team_id', $this->teams->queryForUser($user)->select('teams.id')))
            ->orWhereIn('project_id', $this->projects->queryForUser($user)->select('projects.id')));
    }
}
