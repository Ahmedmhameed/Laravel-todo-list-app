@extends('layouts.dashboard')

@section('title', 'Notifications | Apex Task')

@php $active = null; @endphp

{{--
Notifications (P2-11, F28, G20): all of the user's notifications, newest first, 20 per page,
with an unread filter. Clicking one opens what it is about (checked against visibility) and
marks it read. Reading your own notifications needs no permission.
--}}
@section('page')
    <main class="md:ml-[240px] pt-[64px] min-h-screen bg-surface-container-lowest">
        <div class="max-w-[1000px] mx-auto px-gutter py-xl">
            <div class="flex items-end justify-between mb-xl">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Notifications</h2>
                    <div class="mt-2 flex gap-3 text-body-md">
                        <a href="{{ route('dashboard.notifications') }}" class="{{ $filter === null ? 'text-primary font-bold' : 'text-on-surface-variant' }}">All</a>
                        <a href="{{ route('dashboard.notifications', ['filter' => 'unread']) }}" class="{{ $filter === 'unread' ? 'text-primary font-bold' : 'text-on-surface-variant' }}">Unread</a>
                    </div>
                </div>
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-body-md font-medium text-on-surface-variant hover:text-on-surface transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">done_all</span>
                        Mark all as read
                    </button>
                </form>
            </div>

            @if ($notifications->isEmpty())
                <x-ui.empty-state icon="notifications" title="No notifications" description="You will be told when you are assigned to a task, when a task you follow changes, and when you are invited to a team." />
            @else
                <ul class="space-y-sm" data-notification-list>
                    @foreach ($notifications as $item)
                        <li class="glass-card flex items-start gap-md rounded-2xl p-md {{ $item->read_at ? 'opacity-70' : 'border border-primary/30' }}" data-notification="{{ $item->id }}">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('notifications.open', $item->id) }}" class="text-on-surface font-body-md text-body-md hover:underline">
                                    {{ \App\Services\NotificationPresenter::message($item) }}
                                </a>
                                <p class="mt-1 text-xs text-on-surface-variant"><time title="{{ \App\Services\Display::format($item->created_at, 'M j, Y H:i') }}">{{ $item->created_at->diffForHumans() }}</time></p>
                            </div>
                            @unless ($item->read_at)
                                <form method="POST" action="{{ route('notifications.read', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-primary hover:underline">Mark as read</button>
                                </form>
                            @endunless
                        </li>
                    @endforeach
                </ul>
                <div class="mt-lg">{{ $notifications->links() }}</div>
            @endif
        </div>
    </main>
@endsection
