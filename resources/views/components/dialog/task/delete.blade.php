{{--
Task Delete Dialog
==================
- Consistent destructive action pattern with all other delete dialogs
- Uses shared ui-button component
--}}

{{-- G59: above the task dialog (z-50), which opens it. Escape closes this one only. --}}
<div x-show="deleteOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="deleteOpen = false" @keydown.escape.window="if (deleteOpen) { deleteOpen = false; $event.preventDefault(); }">

    <x-dialog.panel dialog="task-delete" open="deleteOpen" close="deleteOpen = false" class="relative w-full max-w-md max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="deleteOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <form method="POST" :action="`{{ url('tasks') }}/` + deleteTask.id" class="flex flex-col">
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
                        <h2 id="task-delete-heading" class="text-xl font-semibold text-on-surface">Delete Task</h2>
                        <p class="text-sm text-on-surface-variant mt-0.5">It moves to Trash and can be restored.</p>
                    </div>
                </div>

                <p class="text-sm text-on-surface leading-relaxed">
                    Are you sure you want to delete <span class="font-semibold text-on-surface"
                        x-text="deleteTask.title"></span>?
                    It disappears from your lists and comes back, with its subtasks, if you restore it from Trash.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline/10 bg-background">
                <x-ui.button variant="secondary" @click="deleteOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="danger" type="submit">Delete</x-ui.button>
            </div>
        </form>
    </x-dialog.panel>
</div>