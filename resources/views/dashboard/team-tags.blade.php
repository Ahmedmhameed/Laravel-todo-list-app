@extends('layouts.dashboard')

@section('title', 'Labels and categories | '.$team->name.' | Apex Task')

@php $active = 'teams'; @endphp

{{--
Labels and categories of a team (P2-07, G15, Q9). Everyone in the team sees them; owners and
admins create, rename, recolour and delete. Every write control is an ability button on
TeamPolicy::manageTags, so a member or viewer sees the reason.
--}}
@section('page')
    @php
        $groups = [
            ['key' => 'label', 'plural' => 'labels', 'title' => 'Labels', 'items' => $labels, 'store' => route('teams.labels.store', $team), 'empty' => 'No labels yet.'],
            ['key' => 'category', 'plural' => 'categories', 'title' => 'Categories', 'items' => $categories, 'store' => route('teams.categories.store', $team), 'empty' => 'No categories yet.'],
        ];
        $field = 'h-9 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface focus:outline-none focus:ring-1 focus:ring-primary';
    @endphp

    <main class="md:ml-[240px] mt-16 min-h-screen overflow-y-auto custom-scrollbar bg-background pb-xl" data-team-tags-page="{{ $team->id }}">
        <x-lifecycle.panel :model="$team" />

        <section class="px-gutter pt-md">
            <a href="{{ route('teams.show', $team) }}" class="text-label-md text-on-surface-variant hover:text-on-surface">&larr; {{ $team->name }}</a>
            <h1 class="mt-1 font-headline-lg text-headline-lg font-extrabold text-on-surface">Labels and categories</h1>
            <p class="text-body-md text-on-surface-variant">Shared by everyone in {{ $team->name }}. Owners and admins manage them. A task takes one category and any labels from its own team.</p>
        </section>

        <div class="mt-lg grid grid-cols-1 gap-gutter px-gutter lg:grid-cols-2">
            @foreach ($groups as $group)
                @php $key = $group['key']; $plural = $group['plural']; @endphp
                <section class="space-y-md rounded-2xl border border-outline-variant/20 bg-surface-container-low p-lg" data-tag-group="{{ $key }}">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $group['title'] }} <span class="font-normal text-on-surface-variant">({{ $group['items']->count() }})</span></h2>

                    @forelse ($group['items'] as $item)
                        <form method="POST" action="{{ route('teams.'.$plural.'.update', [$team, $item]) }}" class="flex flex-wrap items-center gap-xs" data-tag-row="{{ $key }}-{{ $item->id }}">
                            @csrf
                            @method('PATCH')
                            <input type="color" name="color" value="{{ $item->color }}" aria-label="Colour of {{ $item->name }}" class="h-9 w-10 rounded border border-outline-variant/30 bg-transparent" />
                            <input type="text" name="name" value="{{ $item->name }}" required maxlength="50" aria-label="Name of {{ $item->name }}" class="{{ $field }} flex-1" />
                            <span class="sr-only">{{ $item->color }}</span>
                            <x-ability-button ability="manageTags" :model="$team" type="submit" icon="save" variant="secondary" :targetOverride="$key.'-save:'.$item->id">Save</x-ability-button>
                            <x-ability-button ability="manageTags" :model="$team" icon="delete" variant="ghost" :targetOverride="$key.'-delete:'.$item->id"
                                onclick="document.getElementById('{{ $key }}-delete-{{ $item->id }}').requestSubmit()">Delete</x-ability-button>
                        </form>
                        <form method="POST" action="{{ route('teams.'.$plural.'.destroy', [$team, $item]) }}" id="{{ $key }}-delete-{{ $item->id }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <p class="text-sm text-on-surface-variant">{{ $group['empty'] }}</p>
                    @endforelse

                    <form method="POST" action="{{ $group['store'] }}" class="flex flex-wrap items-center gap-xs border-t border-outline-variant/20 pt-md" data-tag-create="{{ $key }}">
                        @csrf
                        <input type="color" name="color" value="#6366f1" aria-label="Colour of the new {{ $key }}" class="h-9 w-10 rounded border border-outline-variant/30 bg-transparent" />
                        <input type="text" name="name" required maxlength="50" placeholder="New {{ $key }}" aria-label="Name of the new {{ $key }}" class="{{ $field }} flex-1" />
                        <x-ability-button ability="manageTags" :model="$team" type="submit" icon="add" variant="primary" :targetOverride="$key.'-create:'.$team->id">Add {{ $key }}</x-ability-button>
                    </form>
                    @error('name')<p class="text-sm text-error">{{ $message }}</p>@enderror
                    @error('color')<p class="text-sm text-error">{{ $message }}</p>@enderror
                </section>
            @endforeach
        </div>
    </main>
@endsection
