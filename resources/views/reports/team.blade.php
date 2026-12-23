@extends('layouts.dashboard')

@section('title', 'Reports | Apex Task')

@php $active = 'teams'; @endphp

{{--
Team report (P2-15, F26, G25): tables and numbers. Each bar is one series in one hue beside its
number in text, so nothing is told by colour or length alone. Archived projects are marked.
--}}
@section('page')
    @php
        $filters = array_filter(['from' => $from->toDateString(), 'to' => $to->toDateString(), 'project_id' => $project?->id]);
        $field = 'h-9 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface';
        $card = 'rounded-2xl border border-outline-variant/20 bg-surface-container-low p-lg space-y-md';
        $cell = 'border-b border-outline-variant/15 px-2 py-1 text-left align-middle';
        $statusMax = max([1, ...array_values($statuses)]);
        $assigneeMax = max([1, ...array_column($assignees, 'open')]);
    @endphp

    <main class="md:ml-[240px] mt-16 min-h-screen bg-background p-lg space-y-lg" data-report="{{ $team->id }}">
        <div class="flex flex-wrap items-start justify-between gap-md">
            <div>
                <a href="{{ route('teams.show', $team) }}" class="text-label-md text-on-surface-variant hover:text-on-surface">&larr; {{ $team->name }}</a>
                <h1 class="mt-1 font-headline-lg text-headline-lg text-on-surface">Reports</h1>
                <p class="text-body-md text-on-surface-variant">Tasks you can see in {{ $project?->name ?? 'all projects' }}. Subtasks count on their parent.</p>
            </div>
            <x-ability-button ability="viewReports" :model="$team" variant="secondary" icon="download"
                :href="route('teams.reports.export', [$team, ...$filters])">Export CSV</x-ability-button>
        </div>

        <form method="GET" action="{{ route('teams.reports', $team) }}" class="flex flex-wrap items-end gap-sm" data-report-filter>
            <label class="text-label-md text-on-surface-variant">From<br><input type="date" name="from" value="{{ $from->toDateString() }}" class="{{ $field }}" /></label>
            <label class="text-label-md text-on-surface-variant">To<br><input type="date" name="to" value="{{ $to->toDateString() }}" class="{{ $field }}" /></label>
            <label class="text-label-md text-on-surface-variant">Project<br>
                <select name="project_id" class="{{ $field }}">
                    <option value="">All projects</option>
                    @foreach ($allProjects as $item)
                        <option value="{{ $item->id }}" @selected($project?->id === $item->id)>{{ $item->name }}{{ $item->isArchived() ? ' (Archived)' : '' }}</option>
                    @endforeach
                </select>
            </label>
            <x-ui.button type="submit" size="sm">Apply</x-ui.button>
        </form>

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-error/40 p-sm text-sm text-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($projects->contains(fn ($item) => $item->isArchived()))
            <p class="text-sm text-on-surface-variant" data-report-archived>
                Archived projects are included as history:
                @foreach ($projects->filter(fn ($item) => $item->isArchived()) as $item)
                    <span class="ml-1">{{ $item->name }} <span data-archived-label class="rounded border border-outline-variant/40 px-2 text-[11px]">Archived</span></span>
                @endforeach
            </p>
        @endif

        <div class="grid grid-cols-1 gap-lg xl:grid-cols-2">
            <section class="{{ $card }}" data-block="status">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Tasks by status</h2>
                    <p class="text-sm text-on-surface-variant">As of now.</p>
                </div>
                <div class="overflow-x-auto">
                    <div class="max-md:min-w-[32rem]">
                        <table class="w-full text-body-md text-on-surface">
                            <thead><tr class="text-on-surface-variant"><th class="{{ $cell }}">Status</th><th class="{{ $cell }} w-16 text-right">Tasks</th><th class="{{ $cell }} w-1/2"><span class="sr-only">Share</span></th></tr></thead>
                            <tbody>
                                @foreach ($statuses as $status => $count)
                                    <tr data-status="{{ $status }}" data-count="{{ $count }}">
                                        <td class="{{ $cell }}">{{ \App\Enums\TaskStatus::from($status)->label() }}</td>
                                        <td class="{{ $cell }} text-right tabular-nums">{{ $count }}</td>
                                        <td class="{{ $cell }}" aria-hidden="true"><div data-bar class="h-2 rounded-r bg-primary" style="width: {{ round($count / $statusMax * 100, 1) }}%"></div></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="{{ $card }}" data-block="assignees">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Open tasks per assignee</h2>
                    <p class="text-sm text-on-surface-variant">As of now. A shared task counts for each assignee.</p>
                </div>
                @if ($assignees === [])
                    <p class="text-sm text-on-surface-variant">No open tasks.</p>
                @else
                    <div class="overflow-x-auto">
                        <div class="max-md:min-w-[32rem]">
                            <table class="w-full text-body-md text-on-surface">
                                <thead><tr class="text-on-surface-variant"><th class="{{ $cell }}">Assignee</th><th class="{{ $cell }} w-24 text-right">Open tasks</th><th class="{{ $cell }} w-1/2"><span class="sr-only">Share</span></th></tr></thead>
                                <tbody>
                                    @foreach ($assignees as $row)
                                        <tr data-assignee="{{ $row['key'] }}" data-count="{{ $row['open'] }}">
                                            <td class="{{ $cell }}">{{ $row['name'] }}</td>
                                            <td class="{{ $cell }} text-right tabular-nums">{{ $row['open'] }}</td>
                                            <td class="{{ $cell }}" aria-hidden="true"><div data-bar class="h-2 rounded-r bg-primary" style="width: {{ round($row['open'] / $assigneeMax * 100, 1) }}%"></div></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <section class="{{ $card }}" data-block="completed" data-completed-count="{{ $completed->count() }}">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface">Completed in the period: {{ $completed->count() }}</h2>
                <p class="text-sm text-on-surface-variant">{{ \App\Services\Display::date($from) }} to {{ \App\Services\Display::date($to) }}.</p>
            </div>
            @if ($completed->isNotEmpty())
                <div class="overflow-x-auto">
                    <div class="max-md:min-w-[32rem]">
                        <table class="w-full text-body-md text-on-surface">
                            <thead><tr class="text-on-surface-variant"><th class="{{ $cell }}">Task</th><th class="{{ $cell }}">Project</th><th class="{{ $cell }}">Completed on</th></tr></thead>
                            <tbody>
                                @foreach ($completed as $task)
                                    <tr>
                                        <td class="{{ $cell }}">{{ $task->title }}</td>
                                        <td class="{{ $cell }}">{{ $task->project?->name }}{{ $task->project?->isArchived() ? ' (Archived)' : '' }}</td>
                                        <td class="{{ $cell }}">{{ \App\Services\Display::date(\App\Services\Display::local($task->completed_at ?? $task->updated_at)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>

        <section class="{{ $card }}" data-block="overdue" data-overdue-count="{{ $overdue->count() }}">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface">Overdue open tasks: {{ $overdue->count() }}</h2>
                <p class="text-sm text-on-surface-variant">As of now.</p>
            </div>
            @if ($overdue->isNotEmpty())
                <div class="overflow-x-auto">
                    <div class="max-md:min-w-[32rem]">
                        <table class="w-full text-body-md text-on-surface">
                            <thead><tr class="text-on-surface-variant"><th class="{{ $cell }}">Task</th><th class="{{ $cell }}">Project</th><th class="{{ $cell }}">Due</th><th class="{{ $cell }}">Assignees</th></tr></thead>
                            <tbody>
                                @foreach ($overdue as $task)
                                    <tr>
                                        <td class="{{ $cell }}">{{ $task->title }}</td>
                                        <td class="{{ $cell }}">{{ $task->project?->name }}{{ $task->project?->isArchived() ? ' (Archived)' : '' }}</td>
                                        <td class="{{ $cell }}">{{ \App\Services\Display::date($task->due_date) }}</td>
                                        <td class="{{ $cell }}">{{ $task->assignees->pluck('name')->join(', ') ?: 'Unassigned' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
    </main>
@endsection
