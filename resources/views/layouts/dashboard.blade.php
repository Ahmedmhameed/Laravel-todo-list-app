@extends('layouts.app')

@section('content')
    <x-navigation.sidebar :active="$active ?? null" />
    <x-navigation.navbar />

    @yield('page')
@endsection