{{--
Project Delete Dialog
=====================
- Uses shared modal, header, footer, and button components
- Consistent destructive action pattern with all other delete dialogs
--}}

<div x-show="deleteOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="deleteOpen = false" @keydown.escape.window="deleteOpen = false">

    <div class="relative w-full max-w-md max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="deleteOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <!-- Destructive accent bar -->
        <div class="h-1 bg-gradient-to-r from-error to-error-container shrink-0"></div>

        <form method="POST" :action="`{{ url('projects') }}/` + deleteProject.id" class="flex flex-col">
            @csrf
            @method('DELETE')

            <div class="p-6 space-y-6">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error shrink-0">
                        <span class="material-symbols-outlined text-[28px]"
                            style="font-variation-settings: 'FILL' 1;">warning</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-on-surface">Delete Project?</h2>
                        <p class="text-sm text-on-surface-variant mt-0.5">This action cannot be undone.</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <p class="text-sm text-on-surface leading-relaxed">
                        Are you sure you want to delete <span class="font-semibold text-primary"
                            x-text="deleteProject.name"></span>?
                    </p>
                    <p class="text-xs text-error/80 bg-error/5 rounded-lg p-3 border border-error/10 leading-relaxed">
                        This will permanently remove all associated tasks, files, and activity logs.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline/10 bg-background">
                <x-ui.button variant="secondary" @click="deleteOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="danger" type="submit">Delete Project</x-ui.button>
            </div>
        </form>
    </div>
</div>