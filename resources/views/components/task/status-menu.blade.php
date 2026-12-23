@props(['task', 'layout' => 'list'])
{{--
Quick status change (P2-08, G16). Someone who may change the status gets a menu: a <details>, so
it opens with the keyboard (Enter or Space on the summary, Escape closes it) and every choice is
an ability button in a plain form, which works without JavaScript. The page script turns the
forms into fetch calls. Someone who may not gets one disabled ability button with the reason.
G44: the panel opens towards the inside of its container, leftwards from a list row's right end
and rightwards from a board card's left edge; on the board it is also scrolled into view.
--}}
@php
    $mayMove = \Illuminate\Support\Facades\Gate::forUser(auth()->user())->allows('updateProgress', $task);
    $action = route('tasks.status', $task);
@endphp

<div class="relative inline-block" data-status-menu="{{ $task->id }}" @click.stop>
    @if ($mayMove)
        <details class="group/menu" @if ($layout === 'board') @toggle="if ($el.open) $el.querySelector('[role=menu]').scrollIntoView({ block: 'nearest', inline: 'nearest' })" @endif>
            <summary class="inline-flex h-8 cursor-pointer list-none items-center gap-1 rounded-lg border border-outline-variant/30 bg-surface-container px-2 text-xs text-on-surface hover:bg-surface-container-high focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary"
                aria-label="Change status of {{ $task->title }}">
                <span class="material-symbols-outlined text-[16px]">swap_horiz</span>
                <span data-status-label="{{ $task->id }}">{{ $task->status->label() }}</span>
            </summary>
            <div class="absolute {{ $layout === 'board' ? 'left-0' : 'right-0' }} z-20 mt-1 w-44 space-y-0.5 rounded-lg border border-outline-variant/30 bg-surface-container-high p-1 shadow-xl" role="menu">
                @foreach (\App\Enums\TaskStatus::cases() as $option)
                    <form method="POST" action="{{ $action }}" data-status-form data-status-value="{{ $option->value }}" data-task-id="{{ $task->id }}">
                        @csrf
                        @method('PATCH')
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
