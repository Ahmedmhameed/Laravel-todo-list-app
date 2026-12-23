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

    <x-dialog.panel dialog="project-create" open="createOpen" close="createOpen = false" class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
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
                    <x-dialog.field form="project-create" name="name" label="Project Name" placeholder="e.g., Q3 Marketing Campaign"
                        :value="old('name')" :error="$errors->first('name')" required />
                    <x-dialog.field form="project-create" name="description" label="Description" type="textarea" rows="3"
                        placeholder="Briefly describe the project goals..." />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <fieldset class="space-y-1.5">
                        <legend class="block text-sm font-medium text-on-surface-variant">Accent Color</legend>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach (\App\Models\Project::ACCENTS as $value => $classes)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $value }}" class="sr-only peer"
                                        aria-label="{{ ucfirst($value) }}" @checked(old('color', 'primary') === $value) />
                                    <span class="block w-8 h-8 rounded-full {{ $classes }} ring-2 ring-offset-2 ring-offset-background ring-transparent hover:ring-primary/50 peer-checked:ring-on-surface peer-focus-visible:ring-primary transition-all"></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-dialog.field form="project-create" name="start_date" label="Start Date" type="date" icon="calendar_today" />
                    <x-dialog.field form="project-create" name="due_date" label="Deadline" type="date" icon="event_available" :value="old('due_date')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-dialog.field form="project-create" name="team_id" label="Select Team" type="select" icon="group" :error="$errors->first('team_id')">
                        <option value="">Select a team</option>
                        @foreach ($teams as $teamOption)
                            <option value="{{ $teamOption->id }}" @selected((int) old('team_id', $selectedTeamId) === $teamOption->id)>{{ $teamOption->name }}</option>
                        @endforeach
                    </x-dialog.field>

                    <div class="space-y-1.5">
                        <span class="block text-sm font-medium text-on-surface-variant">Project Members</span>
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

            </form>
        </div>

        <x-dialog.footer>
            <x-ui.button variant="secondary" @click="createOpen = false">Cancel</x-ui.button>
            <x-ui.button variant="primary" form="createProjectForm" type="submit">Create Project</x-ui.button>
        </x-dialog.footer>

    </x-dialog.panel>
</div>