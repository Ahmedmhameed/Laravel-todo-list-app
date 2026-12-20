@extends('layouts.dashboard')

@section('title', 'My Tasks - Apex Task')

@php $active = 'tasks'; @endphp

@section('page')
    {{-- Main Content Canvas - offset for fixed sidebar + navbar --}}
    <main
        class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-hidden flex flex-col"
        x-data="{
            view: '{{ $view ?? 'list' }}',
            groups: {
                overdue: true,
                today: true,
                upcoming: false,
                unscheduled: false,
            },
            toggleGroup(key) { this.groups[key] = !this.groups[key] },
        }"
    >
        {{-- ═══ Toolbar / Filter Bar ═══ --}}
        <section class="px-gutter py-md border-b border-outline-variant/10 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <h2 class="font-headline-sm text-headline-sm text-on-background mr-4">
                    @if ($project ?? false)
                        {{ $project->name }} — Tasks
                    @else
                        My Tasks
                    @endif
                </h2>

                {{-- View Switcher --}}
                <div class="flex p-1 bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <button
                        id="btn-view-list"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'list' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'list'"
                    >
                        <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
                        <span class="font-label-md text-label-md">List</span>
                    </button>
                    <button
                        id="btn-view-board"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'board' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'board'"
                    >
                        <span class="material-symbols-outlined text-[18px]">view_kanban</span>
                        <span class="font-label-md text-label-md">Board</span>
                    </button>
                    <button
                        id="btn-view-table"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'table' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'table'"
                    >
                        <span class="material-symbols-outlined text-[18px]">table_chart</span>
                        <span class="font-label-md text-label-md">Table</span>
                    </button>
                </div>
            </div>

            {{-- Filter / Sort Controls --}}
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors cursor-pointer group">
                    <span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors text-[18px]">filter_list</span>
                    <span class="font-body-md text-body-md text-on-surface-variant">Filter</span>
                    @php
                        $activeFilterCount = collect($filters ?? [])->only(['status', 'priority', 'q'])->filter()->count();
                    @endphp
                    @if ($activeFilterCount)
                        <span class="bg-primary-container text-on-primary-container px-1.5 py-0.5 rounded text-[10px] font-bold">{{ $activeFilterCount }}</span>
                    @endif
                </div>
                <div class="flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-outline text-[18px]">sort</span>
                    <span class="font-body-md text-body-md text-on-surface-variant">Sort</span>
                </div>
                <div class="h-6 w-[1px] bg-outline-variant/30 mx-1"></div>
                <button class="p-2 text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
        </section>

        {{-- ═══ View Content Area ═══ --}}
        <div class="flex-1 overflow-auto p-gutter relative">

            {{-- ────────────────────────────────────────────
                 LIST VIEW — Accordion groups by due-date bucket
                 ──────────────────────────────────────────── --}}
            <div
                x-show="view === 'list'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="space-y-3 max-w-5xl mx-auto"
            >
                @php
                    $groupLabels = [
                        'overdue'     => ['label' => 'Overdue',     'icon' => 'warning',              'color' => 'text-error'],
                        'today'       => ['label' => 'Today',       'icon' => 'today',                'color' => 'text-primary'],
                        'upcoming'    => ['label' => 'Upcoming',    'icon' => 'event_upcoming',       'color' => 'text-secondary'],
                        'unscheduled' => ['label' => 'Unscheduled', 'icon' => 'event_busy',           'color' => 'text-on-surface-variant'],
                    ];
                @endphp

                @if ($view === 'list' && $tasks instanceof \Illuminate\Support\Collection)
                    @foreach ($groupLabels as $groupKey => $groupMeta)
                        @php $groupTasks = $tasks->get($groupKey, collect()); @endphp

                        <div class="mb-6" x-data>
                            {{-- Group Header (accordion toggle) --}}
                            <button
                                class="flex items-center gap-2 mb-3 w-full text-left group"
                                @click="$root.toggleGroup('{{ $groupKey }}')"
                                id="group-header-{{ $groupKey }}"
                            >
                                <span
                                    class="material-symbols-outlined {{ $groupMeta['color'] }} text-[20px] transition-transform duration-200"
                                    :class="$root.groups.{{ $groupKey }} ? 'rotate-0' : '-rotate-90'"
                                >keyboard_arrow_down</span>
                                <h3 class="font-label-md text-label-md text-on-background uppercase tracking-wider">{{ $groupMeta['label'] }}</h3>
                                <span class="text-on-surface-variant font-code text-[11px] ml-2">{{ $groupTasks->count() }} {{ Str::plural('Task', $groupTasks->count()) }}</span>
                            </button>

                            {{-- Group Tasks --}}
                            <div
                                class="space-y-2"
                                x-show="$root.groups.{{ $groupKey }}"
                                x-collapse
                            >
                                @forelse ($groupTasks as $task)
                                    @php $isCompleted = $task->status === \App\Enums\TaskStatus::Completed; @endphp
                                    <div
                                        class="glass-panel p-4 rounded-xl flex items-center group hover:border-primary/50 transition-all cursor-pointer {{ $isCompleted ? 'opacity-70' : '' }}"
                                        id="list-task-{{ $task->id }}"
                                    >
                                        {{-- Checkbox --}}
                                        <button class="w-5 h-5 rounded border-2 {{ $isCompleted ? 'border-primary bg-primary' : 'border-outline-variant group-hover:border-primary' }} flex items-center justify-center transition-colors shrink-0">
                                            <span class="material-symbols-outlined text-[14px] {{ $isCompleted ? 'text-on-primary' : 'opacity-0 group-hover:opacity-100 text-primary transition-opacity' }}">check</span>
                                        </button>

                                        {{-- Task Body --}}
                                        <div class="flex-1 ml-4 min-w-0">
                                            <p class="font-body-lg text-body-lg text-on-surface font-medium truncate {{ $isCompleted ? 'line-through decoration-on-surface-variant' : '' }}">{{ $task->title }}</p>
                                            <div class="flex flex-wrap items-center gap-3 mt-1">
                                                @if ($isCompleted)
                                                    <span class="text-[11px] text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full uppercase font-bold">Completed</span>
                                                @else
                                                    {{-- Priority Badge --}}
                                                    <x-task.priority-badge :priority="$task->priority->value" />

                                                    {{-- Due Date --}}
                                                    @if ($task->due_date)
                                                        <div class="flex items-center gap-1.5 {{ $task->due_date->isPast() ? 'text-error' : 'text-on-surface-variant' }}">
                                                            <span class="material-symbols-outlined text-[14px]">{{ $task->due_date->isPast() ? 'timer' : 'calendar_today' }}</span>
                                                            <span class="text-[11px]">{{ $task->due_date->format('M d') }}</span>
                                                        </div>
                                                    @endif

                                                    {{-- Project Badge --}}
                                                    @if ($task->project)
                                                        <div class="flex items-center gap-1.5 text-on-surface-variant">
                                                            <span class="material-symbols-outlined text-[14px]">folder</span>
                                                            <span class="text-[11px]">{{ $task->project->name }}</span>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Assignee Avatar --}}
                                        @if ($task->assignees->first())
                                            <x-ui.avatar
                                                :src="$task->assignees->first()->profile_photo_url ?? null"
                                                :alt="$task->assignees->first()->name"
                                                :fallback="strtoupper(substr($task->assignees->first()->name, 0, 2))"
                                                size="sm"
                                                class="shrink-0"
                                            />
                                        @endif
                                    </div>
                                @empty
                                    <x-ui.empty-state
                                        icon="task_alt"
                                        title="No {{ strtolower($groupMeta['label']) }} tasks"
                                        class="py-6"
                                    />
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- ────────────────────────────────────────────
                 BOARD VIEW — Kanban columns by status
                 ──────────────────────────────────────────── --}}
            <div
                x-show="view === 'board'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="h-full flex gap-lg overflow-x-auto pb-4"
            >
                @php
                    $statusMeta = [
                        'backlog'     => ['label' => 'Backlog',     'dot' => 'bg-outline',   'border' => 'border-l-outline-variant'],
                        'in_progress' => ['label' => 'In Progress', 'dot' => 'bg-primary',   'border' => 'border-l-primary'],
                        'review'      => ['label' => 'Review',      'dot' => 'bg-tertiary',  'border' => 'border-l-tertiary'],
                        'completed'   => ['label' => 'Completed',   'dot' => 'bg-primary',   'border' => 'border-l-primary/50'],
                    ];
                @endphp

                @if ($view === 'board' && $tasks instanceof \Illuminate\Support\Collection)
                    @foreach (\App\Enums\TaskStatus::cases() as $status)
                        @php
                            $colTasks = $tasks->get($status->value, collect());
                            $meta     = $statusMeta[$status->value] ?? $statusMeta['backlog'];
                        @endphp

                        <div class="w-[320px] shrink-0 flex flex-col h-full" id="board-col-{{ $status->value }}">
                            {{-- Column Header --}}
                            <div class="flex items-center justify-between mb-4 px-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $meta['dot'] }}"></span>
                                    <h4 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wide">{{ $meta['label'] }}</h4>
                                    <span class="bg-surface-container-high px-2 py-0.5 rounded text-[10px] text-on-surface-variant">{{ $colTasks->count() }}</span>
                                </div>
                                <button class="p-1 hover:bg-surface-container rounded transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </button>
                            </div>

                            {{-- Column Cards --}}
                            <div class="flex-1 space-y-3 overflow-y-auto pr-1 custom-scrollbar">
                                @forelse ($colTasks as $task)
                                    <div
                                        class="glass-panel p-4 rounded-xl border-l-4 {{ $meta['border'] }} hover:translate-y-[-2px] transition-all cursor-grab active:cursor-grabbing"
                                        id="board-task-{{ $task->id }}"
                                    >
                                        {{-- Project Tag (top) --}}
                                        @if ($task->project)
                                            <div class="mb-2">
                                                <span class="text-[10px] bg-secondary/10 text-secondary px-2 py-0.5 rounded border border-secondary/20 font-bold uppercase">{{ $task->project->name }}</span>
                                            </div>
                                        @endif

                                        {{-- Title --}}
                                        <p class="font-body-md text-body-md font-semibold text-on-surface mb-3 line-clamp-2">{{ $task->title }}</p>

                                        {{-- Progress Bar --}}
                                        @if ($task->progress_percentage > 0)
                                            <div class="flex items-center gap-2 mb-3">
                                                <x-ui.progress :value="$task->progress_percentage" />
                                                <span class="text-[10px] text-on-surface-variant shrink-0">{{ $task->progress_percentage }}%</span>
                                            </div>
                                        @endif

                                        {{-- Footer: avatar + metadata icons --}}
                                        <div class="flex items-center justify-between">
                                            @if ($task->assignees->first())
                                                <x-ui.avatar
                                                    :src="$task->assignees->first()->profile_photo_url ?? null"
                                                    :alt="$task->assignees->first()->name"
                                                    :fallback="strtoupper(substr($task->assignees->first()->name, 0, 2))"
                                                    size="sm"
                                                />
                                            @else
                                                <div></div>
                                            @endif

                                            <div class="flex items-center gap-3 text-on-surface-variant">
                                                {{-- Priority --}}
                                                @if ($task->priority === \App\Enums\TaskPriority::High || $task->priority === \App\Enums\TaskPriority::Critical)
                                                    <span class="px-2 py-1 bg-error/10 text-error text-[10px] font-bold rounded-lg border border-error/20 uppercase">{{ $task->priority->value }}</span>
                                                @endif

                                                {{-- Due Date --}}
                                                @if ($task->due_date)
                                                    <div class="flex items-center gap-1 {{ $task->due_date->isPast() ? 'text-error' : '' }}">
                                                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                                        <span class="text-[10px]">{{ $task->due_date->format('M d') }}</span>
                                                    </div>
                                                @endif

                                                {{-- Comments count --}}
                                                @if ($task->comments_count ?? false)
                                                    <div class="flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">chat_bubble</span>
                                                        <span class="text-[10px]">{{ $task->comments_count }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="flex-1 border-2 border-dashed border-outline-variant/20 rounded-2xl flex items-center justify-center p-8 text-center">
                                        <div>
                                            <span class="material-symbols-outlined text-outline/30 text-[48px] mb-2">move_to_inbox</span>
                                            <p class="text-on-surface-variant text-body-md">Drag tasks here</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- ────────────────────────────────────────────
                 TABLE VIEW — Paginated data table
                 ──────────────────────────────────────────── --}}
            <div
                x-show="view === 'table'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                <div class="glass-panel rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[800px]">
                            <thead>
                                <tr class="bg-surface-container-high/50 border-b border-outline-variant/30">
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Title</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Project</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Status</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Priority</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Due Date</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Assignee</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @php
                                    $tableItems = $view === 'table' ? $tasks : collect();
                                @endphp
                                @forelse ($tableItems as $task)
                                    <tr class="hover:bg-surface-container-highest/20 transition-colors" id="table-task-{{ $task->id }}">
                                        {{-- Title --}}
                                        <td class="p-4 font-body-md text-body-md text-on-surface font-medium max-w-xs truncate">{{ $task->title }}</td>

                                        {{-- Project --}}
                                        <td class="p-4">
                                            @if ($task->project)
                                                <x-ui.badge color="secondary">{{ $task->project->name }}</x-ui.badge>
                                            @else
                                                <span class="text-[11px] text-on-surface-variant/50 italic">Independent</span>
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td class="p-4">
                                            @php
                                                $statusBadgeKey = match ($task->status) {
                                                    \App\Enums\TaskStatus::InProgress => 'in-progress',
                                                    default => $task->status->value,
                                                };
                                            @endphp
                                            <x-task.status-badge :status="$statusBadgeKey" />
                                        </td>

                                        {{-- Priority --}}
                                        <td class="p-4">
                                            <x-task.priority-badge :priority="$task->priority->value" />
                                        </td>

                                        {{-- Due Date --}}
                                        <td class="p-4 font-code text-on-surface-variant text-[12px]">
                                            @if ($task->due_date)
                                                <span class="{{ $task->due_date->isPast() && $task->status !== \App\Enums\TaskStatus::Completed ? 'text-error' : '' }}">
                                                    {{ $task->due_date->format('M d, Y') }}
                                                </span>
                                            @else
                                                <span class="text-on-surface-variant/40">—</span>
                                            @endif
                                        </td>

                                        {{-- Assignee --}}
                                        <td class="p-4">
                                            @if ($task->assignees->first())
                                                <div class="flex items-center gap-2">
                                                    <x-ui.avatar
                                                        :src="$task->assignees->first()->profile_photo_url ?? null"
                                                        :alt="$task->assignees->first()->name"
                                                        :fallback="strtoupper(substr($task->assignees->first()->name, 0, 2))"
                                                        size="sm"
                                                    />
                                                    <span class="text-body-md truncate">{{ $task->assignees->first()->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-on-surface-variant/40">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <x-ui.empty-state
                                                icon="table_chart"
                                                title="No tasks found"
                                                description="Try adjusting your filters or create a new task."
                                            />
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($view === 'table' && $tasks instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $tasks->hasPages())
                        <div class="px-4 py-3 border-t border-outline-variant/10">
                            {{ $tasks->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    {{-- Floating Action Button --}}
    <button class="fixed bottom-lg right-lg w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center active:scale-90 transition-all z-50 hover:shadow-primary/20">
        <span class="material-symbols-outlined text-[32px]">add</span>
    </button>

    {{-- Dialog Components --}}
    <x-dialog.task.create />
    <x-dialog.task.edit />
    <x-dialog.task.delete />
    <x-dialog.task.details />
@endsection
