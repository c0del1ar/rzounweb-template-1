<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $webSettings->where('key', 'site_title')->first()->value }} - @yield('title')</title>
    <meta name="description" content="@yield('description', 'Welcome to our website! Here you can find the best products and services')">

    <link rel="icon" href="{{ \App\Http\Controllers\CoreController::getImageUrl($webSettings->where('key', 'site_logo')->first()->value) }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{\App\Http\Controllers\CoreController::getImageUrl($webSettings->where('key', 'site_logo')->first()->value) }}" type="image/x-icon">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="var(--color-primary-500)">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @livewireStyles
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/rendermodel.js'])
    @else
        <link rel="preload" as="style" href="{{ asset('css/app.css') }}" onload="this.rel='stylesheet'">
        <link rel="preload" as="style" href="{{ asset('css/app2.css') }}" onload="this.rel='stylesheet'">
        <link rel="preload" as="style" href="{{ asset('css/hljs.css') }}" onload="this.rel='stylesheet'">
        <link rel="modulepreload" href="{{ asset('js/app2.js') }}">
        <script defer src="{{ asset('js/app2.js') }}" type="module"></script>
        <script defer src="{{ asset('js/rendermodel.js') }}" type="module"></script>
    @endif
</head>

<body class="font-sans dark:bg-slate-950 bg-slate-50 pr-[5px]" data-audio-notify="{{ asset('audio/notify.mp3') }}">
    @include('layout.preloader')
    @include('layout.header')
    <livewire:modal-search />

    @yield('content')
    <!-- Footer -->
    @include('layout.footer')
    <!-- End Footer -->
    @include('layout.quick-access')

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('modalshare', false)
        })
    </script>
    @stack('scripts')
    @livewireScripts
</body>

</html>
