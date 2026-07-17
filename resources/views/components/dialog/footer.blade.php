@props([
    'class' => '',
])

   
<div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline/10 bg-background shrink-0 {{ $class }}">
    {{ $slot }}
</div>