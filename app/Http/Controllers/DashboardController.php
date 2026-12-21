<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function __construct(private TaskService $tasks) {}

    public function index()
    {
        $user = Auth::user();

        $visible = $this->tasks->queryForUser($user);

        $totalTasks = (clone $visible)->count();
        $completedTasks = (clone $visible)->where('status', 'completed')->count();
        $inProgressTasks = (clone $visible)->where('status', 'in_progress')->count();
        $overdueTasks = (clone $visible)
            ->where('status', '!=', 'completed')
            ->where('due_date', '<', now())
            ->count();

        $productivity = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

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
                'trend' => $totalTasks > 0 ? '+'.round(($completedTasks / $totalTasks) * 100).'%' : '0%',
                'trendColor' => 'text-secondary',
            ],
            [
                'label' => 'In Progress',
                'value' => (string) $inProgressTasks,
                'icon' => 'sync',
                'iconColor' => 'text-primary',
                'subtext' => $totalTasks > 0 ? round(($inProgressTasks / $totalTasks) * 100).'% of total' : '0%',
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

        $weeklyCompletion = $this->getWeeklyCompletion($user);
        $monthlyProductivity = $this->getMonthlyProductivity($user);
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

        return view('dashboard.index', compact('stats', 'weeklyCompletion', 'monthlyProductivity', 'recentTasks', 'monthlySvgPath', 'invitations'));
    }

    /**
     * Completion date of a task: the stored completion time, or the last update when a
     * completed task has none (older rows).
     *
     * @return Collection<int, Carbon>
     */
    private function completionDates(User $user, Carbon $since): Collection
    {
        return $this->tasks->queryForUser($user)
            ->where('status', 'completed')
            ->where(fn ($query) => $query->where('completed_at', '>=', $since)
                ->orWhere(fn ($q) => $q->whereNull('completed_at')->where('updated_at', '>=', $since)))
            ->get(['completed_at', 'updated_at'])
            ->map(fn (Task $task): Carbon => $task->completed_at ?? $task->updated_at);
    }

    /**
     * @return array<int, array{day: string, percentage: float}>
     */
    private function getWeeklyCompletion(User $user): array
    {
        $completions = $this->completionDates($user, now()->subDays(6)->startOfDay());

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days[] = [
                'day' => $date->format('D'),
                'count' => $completions->filter(fn (Carbon $at): bool => $at->isSameDay($date))->count(),
            ];
        }

        $max = max(array_column($days, 'count')) ?: 1;

        return array_map(fn (array $item): array => [
            'day' => $item['day'],
            'percentage' => round(($item['count'] / $max) * 100),
        ], $days);
    }

    /**
     * @return array<int, array{month: string, total: int, completed: int, rate: float}>
     */
    private function getMonthlyProductivity(User $user): array
    {
        $since = now()->subMonths(5)->startOfMonth();
        $created = $this->tasks->queryForUser($user)->where('created_at', '>=', $since)->pluck('created_at');
        $completions = $this->completionDates($user, $since);

        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonthsNoOverflow($i);
            $sameMonth = fn (Carbon $at): bool => $at->isSameMonth($date);
            $total = $created->filter($sameMonth)->count();
            $completed = $completions->filter($sameMonth)->count();
            $months[] = [
                'month' => $date->format('M'),
                'total' => $total,
                'completed' => $completed,
                'rate' => $total > 0 ? round(($completed / $total) * 100) : 0,
            ];
        }

        return $months;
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
