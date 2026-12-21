@props(['task'])
{{-- Coloured chips for a task's category and labels (P2-07, G15). Needs `labels` and `category` loaded. --}}
@foreach ($task->labels as $label)
    <span data-label-chip="{{ $label->id }}" class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium text-on-surface"
        style="background-color: {{ $label->color }}33; border: 1px solid {{ $label->color }}">{{ $label->name }}</span>
@endforeach
@if ($task->category)
    <span data-category-chip="{{ $task->category->id }}" class="inline-flex items-center gap-1 rounded px-2 py-0.5 text-[11px] text-on-surface-variant"
        style="border: 1px dashed {{ $task->category->color }}">{{ $task->category->name }}</span>
@endif
