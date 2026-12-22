{{--
The options of a task dialog's Project select (G41). A project the user cannot add tasks to
is listed but disabled, with the reason in its label. In the edit dialog the task's current
project stays enabled, so it is still sent and kept.
--}}
@props(['projects', 'mode', 'selected' => null])

<option value="">Independent</option>
@foreach ($projects as $projectOption)
    @php $allowed = auth()->user()->can('createTask', $projectOption); @endphp
    <option value="{{ $projectOption->id }}" @selected((int) $selected === $projectOption->id)
        @if (! $allowed && $mode === 'edit') :disabled="editTask.project_id != {{ $projectOption->id }}" @elseif (! $allowed) disabled @endif>{{ $projectOption->name }}@unless ($allowed) ({{ $projectOption->isArchived() ? 'archived' : 'read-only' }})@endunless</option>
@endforeach
