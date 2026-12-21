{{--
Project Create Dialog
=====================
- Uses shared modal, header, footer, and field components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

@props(['teams' => [], 'selectedTeamId' => null])

<div x-show="createOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="createOpen = false" @keydown.escape.window="createOpen = false">

    <div class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="createOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Create Project" subtitle="Define a new workspace for your team."
            close="createOpen = false" />

        <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar space-y-6">
            <form id="createProjectForm" method="POST" action="{{ route('projects.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-dialog.field name="name" label="Project Name" placeholder="e.g., Q3 Marketing Campaign"
                        :value="old('name')" :error="$errors->first('name')" required />
                    <x-dialog.field name="description" label="Description" type="textarea" rows="3"
                        placeholder="Briefly describe the project goals..." />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-on-surface-variant">Accent Color</label>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach (['bg-primary', 'bg-secondary', 'bg-tertiary', 'bg-error', 'bg-emerald-400', 'bg-amber-400'] as $color)
                                <button type="button"
                                    class="w-8 h-8 rounded-full {{ $color }} ring-2 ring-offset-2 ring-offset-background ring-transparent hover:ring-primary/50 transition-all cursor-pointer"
                                    aria-label="Select color"></button>
                            @endforeach
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-on-surface-variant">Project Icon</label>
                        <div class="flex items-center gap-3 pt-1">
                            <div class="w-12 h-12 rounded-xl bg-surface-variant flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-[28px]">folder_special</span>
                            </div>
                            <x-ui.button variant="ghost" size="sm">Change Icon</x-ui.button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-dialog.field name="start_date" label="Start Date" type="date" icon="calendar_today" />
                    <x-dialog.field name="deadline" label="Deadline" type="date" icon="event_available" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-dialog.field name="team_id" label="Select Team" type="select" icon="group" :error="$errors->first('team_id')">
                        <option value="">Select a team</option>
                        @foreach ($teams as $teamOption)
                            <option value="{{ $teamOption->id }}" @selected((int) old('team_id', $selectedTeamId) === $teamOption->id)>{{ $teamOption->name }}</option>
                        @endforeach
                    </x-dialog.field>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-on-surface-variant">Project Members</label>
                        <div class="flex items-center gap-2 pt-1">
                            <div class="flex -space-x-2">
                                <div class="w-10 h-10 rounded-full border-2 border-background bg-surface-variant flex items-center justify-center text-xs font-medium text-on-surface-variant">
                                    +{{ $teams->count() }}
                                </div>
                            </div>
                            <span class="text-xs text-on-surface-variant">Team members will be added automatically</span>
                        </div>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between p-4 bg-surface-variant/50 rounded-xl border border-outline/10">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">public</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-on-surface">Public Project</p>
                            <p class="text-xs text-on-surface-variant">Visible to everyone in the organization</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input checked type="checkbox" class="sr-only peer" />
                        <div
                            class="w-11 h-6 bg-surface-variant rounded-full peer-focus:outline-none peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full">
                        </div>
                    </label>
                </div>

            </form>
        </div>

        <x-dialog.footer>
            <x-ui.button variant="secondary" @click="createOpen = false">Cancel</x-ui.button>
            <x-ui.button variant="primary" form="createProjectForm" type="submit">Create Project</x-ui.button>
        </x-dialog.footer>

    </div>
</div>