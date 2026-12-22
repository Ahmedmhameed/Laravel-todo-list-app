{{--
Counted hard-delete dialog (P2-16, Q24, G8)
===========================================
One dialog for teams and projects. It opens on the `counted-delete` event, reads the exact numbers
from the deletion-impact route (trashed tasks and subtasks included), and asks the user to type
them. The delete request carries confirm_tasks, confirm_subtasks and the current password (G33). If the numbers changed in the
meantime the server answers 422, the dialog loads the new numbers and asks again.
--}}
@props(['kind'])

@php
    $baseUrl = url($kind === 'team' ? 'teams' : 'projects');
    $label = $kind === 'team' ? 'Team' : 'Project';
@endphp

<div x-data="countedDelete('{{ $baseUrl }}')" x-on:counted-delete.window="show($event.detail)" x-on:keydown.escape.window="close()"
    data-counted-delete="{{ $kind }}" data-base-url="{{ $baseUrl }}" x-show="open" x-cloak style="display: none;"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" @click.self="close()">

    <div class="relative w-full max-w-md max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        role="dialog" aria-modal="true" aria-labelledby="counted-delete-title-{{ $kind }}">
        <div class="h-1 bg-gradient-to-r from-error to-error-container shrink-0"></div>

        <form class="flex flex-col" @submit.prevent="submit()">
            <div class="p-6 space-y-5 overflow-y-auto">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error shrink-0">
                        <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">warning</span>
                    </div>
                    <div>
                        <h2 id="counted-delete-title-{{ $kind }}" class="text-xl font-semibold text-on-surface">Delete {{ $label }}
                            permanently?</h2>
                        <p class="text-sm text-on-surface-variant mt-0.5">This cannot be undone.</p>
                    </div>
                </div>

                <p class="text-sm text-on-surface leading-relaxed">
                    <span class="font-semibold text-primary" x-text="name"></span> is archived. Deleting it removes it for good.
                </p>

                <p x-show="loading" class="text-sm text-on-surface-variant">Counting what will be deleted...</p>
                <p x-show="error" x-text="error" role="alert" class="text-sm text-error"></p>
                <p x-show="stale" role="alert"
                    class="text-xs text-error bg-error/5 rounded-lg p-3 border border-error/10 leading-relaxed">
                    The numbers changed while this dialog was open. They have been reloaded. Check them and enter them again.
                </p>

                <template x-if="impact">
                    <div class="space-y-4">
                        <p class="text-xs text-error/80 bg-error/5 rounded-lg p-3 border border-error/10 leading-relaxed"
                            x-text="impact.message"></p>
                        <p class="text-sm text-on-surface">
                            This permanently deletes <strong x-text="impact.tasks"></strong>
                            <span x-text="impact.tasks === 1 ? 'task' : 'tasks'"></span> and
                            <strong x-text="impact.subtasks"></strong>
                            <span x-text="impact.subtasks === 1 ? 'subtask' : 'subtasks'"></span>,
                            including <strong x-text="impact.trashed"></strong> in the trash.
                        </p>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="space-y-1 text-xs text-on-surface-variant">
                                <span>Type the number of tasks</span>
                                <input type="text" inputmode="numeric" name="confirm_tasks" x-model="tasks" autocomplete="off"
                                    class="w-full rounded-lg border border-outline/20 bg-surface-container px-3 py-2 text-sm text-on-surface" />
                            </label>
                            <label class="space-y-1 text-xs text-on-surface-variant">
                                <span>Type the number of subtasks</span>
                                <input type="text" inputmode="numeric" name="confirm_subtasks" x-model="subtasks" autocomplete="off"
                                    class="w-full rounded-lg border border-outline/20 bg-surface-container px-3 py-2 text-sm text-on-surface" />
                            </label>
                        </div>
                        <label class="block space-y-1 text-xs text-on-surface-variant">
                            <span>Your current password</span>
                            <input type="password" name="current_password" x-model="password" autocomplete="current-password" data-delete-password
                                class="w-full rounded-lg border border-outline/20 bg-surface-container px-3 py-2 text-sm text-on-surface" />
                        </label>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline/10 bg-background">
                <x-ui.button variant="secondary" @click="close()">Cancel</x-ui.button>
                <button type="submit" :disabled="!confirmed || submitting"
                    class="inline-flex items-center justify-center gap-2 rounded-lg font-medium h-11 px-4 text-sm bg-error text-on-error disabled:opacity-50 disabled:cursor-not-allowed">
                    Delete {{ $label }}
                </button>
            </div>
        </form>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function countedDelete(baseUrl) {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

                return {
                    open: false, id: null, name: '', impact: null, tasks: '', subtasks: '', password: '',
                    loading: false, submitting: false, stale: false, error: '',

                    async show(detail) {
                        this.id = detail.id;
                        this.name = detail.name;
                        this.stale = false;
                        this.password = '';
                        this.open = true;
                        await this.load();
                    },

                    close() {
                        this.open = false;
                    },

                    get confirmed() {
                        return this.impact !== null
                            && this.tasks.trim() === String(this.impact.tasks)
                            && this.subtasks.trim() === String(this.impact.subtasks)
                            && this.password !== '';
                    },

                    async load() {
                        this.loading = true;
                        this.error = '';
                        this.impact = null;
                        this.tasks = '';
                        this.subtasks = '';

                        try {
                            const response = await fetch(`${baseUrl}/${this.id}/deletion-impact`, { headers: { Accept: 'application/json' } });

                            if (!response.ok) {
                                throw new Error('failed');
                            }

                            this.impact = await response.json();
                        } catch (e) {
                            this.error = 'The numbers could not be loaded. Close the dialog and try again.';
                        }

                        this.loading = false;
                    },

                    async submit() {
                        if (!this.confirmed) {
                            return;
                        }

                        this.submitting = true;
                        this.error = '';
                        this.stale = false;

                        const response = await fetch(`${baseUrl}/${this.id}`, {
                            method: 'DELETE',
                            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify({ confirm_tasks: Number(this.tasks), confirm_subtasks: Number(this.subtasks), current_password: this.password }),
                        });

                        this.submitting = false;

                        if (response.status === 422) {
                            const refused = (await response.json()).errors?.current_password;

                            if (refused) {
                                this.password = '';
                                this.error = refused[0];

                                return;
                            }

                            await this.load();
                            this.stale = true;

                            return;
                        }

                        if (!response.ok) {
                            this.error = 'It could not be deleted.';

                            return;
                        }

                        window.location.href = (await response.json()).redirect;
                    },
                };
            }
        </script>
    @endpush
@endonce
