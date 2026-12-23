@extends('layouts.dashboard')

@section('title', 'Activity | Apex Task')

@php $active = 'activity'; @endphp

{{--
Activity (P2-10, F27, G19): the entries the user may see, newest first, with filters for team,
project and action type. Read only. The sentence comes from ActivityLog::sentence(), so an
author who is gone shows as "deleted user" (G9).
--}}
@section('page')
    @php
        $field = 'h-9 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface focus:outline-none focus:ring-1 focus:ring-primary';
    @endphp
    <main class="md:ml-[240px] pt-[64px] min-h-screen" data-activity-page>
        <div class="p-gutter max-w-5xl mx-auto">
            <div class="mb-lg">
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Activity</h2>
                <p class="text-on-surface-variant font-body-md text-body-md">What happened in the teams, projects and tasks you can see.</p>
            </div>

            <form method="GET" action="{{ route('dashboard.activity') }}" class="mb-lg flex flex-wrap items-center gap-2" data-activity-filters>
                <select name="team_id" aria-label="Team" class="{{ $field }}">
                    <option value="">All teams</option>
                    @foreach ($teams as $teamOption)
                        <option value="{{ $teamOption->id }}" @selected((string) ($filters['team_id'] ?? '') === (string) $teamOption->id)>{{ $teamOption->name }}</option>
                    @endforeach
                </select>
                <select name="project_id" aria-label="Project" class="{{ $field }}">
                    <option value="">All projects</option>
                    @foreach ($projects as $projectOption)
                        <option value="{{ $projectOption->id }}" @selected((string) ($filters['project_id'] ?? '') === (string) $projectOption->id)>{{ $projectOption->name }}</option>
                    @endforeach
                </select>
                <select name="type" aria-label="Action type" class="{{ $field }}">
                    <option value="">All actions</option>
                    @foreach ($types as $typeOption)
                        <option value="{{ $typeOption }}" @selected(($filters['type'] ?? '') === $typeOption)>{{ \Illuminate\Support\Str::title($typeOption) }}</option>
                    @endforeach
                </select>
                <x-ui.button type="submit" variant="secondary" size="sm">Apply</x-ui.button>
                @if (array_filter($filters))
                    <a href="{{ route('dashboard.activity') }}" class="text-body-md text-on-surface-variant underline underline-offset-2 hover:text-on-surface">Clear</a>
                @endif
            </form>

            @if ($entries->isEmpty())
                <x-ui.empty-state icon="history" title="No activity yet" description="Changes to tasks, projects and teams you can see show up here." />
            @else
                <ol class="space-y-sm" data-activity-list>
                    @foreach ($entries as $entry)
                        <li class="glass-card flex items-start gap-md rounded-2xl p-md" data-activity-entry="{{ $entry->id }}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-surface-variant text-sm font-bold text-on-surface">
                                {{ strtoupper(mb_substr($entry->actorName(), 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-on-surface font-body-md text-body-md">
                                    <span class="font-bold">{{ $entry->actorName() }}</span> {{ $entry->sentence() }}
                                </p>
                                <p class="mt-1 text-xs text-on-surface-variant">
                                    {{ \App\Services\Display::format($entry->created_at, 'M j, Y H:i') }}
                                    @if ($entry->team) · {{ $entry->team->name }} @endif
                                    @if ($entry->project) · {{ $entry->project->name }} @endif
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-lg">{{ $entries->links() }}</div>
            @endif
        </div>
    </main>
@endsection
