@extends('layouts.dashboard')

@section('title', 'Dashboard | Apex Task')

@php $active = 'dashboard'; @endphp

@section('page')
    <main class="md:ml-[240px] mt-16 p-lg h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar">
        <div class="max-w-container-max mx-auto space-y-lg">
            {{-- Overdue banner (G20): stands in for due-date reminders until a scheduler exists --}}
            @if ($overdueTasks > 0)
                <a href="{{ route('dashboard.tasks') }}" data-overdue-banner class="glass-card flex items-center gap-sm rounded-2xl p-md border border-error/30 text-error">
                    <span class="material-symbols-outlined">warning</span>
                    <span class="font-bold">You have {{ $overdueTasks }} overdue {{ \Illuminate\Support\Str::plural('task', $overdueTasks) }}.</span>
                </a>
            @endif

            {{-- Pending team invitations for this account (P2-04, Q6) --}}
            @if ($invitations->isNotEmpty())
                <section data-invitation-banner class="glass-card rounded-2xl p-lg space-y-sm border border-primary/30" aria-label="Team invitations">
                    <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm">
                        <span class="material-symbols-outlined text-primary">mail</span>
                        Team invitations
                    </h3>
                    @foreach ($invitations as $pendingInvitation)
                        <div data-invitation="{{ $pendingInvitation->id }}" class="flex flex-wrap items-center justify-between gap-md rounded-xl bg-surface-container p-md">
                            <p class="text-body-md text-on-surface">
                                {{ $pendingInvitation->inviter?->name ?? 'A team owner' }} invited you to join
                                <strong>{{ $pendingInvitation->team->name }}</strong> as {{ $pendingInvitation->role->value }}.
                            </p>
                            <div class="flex gap-sm">
                                <form method="POST" action="{{ route('invitations.accept', $pendingInvitation) }}">
                                    @csrf
                                    <x-ui.button type="submit" variant="primary" size="sm">Accept</x-ui.button>
                                </form>
                                <form method="POST" action="{{ route('invitations.decline', $pendingInvitation) }}">
                                    @csrf
                                    <x-ui.button type="submit" variant="secondary" size="sm">Decline</x-ui.button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Dashboard Overview</h2>
                    <p class="text-on-surface-variant font-body-md">Welcome back, {{ Auth::user()->name }}. Here's what's happening today.</p>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-md">
                @foreach ($stats as $stat)
                    <x-dashboard.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']"
                        :icon-color="$stat['iconColor']" :trend="$stat['trend'] ?? null"
                        :trend-color="$stat['trendColor'] ?? null" :subtext="$stat['subtext'] ?? null"
                        :subtext-color="$stat['subtextColor'] ?? null" :progress="$stat['progress'] ?? null"
                        :progress-color="$stat['progressColor'] ?? null" :border-class="$stat['borderClass'] ?? null" />
                @endforeach
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
                <!-- Bar Chart: Tasks Completed This Week -->
                <div class="glass-card p-lg rounded-xl flex flex-col gap-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="font-headline-sm text-on-surface">Tasks completed this week</h3>
                        <span class="material-symbols-outlined text-on-surface-variant cursor-pointer">more_horiz</span>
                    </div>
                    {{-- A bar's percentage height needs a column and a track with a height of their own. --}}
                    <div class="flex justify-between h-48 gap-4" data-week-chart>
                        @foreach ($weeklyCompletion as $day)
                            <div class="flex-1 h-full flex flex-col items-center gap-2" data-week-day
                                title="{{ $day['day'] }}: {{ $day['count'] }} completed">
                                <span class="font-label-md text-on-surface" data-week-count>{{ $day['count'] }}</span>
                                <div class="relative flex-1 w-full max-w-6">
                                    <div class="absolute bottom-0 inset-x-0 min-h-[2px] rounded-t bg-primary" data-week-bar
                                        style="height: {{ $day['percentage'] }}%"></div>
                                </div>
                                <span class="font-label-md text-on-surface-variant" data-week-label>{{ $day['day'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Line Chart: Monthly Productivity -->
                <div class="glass-card p-lg rounded-xl flex flex-col gap-lg relative overflow-hidden">
                    <div class="flex justify-between items-center relative z-10">
                        <h3 class="font-headline-sm text-on-surface">Monthly productivity</h3>
                        <div class="flex gap-2">
                            <span class="flex items-center gap-1 text-primary text-[10px] font-bold">
                                <span class="w-2 h-2 rounded-full bg-primary"></span> CURRENT
                            </span>
                            <span class="flex items-center gap-1 text-on-surface-variant text-[10px] font-bold">
                                <span class="w-2 h-2 rounded-full bg-surface-container-highest"></span> PREVIOUS
                            </span>
                        </div>
                    </div>
                    <div class="h-48 relative pt-8 z-10">
                        <svg class="w-full h-full" viewBox="0 0 400 100" preserveAspectRatio="none">
                            <path d="{{ $monthlySvgPath }}"
                                fill="none" stroke="var(--color-primary)" stroke-linecap="round" stroke-width="3"></path>
                            @php
                                $maxRate = max(array_column($monthlyProductivity, 'rate')) ?: 1;
                                foreach ($monthlyProductivity as $i => $month) {
                                    $x = ($i / (count($monthlyProductivity) - 1)) * 400;
                                    $y = 100 - ($month['rate'] / $maxRate) * 80;
                                    echo '<circle cx="' . $x . '" cy="' . $y . '" fill="var(--color-primary)" r="4"></circle>';
                                }
                            @endphp
                        </svg>
                    </div>
                    <div class="flex justify-between px-2 font-label-md text-on-surface-variant relative z-10">
                        @foreach ($monthlyProductivity as $month)
                            <span>{{ $month['month'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Recent Tasks -->
            <div class="glass-card rounded-2xl p-xl">
                <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
                    <span class="material-symbols-outlined text-primary">history</span>
                    Recent Tasks
                </h3>
                <div class="space-y-md">
                    @forelse ($recentTasks as $task)
                        <div class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                            <div class="flex items-center gap-md">
                                <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary">task_alt</span>
                                </div>
                                <div>
                                    <p class="font-bold text-body-md">{{ $task->title }}</p>
                                    <p class="text-on-surface-variant text-body-sm">{{ $task->due_date ? 'Due '.\App\Services\Display::date($task->due_date, 'M d, Y') : 'No due date' }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider
                                {{ $task->status === \App\Enums\TaskStatus::Completed ? 'bg-secondary/10 text-secondary' : 'bg-primary/10 text-primary' }}">
                                {{ $task->status->label() }}
                            </span>
                        </div>
                    @empty
                        <p class="text-on-surface-variant text-body-md">No tasks yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
@endsection
