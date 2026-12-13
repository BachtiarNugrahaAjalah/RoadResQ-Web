@php
    $navLinkBase = 'sidebar-nav-link group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-150';
    $navActive = 'bg-[#1C2541] text-white font-semibold ring-1 ring-[#5BC0DE]/45 shadow-xs';
    $navInactive = 'text-slate-300/90 hover:bg-[#1C2541]/60 hover:text-white';

    $initials = 'RQ';
    if ($authUser && $authUser->name) {
        $parts = preg_split('/\s+/', trim($authUser->name));
        $first = mb_strtoupper(mb_substr($parts[0] ?? 'R', 0, 1));
        $second = mb_strtoupper(mb_substr($parts[1] ?? ($parts[0] ?? 'Q'), isset($parts[1]) ? 0 : 1, 1));
        $initials = $first . $second;
    }
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#0B132B] via-[#121D38] to-[#0B132B] text-slate-200 border-r border-[#1C2541] flex flex-col transform -translate-x-full lg:translate-x-0 transition-all duration-200 ease-out select-none">

    {{-- Brand Header --}}
    <div class="h-16 px-4 border-b border-[#1C2541] flex items-center justify-between shrink-0">
        <a href="{{ route('home') }}" class="sidebar-brand-link flex items-center gap-3 min-w-0">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#F4D6B0] to-[#D97706] text-[#0B132B] shadow-sm shadow-[#D97706]/25">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/>
                </svg>
            </span>
            <div class="sidebar-brand-text leading-tight min-w-0">
                <span class="font-bold text-base text-white tracking-tight block truncate">RoadResQ Web</span>
                <span class="text-[11px] text-[#5BC0DE]/90 block truncate">Provinsi Lampung</span>
            </div>
        </a>

        <button type="button" id="sidebar-close-btn"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition cursor-pointer"
                aria-label="Tutup Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Quick CTA --}}
    @if(! $authUser)
        <div class="px-3 pt-4 pb-1 shrink-0">
            <a href="{{ route('register') }}" title="Buat Laporan"
               class="sidebar-cta-btn flex items-center justify-center gap-2 w-full px-3.5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold text-sm hover:bg-[#B45309] transition shadow-sm shadow-[#D97706]/25">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span class="sidebar-cta-text truncate">Buat Laporan</span>
            </a>
        </div>
    @elseif($authUser->isMasyarakat())
        <div class="px-3 pt-4 pb-1 shrink-0">
            <a href="{{ route('masyarakat.reports.create') }}" title="+ Buat Laporan Baru"
               class="sidebar-cta-btn flex items-center justify-center gap-2 w-full px-3.5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold text-sm hover:bg-[#B45309] transition shadow-sm shadow-[#D97706]/25">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span class="sidebar-cta-text truncate">+ Buat Laporan Baru</span>
            </a>
        </div>
    @endif

    {{-- Scrollable Grouped Navigation --}}
    <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-5" aria-label="Navigasi Utama">
        {{-- Group 1: Menu Umum --}}
        <div class="space-y-1">
            <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Menu Umum</p>

            <a href="{{ route('home') }}" title="Beranda"
               class="{{ $navLinkBase }} {{ request()->routeIs('home') ? $navActive : $navInactive }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('home') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                </svg>
                <span class="sidebar-label truncate">Beranda</span>
            </a>

            <a href="{{ route('public.reports.index') }}" title="Laporan Publik"
               class="{{ $navLinkBase }} {{ request()->routeIs('public.reports.*') ? $navActive : $navInactive }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('public.reports.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>
                </svg>
                <span class="sidebar-label truncate">Laporan Publik</span>
            </a>
        </div>

        @if($authUser)
            {{-- Group 2: Role Workspace --}}
            @if($authUser->isMasyarakat())
                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Masyarakat</p>

                    <a href="{{ route('masyarakat.dashboard') }}" title="Dashboard"
                       class="{{ $navLinkBase }} {{ request()->routeIs('masyarakat.dashboard') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('masyarakat.dashboard') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                        </svg>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>

                    <a href="{{ route('masyarakat.reports.create') }}" title="Buat Laporan"
                       class="{{ $navLinkBase }} {{ request()->routeIs('masyarakat.reports.create') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('masyarakat.reports.create') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="sidebar-label truncate">Buat Laporan</span>
                    </a>

                    <a href="{{ route('masyarakat.reports.index') }}" title="Laporan Saya"
                       class="{{ $navLinkBase }} {{ request()->routeIs('masyarakat.reports.index', 'masyarakat.reports.show') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('masyarakat.reports.index', 'masyarakat.reports.show') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                        </svg>
                        <span class="sidebar-label truncate">Laporan Saya</span>
                    </a>
                </div>
            @elseif($authUser->isDinas())
                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Operasional Dinas</p>

                    <a href="{{ route('dinas.dashboard') }}" title="Dashboard Dinas"
                       class="{{ $navLinkBase }} {{ request()->routeIs('dinas.dashboard') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dinas.dashboard') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                        </svg>
                        <span class="sidebar-label truncate">Dashboard Dinas</span>
                    </a>

                    <a href="{{ route('dinas.reports.index') }}" title="Kelola Laporan"
                       class="{{ $navLinkBase }} {{ request()->routeIs('dinas.reports.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dinas.reports.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z"/>
                        </svg>
                        <span class="sidebar-label truncate">Kelola Laporan</span>
                    </a>

                    <a href="{{ route('dinas.exports.index') }}" title="Rekap & Ekspor"
                       class="{{ $navLinkBase }} {{ request()->routeIs('dinas.exports.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dinas.exports.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        <span class="sidebar-label truncate">Rekap &amp; Ekspor</span>
                    </a>
                </div>
            @elseif($authUser->isPengawas())
                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Pengawas Lapangan</p>

                    <a href="{{ route('pengawas.dashboard') }}" title="Dashboard Pengawas"
                       class="{{ $navLinkBase }} {{ request()->routeIs('pengawas.dashboard') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('pengawas.dashboard') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                        </svg>
                        <span class="sidebar-label truncate">Dashboard Pengawas</span>
                    </a>

                    <a href="{{ route('pengawas.reports.index') }}" title="Tugas Saya"
                       class="{{ $navLinkBase }} {{ request()->routeIs('pengawas.reports.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('pengawas.reports.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75"/>
                        </svg>
                        <span class="sidebar-label truncate">Tugas Saya</span>
                    </a>

                    <a href="{{ route('pengawas.exports.index') }}" title="Ekspor Tugas"
                       class="{{ $navLinkBase }} {{ request()->routeIs('pengawas.exports.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('pengawas.exports.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        <span class="sidebar-label truncate">Ekspor Tugas</span>
                    </a>
                </div>
            @elseif($authUser->isSuperAdmin())
                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Manajemen Utama</p>

                    <a href="{{ route('admin.dashboard') }}" title="Agregat Sistem"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                        </svg>
                        <span class="sidebar-label truncate">Agregat Sistem</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" title="Pengguna"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span class="sidebar-label truncate">Pengguna</span>
                    </a>

                    <a href="{{ route('admin.regions.index') }}" title="Wilayah Lampung"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.regions.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.regions.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <span class="sidebar-label truncate">Wilayah Lampung</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" title="Kategori"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.categories.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                        </svg>
                        <span class="sidebar-label truncate">Kategori</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Arsip &amp; Sistem</p>

                    <a href="{{ route('admin.archives.index') }}" title="Arsip Laporan"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.archives.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.archives.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        <span class="sidebar-label truncate">Arsip Laporan</span>
                    </a>

                    <a href="{{ route('admin.email-logs.index') }}" title="Log Email"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.email-logs.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.email-logs.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <span class="sidebar-label truncate">Log Email</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}" title="Konfigurasi"
                       class="{{ $navLinkBase }} {{ request()->routeIs('admin.settings.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="sidebar-label truncate">Konfigurasi</span>
                    </a>
                </div>
            @endif

            @if(! $authUser->isSuperAdmin())
                {{-- Group 3: Akun --}}
                <div class="space-y-1">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#5BC0DE]/65">Akun</p>

                    <a href="{{ route('notifications.index') }}" title="Notifikasi"
                       class="{{ $navLinkBase }} {{ request()->routeIs('notifications.*') ? $navActive : $navInactive }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('notifications.*') ? 'text-[#5BC0DE]' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        <span class="sidebar-label flex-1 truncate">Notifikasi</span>
                        @if($unreadCount > 0)
                            <span class="sidebar-badge-count ml-auto inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                </div>
            @endif
        @endif
    </nav>

    {{-- Sidebar Footer --}}
    <div class="p-3 border-t border-[#1C2541] bg-[#0B132B]/95 shrink-0 space-y-2">
        @if($authUser)
            <a href="{{ route('profile.show') }}" title="{{ $authUser->name }} ({{ $authUser->role->label() }})"
               class="sidebar-user-card flex items-center gap-2.5 p-2 rounded-xl bg-[#1C2541]/70 border border-[#3A506B]/50 hover:bg-[#1C2541] transition">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#F4D6B0]/25 to-[#D97706]/30 text-[#F4D6B0] border border-[#F4D6B0]/40 text-xs font-bold">
                    {{ $initials }}
                </span>
                <div class="sidebar-user-meta min-w-0 leading-tight">
                    <span class="block text-xs font-semibold text-white truncate">{{ $authUser->name }}</span>
                    <span class="block text-[11px] text-[#5BC0DE]/85 truncate">
                        {{ $authUser->role->label() }}
                        @if($authUser->isPengawas() && $authUser->district)
                            &bull; Kec. {{ $authUser->district->name }}
                        @endif
                    </span>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar"
                        class="sidebar-footer-btn w-full flex items-center gap-2.5 px-3 py-2 rounded-xl border border-[#3A506B]/70 text-slate-300 hover:bg-rose-500/15 hover:text-rose-200 hover:border-rose-500/30 text-xs font-medium transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    <span class="sidebar-label truncate">Keluar</span>
                </button>
            </form>
        @else
            <div class="space-y-1.5">
                <a href="{{ route('login') }}" title="Masuk"
                   class="sidebar-footer-btn w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl border border-[#3A506B]/70 text-slate-200 hover:bg-[#1C2541] hover:text-white text-xs font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    <span class="sidebar-label">Masuk</span>
                </a>
                <a href="{{ route('register') }}" title="Daftar"
                   class="sidebar-footer-btn w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-[#D97706] text-white hover:bg-[#B45309] text-xs font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                    </svg>
                    <span class="sidebar-label">Daftar Akun</span>
                </a>
            </div>
        @endif
    </div>
</aside>
