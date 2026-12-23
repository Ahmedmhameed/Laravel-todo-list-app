@extends('layouts.app')

@section('content')
    {{-- G44: below 768 px the sidebar is opened by the top bar's menu button. The backdrop takes
    the click outside, and covers the top bar while the menu is open. --}}
    <div class="contents" x-data="{ navOpen: false }" @keydown.escape.window="navOpen = false">
        <x-navigation.sidebar :active="$active ?? null" />
        <div data-nav-backdrop class="fixed inset-0 z-[45] bg-black/60 md:hidden" x-show="navOpen"
            @click="navOpen = false" style="display: none" aria-hidden="true"></div>
        <x-navigation.navbar :project="$project ?? null" />
    </div>

    <x-ui.flash />

    @yield('page')
@endsection