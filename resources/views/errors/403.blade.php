@extends('layouts.app')

@section('title', 'Not allowed | Apex Task')

@section('content')
    <x-error-page status="403" heading="Not allowed">You do not have permission to do this.</x-error-page>
@endsection
