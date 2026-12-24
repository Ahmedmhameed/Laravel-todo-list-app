{{--
Task Create Dialog
==================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

@props(['selectedProjectId' => null, 'fromProjectId' => null, 'projects', 'users', 'categories', 'labels' => collect(), 'statuses', 'priorities'])

<div x-show="createOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="createOpen = false" @keydown.escape.window="createOpen = false">

    <x-dialog.panel dialog="task-create" open="createOpen" close="createOpen = false" class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="createOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Create Task" subtitle="Add a new task to your workspace" close="createOpen = false" />

        <form method="POST" action="{{ route('tasks.store') }}" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            {{-- G57: "board" when a column's "+" opened the dialog. The tasks page sets it. --}}
            <input type="hidden" name="origin" id="task-create-origin" value="">
            @if ($fromProjectId)
                <input type="hidden" name="from_project" value="{{ $fromProjectId }}">
            @endif

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <x-dialog.field form="task-create" name="title" label="Task Title"
                            placeholder="e.g. Implement WebGL background shaders" required />
                    </div>

                    <div class="md:col-span-2">
                        <x-dialog.field form="task-create" name="description" label="Description" type="textarea" rows="2"
                            placeholder="Provide detailed context for this task..." />
                    </div>

                    <x-dialog.field form="task-create" name="project_id" label="Project" type="select" icon="folder" data-project-choice="create">
                        <x-dialog.task.project-options :projects="$projects" mode="create" :selected="$selectedProjectId" />
                    </x-dialog.field>

                    <x-dialog.field form="task-create" name="status" label="Status" type="select" icon="flag">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected($statusOption->value === 'backlog')>
                                {{ \Illuminate\Support\Str::title(str_replace('_', ' ', $statusOption->value)) }}
                            </option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field form="task-create" name="priority" label="Priority" type="select" icon="priority_high">
                        @foreach ($priorities as $priorityOption)
                            <option value="{{ $priorityOption->value }}" @selected($priorityOption->value === 'medium')>
                                {{ \Illuminate\Support\Str::title($priorityOption->value) }}
                            </option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field form="task-create" name="progress_percentage" label="Progress (%)" type="number" min="0" max="100"
                        placeholder="0" />

                    <x-dialog.field form="task-create" name="start_date" label="Start Date" type="date" icon="calendar_today" />

                    <x-dialog.field form="task-create" name="due_date" label="Due Date" type="date" icon="event" />

                    <x-dialog.field form="task-create" name="estimated_hours" label="Est. Hours" type="number" min="0" placeholder="0" />

                    <x-dialog.task.tags mode="create" :categories="$categories" :labels="$labels" :projects="$projects" />

                    <div class="md:col-span-2">
                        <x-dialog.field form="task-create" name="assignee_ids[]" label="Assignees" type="select" multiple>
                            @foreach ($users as $userOption)
                                <option value="{{ $userOption->id }}">{{ $userOption->name }}</option>
                            @endforeach
                        </x-dialog.field>
                    </div>
                </div>
            </div>

            <x-dialog.footer>
                <x-ui.button variant="secondary" @click="createOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="primary" type="submit">Create Task</x-ui.button>
            </x-dialog.footer>
        </form>

    </x-dialog.panel>
</div>