@props(['fromProjectId' => null, 'formErrors' => null])

{{--
Project Edit Dialog
===================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

<div x-show="editOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="editOpen = false" @keydown.escape.window="editOpen = false">

    <x-dialog.panel dialog="project-edit" open="editOpen" close="editOpen = false" class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="editOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Edit Project" subtitle="Update project details" close="editOpen = false"
            icon="edit_square" />

        <form method="POST" :action="`{{ url('projects') }}/` + editProject.id" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')
            @if ($fromProjectId)
                <input type="hidden" name="from_project" value="{{ $fromProjectId }}">
            @endif

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar space-y-6">
                @if ($formErrors?->any())
                    <ul role="alert" class="rounded-lg bg-error/10 px-md py-sm text-sm text-error">
                        @foreach ($formErrors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <x-dialog.field form="project-edit" name="name" label="Project Name" model="editProject.name" required />
                    </div>

                    <div class="md:col-span-2">
                        <x-dialog.field form="project-edit" name="description" label="Description" type="textarea" rows="3"
                            model="editProject.description" />
                    </div>

                    <x-dialog.field form="project-edit" name="start_date" label="Start Date" type="date" icon="calendar_today"
                        model="editProject.start_date" />

                    <x-dialog.field form="project-edit" name="due_date" label="Deadline" type="date" icon="event_available"
                        model="editProject.deadline" />
                </div>
            </div>

            <x-dialog.footer>
                <x-ui.button variant="secondary" @click="editOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="primary" type="submit">Save Changes</x-ui.button>
            </x-dialog.footer>
        </form>

    </x-dialog.panel>
</div>
