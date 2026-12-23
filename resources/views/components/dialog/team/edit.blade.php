{{--
Team Edit Dialog
================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

<div x-show="editOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="editOpen = false" @keydown.escape.window="editOpen = false">

    <x-dialog.panel dialog="team-edit" open="editOpen" close="editOpen = false" class="relative w-full max-w-2xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="editOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Edit Team" subtitle="Modify settings for your core group" close="editOpen = false"
            icon="edit_square" />

        <form method="POST" :action="`{{ url('teams') }}/` + editTeam.id" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <x-dialog.field form="team-edit" name="name" label="Team Name" model="editTeam.name" required />
                    </div>

                    <x-dialog.field form="team-edit" name="slug" label="Slug" model="editTeam.slug"
                        placeholder="auto-generated from name" icon="link" />

                    <x-dialog.field form="team-edit" name="avatar" label="Avatar URL" type="url" model="editTeam.avatar"
                        placeholder="https://..." icon="image" />

                    <div class="md:col-span-2">
                        <x-dialog.field form="team-edit" name="description" label="Description" type="textarea" rows="3"
                            model="editTeam.description" />
                    </div>

                    <x-dialog.field form="team-edit" name="color" label="Accent Color" type="select" model="editTeam.color"
                        icon="palette">
                        <option value="primary">Primary</option>
                        <option value="secondary">Secondary</option>
                        <option value="tertiary">Tertiary</option>
                        <option value="error">Error</option>
                    </x-dialog.field>
                </div>
            </div>

            <x-dialog.footer>
                <x-ui.button variant="secondary" @click="editOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="primary" type="submit">Save Changes</x-ui.button>
            </x-dialog.footer>
        </form>

    </x-dialog.panel>
</div>