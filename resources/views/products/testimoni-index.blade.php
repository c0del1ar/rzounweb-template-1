@extends('master')

@section('title', 'Product Testimonis')
@section('description', 'Beberapa produk aplikasi web, desktop, dan CLI yang aku jual.')
@section('icon', asset('favicon.ico'))

@section('content')
    @include('layout.nav-bottom')
    <main class="mt-5 lg:-mt-2">
        <livewire:testimoni-list />
    </main>
@endsection
