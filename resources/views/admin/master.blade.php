<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Admin Page')">
    <meta name="keywords" content="keyword1, keyword2, keyword3">
    <meta name="author" content="Author Name">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @yield('addon_style')
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @else
        <link rel="preload" as="style" href="{{ asset('css/admin.css') }}" onload="this.rel='stylesheet'">
        <link rel="preload" as="style" href="{{ asset('css/admin2.css') }}" onload="this.rel='stylesheet'">
        <script defer src="{{ asset('js/admin2.js') }}" type="module" defer></script>
    @endif
</head>

<body x-data="{ page: 'comingSoon', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }" x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'));
$watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))" :class="{ 'dark bg-gray-900': darkMode === true }">
    <!-- ===== Preloader Start ===== -->
    @include('admin.part.preloader')
    <!-- ===== Preloader End ===== -->
    @if (auth()->guard('admin')->check())
        <!-- ===== Page Wrapper Start ===== -->
        <div class="flex h-screen overflow-hidden">
            <!-- ===== Sidebar Start ===== -->
            @include('admin.part.sidebar')
            <!-- ===== Sidebar End ===== -->

            <!-- ===== Content Area Start ===== -->
            <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
                <!-- Small Device Overlay Start -->
                @include('admin.part.overlay')
                <!-- Small Device Overlay End -->

                <!-- ===== Header Start ===== -->
                @include('admin.part.header')
                <!-- ===== Header End ===== -->

                <div class="text-gray-700 dark:text-slate-200">
                    @yield('content')
                </div>
            </div>
        </div>
    @else
        <div class="text-gray-700 dark:text-slate-200">
            @yield('content')
        </div>
    @endif

    @stack('scripts')
</body>

</html>
