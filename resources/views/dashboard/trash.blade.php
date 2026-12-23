@extends('layouts.dashboard')

@section('title', 'Trash | Apex Task')

@php $active = 'trash'; @endphp

@section('page')
    <main class="md:ml-[240px] pt-[64px] min-h-screen p-lg bg-background">
        <section class="max-w-[960px] mx-auto space-y-lg">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-2">Trash</h2>
                <p class="text-on-surface-variant font-body-md max-w-xl">Deleted tasks. Restoring a task brings back the
                    subtasks that were deleted with it. Subtasks deleted earlier stay in the trash.</p>
            </div>

            @if (session('status'))
                <p role="status" class="rounded-lg bg-primary/10 px-md py-sm text-sm text-primary">{{ session('status') }}</p>
            @endif

            <div class="space-y-sm">
                @forelse ($tasks as $task)
                    <div data-trash-task="{{ $task->id }}"
                        class="glass-panel p-4 rounded-xl flex items-start justify-between gap-md">
                        <div class="min-w-0 space-y-1">
                            <p class="font-body-lg text-on-surface font-medium truncate">{{ $task->title }}</p>
                            <p class="text-xs text-on-surface-variant">
                                {{ $task->project?->name ?? 'Independent task' }}
                                &middot; deleted <time title="{{ \App\Services\Display::format($task->deleted_at, 'M j, Y H:i') }}">{{ $task->deleted_at?->diffForHumans() }}</time>
                            </p>
                            @if (($restoredSubtasks[$task->id] ?? 0) > 0)
                                <p class="text-xs text-on-surface-variant" data-restores-subtasks="{{ $task->id }}:{{ $restoredSubtasks[$task->id] }}">
                                    Comes back with {{ $restoredSubtasks[$task->id] }}
                                    {{ \Illuminate\Support\Str::plural('subtask', $restoredSubtasks[$task->id]) }}.
                                </p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('tasks.restore', $task) }}" class="shrink-0">
                            @csrf
                            <x-ability-button ability="restore" :model="$task" type="submit" icon="restore_from_trash"
                                variant="secondary" id="restore-task-{{ $task->id }}">Restore</x-ability-button>
                        </form>
                    </div>
                @empty
                    <x-ui.empty-state icon="delete_sweep" title="Trash is empty"
                        description="Tasks you delete show up here until you restore them." />
                @endforelse
            </div>

            @if ($tasks->hasPages())
                {{ $tasks->links() }}
            @endif
        </section>
    </main>
@endsection
