@extends('layouts.dashboard')

@section('title', 'My Tasks | Apex Task')

@php $active = 'tasks'; @endphp

@section('page')
    <div x-data="taskPage()" @open-task-create.window.prevent="openCreate()">
    {{-- Main Content Canvas - offset for fixed sidebar + navbar --}}
    <main class="md:ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-hidden flex flex-col">
        {{-- ═══ Toolbar / Filter Bar ═══ --}}
        <section
            class="px-gutter py-md border-b border-outline-variant/10 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="font-headline-sm text-headline-sm text-on-background mr-4">
                    @if ($project ?? false)
                        {{ $project->name }} — Tasks
                    @else
                        My Tasks
                    @endif
                </h2>

                {{-- View Switcher --}}
                <div class="flex p-1 bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <button id="btn-view-list" class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'list' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'list'">
                        <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
                        <span class="font-label-md text-label-md">List</span>
                    </button>
                    <button id="btn-view-board" class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'board' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'board'">
                        <span class="material-symbols-outlined text-[18px]">view_kanban</span>
                        <span class="font-label-md text-label-md">Board</span>
                    </button>
                    <button id="btn-view-table" class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all"
                        :class="view === 'table' ? 'text-primary bg-surface-container-high' : 'text-on-surface-variant hover:text-on-surface'"
                        @click="view = 'table'">
                        <span class="material-symbols-outlined text-[18px]">table_chart</span>
                        <span class="font-label-md text-label-md">Table</span>
                    </button>
                </div>
            </div>

            {{-- Filters (walkthrough 8): a plain GET form, the controller already applies these. --}}
            @php
                $filterStatus = (string) request()->input('status', '');
                $filterPriority = (string) request()->input('priority', '');
                $filterProject = (string) ($project?->id ?? '');
                $filterCategory = (string) request()->input('category_id', '');
                $filterLabel = (string) request()->input('label_id', '');
                $filtersActive = request()->filled('q') || $filterCategory !== '' || $filterLabel !== '' || $filterStatus !== '' || $filterPriority !== '' || $filterProject !== '';
                $filterControl = 'h-9 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface focus:outline-none focus:ring-1 focus:ring-primary';
            @endphp
            <form method="GET" action="{{ route('tasks.index') }}" data-task-filters class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="view" :value="view" />
                <input type="search" name="q" value="{{ request()->input('q') }}" placeholder="Search tasks"
                    aria-label="Search tasks" class="{{ $filterControl }} w-44" />
                <select name="status" aria-label="Status" class="{{ $filterControl }}">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($filterStatus === $statusOption->value)>{{ $statusOption->label() }}</option>
                    @endforeach
                </select>
                <select name="priority" aria-label="Priority" class="{{ $filterControl }}">
                    <option value="">All priorities</option>
                    @foreach ($priorities as $priorityOption)
                        <option value="{{ $priorityOption->value }}" @selected($filterPriority === $priorityOption->value)>{{ \Illuminate\Support\Str::title($priorityOption->value) }}</option>
                    @endforeach
                </select>
                <select name="project_id" aria-label="Project" class="{{ $filterControl }}">
                    <option value="">All projects</option>
                    @foreach ($projects as $projectOption)
                        <option value="{{ $projectOption->id }}" @selected($filterProject === (string) $projectOption->id)>{{ $projectOption->name }}</option>
                    @endforeach
                </select>
                <select name="category_id" aria-label="Category" class="{{ $filterControl }}">
                    <option value="">All categories</option>
                    @foreach ($categories as $categoryOption)
                        <option value="{{ $categoryOption->id }}" @selected($filterCategory === (string) $categoryOption->id)>{{ $categoryOption->name }}@if ($tagTeams->count() > 1) ({{ $tagTeams[$categoryOption->team_id]?->name }})@endif</option>
                    @endforeach
                </select>
                <select name="label_id" aria-label="Label" class="{{ $filterControl }}">
                    <option value="">All labels</option>
                    @foreach ($labels as $labelOption)
                        <option value="{{ $labelOption->id }}" @selected($filterLabel === (string) $labelOption->id)>{{ $labelOption->name }}@if ($tagTeams->count() > 1) ({{ $tagTeams[$labelOption->team_id]?->name }})@endif</option>
                    @endforeach
                </select>
                <x-ui.button type="submit" variant="secondary" size="sm">Apply</x-ui.button>
                @if ($filtersActive)
                    <a href="{{ route('tasks.index') }}" data-clear-task-filters
                        class="text-body-md text-on-surface-variant underline underline-offset-2 hover:text-on-surface">Clear</a>
                @endif
            </form>
        </section>

        {{-- ═══ View Content Area ═══ --}}
        <div class="flex-1 overflow-auto p-gutter relative">

            {{-- ────────────────────────────────────────────
            LIST VIEW — Accordion groups by due-date bucket
            ──────────────────────────────────────────── --}}
            <div x-show="view === 'list'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                class="space-y-3 max-w-5xl mx-auto">
                @php
                    $groupLabels = [
                        'overdue' => ['label' => 'Overdue', 'icon' => 'warning', 'color' => 'text-error'],
                        'today' => ['label' => 'Today', 'icon' => 'today', 'color' => 'text-primary'],
                        'upcoming' => ['label' => 'Upcoming', 'icon' => 'event_upcoming', 'color' => 'text-secondary'],
                        'completed_earlier' => ['label' => 'Completed earlier', 'icon' => 'task_alt', 'color' => 'text-on-surface-variant'],
                        'unscheduled' => ['label' => 'Unscheduled', 'icon' => 'event_busy', 'color' => 'text-on-surface-variant'],
                    ];
                @endphp

                @foreach ($groupLabels as $groupKey => $groupMeta)
                    @php $groupTasks = $listTasks->get($groupKey, collect()); @endphp

                    <div class="mb-6">
                            {{-- Group Header (accordion toggle) --}}
                            <button class="flex items-center gap-2 mb-3 w-full text-left group"
                                @click="toggleGroup('{{ $groupKey }}')" id="group-header-{{ $groupKey }}">
                                <span
                                    class="material-symbols-outlined {{ $groupMeta['color'] }} text-[20px] transition-transform duration-200"
                                    :class="groups.{{ $groupKey }} ? 'rotate-0' : '-rotate-90'">keyboard_arrow_down</span>
                                <h3 class="font-label-md text-label-md text-on-background uppercase tracking-wider">
                                    {{ $groupMeta['label'] }}
                                </h3>
                                <span class="text-on-surface-variant font-code text-[11px] ml-2">{{ $groupTasks->count() }}
                                    {{ Str::plural('Task', $groupTasks->count()) }}</span>
                            </button>

                            {{-- Group Tasks --}}
                            <div class="space-y-2" x-show="groups.{{ $groupKey }}" x-collapse>
                                @forelse ($groupTasks as $task)
                                    @php
                                        $isCompleted = $task->status === \App\Enums\TaskStatus::Completed;
                                        $taskPayload = [
                                            'id' => $task->id,
                                            'title' => $task->title,
                                            'description' => $task->description,
                                            'status' => $task->status->value,
                                            'priority' => $task->priority->value,
                                            'progress' => $task->progress_percentage,
                                            'project_id' => $task->project_id,
                                            'project_name' => $task->project?->name,
                                            'assignee_name' => $task->assignees->first()?->name,
                                            'assignee_initials' => $task->assignees->first()?->initials(),
                                            'assignee_avatar_url' => $task->assignees->first()?->avatarUrl(),
                                            'category_id' => $task->category_id,
                                            ...$task->tagPayload(),
                                            'parent_task_id' => $task->parent_task_id,
                                            'assignee_ids' => $task->assignees->pluck('id')->all(),
                                            'start_date' => \App\Services\Display::format($task->start_date, 'Y-m-d'),
                                            'due_date' => \App\Services\Display::date($task->due_date, 'Y-m-d'),
                                            'estimated_hours' => $task->estimated_hours,
                                            'canManage' => $task->canBeManagedBy(auth()->user()),
                                        ];
                                    @endphp
                                    <div class="glass-panel status-menu-row p-4 rounded-xl flex items-center max-md:flex-wrap max-md:gap-y-2 group hover:border-primary/50 transition-all {{ $isCompleted ? 'opacity-70' : '' }}"
                                        id="list-task-{{ $task->id }}" @click="openDetails($el)"
                                        data-task="{{ json_encode($taskPayload) }}">
                                        {{-- Checkbox --}}
                                        <form action="{{ route('tasks.update', $task) }}" method="POST" class="shrink-0 inline" @click.stop>
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="{{ $isCompleted ? 'in_progress' : 'completed' }}">
                                            <button type="submit"
                                                class="w-5 h-5 rounded border-2 {{ $isCompleted ? 'border-primary bg-primary' : 'border-outline-variant group-hover:border-primary' }} flex items-center justify-center transition-colors">
                                                <span
                                                    class="material-symbols-outlined text-[14px] {{ $isCompleted ? 'text-on-primary' : 'opacity-0 group-hover:opacity-100 text-primary transition-opacity' }}">check</span>
                                            </button>
                                        </form>

                                        {{-- Task Body --}}
                                        <div data-list-title class="flex-1 ml-4 min-w-0 max-md:min-w-[10rem]">
                                            <p
                                                class="font-body-lg text-body-lg text-on-surface font-medium truncate {{ $isCompleted ? 'line-through decoration-on-surface-variant' : '' }}">
                                                {{ $task->title }}
                                            </p>
                                            <div class="flex flex-wrap items-center gap-3 mt-1">
                                                <x-task.chips :task="$task" />
                                                <x-task.subtask-count :task="$task" />
                                                @if ($isCompleted)
                                                    <span
                                                        class="text-[11px] text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full uppercase font-bold">Completed</span>
                                                @else
                                                    {{-- Priority Badge --}}
                                                    <x-task.priority-badge :priority="$task->priority->value" />

                                                    {{-- Due Date --}}
                                                    @if ($task->due_date)
                                                        <div
                                                            data-due="{{ $task->id }}" class="flex items-center gap-1.5 {{ $task->isOverdue() ? 'text-error' : 'text-on-surface-variant' }}">
                                                            <span
                                                                class="material-symbols-outlined text-[14px]">{{ $task->isOverdue() ? 'timer' : 'calendar_today' }}</span>
                                                            <span class="text-[11px]">{{ \App\Services\Display::date($task->due_date, 'M d') }}</span>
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

                                        {{-- Status, avatar and actions wrap together on small screens, so the
                                        status menu always has them to its right to open over (G45). --}}
                                        <div data-list-controls class="flex shrink-0 items-center max-md:ml-auto">
                                            {{-- Quick status change (P2-08) --}}
                                            <div data-list-status class="ml-2 shrink-0 max-md:ml-auto max-md:min-w-[7rem]"><x-task.status-menu :task="$task" /></div>

                                            {{-- Assignee Avatar --}}
                                            @if ($task->assignees->first())
                                                <x-user-avatar :user="$task->assignees->first()" size="sm" class="shrink-0" />
                                            @endif

                                            {{-- Actions --}}
                                                <div class="flex items-center gap-1 ml-2 shrink-0 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity">
                                                    <x-ability-button ability="update" :model="$task" icon="edit" size="sm" iconOnly
                                                        @click.stop="openEditFromCard('{{ $task->id }}')">Edit task</x-ability-button>
                                                    <x-ability-button ability="delete" :model="$task" icon="delete" size="sm" variant="danger-ghost" iconOnly
                                                        @click.stop="openDeleteFromCard('{{ $task->id }}', '{{ addslashes($task->title) }}')">Delete task</x-ability-button>
                                                </div>
                                        </div>
                                    </div>
                                @empty
                                    <x-ui.empty-state icon="task_alt" title="No {{ strtolower($groupMeta['label']) }} tasks"
                                        class="py-6" />
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>

            {{-- ────────────────────────────────────────────
            BOARD VIEW — Kanban columns by status
            ──────────────────────────────────────────── --}}
            <div data-board-banner role="status" aria-live="polite" class="mb-2 hidden rounded-lg border border-outline-variant/30 bg-surface-container px-3 py-2 text-sm text-on-surface" x-show="view === 'board'"></div>
            <div x-show="view === 'board'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                class="h-full flex gap-lg overflow-x-auto pb-4">
                @php
                    $statusMeta = [
                        'backlog' => ['label' => 'Backlog', 'dot' => 'bg-outline', 'border' => 'border-l-outline-variant'],
                        'in_progress' => ['label' => 'In Progress', 'dot' => 'bg-primary', 'border' => 'border-l-primary'],
                        'review' => ['label' => 'Review', 'dot' => 'bg-tertiary', 'border' => 'border-l-tertiary'],
                        'completed' => ['label' => 'Completed', 'dot' => 'bg-primary', 'border' => 'border-l-primary/50'],
                    ];
                @endphp

                @foreach (\App\Enums\TaskStatus::cases() as $status)
                    @php
                        $colTasks = $boardTasks->get($status->value, collect());
                        $meta = $statusMeta[$status->value] ?? $statusMeta['backlog'];
                    @endphp

                        <div class="w-[320px] shrink-0 flex flex-col h-full rounded-xl transition-shadow" id="board-col-{{ $status->value }}"
                            data-board-col="{{ $status->value }}" data-board-label="{{ $meta['label'] }}" data-board-border="{{ $meta['border'] }}">
                            {{-- Column Header --}}
                            <div class="flex items-center justify-between mb-4 px-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $meta['dot'] }}"></span>
                                    <h4 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wide">
                                        {{ $meta['label'] }}
                                    </h4>
                                    <span
                                        class="bg-surface-container-high px-2 py-0.5 rounded text-[10px] text-on-surface-variant">{{ $colTasks->count() }}</span>
                                </div>
                                <button class="p-1 hover:bg-surface-container rounded transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </button>
                            </div>

                            {{-- Column Cards --}}
                            <div class="flex-1 space-y-3 overflow-y-auto pr-1 custom-scrollbar" data-board-cards>
                                @forelse ($colTasks as $task)
                                    @php
                                        $taskPayload = [
                                            'id' => $task->id,
                                            'title' => $task->title,
                                            'description' => $task->description,
                                            'status' => $task->status->value,
                                            'priority' => $task->priority->value,
                                            'progress' => $task->progress_percentage,
                                            'project_id' => $task->project_id,
                                            'project_name' => $task->project?->name,
                                            'assignee_name' => $task->assignees->first()?->name,
                                            'assignee_initials' => $task->assignees->first()?->initials(),
                                            'assignee_avatar_url' => $task->assignees->first()?->avatarUrl(),
                                            'category_id' => $task->category_id,
                                            ...$task->tagPayload(),
                                            'parent_task_id' => $task->parent_task_id,
                                            'assignee_ids' => $task->assignees->pluck('id')->all(),
                                            'start_date' => \App\Services\Display::format($task->start_date, 'Y-m-d'),
                                            'due_date' => \App\Services\Display::date($task->due_date, 'Y-m-d'),
                                            'estimated_hours' => $task->estimated_hours,
                                            'canManage' => $task->canBeManagedBy(auth()->user()),
                                        ];
                                    @endphp
                                    @php $mayDrag = \Illuminate\Support\Facades\Gate::forUser(auth()->user())->allows('updateProgress', $task); @endphp
                                    <div class="glass-panel p-4 rounded-xl border-l-4 status-menu-row {{ $meta['border'] }} hover:translate-y-[-2px] transition-all {{ $mayDrag ? 'cursor-grab active:cursor-grabbing' : '' }}"
                                        id="board-task-{{ $task->id }}" data-board-card="{{ $task->id }}" data-board-border="{{ $meta['border'] }}"
                                        @if ($mayDrag) draggable="true" @endif @click="openDetails($el)"
                                        data-task="{{ json_encode($taskPayload) }}">
                                        {{-- Project Tag (top) --}}
                                        @if ($task->project)
                                            <div class="mb-2">
                                                <span
                                                    class="text-[10px] bg-secondary/10 text-secondary px-2 py-0.5 rounded border border-secondary/20 font-bold uppercase">{{ $task->project->name }}</span>
                                            </div>
                                        @endif

                                        {{-- Title --}}
                                        <p class="font-body-md text-body-md font-semibold text-on-surface mb-3 line-clamp-2">
                                            {{ $task->title }}
                                        </p>

                                        <div class="mb-2"><x-task.subtask-count :task="$task" /></div>

                                        {{-- Move without dragging: the same menu as the list rows (P2-08) --}}
                                        <div class="mb-3"><x-task.status-menu :task="$task" layout="board" /></div>

                                        {{-- Progress Bar --}}
                                        @if ($task->progress_percentage > 0)
                                            <div class="flex items-center gap-2 mb-3">
                                                <x-ui.progress :value="$task->progress_percentage" />
                                                <span
                                                    class="text-[10px] text-on-surface-variant shrink-0">{{ $task->progress_percentage }}%</span>
                                            </div>
                                        @endif

                                        {{-- Footer: avatar + metadata icons + actions --}}
                                        <div class="flex items-center justify-between">
                                            @if ($task->assignees->first())
                                                <x-user-avatar :user="$task->assignees->first()" size="sm" />
                                            @else
                                                <div></div>
                                            @endif

                                            <div class="flex items-center gap-2">
                                                    <div class="flex items-center gap-0.5 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity">
                                                        <x-ability-button ability="update" :model="$task" icon="edit" size="sm" iconOnly
                                                            @click.stop="openEditFromCard('{{ $task->id }}')">Edit task</x-ability-button>
                                                        <x-ability-button ability="delete" :model="$task" icon="delete" size="sm" variant="danger-ghost" iconOnly
                                                            @click.stop="openDeleteFromCard('{{ $task->id }}', '{{ addslashes($task->title) }}')">Delete task</x-ability-button>
                                                    </div>
                                                <div class="flex items-center gap-3 text-on-surface-variant">
                                                    {{-- Priority --}}
                                                    @if ($task->priority === \App\Enums\TaskPriority::High || $task->priority === \App\Enums\TaskPriority::Critical)
                                                        <span
                                                            class="px-2 py-1 bg-error/10 text-error text-[10px] font-bold rounded-lg border border-error/20 uppercase">{{ $task->priority->value }}</span>
                                                    @endif

                                                    {{-- Due Date --}}
                                                    @if ($task->due_date)
                                                        <div
                                                            data-due="{{ $task->id }}" class="flex items-center gap-1 {{ $task->isOverdue() ? 'text-error' : '' }}">
                                                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                                            <span class="text-[10px]">{{ \App\Services\Display::date($task->due_date, 'M d') }}</span>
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
                                    </div>
                                @empty
                                    <div
                                        class="flex-1 border-2 border-dashed border-outline-variant/20 rounded-2xl flex items-center justify-center p-8 text-center">
                                        <div>
                                            <span
                                                class="material-symbols-outlined text-outline/30 text-[48px] mb-2">move_to_inbox</span>
                                            <p class="text-on-surface-variant text-body-md">Drag tasks here</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
            </div>

            {{-- ────────────────────────────────────────────
            TABLE VIEW — Paginated data table
            ──────────────────────────────────────────── --}}
            <div x-show="view === 'table'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="glass-panel rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[800px]">
                            <thead>
                                <tr class="bg-surface-container-high/50 border-b border-outline-variant/30">
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Title</th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Project
                                    </th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Status
                                    </th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Priority
                                    </th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Due Date
                                    </th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Assignee
                                    </th>
                                    <th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @php
                                    $tableItems = $tableTasks;
                                @endphp
                                @forelse ($tableItems as $task)
                                    @php
                                        $taskPayload = [
                                            'id' => $task->id,
                                            'title' => $task->title,
                                            'description' => $task->description,
                                            'status' => $task->status->value,
                                            'priority' => $task->priority->value,
                                            'progress' => $task->progress_percentage,
                                            'project_id' => $task->project_id,
                                            'project_name' => $task->project?->name,
                                            'assignee_name' => $task->assignees->first()?->name,
                                            'assignee_initials' => $task->assignees->first()?->initials(),
                                            'assignee_avatar_url' => $task->assignees->first()?->avatarUrl(),
                                            'category_id' => $task->category_id,
                                            ...$task->tagPayload(),
                                            'parent_task_id' => $task->parent_task_id,
                                            'assignee_ids' => $task->assignees->pluck('id')->all(),
                                            'start_date' => \App\Services\Display::format($task->start_date, 'Y-m-d'),
                                            'due_date' => \App\Services\Display::date($task->due_date, 'Y-m-d'),
                                            'estimated_hours' => $task->estimated_hours,
                                            'canManage' => $task->canBeManagedBy(auth()->user()),
                                        ];
                                    @endphp
                                    <tr class="hover:bg-surface-container-highest/20 transition-colors"
                                        id="table-task-{{ $task->id }}" @click="openDetails($el)"
                                        data-task="{{ json_encode($taskPayload) }}">
                                        {{-- Title --}}
                                        <td class="p-4 font-body-md text-body-md text-on-surface font-medium max-w-xs truncate">
                                            {{ $task->title }} <x-task.subtask-count :task="$task" />
                                        </td>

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
                                                <span
                                                    data-due="{{ $task->id }}" class="{{ $task->isOverdue() ? 'text-error' : '' }}">
                                                    {{ \App\Services\Display::date($task->due_date, 'M d, Y') }}
                                                </span>
                                            @else
                                                <span class="text-on-surface-variant/40">—</span>
                                            @endif
                                        </td>

                                        {{-- Assignee --}}
                                        <td class="p-4">
                                            @if ($task->assignees->first())
                                                <div class="flex items-center gap-2">
                                                    <x-user-avatar :user="$task->assignees->first()" size="sm" />
                                                    <span class="text-body-md truncate">{{ $task->assignees->first()->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-on-surface-variant/40">—</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="p-4">
                                                <div class="flex items-center gap-1">
                                                    <x-ability-button ability="update" :model="$task" icon="edit" size="sm" iconOnly
                                                        @click.stop="openEditFromCard('{{ $task->id }}')">Edit task</x-ability-button>
                                                    <x-ability-button ability="delete" :model="$task" icon="delete" size="sm" variant="danger-ghost" iconOnly
                                                        @click.stop="openDeleteFromCard('{{ $task->id }}', '{{ addslashes($task->title) }}')">Delete task</x-ability-button>
                                                </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <x-ui.empty-state icon="table_chart" title="No tasks found"
                                                description="Try adjusting your filters or create a new task." />
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($tableTasks instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $tableTasks->hasPages())
                        <div class="px-4 py-3 border-t border-outline-variant/10">
                            {{ $tableTasks->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    {{-- Floating Action Button --}}
    <x-ability-button :ability="$project ? 'createTask' : 'create'" :model="$project ?: \App\Models\Task::class" variant="primary"
        icon="add" iconOnly wrapperClass="fixed bottom-lg right-lg z-50 items-end"
        class="!h-14 !w-14 !rounded-full shadow-2xl hover:shadow-primary/20" @click="createOpen = true">New task</x-ability-button>

    {{-- Dialog Components --}}
    <x-dialog.task.create :selectedProjectId="$project?->id" :projects="$projects" :users="$users" :categories="$categories" :labels="$labels" :statuses="$statuses" :priorities="$priorities" />
    <x-dialog.task.edit :projects="$projects" :users="$users" :categories="$categories" :labels="$labels" :statuses="$statuses" :priorities="$priorities" />
    <x-dialog.task.delete />
    <x-dialog.task.details />
    </div>
@endsection

@push('scripts')
    <script>
        function taskPage() {
            return {
                view: '{{ $view ?? 'list' }}',
                groups: {
                    overdue: true,
                    completed_earlier: true,
                    today: true,
                    upcoming: false,
                    unscheduled: false,
                },
                toggleGroup(key) {
                    this.groups[key] = !this.groups[key];
                },
                createOpen: {{ request()->boolean('create') ? 'true' : 'false' }},
                detailsOpen: false,
                init() {
                    const openId = {{ (int) session('open_task') }};
                    const openPayload = @js(session('open_task_payload'));
                    if (! openId) {
                        return;
                    }
                    const row = [...document.querySelectorAll('[data-task]')].find((el) => {
                        try {
                            return JSON.parse(el.dataset.task).id === openId;
                        } catch (e) {
                            return false;
                        }
                    });
                    if (row) {
                        this.openDetails(row);
                    } else if (openPayload) {
                        this.detailsTask = openPayload;
                        this.detailsOpen = true;
                    }
                },
                editOpen: false,
                deleteOpen: false,
                detailsTask: {},
                editTask: {},
                deleteTask: {},
                openCreate() {
                    this.createOpen = true;
                },
                openDetails(el) {
                    this.detailsTask = JSON.parse(el.dataset.task);
                    this.detailsOpen = true;
                },
                openEdit() {
                    this.editTask = Object.assign({}, this.detailsTask);
                    this.editOpen = true;
                },
                openDelete() {
                    this.deleteTask = {
                        id: this.detailsTask.id,
                        title: this.detailsTask.title,
                    };
                    this.deleteOpen = true;
                },
                openEditFromCard(taskId) {
                    const el = document.getElementById('list-task-' + taskId) || document.getElementById('board-task-' + taskId);
                    if (!el) return;
                    const data = JSON.parse(el.dataset.task);
                    this.editTask = Object.assign({}, data);
                    this.editOpen = true;
                },
                openDeleteFromCard(taskId, title) {
                    this.deleteTask = {
                        id: taskId,
                        title: title,
                    };
                    this.deleteOpen = true;
                },
            };
        }
    </script>

    <script>
        /*
         * Quick status change and board drag (P2-08, G16). Both go through PATCH tasks/{task}/status.
         * Without JavaScript the menu forms post normally and redirect back. Here they become fetch
         * calls: the page updates in place, a stale card is put where the server says it is, and a
         * refusal shows its reason.
         */
        (() => {
            const token = @js(csrf_token());
            const banner = document.querySelector('[data-board-banner]');
            const say = (text, tone = 'info') => {
                if (!banner) return;
                banner.textContent = text;
                banner.classList.toggle('hidden', !text);
                banner.classList.toggle('text-error', tone === 'error');
            };
            const labels = {};
            document.querySelectorAll('[data-board-col]').forEach((col) => labels[col.dataset.boardCol] = col.dataset.boardLabel);
            const labelOf = (status) => labels[status] || status.replace('_', ' ');

            const refreshCounts = () => document.querySelectorAll('[data-board-col]').forEach((col) => {
                const count = col.querySelector('.rounded.text-\\[10px\\]');
                if (count) count.textContent = col.querySelectorAll('[data-board-card]').length;
            });

            const apply = (id, task) => {
                document.querySelectorAll(`#list-task-${id}, #board-task-${id}`).forEach((el) => {
                    el.dataset.task = JSON.stringify(Object.assign(JSON.parse(el.dataset.task), task));
                });
                document.querySelectorAll(`[data-status-label="${id}"]`).forEach((el) => el.textContent = labelOf(task.status));
                document.querySelectorAll(`[data-task-id="${id}"] [data-status-from]`).forEach((el) => el.value = task.status);
                const listRow = document.getElementById(`list-task-${id}`);
                if (listRow) listRow.classList.toggle('opacity-70', task.status === 'completed');
                const card = document.getElementById(`board-task-${id}`);
                const target = document.querySelector(`[data-board-col="${task.status}"]`);
                if (card && target && card.closest('[data-board-col]') !== target) {
                    const oldBorder = card.closest('[data-board-col]')?.dataset.boardBorder;
                    target.querySelector('[data-board-cards]').prepend(card);
                    (oldBorder || '').split(' ').filter(Boolean).forEach((c) => card.classList.remove(c));
                    (target.dataset.boardBorder || '').split(' ').filter(Boolean).forEach((c) => card.classList.add(c));
                    card.dataset.boardBorder = target.dataset.boardBorder;
                    refreshCounts();
                }
                document.querySelectorAll(`[data-status-menu="${id}"] details`).forEach((d) => d.removeAttribute('open'));
            };

            const send = async (id, status, from) => {
                const response = await fetch(@js(url('tasks')) + `/${id}/status`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ status, from }),
                });
                const body = await response.json().catch(() => ({}));
                if (response.ok || response.status === 409) {
                    apply(id, body.task);
                    say(response.status === 409
                        ? `This task was already moved to ${labelOf(body.status)} by someone else. Nothing was changed.`
                        : (body.changed ? `Moved to ${labelOf(body.status)}.` : ''));
                    return;
                }
                say(body.message || 'The status could not be changed.', 'error');
            };

            document.addEventListener('submit', (event) => {
                const form = event.target.closest('[data-status-form]');
                if (!form) return;
                event.preventDefault();
                send(form.dataset.taskId, form.dataset.statusValue, form.querySelector('[data-status-from]').value);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                document.querySelectorAll('[data-status-menu] details[open]').forEach((d) => {
                    d.removeAttribute('open');
                    d.querySelector('summary')?.focus();
                });
            });

            let dragged = null;
            document.addEventListener('dragstart', (event) => {
                const card = event.target.closest?.('[data-board-card][draggable="true"]');
                if (!card) return;
                dragged = card;
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', card.dataset.boardCard);
                card.classList.add('opacity-50');
            });
            document.addEventListener('dragend', () => {
                dragged?.classList.remove('opacity-50');
                dragged = null;
                document.querySelectorAll('[data-board-col]').forEach((c) => c.classList.remove('ring-2', 'ring-primary'));
            });
            document.addEventListener('dragover', (event) => {
                const col = event.target.closest?.('[data-board-col]');
                if (!dragged || !col) return;
                event.preventDefault();
                document.querySelectorAll('[data-board-col]').forEach((c) => c.classList.toggle('ring-2', c === col));
                document.querySelectorAll('[data-board-col]').forEach((c) => c.classList.toggle('ring-primary', c === col));
                const from = JSON.parse(dragged.dataset.task).status;
                say(from === col.dataset.boardCol ? '' : `Drop to move to ${col.dataset.boardLabel}.`);
            });
            document.addEventListener('drop', (event) => {
                const col = event.target.closest?.('[data-board-col]');
                if (!dragged || !col) return;
                event.preventDefault();
                const id = dragged.dataset.boardCard;
                const from = JSON.parse(dragged.dataset.task).status;
                if (from !== col.dataset.boardCol) send(id, col.dataset.boardCol, from);
                else say('');
            });
        })();
    </script>
@endpush