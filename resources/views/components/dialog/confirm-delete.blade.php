<x-ui.modal id="confirm-delete-modal" size="sm">
    <!-- Destructive accent bar -->
    <div class="h-1 bg-gradient-to-r from-error to-error-container shrink-0"></div>

    <!-- Dialog Body -->
    <div class="p-6 space-y-6">
        <!-- Icon & Title -->
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error shrink-0">
                <span class="material-symbols-outlined text-[28px]">warning</span>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-on-surface">{{ $title ?? 'Delete?' }}</h2>
                <p class="text-sm text-on-surface-variant mt-0.5">This action cannot be undone.</p>
            </div>
        </div>

        <!-- Message -->
        <p class="text-sm text-on-surface leading-relaxed">
            {{ $message ?? 'Are you sure you want to delete this item?' }}
        </p>

        <!-- Footer Actions -->
        <div class="flex flex-col sm:flex-row gap-3 justify-end pt-2">
            <x-ui.button variant="secondary"
                onclick="document.getElementById('confirm-delete-modal').classList.add('hidden')">
                Cancel
            </x-ui.button>
            <x-ui.button variant="danger" icon="delete_forever">
                {{ $confirmLabel ?? 'Delete' }}
            </x-ui.button>
        </div>
    </div>
</x-ui.modal>