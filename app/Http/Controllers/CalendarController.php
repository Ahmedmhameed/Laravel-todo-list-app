<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RedirectsToTask;
use App\Models\Event;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Services\Display;
use App\Services\EventService;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Services\TeamService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The calendar (P2-13, F25, G22): month or week of task due dates and events, filtered by team
 * or project. Everything shown comes from the visibility scopes, and a team or project the user
 * cannot see answers 404.
 */
class CalendarController extends Controller
{
    use RedirectsToTask;

    public function __construct(
        private readonly TaskService $tasks,
        private readonly EventService $events,
        private readonly TeamService $teams,
        private readonly ProjectService $projects,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $input = $request->validate([
            'view' => ['nullable', Rule::in(['month', 'week'])],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'team_id' => ['nullable', 'integer'],
            'project_id' => ['nullable', 'integer'],
            'event' => ['nullable', 'integer'],
        ]);

        $view = $input['view'] ?? 'month';
        $date = isset($input['date']) ? Carbon::createFromFormat('Y-m-d', $input['date'], Display::timezone())->startOfDay() : Display::today();

        $first = $view === 'month' ? $date->copy()->startOfMonth() : $date->copy();
        $last = $view === 'month' ? $date->copy()->endOfMonth() : $date->copy();
        $first->startOfWeek(CarbonInterface::SUNDAY);
        $last->endOfWeek(CarbonInterface::SATURDAY);

        // Stored moments are compared in UTC; all day events are dates, so they compare as written.
        [$from, $until] = [$first->copy()->utc(), $last->copy()->utc()];
        [$firstDate, $lastDate] = [$first->toDateString().' 00:00:00', $last->toDateString().' 23:59:59'];

        $teams = $this->teams->queryForUser($user)->orderBy('name')->get();
        $projects = $this->projects->queryForUser($user)->with('team')->orderBy('name')->get();

        $team = filled($input['team_id'] ?? null) ? $teams->firstWhere('id', (int) $input['team_id']) : null;
        $project = filled($input['project_id'] ?? null) ? $projects->firstWhere('id', (int) $input['project_id']) : null;
        abort_if(filled($input['team_id'] ?? null) && ! $team instanceof Team, 404);
        abort_if(filled($input['project_id'] ?? null) && ! $project instanceof Project, 404);

        $tasks = $this->tasks->queryForUser($user)
            ->with('project.team')
            ->whereBetween('due_date', [$first->toDateString(), $last->toDateString()])
            ->when($project, fn (Builder $query) => $query->where('project_id', $project->id))
            ->when($team, fn (Builder $query) => $query->whereHas('project', fn (Builder $q) => $q->where('team_id', $team->id)))
            ->orderBy('title')
            ->get();

        $events = $this->events->queryForUser($user)
            ->with(['team', 'project.team'])
            ->where(fn (Builder $either) => $either
                ->where(fn (Builder $timed) => $timed->where('all_day', false)->where('start', '<=', $until)->where('end', '>=', $from))
                ->orWhere(fn (Builder $allDay) => $allDay->where('all_day', true)->where('start', '<=', $lastDate)->where('end', '>=', $firstDate)))
            ->when($project, fn (Builder $query) => $query->where('project_id', $project->id))
            ->when($team, fn (Builder $query) => $query->where('team_id', $team->id))
            ->orderBy('start')
            ->orderBy('id')
            ->get();

        return view('dashboard.calendar', [
            'view' => $view,
            'date' => $date,
            'days' => $this->days($first, $last),
            'tasksByDay' => $tasks->groupBy(fn (Task $task): string => $task->due_date->toDateString()),
            'eventsByDay' => $this->eventsByDay($events, $first, $last),
            'previous' => $view === 'month' ? $date->copy()->startOfMonth()->subMonth() : $date->copy()->subWeek(),
            'next' => $view === 'month' ? $date->copy()->startOfMonth()->addMonth() : $date->copy()->addWeek(),
            'teams' => $teams,
            'projects' => $projects,
            'team' => $team,
            'project' => $project,
            // A search result: the dialog loads it through the visibility scope like a click does.
            'openEvent' => isset($input['event']) ? (int) $input['event'] : null,
        ]);
    }

    /**
     * A task chip on the calendar. The task binding is the visibility scope.
     */
    public function task(Request $request, Task $task): RedirectResponse
    {
        return $this->redirectToTask($task, $request->user());
    }

    /**
     * @return Collection<int, Carbon>
     */
    private function days(Carbon $first, Carbon $last): Collection
    {
        $days = collect();

        for ($day = $first->copy(); $day->lte($last); $day->addDay()) {
            $days->push($day->copy());
        }

        return $days;
    }

    /**
     * Each event under every visible day it covers.
     *
     * @param  Collection<int, Event>  $events
     * @return array<string, list<Event>>
     */
    private function eventsByDay(Collection $events, Carbon $first, Carbon $last): array
    {
        $byDay = [];

        foreach ($events as $event) {
            // Days are compared as dates, each event on the viewer's wall clock.
            $day = Carbon::parse(max($event->localStart()->toDateString(), $first->toDateString()), 'UTC');
            $end = min($event->localEnd()->toDateString(), $last->toDateString());

            for (; $day->toDateString() <= $end; $day->addDay()) {
                $byDay[$day->toDateString()][] = $event;
            }
        }

        return $byDay;
    }
}
