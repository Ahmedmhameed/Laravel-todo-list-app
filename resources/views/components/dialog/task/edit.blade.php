{{--
Task Edit Dialog
================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Two-column grid layout for form fields on desktop, single column on mobile
- Sticky header, scrollable body, pinned footer
--}}

@props(['fromProjectId' => null, 'formErrors' => null, 'projects', 'users', 'categories', 'labels' => collect(), 'statuses', 'priorities'])

<div x-show="editOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
    @click.self="editOpen = false" @keydown.escape.window="editOpen = false">

    <x-dialog.panel dialog="task-edit" open="editOpen" close="editOpen = false" class="relative w-full max-w-5xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="editOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Edit Task" subtitle="Modify task details" close="editOpen = false" icon="edit_square" />

        <form method="POST" :action="`{{ url('tasks') }}/` + editTask.id" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')
            @if ($fromProjectId)
                <input type="hidden" name="from_project" value="{{ $fromProjectId }}">
            @endif

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar">
                @if ($formErrors?->any())
                    <ul role="alert" class="mb-6 rounded-lg bg-error/10 px-md py-sm text-sm text-error">
                        @foreach ($formErrors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <x-dialog.field form="task-edit" name="title" label="Task Title" model="editTask.title" required />
                    </div>

                    {{-- G41: a current project that is not in the list is shown read-only and sent back
                    unchanged, so a save never moves the task out of it. --}}
                    <div x-data="{
                        listed: @js($projects->pluck('id')->values()),
                        get locked() { return !! this.editTask.project_id && ! this.listed.includes(Number(this.editTask.project_id)); },
                    }">
                        <fieldset x-show="! locked" :disabled="locked">
                            <x-dialog.field form="task-edit" name="project_id" label="Project" type="select" model="editTask.project_id"
                                icon="folder" data-project-choice="edit">
                                <x-dialog.task.project-options :projects="$projects" mode="edit" />
                            </x-dialog.field>
                        </fieldset>
                        <template x-if="locked">
                            <div class="space-y-1.5" data-project-locked>
                                <span class="block text-sm font-medium text-on-surface-variant">Project</span>
                                <p class="h-11 rounded-lg border border-outline/50 px-3 leading-[2.75rem] text-sm text-on-surface-variant"
                                    x-text="editTask.project_name"></p>
                                <input type="hidden" name="project_id" :value="editTask.project_id">
                            </div>
                        </template>
                    </div>

                    <x-dialog.field form="task-edit" name="status" label="Status" type="select" model="editTask.status" icon="flag">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}">
                                {{ \Illuminate\Support\Str::title(str_replace('_', ' ', $statusOption->value)) }}</option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field form="task-edit" name="priority" label="Priority" type="select" model="editTask.priority"
                        icon="priority_high">
                        @foreach ($priorities as $priorityOption)
                            <option value="{{ $priorityOption->value }}">
                                {{ \Illuminate\Support\Str::title($priorityOption->value) }}</option>
                        @endforeach
                    </x-dialog.field>

                    <x-dialog.field form="task-edit" name="progress_percentage" label="Progress (%)" type="number" min="0" max="100"
                        model="editTask.progress" />

                    <x-dialog.field form="task-edit" name="start_date" label="Start Date" type="date" model="editTask.start_date"
                        icon="calendar_today" />

                    <x-dialog.field form="task-edit" name="due_date" label="Due Date" type="date" model="editTask.due_date"
                        icon="event" />

                    <x-dialog.task.tags mode="edit" :categories="$categories" :labels="$labels" :projects="$projects" />

                    <div class="md:col-span-2">
                        {{-- G47: an empty multiple select sends nothing, so this says the list was submitted.
                        Off while none of the task's assignees are offered, so they are not dropped unseen. --}}
                        <input type="hidden" name="assignee_ids" value=""
                            :disabled="(editTask.assignee_ids ?? []).length > 0 && ! editTask.assignee_ids.some((id) => @js($users->pluck('id')->all()).includes(Number(id)))" />
                        <x-dialog.field form="task-edit" name="assignee_ids[]" label="Assignees" type="select"
                            model="editTask.assignee_ids" multiple>
                            @foreach ($users as $userOption)
                                <option value="{{ $userOption->id }}">{{ $userOption->name }}</option>
                            @endforeach
                        </x-dialog.field>
                    </div>

                    <div class="md:col-span-2">
                        <x-dialog.field form="task-edit" name="description" label="Description" type="textarea" rows="3"
                            model="editTask.description" placeholder="Provide detailed context for this task..." />
                    </div>
                </div>
            </div>

            <x-dialog.footer>
                <x-ui.button variant="secondary" @click="editOpen = false">Cancel</x-ui.button>
                <x-ui.button variant="primary" type="submit">Save Changes</x-ui.button>
            </x-dialog.footer>
        </form>

    </x-dialog.panel>
</div>