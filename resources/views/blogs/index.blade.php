@extends('master')

@section('title', $headline)
@section('description', $hdesc)

@section('content')
    @include('layout.nav-bottom')
    <main class="mt-20 md:mt-10 lg:mt-0">
        <livewire:blog-list :hl="$hl" />
    </main
@endsection
