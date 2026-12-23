{{--
Flash message (walkthrough 17): the `status` of the last redirect, shown once at the top of the
bottom of the window, clear of headings and buttons (G53), and dismissed after a few seconds. Status codes from the settings
forms are left to the settings page, which shows its own notice.
--}}
@php
    // A refused project change (G41) comes back as a validation error.
    $refusal = isset($errors) ? $errors->first('project_id') : '';
    $flash = session('error') ?? ($refusal !== '' ? $refusal : session('status'));
    $isError = session()->has('error') || $refusal !== '';
@endphp
@if (is_string($flash) && $flash !== '' && preg_match('/^(settings-updated|password-updated|two-factor-|passkey-|recovery-codes-)/', $flash) !== 1)
    <div data-flash role="status" x-data="{ open: true }" x-init="setTimeout(() => open = false, 6000)" x-show="open" x-transition.opacity
        class="fixed left-1/2 bottom-24 z-50 flex w-max max-w-[calc(100vw-2rem)] -translate-x-1/2 items-center gap-sm rounded-xl border {{ $isError ? 'border-error/40 text-error' : 'border-primary/30 text-primary' }} bg-surface-container-highest px-lg py-sm text-sm shadow-2xl">
        <span class="material-symbols-outlined text-[18px]">{{ $isError ? 'error' : 'check_circle' }}</span>
        <span>{{ $flash }}</span>
        <button type="button" class="ml-sm text-on-surface-variant hover:text-on-surface" @click="open = false" aria-label="Dismiss">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
@endif
