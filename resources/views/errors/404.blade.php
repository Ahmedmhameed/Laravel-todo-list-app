@extends('layouts.app')

@section('title', 'Page not found | Apex Task')

@section('content')
    <x-error-page status="404" heading="Page not found">There is nothing at this address, or you do not have access to it.</x-error-page>
@endsection
