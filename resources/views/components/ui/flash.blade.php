{{--
Flash message (walkthrough 17): the `status` of the last redirect, shown once at the top of the
page under the top bar, and dismissed after a few seconds. The settings page shows its own
notice for its status key.
--}}
@php $flash = session('status'); @endphp
@if (is_string($flash) && $flash !== '' && $flash !== 'settings-updated')
    <div data-flash role="status" x-data="{ open: true }" x-init="setTimeout(() => open = false, 6000)" x-show="open" x-transition.opacity
        class="fixed left-1/2 top-[72px] z-50 flex -translate-x-1/2 items-center gap-sm rounded-xl border border-primary/30 bg-surface-container-highest px-lg py-sm text-sm text-primary shadow-2xl">
        <span class="material-symbols-outlined text-[18px]">check_circle</span>
        <span>{{ $flash }}</span>
        <button type="button" class="ml-sm text-on-surface-variant hover:text-on-surface" @click="open = false" aria-label="Dismiss">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
@endif
