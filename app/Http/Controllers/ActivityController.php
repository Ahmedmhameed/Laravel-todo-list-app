<?php

namespace App\Http\Controllers;

use App\Services\ActivityService;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The activity page (P2-10, F27, G19): entries the user may see, newest first, filtered by
 * team, project and action type. A team or project the user cannot see answers 404.
 */
class ActivityController extends Controller
{
    public function __construct(
        private readonly ActivityService $activity,
        private readonly TeamService $teams,
        private readonly ProjectService $projects,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'team_id' => ['nullable', 'integer'],
            'project_id' => ['nullable', 'integer'],
            'type' => ['nullable', Rule::in(array_keys(ActivityService::TYPES))],
        ]);

        $teams = $this->teams->queryForUser($user)->orderBy('name')->get(['teams.id', 'teams.name']);
        $projects = $this->projects->queryForUser($user)->orderBy('name')->get(['projects.id', 'projects.name', 'projects.team_id']);

        $query = $this->activity->queryForUser($user);

        if (filled($filters['team_id'] ?? null)) {
            abort_unless($teams->contains('id', (int) $filters['team_id']), 404);
            $query->where('team_id', (int) $filters['team_id']);
        }

        if (filled($filters['project_id'] ?? null)) {
            abort_unless($projects->contains('id', (int) $filters['project_id']), 404);
            $query->where('project_id', (int) $filters['project_id']);
        }

        if (filled($filters['type'] ?? null)) {
            $patterns = ActivityService::TYPES[$filters['type']];
            $query->where(fn ($actions) => collect($patterns)->each(fn (string $pattern) => $actions->orWhere('action', 'like', $pattern)));
        }

        return view('dashboard.activity', [
            'entries' => $query->with(['user', 'team', 'project'])->latest('created_at')->latest('id')->paginate(20)->withQueryString(),
            'teams' => $teams,
            'projects' => $projects,
            'types' => array_keys(ActivityService::TYPES),
            'filters' => $filters,
        ]);
    }
}
