<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * The top-bar search (P2-14, F29): tasks, projects, teams and events the user can see. Each
 * group starts from that type's visibility scope, so a match the user cannot see never appears.
 */
class SearchService
{
    public const MIN_LENGTH = 2;

    public const PER_GROUP = 10;

    public function __construct(
        private readonly TaskService $tasks,
        private readonly ProjectService $projects,
        private readonly TeamService $teams,
        private readonly EventService $events,
    ) {}

    /**
     * @return array{tasks: Collection<int, Task>, projects: Collection<int, Project>, teams: Collection<int, Team>, events: Collection<int, Event>}
     */
    public function search(User $user, string $term): array
    {
        return [
            'tasks' => $this->matching($this->tasks->queryForUser($user)->with('project.team'), 'title', $term),
            'projects' => $this->matching($this->projects->queryForUser($user)->with('team'), 'name', $term),
            'teams' => $this->matching($this->teams->queryForUser($user), 'name', $term),
            'events' => $this->matching($this->events->queryForUser($user)->with(['team', 'project.team']), 'title', $term),
        ];
    }

    /**
     * The first matches of one group, by name.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @return Collection<int, TModel>
     */
    private function matching(Builder $query, string $nameColumn, string $term): Collection
    {
        $model = $query->getModel();

        return LikeSearch::apply($query, [$nameColumn, 'description'], $term)
            ->orderBy($model->qualifyColumn($nameColumn))
            ->orderBy($model->getQualifiedKeyName())
            ->limit(self::PER_GROUP)
            ->get();
    }
}
