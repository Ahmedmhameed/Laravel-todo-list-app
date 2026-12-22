<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

/**
 * The team report (P2-15, G25). Every figure starts from the task visibility scope and, like the
 * dashboard and progress (G11), counts live top-level tasks. Status, overdue and open tasks
 * describe now; only the completed block follows the date range.
 */
class ReportService
{
    public function __construct(private readonly TaskService $tasks, private readonly ProjectService $projects) {}

    /**
     * The team's projects the user can see, archived ones included.
     *
     * @return Collection<int, Project>
     */
    public function projectsOf(User $user, Team $team): Collection
    {
        return $this->projects->queryForUser($user)->with('team')->where('team_id', $team->id)->orderBy('name')->get();
    }

    /**
     * @param  Collection<int, Project>  $projects  the projects to report on
     * @return array{projects: Collection<int, Project>, completed: Collection<int, Task>, statuses: array<string, int>, overdue: Collection<int, Task>, assignees: list<array{key: string, name: string, open: int}>}
     */
    public function build(User $user, Collection $projects, Carbon $from, Carbon $to): array
    {
        $visible = fn (): Builder => $this->tasks->queryForUser($user)
            ->whereNull('parent_task_id')
            ->whereIn('project_id', $projects->modelKeys());

        $counts = $visible()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $moment = 'coalesce(completed_at, updated_at)';

        $open = $visible()->where('status', '<>', TaskStatus::Completed)
            ->with(['project.team', 'assignees'])
            ->orderBy('due_date')
            ->orderBy('title')
            ->get();

        return [
            'projects' => $projects,
            'completed' => $visible()->where('status', TaskStatus::Completed)
                ->whereRaw($moment.' >= ?', [$from->copy()->startOfDay()->utc()])
                ->whereRaw($moment.' <= ?', [$to->copy()->endOfDay()->utc()])
                ->with('project.team')
                ->orderByRaw($moment.' desc')
                ->get(),
            'statuses' => collect(TaskStatus::cases())
                ->mapWithKeys(fn (TaskStatus $status): array => [$status->value => (int) ($counts[$status->value] ?? 0)])
                ->all(),
            // G26, the same definition as the dashboard's figure.
            'overdue' => $visible()->overdue()->with(['project.team', 'assignees'])->orderBy('due_date')->orderBy('title')->get(),
            'assignees' => $this->openPerAssignee($open),
        ];
    }

    /**
     * A task with several assignees counts for each of them.
     *
     * @param  Collection<int, Task>  $open
     * @return list<array{key: string, name: string, open: int}>
     */
    private function openPerAssignee(Collection $open): array
    {
        $rows = $open->flatMap(fn (Task $task) => $task->assignees)
            ->groupBy('id')
            ->map(fn ($same): array => ['key' => (string) $same->first()->id, 'name' => $same->first()->name, 'open' => $same->count()])
            ->sortBy(fn (array $row): string => mb_strtolower($row['name']))
            ->values()
            ->all();

        $unassigned = $open->filter(fn (Task $task): bool => $task->assignees->isEmpty())->count();

        return $unassigned > 0 ? [...$rows, ['key' => 'unassigned', 'name' => 'Unassigned', 'open' => $unassigned]] : $rows;
    }
}
