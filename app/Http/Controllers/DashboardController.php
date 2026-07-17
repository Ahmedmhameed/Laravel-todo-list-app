<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalTasks = Task::where('user_id', $user->id)->count();
        $completedTasks = Task::where('user_id', $user->id)->where('status', 'completed')->count();
        $inProgressTasks = Task::where('user_id', $user->id)->where('status', 'in_progress')->count();
        $overdueTasks = Task::where('user_id', $user->id)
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

        $weeklyCompletion = $this->getWeeklyCompletion($user->id);
        $monthlyProductivity = $this->getMonthlyProductivity($user->id);
        $recentTasks = Task::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $monthlySvgPath = $this->buildMonthlySvgPath($monthlyProductivity);

        return view('dashboard.index', compact('stats', 'weeklyCompletion', 'monthlyProductivity', 'recentTasks', 'monthlySvgPath'));
    }

    private function getWeeklyCompletion(int $userId): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayName = $date->format('D');
            $count = Task::where('user_id', $userId)
                ->where('status', 'completed')
                ->whereDate('completed_at', $date)
                ->count();
            $days[] = ['day' => $dayName, 'count' => $count];
        }

        $max = max(array_column($days, 'count')) ?: 1;

        return array_map(function ($item) use ($max) {
            return [
                'day' => $item['day'],
                'percentage' => round(($item['count'] / $max) * 100),
            ];
        }, $days);
    }

    private function getMonthlyProductivity(int $userId): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M');
            $total = Task::where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $completed = Task::where('user_id', $userId)
                ->where('status', 'completed')
                ->whereYear('completed_at', $date->year)
                ->whereMonth('completed_at', $date->month)
                ->count();
            $months[] = [
                'month' => $monthName,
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
