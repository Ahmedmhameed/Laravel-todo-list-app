@extends('layouts.dashboard')

@section('title', 'Projects | Apex Task')

@php $active = 'projects'; @endphp

@section('page')
    <div x-data="projectsPage()" class="contents">
        <!-- Main Content -->
        <main class="ml-[240px] pt-[64px] min-h-screen p-lg bg-background relative overflow-hidden">
            <!-- Ambient background glow -->
            <div
                class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-primary/10 rounded-full blur-[100px] pointer-events-none">
            </div>
            <div
                class="absolute bottom-[-10%] left-[-5%] w-[300px] h-[300px] bg-secondary/10 rounded-full blur-[80px] pointer-events-none">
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

                        <x-ui.button variant="primary" icon="add" @click="createOpen = true">New Project</x-ui.button>
                    </div>
                </div>
                <!-- Projects Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    @forelse ($projects as $project)
                        @php
                            $isPersonal = $project->team?->is_personal ?? false;
                            $isOwner = $project->created_by === auth()->id();
                            $canDelete = $isPersonal || $isOwner;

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

                            $progress = $project->tasks_count > 0
                                ? round(($project->tasks()->where('status', 'completed')->count() / $project->tasks_count) * 100)
                                : 0;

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
                            data-project-icon="{{ $icon }}" data-can-delete="{{ $canDelete ? '1' : '0' }}">
                            <div class="flex justify-between mb-md">
                                <div
                                    class="w-12 h-12 rounded-xl {{ $iconBg }} flex items-center justify-center {{ $iconColor }}">
                                    <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-fit {{ $statusColor }} px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">{{ $statusLabel }}</span>
                                    <button type="button" @click="openEdit($el)"
                                        class="p-1.5 rounded-lg hover:bg-surface-variant text-on-surface-variant hover:text-on-surface transition-colors"
                                        title="Edit project">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    @if ($canDelete)
                                        <button type="button" @click="openDelete($el)"
                                            class="p-1.5 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error transition-colors"
                                            title="Delete project">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    @endif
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
                                <div class="space-y-sm">
                                    <div class="flex justify-between items-center mb-1">
                                        <span
                                            class="text-label-md font-bold text-on-surface/80 text-[11px]">{{ $project->tasks_count }}
                                            {{ \Illuminate\Support\Str::plural('Task', $project->tasks_count) }}</span>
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
                                            <div class="w-6 h-6 rounded-full border-2 border-surface bg-slate-500 overflow-hidden"
                                                title="{{ $member->name }}">
                                                @if ($member->profile_photo_url)
                                                    <img class="w-full h-full object-cover" src="{{ $member->profile_photo_url }}"
                                                        alt="{{ $member->name }}" />
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center text-[10px] font-bold text-on-surface">
                                                        {{ strtoupper(substr($member->name, 0, 2)) }}
                                                    </div>
                                                @endif
                                            </div>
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
        <x-dialog.project.delete />
    </div>
@endsection

@push('scripts')
    <script>
        function projectsPage() {
            return {
                createOpen: false,
                editOpen: false,
                deleteOpen: false,
                editProject: {
                    id: null,
                    name: '',
                    description: '',
                    deadline: '',
                    color: 'primary',
                },
                deleteProject: {
                    id: null,
                    name: '',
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
                openDelete(button) {
                    const el = button.closest('[data-project-id]');
                    if (!el) return;
                    this.deleteProject = {
                        id: el.dataset.projectId,
                        name: el.dataset.projectName,
                    };
                    this.deleteOpen = true;
                },
            };
        }
    </script>
@endpush