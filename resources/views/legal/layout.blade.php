@extends('layouts.auth')

@section('page')
    <main class="mx-auto max-w-3xl px-lg py-2xl space-y-lg">
        <p role="note" class="rounded-xl border border-error/40 px-md py-sm font-bold text-error">
            Draft for owner review. Not legal advice.
        </p>

        <h1 class="font-headline-lg text-headline-lg text-on-surface">@yield('heading')</h1>

        <div class="space-y-md text-on-surface-variant [&_h2]:font-headline-sm [&_h2]:text-headline-sm [&_h2]:text-on-surface [&_h2]:pt-md [&_ul]:list-disc [&_ul]:pl-lg">
            @yield('text')
        </div>

        <nav class="flex flex-wrap gap-lg border-t border-outline-variant/20 pt-lg text-primary">
            <a class="hover:underline" href="{{ route('terms') }}">Terms of use</a>
            <a class="hover:underline" href="{{ route('privacy') }}">Privacy</a>
            <a class="hover:underline" href="{{ route('login') }}">Sign in</a>
        </nav>
    </main>
@endsection
