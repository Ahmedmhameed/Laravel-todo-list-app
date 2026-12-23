@extends('layouts.dashboard')

@section('title', $project->name.' | Apex Task')

@php $active = 'projects'; @endphp

{{--
Project workspace (P2-01, Q3, Q26, Q27, Q29, G11)
=================================================
Real data: the live top-level tasks the user can see, grouped by status, with assignees, due
date, priority and progress. The members with their effective role ("from team" when it is
inherited). The archived banner comes from the lifecycle panel. Every write control is an ability
button. The existing task dialogs are reused. No board and no drag and drop here (P2-08).
--}}
@section('page')
    @php
        $statusMeta = [
            'backlog' => ['label' => 'Backlog', 'icon' => 'inbox'],
            'in_progress' => ['label' => 'In progress', 'icon' => 'play_circle'],
            'review' => ['label' => 'Review', 'icon' => 'rate_review'],
            'completed' => ['label' => 'Completed', 'icon' => 'check_circle'],
        ];
        $taskTotal = $tasksByStatus->flatten(1)->count();

        // A refused task edit (G51): what was typed, to put back into the dialog.
        $refusedTask = null;
        if ($errors->getBag('taskUpdate')->any() && session('edit_task_id')) {
            $typed = array_intersect_key(old(), array_flip(['title', 'description', 'status', 'priority', 'project_id',
                'category_id', 'label_ids', 'assignee_ids', 'start_date', 'due_date', 'progress_percentage']));
            foreach ($typed as $key => $value) {
                $typed[$key] = $value ?? (str_ends_with($key, '_ids') ? [] : '');
            }
            if (array_key_exists('progress_percentage', $typed)) {
                $typed['progress'] = $typed['progress_percentage'];
            }
            $refusedTask = ['id' => (int) session('edit_task_id'), 'typed' => $typed];
        }
    @endphp

    <div x-data="projectWorkspacePage()" @open-task-create.window.prevent="createOpen = true" class="contents">
        <main class="md:ml-[240px] mt-16 min-h-screen overflow-y-auto custom-scrollbar bg-background pb-xl"
            data-project-page="{{ $project->id }}">
            <x-lifecycle.panel :model="$project" />

            {{-- Header --}}
            <section class="px-gutter pt-md">
                <div class="flex flex-col gap-md md:flex-row md:items-start md:justify-between">
                    <div class="flex items-start gap-lg min-w-0">
                        <div class="w-16 h-16 shrink-0 rounded-2xl flex items-center justify-center text-2xl font-bold shadow-lg {{ $project->accentClass() ?? 'text-white' }}"
                            data-initials-tile @unless ($project->accentClass()) style="background-color: {{ $project->accentHex() ?? '#6366f1' }}" @endunless>{{ \App\Services\Display::initials($project->name) }}</div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-sm">
                                <h1 class="font-headline-lg text-headline-lg font-extrabold text-on-surface">{{ $project->name }}</h1>
                                @if ($project->isArchivedItself())
                                    <x-ui.badge color="surface"><span data-project-status-badge data-archived-badge>Archived</span></x-ui.badge>
                                @else
                                    <x-ui.badge color="secondary"><span data-project-status-badge>{{ str_replace('_', ' ', $project->status) }}</span></x-ui.badge>
                                @endif
                            </div>
                            @if ($project->description)
                                <p class="mt-1 max-w-xl text-on-surface-variant text-body-md">{{ $project->description }}</p>
                            @endif
                            <div class="mt-3 flex flex-wrap items-center gap-md text-on-surface-variant text-label-md">
                                @if ($project->team)
                                    <a href="{{ route('dashboard.team-workspace', $project->team) }}" class="flex items-center gap-1 hover:text-on-surface">
                                        <span class="material-symbols-outlined text-[18px]">groups</span>{{ $project->team->name }}</a>
                                @endif
                                @if ($project->due_date)
                                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[18px]">event</span>
                                        Due {{ \App\Services\Display::date($project->due_date) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-sm">
                        @can('update', $project)
                            <x-ui.button variant="secondary" icon="edit" data-project-edit
                                @click="$dispatch('open-project-edit')">Edit</x-ui.button>
                        @endcan
                        <x-ability-button ability="createTask" :model="$project" variant="primary" icon="add"
                            @click="createOpen = true">New task</x-ability-button>
                    </div>
                </div>
            </section>

            {{-- Progress (G11) --}}
            <section class="px-gutter mt-lg">
                <div class="rounded-xl border border-outline-variant/20 bg-surface-container-low p-md"
                    data-project-progress="{{ $progress['percent'] }}">
                    <div class="flex justify-between text-label-md text-on-surface-variant">
                        <span>{{ $progress['completed'] }} of {{ $progress['total'] }} {{ Str::plural('task', $progress['total']) }} completed</span>
                        <span class="font-bold text-on-surface">{{ $progress['percent'] }}%</span>
                    </div>
                    <x-ui.progress :value="$progress['percent']" class="mt-2" />
                </div>
            </section>

            <div class="px-gutter mt-xl grid grid-cols-1 gap-xl xl:grid-cols-12">
                {{-- Tasks grouped by status --}}
                <section class="space-y-lg xl:col-span-8" aria-label="Tasks">
                    @if ($taskTotal === 0)
                        <x-ui.empty-state icon="task_alt" title="No tasks yet" description="Create the first task for this project." />
                    @endif

                    @foreach ($statusMeta as $statusKey => $meta)
                        @php $group = $tasksByStatus[$statusKey] ?? collect(); @endphp
                        <div data-status-group="{{ $statusKey }}">
                            <h3 class="mb-sm flex items-center gap-2 font-label-md text-label-md uppercase tracking-wider text-on-background">
                                <span class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ $meta['icon'] }}</span>
                                {{ $meta['label'] }}
                                <span class="font-code text-[11px] text-on-surface-variant">{{ $group->count() }}</span>
                            </h3>

                            <div class="space-y-2">
                                @foreach ($group as $task)
                                    <div class="glass-panel flex flex-col gap-sm rounded-xl p-4 transition-all hover:border-primary/50 sm:flex-row sm:items-center {{ $statusKey === 'completed' ? 'opacity-70' : '' }}"
                                        id="project-task-{{ $task->id }}" data-task-row="{{ $task->id }}"
                                        data-task-priority="{{ $task->priority->value }}" data-subtasks="{{ $task->subtasks_count }}"
                                        data-task="{{ json_encode($task->dialogPayload(auth()->user())) }}" tabindex="0" @click="openDetails($el)" @keydown.enter.self="openDetails($el)">
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate font-medium text-on-surface {{ $statusKey === 'completed' ? 'line-through' : '' }}">{{ $task->title }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-sm text-xs text-on-surface-variant">
                                                <x-task.priority-badge :priority="$task->priority->value" />
                                                <x-task.chips :task="$task" />
                                                @if ($task->due_date)
                                                    <span data-due="{{ $task->id }}" class="flex items-center gap-1 {{ $task->isOverdue() ? 'text-error' : '' }}">
                                                        <span class="material-symbols-outlined text-[14px]">event</span>{{ \App\Services\Display::date($task->due_date) }}</span>
                                                @endif
                                                @if ($task->subtasks_count > 0)
                                                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">account_tree</span>
                                                        {{ $task->subtasks_count }} {{ Str::plural('subtask', $task->subtasks_count) }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex w-32 shrink-0 flex-col gap-1">
                                            <div class="flex justify-between text-[11px] text-on-surface-variant"><span>Progress</span><span>{{ $task->progress_percentage }}%</span></div>
                                            <x-ui.progress :value="$task->progress_percentage" />
                                        </div>

                                        <div class="flex shrink-0 -space-x-2" aria-label="Assignees">
                                            @foreach ($task->assignees as $assignee)
                                                <span title="{{ $assignee->name }}">
                                                    <x-user-avatar :user="$assignee" size="row" />
                                                </span>
                                            @endforeach
                                            <span class="sr-only">{{ $task->assignees->pluck('name')->join(', ') }}</span>
                                        </div>

                                        <div class="flex shrink-0 items-start gap-xs" @click.stop>
                                            <x-ability-button ability="update" :model="$task" icon="edit" size="sm" iconOnly
                                                @click.stop="openEditFromRow({{ $task->id }})">Edit task</x-ability-button>
                                            <x-ability-button ability="delete" :model="$task" icon="delete" size="sm" variant="danger-ghost" iconOnly
                                                @click.stop="openDeleteFromRow({{ $task->id }}, {{ \Illuminate\Support\Js::from($task->title) }})">Delete task</x-ability-button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>

                {{-- Members with their effective role (Q3, Q29) --}}
                <aside class="xl:col-span-4" aria-labelledby="project-members-title">
                    <h3 id="project-members-title" class="mb-sm font-headline-sm text-headline-sm text-on-surface">
                        Members <span class="font-normal text-on-surface-variant">({{ $members->count() }})</span>
                    </h3>
                    @if ($errors->has('member') || $errors->has('role'))
                        <p role="alert" class="mb-sm rounded-lg bg-error/10 px-md py-sm text-sm text-error">{{ $errors->first('member') ?: $errors->first('role') }}</p>
                    @endif
                    @php
                        $myProjectRole = $project->roleFor(auth()->user());
                        $canManageMembers = $myProjectRole?->canManage() ?? false;
                    @endphp
                    <ul class="divide-y divide-outline-variant/20 rounded-xl border border-outline-variant/20 bg-surface-container-low">
                        @foreach ($members as $member)
                            <li class="flex flex-wrap items-center justify-between gap-sm p-md" data-member-row="{{ $member['user']->id }}"
                                data-member-role="{{ $member['role']->value }}" data-role-source="{{ $member['source'] }}">
                                <div class="min-w-0">
                                    <p class="truncate text-label-md font-medium text-on-surface">{{ $member['user']->name }}</p>
                                    <p class="truncate text-xs text-on-surface-variant">{{ $member['user']->email }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <x-ui.badge color="{{ $member['role']->value === 'owner' ? 'primary' : 'surface' }}">{{ ucfirst($member['role']->value) }}</x-ui.badge>
                                    @if ($member['source'] === 'team')
                                        <p class="mt-0.5 text-[11px] text-on-surface-variant">from team</p>
                                    @elseif ($member['role']->value !== 'owner')
                                        <p class="mt-0.5 text-[11px] text-on-surface-variant">overridden</p>
                                    @endif
                                </div>
                                @if ($canManageMembers)
                                    <div class="flex w-full flex-wrap items-start gap-xs" data-project-role-controls>
                                        <form method="POST" action="{{ route('projects.members.update', [$project, $member['user']->id]) }}" class="flex items-start gap-xs">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" aria-label="Project role of {{ $member['user']->name }}"
                                                class="h-8 rounded-lg border border-outline/20 bg-surface-container px-2 text-xs text-on-surface">
                                                @if ($member['role']->value === 'owner')
                                                    <option value="owner" selected>Owner</option>
                                                @endif
                                                @if ($myProjectRole === \App\Enums\MemberRole::Owner || $member['role']->value === 'admin')
                                                    <option value="admin" data-project-role-option="admin" @selected($member['role']->value === 'admin')>Admin</option>
                                                @endif
                                                <option value="member" data-project-role-option="member" @selected($member['role']->value === 'member')>Member</option>
                                                <option value="viewer" data-project-role-option="viewer" @selected($member['role']->value === 'viewer')>Viewer</option>
                                            </select>
                                            <x-ability-button ability="setMemberRole" :model="$project" :arguments="[$member['user']]" :targetOverride="'member:'.$member['user']->id"
                                                type="submit" icon="manage_accounts" variant="secondary">Set role</x-ability-button>
                                        </form>
                                        @if ($member['source'] === 'project' && $member['role']->value !== 'owner')
                                            <form method="POST" action="{{ route('projects.members.destroy', [$project, $member['user']->id]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <x-ability-button ability="removeMemberOverride" :model="$project" :arguments="[$member['user']]" :targetOverride="'member:'.$member['user']->id"
                                                    type="submit" icon="undo" variant="ghost">Use team role</x-ability-button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </main>

        <x-dialog.task.create :selectedProjectId="$project->id" :fromProjectId="$project->id" :projects="$projects" :users="$users" :categories="$categories" :labels="$labels" :statuses="$statuses" :priorities="$priorities" />
        <x-dialog.task.edit :fromProjectId="$project->id" :formErrors="$errors->getBag('taskUpdate')" :projects="$projects" :users="$users" :categories="$categories" :labels="$labels" :statuses="$statuses" :priorities="$priorities" />
        <x-dialog.task.delete />
        <x-dialog.task.details />
        @can('update', $project)
            {{-- Its own scope: the task edit dialog of this page also uses `editOpen`. A refused
            save reopens it with what was typed (G51). --}}
            @php $projectErrors = $errors->getBag('projectUpdate'); @endphp
            <div data-project-edit-scope @open-project-edit.window="editOpen = true"
                x-data="{ editOpen: {{ $projectErrors->any() ? 'true' : 'false' }}, editProject: {{ \Illuminate\Support\Js::from([
                    'id' => $project->id,
                    'name' => ($projectErrors->any() ? old('name', $project->name) : $project->name) ?? '',
                    'description' => ($projectErrors->any() ? old('description', $project->description) : $project->description) ?? '',
                    'start_date' => ($projectErrors->any() ? old('start_date', $project->start_date?->format('Y-m-d')) : $project->start_date?->format('Y-m-d')) ?? '',
                    'deadline' => ($projectErrors->any() ? old('due_date', $project->due_date?->format('Y-m-d')) : $project->due_date?->format('Y-m-d')) ?? '',
                ]) }} }">
                <x-dialog.project.edit :fromProjectId="$project->id" :formErrors="$projectErrors" />
            </div>
        @endcan
    </div>
@endsection

@push('scripts')
    <script>
        function projectWorkspacePage() {
            return {
                createOpen: false,
                detailsOpen: false,
                init() {
                    const refused = {{ $refusedTask === null ? 'null' : \Illuminate\Support\Js::from($refusedTask) }};
                    if (refused && this.rowData(refused.id)) {
                        this.editTask = Object.assign(this.rowData(refused.id), refused.typed);
                        // After the dialog's own fields are bound.
                        this.$nextTick(() => this.editOpen = true);
                        return;
                    }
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
                rowData(taskId) {
                    const el = document.getElementById('project-task-' + taskId);
                    return el ? JSON.parse(el.dataset.task) : null;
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
                    this.deleteTask = { id: this.detailsTask.id, title: this.detailsTask.title };
                    this.deleteOpen = true;
                },
                openEditFromRow(taskId) {
                    const data = this.rowData(taskId);
                    if (!data) return;
                    this.editTask = Object.assign({}, data);
                    this.editOpen = true;
                },
                openDeleteFromRow(taskId, title) {
                    this.deleteTask = { id: taskId, title: title };
                    this.deleteOpen = true;
                },
            };
        }
    </script>
@endpush
