@props(['task', 'layout' => 'list'])
{{--
Quick status change (P2-08, G16). Someone who may change the status gets a menu: a <details>, so
it opens with the keyboard (Enter or Space on the summary) and every choice is
an ability button in a plain form, which works without JavaScript. The page script turns the
forms into fetch calls. Someone who may not gets one disabled ability button with the reason.
G44, G45: in both views the panel opens rightwards from the button and is scrolled into view (G46:
upward when there is no room below, and against the window when the box around it is too small
either way). The
list row or board card around it takes the class `status-menu-row`, which raises it above the
ones below while the menu is open.
G46: resources/js/status-menu.js closes it on a click outside (captured, because the menus and row
buttons stop their clicks), Escape, a chosen option and when its row is scrolled out of view.
--}}
@php
    $mayMove = \Illuminate\Support\Facades\Gate::forUser(auth()->user())->allows('updateProgress', $task);
    $action = route('tasks.status', $task);
@endphp

<div class="relative inline-block" data-status-menu="{{ $task->id }}" @click.stop>
    @if ($mayMove)
        <details class="group/menu" x-data="statusMenu" @click.outside.capture="close()" @keydown.escape.window="close(true)" @submit="close(true)" @scroll.window.capture="scrolled($event)" @toggle="toggled()">
            <summary class="inline-flex h-8 cursor-pointer list-none items-center gap-1 rounded-lg border border-outline-variant/30 bg-surface-container px-2 text-xs text-on-surface hover:bg-surface-container-high focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary"
                aria-label="Change status of {{ $task->title }}" aria-expanded="false" :aria-expanded="expanded">
                <span class="material-symbols-outlined text-[16px]">swap_horiz</span>
                <span data-status-label="{{ $task->id }}">{{ $task->status->label() }}</span>
            </summary>
            <div class="absolute left-0 z-20 mt-1 w-44 space-y-0.5 rounded-lg border border-outline-variant/30 bg-surface-container-high p-1 shadow-xl" role="menu" :class="up && 'bottom-full mb-1'">
                @foreach (\App\Enums\TaskStatus::cases() as $option)
                    <form method="POST" action="{{ $action }}" data-status-form data-status-value="{{ $option->value }}" data-task-id="{{ $task->id }}">
                        @csrf
                        @method('PATCH')
                        @if ($layout === 'board')
                            <input type="hidden" name="origin" value="board" />
                        @endif
                        <input type="hidden" name="status" value="{{ $option->value }}" />
                        <input type="hidden" name="from" value="{{ $task->status->value }}" data-status-from />
                        <x-ability-button ability="updateProgress" :model="$task" type="submit" variant="ghost" size="sm" wrapperClass="w-full"
                            :targetOverride="($layout === 'board' ? 'board-' : '').'status-'.$option->value.':'.$task->id">{{ $option->label() }}</x-ability-button>
                    </form>
                @endforeach
            </div>
        </details>
    @else
        <x-ability-button ability="updateProgress" :model="$task" icon="swap_horiz" variant="ghost" size="sm" :targetOverride="($layout === 'board' ? 'board-' : '').'status-menu:'.$task->id">{{ $task->status->label() }}</x-ability-button>
    @endif
</div>
