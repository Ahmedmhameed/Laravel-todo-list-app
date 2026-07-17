@props([
    'class' => '',
])

<div class="glass-card rounded-xl {{ $class }}">
    {{ $slot }}
</div>
