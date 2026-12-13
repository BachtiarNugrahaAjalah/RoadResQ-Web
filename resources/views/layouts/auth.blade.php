<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RoadResQ Web — Provinsi Lampung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-white text-slate-900 font-sans antialiased">
    <div class="min-h-screen w-full grid lg:grid-cols-2">
        {{-- Left Full-Bleed Visual Panel with Dark Navy Overlay --}}
        <section class="hidden lg:flex relative flex-col justify-between overflow-hidden bg-[#0B132B] p-10 xl:p-12">
            {{-- Background Visual --}}
            <img src="{{ asset('images/auth-lampung-road-blue.jpg') }}"
                 alt="Infrastruktur Provinsi Lampung"
                 class="absolute inset-0 w-full h-full object-cover object-center">

            {{-- Deep Navy-Blue Gradient Overlay matching Landing Page --}}
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B132B]/95 via-[#1C2541]/45 to-[#0B132B]/35"></div>
            <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-[#5BC0DE]/10 blur-3xl"></div>

            {{-- Top-Left Back Pill --}}
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0B132B]/45 hover:bg-[#0B132B]/70 backdrop-blur-md border border-white/25 text-white text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            {{-- Bottom-Left Editorial Copy & Feature Pills --}}
            <div class="relative z-10 max-w-xl space-y-5">
                <h2 class="text-3xl xl:text-[2.4rem] font-extrabold text-white leading-[1.18] tracking-tight">
                    @yield('auth_headline')
                </h2>

                <p class="font-secondary text-sm xl:text-base text-slate-200/90 leading-relaxed max-w-lg">
                    @yield('auth_description')
                </p>

                <div class="flex flex-wrap gap-2.5 pt-1">
                    @hasSection('auth_pills')
                        @yield('auth_pills')
                    @else
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#0B132B]/60 backdrop-blur-md border border-white/20 text-xs sm:text-[13px] font-medium text-white">
                            <svg class="w-4 h-4 text-[#5BC0DE] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            <span>Privasi pelapor aman</span>
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#0B132B]/60 backdrop-blur-md border border-white/20 text-xs sm:text-[13px] font-medium text-white">
                            <svg class="w-4 h-4 text-[#F4D6B0] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Verifikasi dinas terkait</span>
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#0B132B]/60 backdrop-blur-md border border-white/20 text-xs sm:text-[13px] font-medium text-white">
                            <svg class="w-4 h-4 text-[#D97706] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Pantau progres real-time</span>
                        </span>
                    @endif
                </div>
            </div>
        </section>

        {{-- Right Clean White Form Panel --}}
        <main class="flex flex-col justify-center items-center px-6 sm:px-12 lg:px-16 py-10 sm:py-12 bg-white">
            <div class="w-full max-w-[420px]">
                {{-- Mobile-Only Back Link --}}
                <div class="lg:hidden mb-8">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-[#1C2541] text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                        </svg>
                        <span>Kembali</span>
                    </a>
                </div>

                @include('components.flash-messages')
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>

