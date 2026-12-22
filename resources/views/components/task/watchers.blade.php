@props(['task'])
{{--
Watchers of one task (P2-12, G21), rendered as a fragment that the details dialog loads. Watch
and Unwatch are ability buttons on TaskPolicy::watch, so a refusal shows its reason. Only
watchers who can still see the task are listed, because only they are notified.
--}}
@php
    $watchers = $task->watchers()->orderBy('name')->get()->filter(fn ($watcher) => $watcher->can('view', $task));
    $isWatching = $watchers->contains('id', auth()->id());
@endphp

<div data-watchers-of="{{ $task->id }}" class="space-y-sm">
    <ul class="flex flex-wrap gap-md">
        @forelse ($watchers as $watcher)
            <li class="flex items-center gap-xs" data-watcher="{{ $watcher->id }}">
                <span data-watcher-avatar aria-hidden="true">
                    <x-ui.avatar size="sm" :fallback="strtoupper(mb_substr($watcher->name, 0, 2))" />
                </span>
                <span class="text-sm text-on-surface">{{ $watcher->name }}</span>
            </li>
        @empty
            <li class="text-sm text-on-surface-variant">Nobody is watching yet.</li>
        @endforelse
    </ul>

    <p class="text-sm text-on-surface-variant" data-watch-state>
        {{ $isWatching ? 'You are watching this task.' : 'You are not watching this task.' }}
    </p>

    @if ($isWatching)
        <form method="POST" action="{{ route('tasks.unwatch', $task) }}" data-unwatch-form>
            @csrf
            @method('DELETE')
            <x-ability-button ability="watch" :model="$task" type="submit" icon="visibility_off" variant="secondary">Unwatch</x-ability-button>
        </form>
    @else
        <form method="POST" action="{{ route('tasks.watch', $task) }}" data-watch-form>
            @csrf
            <x-ability-button ability="watch" :model="$task" type="submit" icon="visibility" variant="secondary">Watch</x-ability-button>
        </form>
    @endif
</div>
