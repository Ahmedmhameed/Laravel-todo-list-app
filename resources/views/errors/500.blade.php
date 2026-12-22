@extends('layouts.app')

@section('title', 'Something went wrong | Apex Task')

@section('content')
    <x-error-page status="500" heading="Something went wrong">The error was recorded. Try again in a moment.</x-error-page>
@endsection
