{{--
One event (P2-13, G22), loaded into the calendar dialog. Save and Delete are ability buttons on
EventPolicy, so a denied action shows its reason and the fields are read-only. Where the event
belongs cannot be changed.
--}}
@php
    $canEdit = auth()->user()->can('update', $event);
    $field = 'w-full h-10 rounded-lg bg-surface-variant border border-outline/50 px-3 text-sm text-on-surface disabled:opacity-60';
@endphp

<div data-event-details="{{ $event->id }}" class="space-y-md">
    <p class="text-sm text-on-surface-variant">
        {{ $event->isPersonal() ? 'Personal event' : ($event->project?->name ? $event->team?->name.' · '.$event->project->name : $event->team?->name) }}
        · by {{ $event->creator?->name }}
    </p>

    <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-sm">
        @csrf
        @method('PATCH')
        <fieldset class="space-y-sm" @disabled(! $canEdit)>
            <input type="text" name="title" value="{{ $event->title }}" required maxlength="255" aria-label="Title" class="{{ $field }}" />
            <textarea name="description" rows="3" maxlength="5000" aria-label="Description" class="{{ $field }} h-auto py-2">{{ $event->description }}</textarea>
            <label class="flex items-center gap-xs text-sm text-on-surface-variant">
                <input type="checkbox" name="all_day" value="1" @checked($event->all_day) /> All day
            </label>
            <div class="grid grid-cols-2 gap-sm">
                <input type="date" name="start_date" value="{{ $event->localStart()->format('Y-m-d') }}" required aria-label="Start date" class="{{ $field }}" />
                <input type="time" name="start_time" value="{{ $event->localStart()->format('H:i') }}" aria-label="Start time" class="{{ $field }}" />
                <input type="date" name="end_date" value="{{ $event->localEnd()->format('Y-m-d') }}" required aria-label="End date" class="{{ $field }}" />
                <input type="time" name="end_time" value="{{ $event->localEnd()->format('H:i') }}" aria-label="End time" class="{{ $field }}" />
            </div>
        </fieldset>
        <x-ability-button ability="update" :model="$event" type="submit" icon="save" variant="primary">Save</x-ability-button>
    </form>

    <form method="POST" action="{{ route('events.destroy', $event) }}">
        @csrf
        @method('DELETE')
        <x-ability-button ability="delete" :model="$event" type="submit" icon="delete" variant="danger-ghost">Delete</x-ability-button>
    </form>
</div>
