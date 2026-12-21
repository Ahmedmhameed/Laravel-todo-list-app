@props(['task'])
@if (($task->subtasks_count ?? 0) > 0)
    <span class="inline-flex items-center gap-1 text-[11px] text-on-surface-variant" data-task-subtask-count="{{ $task->subtasks_count }}">
        <span class="material-symbols-outlined text-[14px]">account_tree</span>{{ $task->subtasks_count }} {{ \Illuminate\Support\Str::plural('subtask', $task->subtasks_count) }}</span>
@endif
