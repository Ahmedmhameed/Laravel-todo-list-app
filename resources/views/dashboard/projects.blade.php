@extends('layouts.dashboard')

@section('title', 'Projects | Apex Task')

@php $active = 'projects'; @endphp

@section('page')
    <div x-data="projectsPage()" class="contents">
        <!-- Main Content -->
        <main class="md:ml-[240px] pt-[64px] min-h-screen p-lg bg-background relative overflow-hidden">
            <!-- Ambient background glow, clipped in its own box: it reaches past the screen's edge -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div
                    class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-primary/10 rounded-full blur-[100px]">
                </div>
                <div
                    class="absolute bottom-[-10%] left-[-5%] w-[300px] h-[300px] bg-secondary/10 rounded-full blur-[80px]">
                </div>
            </div>
            <section class="max-w-[1200px] mx-auto space-y-xl relative z-10">
                <!-- Page Header -->
                <div class="flex items-end justify-between">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-2">Projects</h2>
                        <p class="text-on-surface-variant font-body-md max-w-md">Manage your ongoing development cycles and
                            coordinate with cross-functional teams.</p>
                    </div>
                    <div class="flex gap-sm">

                        <x-ability-button ability="createProject" :model="$teams ?? []" variant="primary" size="md" icon="add"
                            @click="createOpen = true">New Project</x-ability-button>
                    </div>
                </div>
                <!-- Projects Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    @forelse ($projects as $project)
                        @php
                            $isPersonal = $project->team?->is_personal ?? false;
                            $isOwner = $project->created_by === auth()->id();

                            if ($isPersonal) {
                                $statusLabel = 'Personal';
                                $statusColor = 'bg-primary/10 text-primary';
                            } elseif ($isOwner) {
                                $statusLabel = 'Created by Me';
                                $statusColor = 'bg-secondary/10 text-secondary';
                            } else {
                                $statusLabel = 'Shared/Joined';
                                $statusColor = 'bg-tertiary/10 text-tertiary';
                            }

                            $progressSummary = app(\App\Services\ProgressService::class)->forListedProject($project);
                            $progress = $progressSummary['percent'];

                            $members = $project->members->take(3);
                            $extraCount = max($project->members->count() - 3, 0);

                            $iconMap = [
                                'deployed_code' => 'text-primary',
                                'brush' => 'text-tertiary',
                                'database' => 'text-secondary',
                                'terminal' => 'text-on-background',
                            ];
                            $icon = $project->icon ?? 'folder_special';
                            $iconColor = $iconMap[$icon] ?? 'text-primary';
                            $iconBg = match ($iconColor) {
                                'text-tertiary' => 'bg-tertiary/10',
                                'text-secondary' => 'bg-secondary/10',
                                'text-on-background' => 'bg-on-background/10',
                                default => 'bg-primary/10',
                            };
                        @endphp
                        <div class="col-span-1 group bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300 flex flex-col"
                            data-project-id="{{ $project->id }}" data-project-name="{{ $project->name }}"
                            data-project-description="{{ $project->description ?? '' }}"
                            data-project-deadline="{{ $project->due_date?->format('Y-m-d') }}"
                            data-project-color="{{ $project->color ?? 'primary' }}" data-project-status="{{ $project->status }}"
                            data-project-team-id="{{ $project->team_id }}"
                            data-project-start-date="{{ $project->start_date?->format('Y-m-d') }}"
                            data-project-icon="{{ $icon }}">
                            {{-- Wraps on a narrow card. Not a scroll box: that would cut off the
                            reasons shown under disabled buttons. --}}
                            <div data-project-card-header class="flex flex-wrap justify-between gap-sm mb-md">
                                <div data-project-accent
                                    class="shrink-0 w-12 h-12 rounded-xl flex items-center justify-center {{ $project->accentClass() ?? $iconBg.' '.$iconColor }}"
                                    @if ($project->accentHex()) style="background-color: {{ $project->accentHex() }}; color: #fff" @endif>
                                    <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
                                </div>
                                <div class="ml-auto flex flex-wrap items-center justify-end gap-2">
                                    <span
                                        class="h-fit {{ $statusColor }} px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">{{ $statusLabel }}</span>
                                    @if ($project->isArchived())
                                        <span class="h-fit bg-surface-variant text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">Archived</span>
                                    @endif
                                    <x-lifecycle.actions :model="$project" variant="ghost" />
                                    <x-ability-button ability="update" :model="$project" icon="edit" iconOnly
                                        @click="openEdit($el)">Edit project</x-ability-button>
                                    <x-lifecycle.delete :model="$project" iconOnly />
                                </div>
                            </div>
                            <h3
                                class="text-headline-sm font-headline-sm text-on-surface mb-2 group-hover:text-primary transition-colors">
                                {{ $project->name }}
                            </h3>
                            <p class="text-on-surface-variant font-body-md text-sm mb-lg line-clamp-2">
                                {{ $project->description }}
                            </p>
                            <div class="mt-auto space-y-lg">
                                @if ($project->due_date)
                                    <p class="flex items-center gap-1 text-on-surface-variant text-label-md" data-project-due>
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">event</span>
                                        Due {{ \App\Services\Display::date($project->due_date) }}</p>
                                @endif
                                <div class="space-y-sm">
                                    <div class="flex justify-between items-center mb-1">
                                        <span
                                            class="text-label-md font-bold text-on-surface/80 text-[11px]">{{ $progressSummary['total'] }}
                                            {{ \Illuminate\Support\Str::plural('Task', $progressSummary['total']) }}</span>
                                        <span
                                            class="text-label-md font-bold text-on-surface-variant text-[11px]">{{ $progress }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex -space-x-1.5">
                                        @foreach ($members as $member)
                                            <span title="{{ $member->name }}">
                                                <x-user-avatar :user="$member" size="sm" />
                                            </span>
                                        @endforeach
                                        @if ($extraCount > 0)
                                            <div
                                                class="w-6 h-6 rounded-full border-2 border-surface bg-surface-container-highest flex items-center justify-center text-[10px] font-bold text-on-surface-variant">
                                                +{{ $extraCount }}</div>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-xs">
                                        <a href="{{ route('dashboard.project-workspace', $project) }}"
                                            class="px-md py-sm bg-primary text-on-primary rounded-lg font-label-md hover:shadow-[0_0_15px_rgba(192,193,255,0.3)] transition-all">
                                            Go to Workspace
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="md:col-span-3">
                            <x-ui.empty-state icon="folder" title="No projects yet"
                                description="Create your first project to get started." />
                        </div>
                    @endforelse
                </div>
            </section>
        </main>

        <x-dialog.project.create :teams="$teams ?? []" />
        <x-dialog.project.edit :teams="$teams ?? []" />
        <x-dialog.counted-delete kind="project" />
    </div>
@endsection

@push('scripts')
    <script>
        function projectsPage() {
            return {
                createOpen: {{ $errors->hasAny(['team_id', 'name']) ? 'true' : 'false' }},
                editOpen: false,
                editProject: {
                    id: null,
                    name: '',
                    description: '',
                    deadline: '',
                    color: 'primary',
                },
                openEdit(button) {
                    const el = button.closest('[data-project-id]');
                    if (!el) return;
                    this.editProject = {
                        id: el.dataset.projectId,
                        name: el.dataset.projectName,
                        description: el.dataset.projectDescription,
                        start_date: el.dataset.projectStartDate,
                        deadline: el.dataset.projectDeadline,
                        color: el.dataset.projectColor,
                    };
                    this.editOpen = true;
                },
            };
        }
    </script>
@endpush