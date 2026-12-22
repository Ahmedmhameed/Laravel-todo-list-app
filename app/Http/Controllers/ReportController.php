<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\ReportRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Services\Display;
use App\Services\ReportService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Team reports and their CSV export (P2-15, F26, G25). The team binding is the visibility scope,
 * so a non-member gets 404. Both read the same report, and neither writes anything.
 */
class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function index(ReportRequest $request, Team $team): View
    {
        return view('reports.team', $this->report($request, $team));
    }

    public function export(ReportRequest $request, Team $team): StreamedResponse
    {
        $data = $this->report($request, $team);
        $name = 'report-'.$team->slug.'-'.$data['from']->toDateString().'-'.$data['to']->toDateString().'.csv';

        return response()->streamDownload(function () use ($data): void {
            $out = fopen('php://output', 'w');

            foreach ($this->sections($data) as $number => $rows) {
                if ($number > 0) {
                    fwrite($out, "\n");
                }

                foreach ($rows as $row) {
                    fputcsv($out, array_map($this->cell(...), $row), ',', '"', '');
                }
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array<string, mixed>
     */
    private function report(ReportRequest $request, Team $team): array
    {
        $projects = $this->reports->projectsOf($request->user(), $team);
        $project = null;

        if ($request->filled('project_id')) {
            $project = $projects->firstWhere('id', (int) $request->input('project_id'));
            abort_if($project === null, 404);
        }

        $from = $request->from();
        $to = $request->to();

        return [
            'team' => $team,
            'allProjects' => $projects,
            'project' => $project,
            'from' => $from,
            'to' => $to,
            ...$this->reports->build($request->user(), $project === null ? $projects : $projects->where('id', $project->id)->values(), $from, $to),
        ];
    }

    /**
     * The report as blocks of CSV rows, the same figures as the page.
     *
     * @param  array<string, mixed>  $data
     * @return list<list<list<string|int>>>
     */
    private function sections(array $data): array
    {
        $projectName = fn (Task $task): string => (string) $task->project?->name;

        return [
            [
                ['Report', $data['team']->name],
                ['Project', $data['project']?->name ?? 'All projects'],
                ['From', $data['from']->toDateString()],
                ['To', $data['to']->toDateString()],
            ],
            [
                ['Projects', 'State'],
                ...$data['projects']->map(fn (Project $project): array => [$project->name, $project->isArchived() ? 'Archived' : 'Active'])->all(),
            ],
            [
                ['Completed in the period', $data['completed']->count()],
                ['Task', 'Project', 'Completed on'],
                ...$data['completed']->map(fn (Task $task): array => [$task->title, $projectName($task), Display::format($task->completed_at ?? $task->updated_at, 'Y-m-d')])->all(),
            ],
            [
                ['Status', 'Tasks'],
                ...collect($data['statuses'])->map(fn (int $count, string $status): array => [TaskStatus::from($status)->label(), $count])->values()->all(),
            ],
            [
                ['Overdue open tasks', $data['overdue']->count()],
                ['Task', 'Project', 'Due', 'Assignees'],
                ...$data['overdue']->map(fn (Task $task): array => [$task->title, $projectName($task), Display::format($task->due_date, 'Y-m-d'), $task->assignees->pluck('name')->join(', ')])->all(),
            ],
            [
                ['Assignee', 'Open tasks'],
                ...array_map(fn (array $row): array => [$row['name'], $row['open']], $data['assignees']),
            ],
        ];
    }

    /**
     * Text starting like a formula is quoted, so a spreadsheet does not run it.
     */
    private function cell(string|int $value): string|int
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
