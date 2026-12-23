@php
    /*
    The bell (P2-11, F28, G20): the unread count as a badge, and a dropdown with the latest
    unread notifications. Everyone reads only their own, so no ability applies.
    */
    $bellUser = auth()->user();
    $unread = app(\App\Services\NotificationAccess::class)->queryForUser($bellUser)->whereNull('read_at');
    $unreadCount = (clone $unread)->count();
    $latest = $unread->limit(5)->get();
@endphp
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" data-bell>
    <button type="button" @click="open = ! open" aria-label="Notifications" aria-haspopup="true" :aria-expanded="open"
        class="p-2 text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors relative active:opacity-80">
        <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
        @if ($unreadCount > 0)
            <span data-unread-count="{{ $unreadCount }}"
                class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-error text-on-error text-[10px] font-bold">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </button>
    <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-80 glass-card rounded-2xl border border-outline-variant/20 shadow-xl z-50 overflow-hidden">
        <div class="flex items-center justify-between px-md py-sm border-b border-outline-variant/20">
            <span class="font-bold text-on-surface text-body-md">Notifications</span>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs text-primary hover:underline">Mark all as read</button>
                </form>
            @endif
        </div>
        @forelse ($latest as $item)
            <a href="{{ route('notifications.open', $item->id) }}" data-bell-item
                class="block px-md py-sm text-body-md text-on-surface hover:bg-surface-container-highest/50 border-b border-outline-variant/10">
                {{ \App\Services\NotificationPresenter::message($item) }}
                <span class="block text-xs text-on-surface-variant"><time title="{{ \App\Services\Display::format($item->created_at, 'M j, Y H:i') }}">{{ $item->created_at->diffForHumans() }}</time></span>
            </a>
        @empty
            <p class="px-md py-md text-body-md text-on-surface-variant">No new notifications</p>
        @endforelse
        <a href="{{ route('dashboard.notifications') }}" class="block px-md py-sm text-center text-body-md text-primary hover:bg-surface-container-highest/50">See all notifications</a>
    </div>
</div>
