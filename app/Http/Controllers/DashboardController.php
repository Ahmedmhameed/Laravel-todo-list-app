<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Task;
use App\Services\ProgressService;
use App\Services\TaskService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function __construct(private TaskService $tasks, private ProgressService $progress) {}

    public function index()
    {
        $user = Auth::user();

        // G17: top-level tasks only (subtasks count on their parent). Trashed tasks are left out
        // by the soft-delete scope. One aggregate query gives every figure.
        $visible = $this->tasks->queryForUser($user)->whereNull('parent_task_id');

        [$overdue, $overdueBindings] = Task::overdueCondition();

        $figures = (clone $visible)->toBase()->selectRaw(
            'count(*) as total,'
            .' coalesce(sum(case when status = ? then 1 else 0 end), 0) as completed,'
            .' coalesce(sum(case when status = ? then 1 else 0 end), 0) as in_progress,'
            .' coalesce(sum(case when '.$overdue.' then 1 else 0 end), 0) as overdue,'
            .' coalesce(sum(case when status = ? and coalesce(completed_at, updated_at) >= ? then 1 else 0 end), 0) as this_week,'
            .' coalesce(sum(case when status = ? and coalesce(completed_at, updated_at) >= ? and coalesce(completed_at, updated_at) < ? then 1 else 0 end), 0) as last_week',
            [
                'completed', 'in_progress', ...$overdueBindings,
                'completed', $thisWeek = now()->subDays(6)->startOfDay(),
                'completed', now()->subDays(13)->startOfDay(), $thisWeek,
            ]
        )->first();

        $totalTasks = (int) $figures->total;
        $completedTasks = (int) $figures->completed;
        $inProgressTasks = (int) $figures->in_progress;
        $overdueTasks = (int) $figures->overdue;

        $productivity = $this->progress->percent($completedTasks, $totalTasks);

        $stats = [
            [
                'label' => 'Total Tasks',
                'value' => (string) $totalTasks,
                'icon' => 'assignment',
                'iconColor' => 'text-primary',
                'trend' => null,
                'trendColor' => null,
            ],
            [
                'label' => 'Completed',
                'value' => (string) $completedTasks,
                'icon' => 'task_alt',
                'iconColor' => 'text-secondary',
                'trend' => $this->weekTrend((int) $figures->this_week - (int) $figures->last_week),
                'trendColor' => 'text-secondary',
            ],
            [
                'label' => 'In Progress',
                'value' => (string) $inProgressTasks,
                'icon' => 'sync',
                'iconColor' => 'text-primary',
                'subtext' => $totalTasks > 0 ? $this->progress->percent($inProgressTasks, $totalTasks).'% of total' : '0%',
                'subtextColor' => 'text-on-surface-variant italic',
            ],
            [
                'label' => 'Overdue',
                'value' => (string) $overdueTasks,
                'icon' => 'priority_high',
                'iconColor' => 'text-error',
                'subtext' => $overdueTasks > 0 ? 'Immediate action' : 'All caught up',
                'subtextColor' => $overdueTasks > 0 ? 'text-error' : 'text-on-surface-variant',
                'borderClass' => $overdueTasks > 0 ? 'border-error/10' : null,
            ],
            [
                'label' => 'Productivity',
                'value' => $productivity.'%',
                'icon' => 'speed',
                'iconColor' => 'text-tertiary',
                'progress' => $productivity,
                'progressColor' => 'bg-tertiary',
            ],
        ];

        $weeklyCompletion = $this->getWeeklyCompletion($visible);
        $monthlyProductivity = $this->getMonthlyProductivity($visible);
        $recentTasks = (clone $visible)
            ->latest()
            ->take(5)
            ->get();

        $monthlySvgPath = $this->buildMonthlySvgPath($monthlyProductivity);

        $invitations = Invitation::query()->pending()
            ->whereRaw('lower(email) = ?', [Str::lower($user->email)])
            ->whereHas('team', fn ($team) => $team->whereNull('archived_at'))
            ->with(['team', 'inviter'])
            ->latest()
            ->get();

        return view('dashboard.index', compact('stats', 'weeklyCompletion', 'monthlyProductivity', 'recentTasks', 'monthlySvgPath', 'invitations', 'overdueTasks'));
    }

    /**
     * Completed tasks per day or month since a date, as one grouped query. A task counts on its
     * completed_at, or on its updated_at when completed_at is missing (older rows).
     *
     * @param  Builder<Task>  $visible
     * @return Collection<string, int>
     */
    private function completionsBy(Builder $visible, Carbon $since, string $unit): Collection
    {
        $moment = 'coalesce(completed_at, updated_at)';

        return (clone $visible)->toBase()
            ->where('status', 'completed')
            ->whereRaw($moment.' >= ?', [$since])
            ->selectRaw($this->bucket($moment, $unit).' as bucket, count(*) as total')
            ->groupByRaw($this->bucket($moment, $unit))
            ->pluck('total', 'bucket')
            ->map(fn ($count): int => (int) $count);
    }

    /**
     * SQL that turns a timestamp into a 'Y-m-d' (day) or 'Y-m' (month) key on every driver.
     */
    private function bucket(string $column, string $unit): string
    {
        $driver = DB::connection()->getDriverName();

        return match (true) {
            $driver === 'pgsql' => "to_char({$column}, '".($unit === 'day' ? 'YYYY-MM-DD' : 'YYYY-MM')."')",
            $driver === 'sqlite' => "strftime('".($unit === 'day' ? '%Y-%m-%d' : '%Y-%m')."', {$column})",
            default => "date_format({$column}, '".($unit === 'day' ? '%Y-%m-%d' : '%Y-%m')."')",
        };
    }

    /**
     * @param  Builder<Task>  $visible
     * @return array<int, array{day: string, percentage: float}>
     */
    private function getWeeklyCompletion(Builder $visible): array
    {
        $completions = $this->completionsBy($visible, now()->subDays(6)->startOfDay(), 'day');

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days[] = ['day' => $date->format('D'), 'count' => $completions->get($date->format('Y-m-d'), 0)];
        }

        $max = max(array_column($days, 'count')) ?: 1;

        return array_map(fn (array $item): array => [
            'day' => $item['day'],
            'percentage' => round(($item['count'] / $max) * 100),
        ], $days);
    }

    /**
     * @param  Builder<Task>  $visible
     * @return array<int, array{month: string, total: int, completed: int, rate: float}>
     */
    private function getMonthlyProductivity(Builder $visible): array
    {
        $since = now()->subMonths(5)->startOfMonth();
        $created = (clone $visible)->toBase()
            ->where('created_at', '>=', $since)
            ->selectRaw($this->bucket('created_at', 'month').' as bucket, count(*) as total')
            ->groupByRaw($this->bucket('created_at', 'month'))
            ->pluck('total', 'bucket');
        $completions = $this->completionsBy($visible, $since, 'month');

        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonthsNoOverflow($i);
            $key = $date->format('Y-m');
            $total = (int) $created->get($key, 0);
            $completed = (int) $completions->get($key, 0);
            $months[] = [
                'month' => $date->format('M'),
                'total' => $total,
                'completed' => $completed,
                'rate' => $total > 0 ? round(($completed / $total) * 100) : 0,
            ];
        }

        return $months;
    }

    /**
     * G18: the Completed card compares the last 7 days with the 7 days before.
     */
    private function weekTrend(int $change): string
    {
        return $change === 0 ? 'No change vs last week' : sprintf('%+d completed vs last week', $change);
    }

    private function buildMonthlySvgPath(array $monthlyProductivity): string
    {
        if (empty($monthlyProductivity)) {
            return '';
        }

        $maxRate = max(array_column($monthlyProductivity, 'rate')) ?: 1;
        $points = [];
        foreach ($monthlyProductivity as $i => $month) {
            $x = ($i / (count($monthlyProductivity) - 1)) * 400;
            $y = 100 - ($month['rate'] / $maxRate) * 80;
            $points[] = sprintf('%.2f,%.2f', $x, $y);
        }

        return 'M'.implode(' L', $points);
    }
}
