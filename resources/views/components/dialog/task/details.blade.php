@php
    $statusLabels = \Illuminate\Support\Js::from(collect(\App\Enums\TaskStatus::cases())
        ->mapWithKeys(fn (\App\Enums\TaskStatus $status): array => [$status->value => $status->label()]));
@endphp
{{--
Task Details Dialog
===================
- Read-only detail view with meta information grid
- Uses shared dialog-header, dialog-footer, and ui-button components
- Sticky header, scrollable body
--}}

<div x-show="detailsOpen" x-cloak style="display: none;"
    class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    @click.self="detailsOpen = false" @keydown.escape.window="if (! deleteOpen && ! $event.defaultPrevented) { detailsOpen = false }">

    <x-dialog.panel dialog="task-details" open="detailsOpen" close="deleteOpen ? (deleteOpen = false) : (detailsOpen = false)" class="relative w-full max-w-xl max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="detailsOpen" x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <!-- Header with actions -->
        {{-- G59: below 480 px the buttons go under the project name, so none covers it. --}}
        <div class="flex items-start justify-between max-[480px]:flex-col max-[480px]:items-stretch max-[480px]:gap-3 px-6 py-5 border-b border-outline/10 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <span class="material-symbols-outlined text-primary shrink-0"
                    style="font-variation-settings: 'FILL' 1;">task_alt</span>
                <div class="min-w-0">
                    <h2 id="task-details-heading" class="text-xl font-semibold text-on-surface truncate" x-text="detailsTask.title"></h2>
                    <p class="text-sm text-on-surface-variant flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-tertiary shrink-0"></span>
                        <span data-task-status-label x-text="({{ $statusLabels }})[detailsTask.status] ?? ''"></span>
                        <span class="text-outline/50">•</span>
                        <span x-text="detailsTask.project_name ?? 'Independent'"></span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 max-[480px]:justify-end">
                <template x-if="detailsTask.canManage">
                    <div class="flex items-center gap-1">
                        <button type="button" @click="openEdit()"
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg hover:bg-surface-variant transition-colors text-sm text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-lg">edit</span>
                            <span class="max-md:sr-only">Edit</span>
                        </button>
                    </div>
                </template>
                {{-- G59: rendered by the server for the open task, so it follows TaskPolicy::delete. --}}
                <div data-task-delete x-data="{ html: '' }" x-html="html"
                    x-effect="const id = detailsOpen ? detailsTask.id : null; html = ''; if (id) { fetch('{{ url('tasks') }}/' + id + '/delete-button', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.ok ? r.text() : '').then(t => { if (detailsTask.id === id) html = t; }); }"></div>
                <button type="button" @click="detailsOpen = false" aria-label="Close dialog"
                    class="p-2 rounded-lg hover:bg-surface-variant transition-colors text-on-surface-variant hover:text-on-surface -mr-1">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>
        </div>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar space-y-6">

            <!-- Description -->
            <section class="space-y-2">
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Description</h3>
                <p class="text-sm text-on-surface leading-relaxed"
                    x-text="detailsTask.description || 'No description provided.'"></p>
            </section>

            <!-- Meta Grid -->
            <section class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Status</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <span class="material-symbols-outlined text-lg text-primary">flag</span>
                        <span class="text-sm" data-task-status-label
                            x-text="({{ $statusLabels }})[detailsTask.status] ?? '—'"></span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Priority</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <span class="material-symbols-outlined text-lg text-error">priority_high</span>
                        <span class="text-sm capitalize" x-text="detailsTask.priority ?? '—'"></span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Project</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <span class="material-symbols-outlined text-lg text-secondary">folder</span>
                        <span class="text-sm" x-text="detailsTask.project_name ?? 'Independent'"></span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Assignee</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <template x-if="detailsTask.assignee_name">
                            <span class="flex items-center gap-2">
                                <span data-dialog-assignee-avatar aria-hidden="true">
                                    <template x-if="detailsTask.assignee_avatar_url">
                                        <img class="w-6 h-6 rounded-full object-cover" :src="detailsTask.assignee_avatar_url" alt="">
                                    </template>
                                    <template x-if="!detailsTask.assignee_avatar_url">
                                        <span class="flex w-6 h-6 items-center justify-center rounded-full bg-surface-container-highest text-[10px] font-bold text-on-surface-variant"
                                            x-text="detailsTask.assignee_initials"></span>
                                    </template>
                                </span>
                                <span class="text-sm" x-text="detailsTask.assignee_name"></span>
                            </span>
                        </template>
                        <template x-if="!detailsTask.assignee_name">
                            <span class="text-sm text-on-surface-variant">Unassigned</span>
                        </template>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Start Date</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <span class="material-symbols-outlined text-lg text-on-surface-variant">calendar_today</span>
                        <span class="text-sm" x-text="detailsTask.start_date_label || '—'"></span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <span class="text-xs font-semibold text-outline uppercase tracking-widest">Due Date</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2.5 bg-surface-variant/50 rounded-lg border border-outline/10">
                        <span class="material-symbols-outlined text-lg text-on-surface-variant">event</span>
                        <span class="text-sm" x-text="detailsTask.due_date_label || '—'"></span>
                    </div>
                </div>
            </section>

            <!-- Category and labels (P2-07) -->
            <section class="space-y-2" x-show="(detailsTask.labels ?? []).length || detailsTask.category_name" data-task-tags-view>
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Labels and category</h3>
                <div class="flex flex-wrap gap-2">
                    <template x-for="label in (detailsTask.labels ?? [])" :key="label.id">
                        <span data-label-chip class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium text-on-surface"
                            :style="`background-color: ${label.color}33; border: 1px solid ${label.color}`" x-text="label.name"></span>
                    </template>
                    <span x-show="detailsTask.category_name" data-category-chip class="inline-flex items-center rounded px-2 py-0.5 text-xs text-on-surface-variant"
                        :style="`border: 1px dashed ${detailsTask.category_color}`" x-text="detailsTask.category_name"></span>
                </div>
            </section>

            <!-- Watchers (P2-12) -->
            <section data-task-watchers class="space-y-2" x-data="{ html: '' }"
                x-effect="if (detailsOpen && detailsTask.id) { fetch('{{ url('tasks') }}/' + detailsTask.id + '/watchers', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.ok ? r.text() : '').then(t => html = t); } else { html = ''; }">
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Watchers</h3>
                <div x-html="html"></div>
            </section>

            <!-- Subtasks (P2-09) -->
            <section data-task-subtasks class="space-y-2" x-data="{ html: '' }"
                x-effect="if (detailsOpen && detailsTask.id) { fetch('{{ url('tasks') }}/' + detailsTask.id + '/subtasks', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.ok ? r.text() : '').then(t => html = t); } else { html = ''; }">
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Subtasks</h3>
                <div x-html="html"></div>
            </section>

            <!-- Checklist (P2-06) -->
            <section data-task-checklist class="space-y-2" x-data="{ html: '' }"
                x-effect="if (detailsOpen && detailsTask.id) { fetch('{{ url('tasks') }}/' + detailsTask.id + '/checklist', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.ok ? r.text() : '').then(t => html = t); } else { html = ''; }">
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Checklist</h3>
                <div x-html="html"></div>
            </section>

            <!-- Comments (P2-05) -->
            <section data-task-comments class="space-y-2" x-data="{ html: '' }"
                x-effect="if (detailsOpen && detailsTask.id) { fetch('{{ url('tasks') }}/' + detailsTask.id + '/comments', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.ok ? r.text() : '').then(t => html = t); } else { html = ''; }">
                <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Comments</h3>
                <div x-html="html"></div>
            </section>

            <!-- Progress -->
            <section class="space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold text-outline uppercase tracking-widest">Progress</h3>
                    <span class="text-xs font-medium text-primary bg-primary/10 px-2 py-0.5 rounded"
                        x-text="(detailsTask.progress ?? 0) + '%'"></span>
                </div>
                <div class="w-full bg-surface-variant rounded-full h-1.5 overflow-hidden">
                    <div class="bg-primary h-full rounded-full transition-all duration-500"
                        :style="`width: ${detailsTask.progress ?? 0}%`"></div>
                </div>
            </section>

        </div>
    </x-dialog.panel>
</div>