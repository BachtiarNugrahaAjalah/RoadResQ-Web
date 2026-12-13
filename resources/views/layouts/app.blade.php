<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RoadResQ Web — Provinsi Lampung')</title>
    <script>
        try {
            if (localStorage.getItem('roadresq_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-surface text-slate-900 font-sans antialiased">
    @php
        $authUser = auth()->user();
        $unreadCount = $authUser ? $authUser->unreadAppNotificationsCount() : 0;
    @endphp

    @include('layouts.partials.sidebar')

    <div id="sidebar-backdrop"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-[2px] hidden lg:hidden"
         aria-hidden="true"></div>

    <div id="app-shell" class="min-h-screen flex flex-col lg:pl-64 transition-[padding] duration-200 ease-out">
        @include('layouts.partials.topbar')

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            @include('components.flash-messages')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
