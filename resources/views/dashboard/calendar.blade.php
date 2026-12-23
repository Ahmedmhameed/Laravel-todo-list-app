@extends('layouts.dashboard')

@section('title', 'Calendar | Apex Task')

@php $active = 'calendar'; @endphp

{{--
Calendar (P2-13, F25, G22): month or week of task due dates and events. A task chip opens the
task's details dialog on its page; an event chip loads the event into the dialog here. Items of
an archived project or team are marked and read-only. Drag to change a date is not built.
--}}
@section('page')
    @php
        $filters = array_filter(['team_id' => $team?->id, 'project_id' => $project?->id]);
        $link = fn (array $change) => route('dashboard.calendar', [...$filters, 'view' => $view, 'date' => $date->toDateString(), ...$change]);
        $arguments = $project ? [null, $project] : ($team ? [$team] : []);
        $title = $view === 'month' ? $date->format('F Y') : \App\Services\Display::date($days->first()).' – '.\App\Services\Display::date($days->last());
        $select = 'h-9 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface';
        $field = 'w-full h-10 rounded-lg bg-surface-variant border border-outline/50 px-3 text-sm text-on-surface';
        $preselected = old('scope') ?? ($project && auth()->user()->can('create', [\App\Models\Event::class, null, $project])
            ? 'project:'.$project->id
            : ($team && auth()->user()->can('create', [\App\Models\Event::class, $team]) ? 'team:'.$team->id : 'personal'));
    @endphp

    <main class="md:ml-[240px] mt-16 min-h-screen bg-background p-lg" data-calendar="{{ $view }}"
        @if ($openEvent) x-init="openEvent({{ $openEvent }})" @endif
        x-data="{
            createOpen: {{ old('scope') && $errors->any() ? 'true' : 'false' }},
            eventOpen: false,
            eventHtml: '',
            openEvent(id) {
                this.eventHtml = '';
                this.eventOpen = true;
                fetch('{{ url('events') }}/' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => r.ok ? r.text() : '').then(t => this.eventHtml = t);
            },
        }">
        @if ($errors->any())
            <div role="alert" class="mb-md rounded-lg border border-error/40 p-sm text-sm text-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">{{ $title }}</h1>
                <nav class="flex items-center gap-xs text-sm text-on-surface-variant">
                    <a href="{{ $link(['date' => $previous->toDateString()]) }}" class="rounded-lg px-2 py-1 hover:bg-surface-variant" aria-label="Previous {{ $view }}">&larr;</a>
                    <a href="{{ $link(['date' => \App\Services\Display::today()->toDateString()]) }}" class="rounded-lg px-2 py-1 hover:bg-surface-variant">Today</a>
                    <a href="{{ $link(['date' => $next->toDateString()]) }}" class="rounded-lg px-2 py-1 hover:bg-surface-variant" aria-label="Next {{ $view }}">&rarr;</a>
                </nav>
            </div>

            <div class="flex flex-wrap items-center gap-sm">
                <nav class="flex rounded-lg border border-outline-variant/30 p-1 text-sm">
                    @foreach (['month' => 'Month', 'week' => 'Week'] as $key => $label)
                        <a href="{{ $link(['view' => $key]) }}" @if ($view === $key) aria-current="page" @endif
                            class="rounded px-3 py-1 {{ $view === $key ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">{{ $label }}</a>
                    @endforeach
                </nav>

                @foreach ([['name' => 'team_id', 'all' => 'All teams', 'items' => $teams, 'current' => $team], ['name' => 'project_id', 'all' => 'All projects', 'items' => $projects, 'current' => $project]] as $filter)
                    <form method="GET" action="{{ route('dashboard.calendar') }}">
                        <input type="hidden" name="view" value="{{ $view }}" />
                        <input type="hidden" name="date" value="{{ $date->toDateString() }}" />
                        <select name="{{ $filter['name'] }}" class="{{ $select }}" aria-label="{{ $filter['all'] }}" onchange="this.form.submit()">
                            <option value="">{{ $filter['all'] }}</option>
                            @foreach ($filter['items'] as $item)
                                <option value="{{ $item->id }}" @selected($filter['current']?->id === $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </form>
                @endforeach

                <x-ability-button ability="create" :model="\App\Models\Event::class" :arguments="$arguments" variant="primary" icon="add"
                    @click="createOpen = true">New event</x-ability-button>
            </div>
        </div>

        {{-- G45: below 768 px the grid keeps a readable width and scrolls here, not the page. --}}
        <div class="overflow-x-auto">
            <div class="max-md:min-w-[700px]">
                <div class="mt-lg grid grid-cols-7 text-center text-label-md uppercase text-on-surface-variant">
                    @foreach ($days->take(7) as $day)
                        <div class="py-sm">{{ $day->format('D') }}</div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 border-l border-t border-outline-variant/20">
                    @foreach ($days as $day)
                        @php $key = $day->toDateString(); @endphp
                        <div data-calendar-day="{{ $key }}"
                            class="min-w-0 space-y-1 border-b border-r border-outline-variant/20 p-1 {{ $view === 'week' ? 'min-h-[320px]' : 'min-h-[112px]' }} {{ $view === 'month' && ! $day->isSameMonth($date) ? 'opacity-40' : '' }}">
                            <span class="text-label-md {{ $day->toDateString() === \App\Services\Display::today()->toDateString() ? 'rounded-full bg-primary px-2 text-on-primary' : 'text-on-surface-variant' }}">{{ $day->day }}</span>

                            @foreach ($eventsByDay[$key] ?? [] as $event)
                                @php $archived = $event->project?->isArchived() || $event->team?->isArchived(); @endphp
                                <button type="button" data-calendar-event="{{ $event->id }}" @if ($archived) data-archived title="Archived, read-only" @endif
                                    @click="openEvent({{ $event->id }})"
                                    class="block w-full truncate rounded border border-tertiary/30 bg-tertiary/10 px-1 text-left text-[11px] text-tertiary {{ $archived ? 'opacity-60' : '' }}">
                                    {{ $event->all_day ? '' : $event->localStart()->format('H:i') }} {{ $event->title }}
                                </button>
                            @endforeach

                            @foreach ($tasksByDay[$key] ?? [] as $task)
                                @php $archived = $task->project?->isArchived() ?? false; @endphp
                                <a href="{{ route('calendar.task', $task) }}" data-calendar-task="{{ $task->id }}" @if ($archived) data-archived @endif
                                    title="Due {{ \App\Services\Display::date($task->due_date) }}{{ $archived ? ' · Archived, read-only' : '' }}"
                                    class="block truncate rounded border border-primary/30 bg-primary/10 px-1 text-[11px] text-primary {{ $archived ? 'opacity-60' : '' }} {{ $task->status === \App\Enums\TaskStatus::Completed ? 'line-through' : '' }}">
                                    {{ $task->title }}
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- New event --}}
        <div x-show="createOpen" x-cloak style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
            @click.self="createOpen = false" @keydown.escape.window="createOpen = false">
            <x-dialog.panel dialog="event-create" open="createOpen" close="createOpen = false"
                class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-xl border border-outline/10 bg-background p-lg">
            <form method="POST" action="{{ route('events.store') }}" class="space-y-sm"
                x-data="{ allDay: {{ old('all_day') ? 'true' : 'false' }} }">
                @csrf
                <h2 id="event-create-heading" class="text-xl font-semibold text-on-surface">New event</h2>
                <select name="scope" class="{{ $field }}" aria-label="Belongs to">
                    <option value="personal" @selected($preselected === 'personal')>Personal (only you)</option>
                    @foreach (['team' => $teams, 'project' => $projects] as $kind => $items)
                        <optgroup label="{{ ucfirst($kind) }}s">
                            @foreach ($items as $item)
                                @php $access = \Illuminate\Support\Facades\Gate::inspect('create', [\App\Models\Event::class, $kind === 'team' ? $item : null, $kind === 'project' ? $item : null]); @endphp
                                <option value="{{ $kind }}:{{ $item->id }}" @disabled($access->denied()) @selected($preselected === $kind.':'.$item->id)>{{ $item->name }}{{ $access->denied() ? ' – '.$access->message() : '' }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Title" aria-label="Title" class="{{ $field }}" />
                <textarea name="description" rows="3" maxlength="5000" placeholder="Description" aria-label="Description" class="{{ $field }} h-auto py-2">{{ old('description') }}</textarea>
                <label class="flex items-center gap-xs text-sm text-on-surface-variant">
                    <input type="checkbox" name="all_day" value="1" x-model="allDay" /> All day
                </label>
                <div class="grid grid-cols-2 gap-sm">
                    <input type="date" name="start_date" value="{{ old('start_date', $date->toDateString()) }}" required aria-label="Start date" class="{{ $field }}" />
                    <input type="time" name="start_time" value="{{ old('start_time', '09:00') }}" :disabled="allDay" aria-label="Start time" class="{{ $field }}" />
                    <input type="date" name="end_date" value="{{ old('end_date', $date->toDateString()) }}" required aria-label="End date" class="{{ $field }}" />
                    <input type="time" name="end_time" value="{{ old('end_time', '10:00') }}" :disabled="allDay" aria-label="End time" class="{{ $field }}" />
                </div>
                <div class="flex justify-end gap-sm">
                    <x-ui.button variant="secondary" @click="createOpen = false">Cancel</x-ui.button>
                    <x-ui.button type="submit">Create event</x-ui.button>
                </div>
            </form>
            </x-dialog.panel>
        </div>

        {{-- Event details --}}
        <div x-show="eventOpen" x-cloak style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
            @click.self="eventOpen = false" @keydown.escape.window="eventOpen = false">
            <x-dialog.panel dialog="event-details" open="eventOpen" close="eventOpen = false"
                class="max-h-[90vh] w-full max-w-md space-y-md overflow-y-auto rounded-xl border border-outline/10 bg-background p-lg">
                <div class="flex items-center justify-between">
                    <h2 id="event-details-heading" class="text-xl font-semibold text-on-surface">Event</h2>
                    <button type="button" class="text-on-surface-variant" @click="eventOpen = false" aria-label="Close dialog">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <div x-html="eventHtml"></div>
            </x-dialog.panel>
        </div>
    </main>
@endsection
