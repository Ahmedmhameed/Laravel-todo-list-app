{{-- A user's avatar, or their initials without one (G35). --}}
@props(['user', 'size' => 'md', 'class' => ''])

<x-ui.avatar :src="$user->avatarUrl()" :alt="$user->name" :fallback="$user->initials()" :size="$size" :class="$class" />
