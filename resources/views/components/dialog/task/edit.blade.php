{{--
Task Edit Dialog
================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

<div x-show="editOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
    @click.self="editOpen = false" @keydown.escape.window="editOpen = false">

    <div class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="editOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Edit Task" subtitle="Modify task details" close="editOpen = false" icon="edit_square" />

        <form method="POST" :action="`{{ url('tasks') }}/` + editTask.id" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <x-dialog.field name="title" label="Task Title" model="editTask.title" required />
                    </div>

                    <x-dialog.field name="project_id" label="Project" type="select" model="editTask.project_id"
                        icon="folder">
                        <option value="">Independent</option>
                        @foreach ($projects as $projectOption)
                            <option value="{{ $projectOption->id }}">{{ $projectOption->name }}</option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field name="status" label="Status" type="select" model="editTask.status" icon="flag">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}">
                                {{ \Illuminate\Support\Str::title(str_replace('_', ' ', $statusOption->value)) }}</option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field name="priority" label="Priority" type="select" model="editTask.priority"
                        icon="priority_high">
                        @foreach ($priorities as $priorityOption)
                            <option value="{{ $priorityOption->value }}">
                                {{ \Illuminate\Support\Str::title($priorityOption->value) }}</option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field name="progress_percentage" label="Progress (%)" type="number" min="0" max="100"
                        model="editTask.progress" />

                    <x-dialog.field name="start_date" label="Start Date" type="date" model="editTask.start_date"
                        icon="calendar_today" />

                    <x-dialog.field name="due_date" label="Due Date" type="date" model="editTask.due_date"
                        icon="event" />

                    <x-dialog.field name="category_id" label="Category" type="select" model="editTask.category_id"
                        icon="category">
                        <option value="">None</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption->id }}">{{ $categoryOption->name }}</option>
                        @endforeach
                    </x-dialog.field>

                    <div class="md:col-span-2">
                        <x-dialog.field name="assignee_ids[]" label="Assignees" type="select"
                            model="editTask.assignee_ids" multiple>
                            @foreach ($users as $userOption)
                                <option value="{{ $userOption->id }}">{{ $userOption->name }}</option>
                            @endforeach
                        </x-dialog.field>
                    </div>

                    <div class="md:col-span-2">
                        <x-dialog.field name="description" label="Description" type="textarea" rows="3"
                            model="editTask.description" placeholder="Provide detailed context for this task..." />
                    </div>
                </div>
            </div>

            <x-dialog.footer>
                <x-ui.button variant="secondary" @click="editOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="primary" type="submit">Save Changes</x-ui.button>
            </x-dialog.footer>
        </form>

    </div>
</div>