@extends('layouts.app')

@section('title', 'This page expired | Apex Task')

@section('content')
    <x-error-page status="419" heading="This page expired">The form was open too long. Go back, reload the page and try again.</x-error-page>
@endsection
