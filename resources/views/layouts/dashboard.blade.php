@extends('layouts.app')

@section('content')
    <x-navigation.sidebar :active="$active ?? null" />
    <x-navigation.navbar :project="$project ?? null" />

    <x-ui.flash />

    @yield('page')
@endsection