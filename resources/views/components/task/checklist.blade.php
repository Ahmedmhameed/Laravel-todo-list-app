@props(['task'])
{{--
Checklist of one task (P2-06, F15, G14), a fragment the details dialog loads. Ticking is an
ability button on `updateProgress`; add, edit, delete and move are ability buttons on `update`,
so a denied action shows its reason. Items are not subtasks.
--}}
@php
    $items = $task->checklist()->get();
    $summary = app(\App\Services\ProgressService::class)->forTask($task);
    $storeUrl = route('tasks.checklist.store', $task);
@endphp

<div data-checklist-of="{{ $task->id }}" class="space-y-sm">
    @if ($items->isNotEmpty())
        @php $done = $items->where('completed', true)->count(); @endphp
        <p class="text-xs text-on-surface-variant">{{ $done }} of {{ $items->count() }} done ·
            @if ($summary['source'] === 'subtasks')
                Progress follows the subtasks ({{ $summary['percent'] }}%), not the checklist
            @else
                Progress follows the checklist ({{ $summary['percent'] }}%)
            @endif
        </p>
    @endif

    @foreach ($items as $item)
        <div class="space-y-xs" data-checklist-item="{{ $item->id }}">
            <div class="flex flex-wrap items-center gap-xs">
                <form method="POST" action="{{ route('tasks.checklist.toggle', [$task, $item]) }}">
                    @csrf
                    <input type="hidden" name="completed" value="{{ $item->completed ? 0 : 1 }}" />
                    <x-ability-button ability="updateProgress" :model="$task" type="submit" variant="ghost" iconOnly
                        :icon="$item->completed ? 'check_box' : 'check_box_outline_blank'" :targetOverride="'item:'.$item->id">{{ $item->completed ? 'Mark not done' : 'Mark done' }}</x-ability-button>
                </form>
                <span class="flex-1 text-sm text-on-surface {{ $item->completed ? 'line-through opacity-60' : '' }}">{{ $item->title }}</span>
                <x-ability-button ability="update" :model="$task" iconOnly icon="arrow_upward" variant="ghost" :targetOverride="'item-up:'.$item->id"
                    onclick="document.getElementById('checklist-up-{{ $item->id }}').requestSubmit()">Move up</x-ability-button>
                <x-ability-button ability="update" :model="$task" iconOnly icon="arrow_downward" variant="ghost" :targetOverride="'item-down:'.$item->id"
                    onclick="document.getElementById('checklist-down-{{ $item->id }}').requestSubmit()">Move down</x-ability-button>
                <x-ability-button ability="update" :model="$task" iconOnly icon="edit" variant="ghost" :targetOverride="'item-edit:'.$item->id"
                    onclick="document.getElementById('checklist-edit-{{ $item->id }}').classList.toggle('hidden')">Edit item</x-ability-button>
                <form method="POST" action="{{ route('tasks.checklist.destroy', [$task, $item]) }}">
                    @csrf
                    @method('DELETE')
                    <x-ability-button ability="update" :model="$task" type="submit" iconOnly icon="delete" variant="ghost" :targetOverride="'item-delete:'.$item->id">Delete item</x-ability-button>
                </form>
            </div>

            @foreach (['up', 'down'] as $direction)
                <form method="POST" action="{{ route('tasks.checklist.move', [$task, $item]) }}" id="checklist-{{ $direction }}-{{ $item->id }}" class="hidden">
                    @csrf
                    <input type="hidden" name="direction" value="{{ $direction }}" />
                </form>
            @endforeach

            <form method="POST" action="{{ route('tasks.checklist.update', [$task, $item]) }}" id="checklist-edit-{{ $item->id }}" class="hidden flex gap-xs">
                @csrf
                @method('PATCH')
                <input type="text" name="title" value="{{ $item->title }}" required maxlength="255" aria-label="Item title"
                    class="flex-1 rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface" />
                <x-ui.button type="submit" variant="secondary" size="sm">Save</x-ui.button>
            </form>
        </div>
    @endforeach

    <form method="POST" action="{{ $storeUrl }}" class="flex items-start gap-xs" data-checklist-form>
        @csrf
        <input type="text" name="title" required maxlength="255" placeholder="Add a checklist item" aria-label="New checklist item"
            class="flex-1 rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface" />
        <x-ability-button ability="update" :model="$task" type="submit" icon="add" variant="secondary">Add item</x-ability-button>
    </form>
</div>
