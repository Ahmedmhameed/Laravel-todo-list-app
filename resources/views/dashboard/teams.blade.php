@extends('layouts.dashboard')

@section('title', 'Teams Directory | Apex Task')

@php
    $active = 'teams';
@endphp

@section('page')
    <div x-data="teamsPage()" class="contents">
        <!-- Main Content Canvas -->
        <main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar bg-background p-lg">
            <div class="max-w-[1200px] mx-auto">
                <!-- Page Header -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Teams</h2>
                        <p class="font-body-lg text-on-surface-variant max-w-2xl">Manage and collaborate with your workspace
                            squads</p>
                    </div>

                </div>
                <!-- Teams Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                    <!-- Create Team Card -->
                    <button type="button" @click="createOpen = true"
                        class="group flex flex-col items-center justify-center p-xl border-2 border-dashed border-outline-variant/30 rounded-xl bg-transparent hover:border-primary/50 hover:bg-primary/5 transition-all min-h-[320px]">
                        <div
                            class="w-14 h-14 rounded-full bg-surface-container-high flex items-center justify-center mb-md group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[32px] text-primary">add</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Create New Team</h3>
                        <p class="text-on-surface-variant text-center max-w-[200px]">Start a new collaborative workspace for
                            your project squad.</p>
                    </button>

                    @forelse ($teams as $team)
                        <x-team.card :team="$team" />
                    @empty
                        <div class="md:col-span-2 lg:col-span-3">
                            <x-ui.empty-state icon="groups" title="No teams yet"
                                description="Create your first team to start collaborating with your squad." />
                        </div>
                    @endforelse
                </div>

                @if ($teams->hasPages())
                    <div class="mt-xl">
                        {{ $teams->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </main>

        <x-dialog.team.create />
        <x-dialog.team.edit />
        <x-dialog.team.delete />
    </div>
@endsection

@push('scripts')
    <script>
        function teamsPage() {
            return {
                createOpen: false,
                editOpen: false,
                deleteOpen: false,
                editTeam: {
                    id: null,
                    name: '',
                    slug: '',
                    description: '',
                    avatar: '',
                    color: 'primary',
                },
                deleteTeam: {
                    id: null,
                    name: '',
                },
                openEdit(button) {
                    const data = button.dataset;
                    this.editTeam = {
                        id: data.id,
                        name: data.name ?? '',
                        slug: data.slug ?? '',
                        description: data.description ?? '',
                        avatar: data.avatar ?? '',
                        color: data.color ?? 'primary',
                    };
                    this.editOpen = true;
                },
                openDelete(button) {
                    const data = button.dataset;
                    this.deleteTeam = {
                        id: data.id,
                        name: data.name ?? '',
                    };
                    this.deleteOpen = true;
                },
            };
        }
    </script>
@endpush