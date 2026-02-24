@extends('master')

@section('title', 'App Products')
@section('description', 'Our Tools suitable for you')
@section('icon', asset('favicon.ico'))

@section('content')
    @include('layout.nav-bottom')
    <main class="mt-5 lg:-mt-2">
        <livewire:product-list />
    </main>
@endsection
