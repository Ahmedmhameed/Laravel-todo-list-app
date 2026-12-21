{{--
Hard delete control (P2-16, Q24, G8)
====================================
Opens the counted delete dialog. Only an archived item can be deleted, so on an active one it is
disabled with "Archive it first", and the reason links to the archive button.
--}}
@props(['model', 'iconOnly' => false, 'variant' => 'danger-ghost', 'size' => 'sm', 'wrapperClass' => '', 'class' => ''])

@php
    $kind = $model instanceof \App\Models\Team ? 'team' : 'project';
    $payload = json_encode(['id' => $model->id, 'name' => $model->name]);
@endphp

<x-ability-button ability="delete" :model="$model" icon="delete" :variant="$variant" :size="$size" :iconOnly="$iconOnly"
    :wrapperClass="$wrapperClass" :class="$class" reasonHref="#archive-{{ $kind }}-{{ $model->id }}"
    @click="$dispatch('counted-delete', {{ $payload }})">{{ $iconOnly ? 'Delete '.$kind : 'Delete '.ucfirst($kind) }}</x-ability-button>
