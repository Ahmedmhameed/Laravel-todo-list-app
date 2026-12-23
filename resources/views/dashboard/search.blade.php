@extends('layouts.dashboard')

@section('title', 'Search | Apex Task')

@php $active = null; @endphp

{{--
Search results (P2-14, F29), grouped by type, at most ten per group. Everything listed comes
from the visibility scopes. Items of an archived project or team are labelled.
--}}
@section('page')
    @php
        $groups = $results === null ? [] : [
            ['type' => 'task', 'title' => 'Tasks', 'items' => $results['tasks']->map(fn ($task) => [
                'id' => $task->id,
                'name' => $task->title,
                'context' => $task->project?->name ?? 'Independent',
                'url' => route('calendar.task', $task),
                'archived' => $task->project?->isArchived() ?? false,
            ])],
            ['type' => 'project', 'title' => 'Projects', 'items' => $results['projects']->map(fn ($project) => [
                'id' => $project->id,
                'name' => $project->name,
                'context' => $project->team?->name,
                'url' => route('projects.show', $project),
                'archived' => $project->isArchived(),
            ])],
            ['type' => 'team', 'title' => 'Teams', 'items' => $results['teams']->map(fn ($team) => [
                'id' => $team->id,
                'name' => $team->name,
                'context' => null,
                'url' => route('teams.show', $team),
                'archived' => $team->isArchived(),
            ])],
            ['type' => 'event', 'title' => 'Events', 'items' => $results['events']->map(fn ($event) => [
                'id' => $event->id,
                'name' => $event->title,
                'context' => \App\Services\Display::date($event->localStart()).($event->isPersonal() ? ' · Personal' : ' · '.($event->project?->name ?? $event->team?->name)),
                'url' => route('dashboard.calendar', ['date' => $event->localStart()->toDateString(), 'event' => $event->id]),
                'archived' => (bool) ($event->project?->isArchived() || $event->team?->isArchived()),
            ])],
        ];
    @endphp

    <main class="md:ml-[240px] mt-16 min-h-screen bg-background p-lg">
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Search</h1>

        @if ($results === null)
            <p class="mt-md text-body-md text-on-surface-variant">Type at least 2 characters.</p>
        @elseif (collect($groups)->every(fn ($group) => $group['items']->isEmpty()))
            <p class="mt-md text-body-md text-on-surface-variant">Nothing found for “{{ $term }}”.</p>
        @else
            <p class="mt-1 text-body-md text-on-surface-variant">Results for “{{ $term }}”, up to 10 of each type.</p>

            @foreach ($groups as $group)
                @continue($group['items']->isEmpty())
                <section class="mt-lg space-y-sm" data-result-group="{{ $group['type'] }}">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $group['title'] }} <span class="font-normal text-on-surface-variant">({{ $group['items']->count() }})</span></h2>
                    <ul class="space-y-xs">
                        @foreach ($group['items'] as $item)
                            <li data-result-{{ $group['type'] }}="{{ $item['id'] }}">
                                <a href="{{ $item['url'] }}" class="flex flex-wrap items-center gap-sm rounded-lg border border-outline-variant/20 bg-surface-container-low px-md py-sm hover:bg-surface-container-high">
                                    <span class="text-body-md text-on-surface">{{ $item['name'] }}</span>
                                    @if ($item['context'])
                                        <span class="text-label-md text-on-surface-variant">{{ $item['context'] }}</span>
                                    @endif
                                    @if ($item['archived'])
                                        <span data-archived-label class="rounded border border-outline-variant/40 px-2 text-[11px] text-on-surface-variant">Archived</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        @endif
    </main>
@endsection
