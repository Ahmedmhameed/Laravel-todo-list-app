@extends('layouts.dashboard')

@section('title', $team->name.' | Apex Task')

@php $active = 'teams'; @endphp

{{--
Team workspace (P2-02, Q26, Q29, G11)
=====================================
Real data: the team, its projects (visibility scope, archived ones kept with a badge, progress
by G11), its members with roles (P2-03). Every write control is an ability button.
--}}
@section('page')
    @php
        $owner = $team->owner;
        $memberCount = $team->members->count() + ($team->members->contains('id', $team->owner_id) ? 0 : 1);
        $accent = $team->color ?: '#6366f1';
    @endphp

    <div x-data="{ createOpen: {{ $errors->hasAny(['team_id', 'name']) ? 'true' : 'false' }} }" class="contents">
        <main class="md:ml-[240px] mt-16 min-h-screen overflow-y-auto custom-scrollbar bg-background pb-xl"
            data-team-page="{{ $team->id }}">
            <x-lifecycle.panel :model="$team" />

            {{-- Header --}}
            <section class="px-gutter pt-md">
                <div class="flex flex-col gap-md md:flex-row md:items-start md:justify-between">
                    <div class="flex items-start gap-lg min-w-0">
                        <div class="w-20 h-20 shrink-0 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg"
                            data-initials-tile style="background-color: {{ $accent }}">
                            {{ \App\Services\Display::initials($team->name) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-sm">
                                <h1 class="font-headline-lg text-headline-lg font-extrabold text-on-surface">{{ $team->name }}</h1>
                                @if ($team->isArchived())
                                    <x-ui.badge color="surface"><span data-archived-badge>Archived</span></x-ui.badge>
                                @endif
                            </div>
                            @if ($team->description)
                                <p class="mt-1 max-w-xl text-on-surface-variant text-body-md">{{ $team->description }}</p>
                            @endif
                            <div class="mt-3 flex flex-wrap items-center gap-md text-on-surface-variant text-label-md">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[18px]">person</span>
                                    Owner: <span class="text-on-surface font-medium">{{ $owner?->name ?? 'Unknown' }}</span></span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                    Created {{ \App\Services\Display::format($team->created_at, 'M j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-sm">
                        <a href="{{ route('teams.tags.index', $team) }}" data-team-tags-link
                            class="inline-flex items-center gap-1 text-label-md text-on-surface-variant underline underline-offset-2 hover:text-on-surface">
                            <span class="material-symbols-outlined text-[18px]">sell</span>Labels &amp; categories</a>
                        <x-ability-button ability="viewReports" :model="$team" variant="secondary" icon="bar_chart"
                            :href="route('teams.reports', $team)">Reports</x-ability-button>
                        <x-ability-button ability="createProject" :model="$team" variant="primary" icon="add"
                            @click="createOpen = true">New project</x-ability-button>
                    </div>
                </div>
            </section>

            {{-- Figures --}}
            <section class="px-gutter mt-lg grid grid-cols-2 gap-md lg:grid-cols-4">
                <div class="rounded-xl border border-outline-variant/20 bg-surface-container-low p-md" data-stat="projects">
                    <p class="text-label-md text-on-surface-variant">Projects</p>
                    <p class="font-headline-sm text-headline-sm text-on-surface">{{ $projects->count() }}</p>
                </div>
                <div class="rounded-xl border border-outline-variant/20 bg-surface-container-low p-md" data-stat="members">
                    <p class="text-label-md text-on-surface-variant">Members</p>
                    <p class="font-headline-sm text-headline-sm text-on-surface">{{ $memberCount }}</p>
                </div>
                <div class="rounded-xl border border-outline-variant/20 bg-surface-container-low p-md" data-stat="tasks">
                    <p class="text-label-md text-on-surface-variant">Completed tasks</p>
                    <p class="font-headline-sm text-headline-sm text-on-surface">{{ $teamProgress['completed'] }}/{{ $teamProgress['total'] }}</p>
                </div>
                <div class="rounded-xl border border-outline-variant/20 bg-surface-container-low p-md"
                    data-team-progress="{{ $teamProgress['percent'] }}">
                    <p class="text-label-md text-on-surface-variant">Team progress</p>
                    <p class="font-headline-sm text-headline-sm text-on-surface">{{ $teamProgress['percent'] }}%</p>
                    <x-ui.progress :value="$teamProgress['percent']" class="mt-2" />
                </div>
            </section>

            {{-- Projects --}}
            <section class="px-gutter mt-xl" aria-labelledby="team-projects-title">
                <h3 id="team-projects-title" class="mb-md font-headline-sm text-headline-sm text-on-surface">
                    Projects <span class="text-on-surface-variant font-normal">({{ $projects->count() }})</span>
                </h3>

                @if ($projects->isEmpty())
                    <x-ui.empty-state icon="folder" title="No projects yet"
                        description="Create the first project for this team." />
                @else
                    <div class="grid grid-cols-1 gap-gutter md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($projects as $project)
                            @php $figures = $progress->forListedProject($project); @endphp
                            <article class="flex flex-col gap-sm rounded-2xl border border-outline-variant/20 bg-surface-container-low p-lg"
                                data-project-row="{{ $project->id }}" data-project-status="{{ $project->status }}"
                                data-project-tasks="{{ $figures['completed'] }}/{{ $figures['total'] }}"
                                data-project-progress="{{ $figures['percent'] }}">
                                <div class="flex items-start justify-between gap-sm">
                                    <a href="{{ route('dashboard.project-workspace', $project) }}"
                                        class="font-headline-sm text-headline-sm text-on-surface hover:text-primary transition-colors">{{ $project->name }}</a>
                                    <div class="flex shrink-0 items-center gap-xs">
                                        @if ($project->isArchivedItself())
                                            <x-ui.badge color="surface"><span data-archived-badge>Archived</span></x-ui.badge>
                                        @endif
                                        <x-ui.badge color="secondary">{{ str_replace('_', ' ', $project->status) }}</x-ui.badge>
                                    </div>
                                </div>
                                @if ($project->description)
                                    <p class="line-clamp-2 text-sm text-on-surface-variant">{{ $project->description }}</p>
                                @endif
                                <div class="mt-auto space-y-1 pt-sm">
                                    <div class="flex justify-between text-label-md text-on-surface-variant">
                                        <span>{{ $figures['completed'] }} of {{ $figures['total'] }} {{ Str::plural('task', $figures['total']) }} done</span>
                                        <span class="font-bold text-on-surface">{{ $figures['percent'] }}%</span>
                                    </div>
                                    <x-ui.progress :value="$figures['percent']" />
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Members and their actions (P2-03) --}}
            <x-team.members :team="$team" />

            {{-- Invitations (P2-04) --}}
            <x-team.invitations :team="$team" />
        </main>

        <x-dialog.project.create :teams="collect([$team])" :selectedTeamId="$team->id" />
    </div>
@endsection
