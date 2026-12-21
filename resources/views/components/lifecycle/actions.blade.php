{{--
Archive / Restore (P2-16, Q24, Q27)
===================================
One button for a team or a project: Archive on an active item, Restore once it is archived
(on its own or through its team). Both go through the policy, so a user without the right sees
the same button disabled with the reason (Q26).
--}}
@props(['model', 'variant' => 'secondary', 'size' => 'sm', 'wrapperClass' => '', 'class' => ''])

@php
    $kind = $model instanceof \App\Models\Team ? 'team' : 'project';
    $routes = $kind === 'team' ? 'teams' : 'projects';
@endphp

@if ($model->isArchived())
    <form method="POST" action="{{ route($routes.'.restore', $model) }}" class="contents">
        @csrf
        <x-ability-button ability="restore" :model="$model" type="submit" icon="unarchive" :variant="$variant" :size="$size"
            :wrapperClass="$wrapperClass" :class="$class" id="restore-{{ $kind }}-{{ $model->id }}">Restore</x-ability-button>
    </form>
@else
    <form method="POST" action="{{ route($routes.'.archive', $model) }}" class="contents">
        @csrf
        <x-ability-button ability="archive" :model="$model" type="submit" icon="archive" :variant="$variant" :size="$size"
            :wrapperClass="$wrapperClass" :class="$class" id="archive-{{ $kind }}-{{ $model->id }}">Archive</x-ability-button>
    </form>
@endif
