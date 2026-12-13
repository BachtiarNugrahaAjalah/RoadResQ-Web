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
<body class="min-h-screen bg-surface text-slate-900 font-sans antialiased flex flex-col">
    @php
        $authUser = auth()->user();
    @endphp

    {{-- Minimal Public Top Bar (Brand + Auth Actions Only) --}}
    <header class="sticky top-0 z-30 bg-[#0B132B]/95 backdrop-blur-md border-b border-[#3A506B]/40 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#F4D6B0] to-[#D97706] text-[#0B132B] shadow-md shadow-[#D97706]/25 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="font-bold text-base sm:text-lg text-white tracking-tight block">RoadResQ Web</span>
                    <span class="text-[11px] font-medium text-[#5BC0DE] block">Provinsi Lampung</span>
                </div>
            </a>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                @auth
                    <a href="{{ route($authUser->dashboardRoute()) }}"
                       class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2 rounded-xl bg-[#D97706] hover:bg-[#B45309] text-white text-xs sm:text-sm font-semibold transition shadow-sm shadow-[#D97706]/25">
                        Dashboard Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 sm:px-3.5 py-2 rounded-xl border border-[#3A506B] text-slate-200 hover:bg-[#1C2541] hover:text-white text-xs sm:text-sm font-medium transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex px-3.5 sm:px-4 py-2 rounded-xl text-slate-200 hover:text-[#5BC0DE] hover:bg-[#1C2541]/60 text-xs sm:text-sm font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-[#D97706] hover:bg-[#B45309] text-white text-xs sm:text-sm font-semibold transition shadow-sm shadow-[#D97706]/25">
                        Daftar / Lapor
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Optional Full-Bleed Hero --}}
    @yield('hero')

    {{-- Main Container --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        @include('components.flash-messages')
        @yield('content')
    </main>

    {{-- Rich Dark Footer --}}
    <footer class="bg-[#0B132B] text-slate-300 border-t border-[#1C2541] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-5 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#F4D6B0] to-[#D97706] text-[#0B132B] font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-bold text-white text-base block">RoadResQ Web</span>
                        <span class="text-xs text-[#5BC0DE] block">Provinsi Lampung</span>
                    </div>
                </div>
                <p class="font-secondary text-xs text-slate-400 leading-relaxed max-w-sm">
                    Platform pelaporan dan pemantauan kerusakan infrastruktur publik di seluruh Kabupaten/Kota dan Kecamatan di Provinsi Lampung.
                </p>
            </div>

            <div class="md:col-span-3 space-y-2 text-xs">
                <p class="font-semibold text-white uppercase tracking-wider text-[11px]">Navigasi</p>
                <ul class="space-y-1.5 text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-[#5BC0DE] transition">Beranda</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-[#5BC0DE] transition">Cara Kerja</a></li>
                    <li><a href="{{ route('public.reports.index') }}" class="hover:text-[#5BC0DE] transition">Laporan Publik Terverifikasi</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-2 text-xs">
                <p class="font-semibold text-white uppercase tracking-wider text-[11px]">Akses Akun &amp; Teknologi Peta</p>
                <ul class="space-y-1.5 text-slate-400">
                    @auth
                        <li><a href="{{ route($authUser->dashboardRoute()) }}" class="text-[#F4D6B0] hover:text-white transition">Buka Dashboard Saya &rarr;</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-[#5BC0DE] transition">Masuk ke Akun</a></li>
                        <li><a href="{{ route('register') }}" class="text-[#F4D6B0] hover:text-white transition">Registrasi Akun Masyarakat</a></li>
                    @endauth
                    <li class="pt-2 text-slate-500">Peta: Leaflet &amp; OpenStreetMap &bull; Geocoding: Nominatim</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[#1C2541] py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} <strong class="text-slate-300">RoadResQ Web</strong> — Sistem Pelaporan &amp; Monitoring Infrastruktur Publik Provinsi Lampung.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
