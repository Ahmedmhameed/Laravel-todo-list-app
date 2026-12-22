{{--
The body of an error page (G33): in the app layout, with a way back. It must render when things
are broken, so asking who is signed in may fail quietly.
--}}
@props(['status', 'heading'])

@php $signedIn = rescue(fn () => auth()->check(), false, false); @endphp

<main data-error-page="{{ $status }}" class="min-h-screen flex items-center justify-center p-lg">
    <div class="glass-card rounded-2xl p-xl max-w-md text-center space-y-md">
        <p class="font-headline-lg text-headline-lg text-primary">{{ $status }}</p>
        <h1 class="font-headline-sm text-headline-sm text-on-surface">{{ $heading }}</h1>
        <p class="text-body-md text-on-surface-variant">{{ $slot }}</p>
        <a href="{{ $signedIn ? route('dashboard.index') : route('login') }}"
            class="inline-block px-xl py-sm bg-primary text-on-primary rounded-xl font-bold">{{ $signedIn ? 'Back to the dashboard' : 'Sign in' }}</a>
    </div>
</main>
