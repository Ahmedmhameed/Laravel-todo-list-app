@props(['task'])
{{--
Subtasks of one task (P2-09, F11, G17), a fragment the details dialog loads. Direct subtasks
with their status, assignee and due date, nested ones indented, up to the three-level limit.
A row opens the same details dialog (its `data-task` is the dialog payload), so edit, tick and
delete follow the normal rules. The add button is an ability button on `addSubtask`.
--}}
@php
    $viewer = auth()->user();
    $rows = collect();
    $walk = function (\App\Models\Task $parent, int $level) use (&$walk, &$rows): void {
        if ($level > \App\Models\Task::MAX_DEPTH) {
            return;
        }

        $parent->subtasks()->with(['assignees', 'project', 'labels', 'category'])->orderBy('id')->get()->each(function (\App\Models\Task $child) use (&$walk, &$rows, $level): void {
            $rows->push([$child, $level]);
            $walk($child, $level + 1);
        });
    };
    $walk($task, $task->depth() + 1);
@endphp

<div data-subtasks-of="{{ $task->id }}" class="space-y-sm">
    @forelse ($rows as [$child, $level])
        <div class="flex cursor-pointer items-center gap-sm rounded-lg border border-outline-variant/20 bg-surface-container px-sm py-xs text-sm hover:bg-surface-container-high"
            style="margin-left: {{ ($level - $task->depth() - 1) * 1.5 }}rem"
            data-subtask="{{ $child->id }}" data-subtask-level="{{ $level }}"
            data-task="{{ json_encode($child->dialogPayload($viewer)) }}" tabindex="0" @click="openDetails($el)" @keydown.enter.self="openDetails($el)">
            <span class="min-w-0 flex-1 truncate {{ $child->status === \App\Enums\TaskStatus::Completed ? 'line-through opacity-60' : '' }} text-on-surface">{{ $child->title }}</span>
            <span class="shrink-0 text-xs text-on-surface-variant">{{ $child->status->label() }}</span>
            <span class="shrink-0 text-xs text-on-surface-variant">{{ $child->assignees->first()?->name ?? 'Unassigned' }}</span>
            <span class="shrink-0 text-xs text-on-surface-variant">{{ \App\Services\Display::date($child->due_date) ?? 'No due date' }}</span>
        </div>
    @empty
        <p class="text-sm text-on-surface-variant" data-no-subtasks>No subtasks yet.</p>
    @endforelse

    <form method="POST" action="{{ route('tasks.subtasks.store', $task) }}" class="flex flex-wrap items-start gap-xs" data-subtask-form>
        @csrf
        <input type="text" name="title" required maxlength="255" placeholder="Add a subtask" aria-label="New subtask title"
            class="min-w-0 flex-1 rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface max-md:min-w-[200px] max-md:basis-full" />
        <input type="date" name="due_date" aria-label="Due date of the new subtask"
            class="rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface" />
        <x-ability-button ability="addSubtask" :model="$task" type="submit" icon="add" variant="secondary">Add subtask</x-ability-button>
    </form>
</div>
