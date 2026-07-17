{{--
Team Invite Dialog
==================
- Uses shared dialog-header, dialog-footer, dialog-field, and ui-button components
- Role selection with radio buttons styled as cards
- Sticky header, scrollable body, pinned footer
--}}

<div x-show="inviteOpen" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
    @click.self="inviteOpen = false" @keydown.escape.window="inviteOpen = false">

    <div class="relative w-full max-w-lg max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="inviteOpen"
        x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        <x-dialog.header title="Invite Members" subtitle="Grow your team and collaborate faster."
            close="inviteOpen = false" />

        <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar">
            <form class="space-y-6">
                <x-dialog.field name="email" label="Email Address" type="email" placeholder="colleague@company.com" icon="mail" />

                <div class="space-y-3">
                    <label class="block text-sm font-medium text-on-surface-variant">Assign Role</label>
                    <div class="space-y-2">
                        @foreach ([
                            ['value' => 'admin', 'label' => 'Admin', 'icon' => 'verified_user', 'desc' => 'Full access to settings and billing control.'],
                            ['value' => 'editor', 'label' => 'Editor', 'icon' => 'edit_square', 'desc' => 'Can create, edit and delete tasks and projects.'],
                            ['value' => 'viewer', 'label' => 'Viewer', 'icon' => 'visibility', 'desc' => 'Read-only access to progress and reports.'],
                        ] as $role)
                            <label class="relative flex items-start gap-3 p-3.5 border border-outline/20 rounded-xl hover:bg-surface-variant/50 cursor-pointer transition-all group">
                                <input type="radio" name="role" value="{{ $role['value'] }}" class="sr-only peer" @checked($role['value'] === 'editor') />
                                <div class="mt-0.5 w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary transition-all flex items-center justify-center shrink-0">
                                    <div class="w-1.5 h-1.5 bg-background rounded-full opacity-0 peer-checked:opacity-100"></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-medium text-on-surface">{{ $role['label'] }}</span>
                                        <span class="material-symbols-outlined text-primary text-lg shrink-0" style="font-variation-settings: 'FILL' 1;">{{ $role['icon'] }}</span>
                                    </div>
                                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $role['desc'] }}</p>
                                </div>
                                <div class="absolute inset-0 rounded-xl pointer-events-none peer-checked:border-primary peer-checked:ring-1 peer-checked:ring-primary/30"></div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

        <x-dialog.footer class="flex-col sm:flex-row">
            <div class="flex items-center justify-between w-full">
                <p class="text-xs text-on-surface-variant flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-tertiary text-base">info</span>
                    Invited members will receive an email with a secure onboarding link.
                </p>
                <div class="flex items-center gap-3 shrink-0">
                    <x-ui.button variant="secondary" @click="inviteOpen = false">Cancel</x-ui.button>
                    <x-ui.button variant="primary" icon="send">Send Invitation</x-ui.button>
                </div>
            </div>
        </x-dialog.footer>
    </div>
</div>