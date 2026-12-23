@extends('layouts.dashboard')

@section('title', 'Invitation | Apex Task')

@php $active = 'teams'; @endphp

@section('page')
    <main class="md:ml-[240px] mt-16 min-h-screen bg-background px-gutter py-xl" data-invitation-page="{{ $invitation->id }}">
        <div class="mx-auto max-w-lg glass-panel rounded-2xl p-xl space-y-lg">
            <h1 class="font-headline-md text-headline-md text-on-surface">Join {{ $invitation->team->name }}</h1>
            <p class="text-on-surface-variant">
                {{ $invitation->inviter?->name ?? 'A team owner' }} invited you to join as
                <strong class="text-on-surface">{{ $invitation->role->value }}</strong>.
                The invitation expires on {{ \App\Services\Display::date(\App\Services\Display::local($invitation->expires_at)) }}.
            </p>
            <div class="flex gap-sm">
                <form method="POST" action="{{ route('invitations.accept', $invitation) }}">
                    @csrf
                    <x-ui.button type="submit" variant="primary">Accept</x-ui.button>
                </form>
                <form method="POST" action="{{ route('invitations.decline', $invitation) }}">
                    @csrf
                    <x-ui.button type="submit" variant="secondary">Decline</x-ui.button>
                </form>
            </div>
        </div>
    </main>
@endsection
