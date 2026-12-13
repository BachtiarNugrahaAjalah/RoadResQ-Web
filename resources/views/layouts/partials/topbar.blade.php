@php
    $rawPageTitle = trim($__env->yieldContent('page_title'));
    if ($rawPageTitle === '') {
        $fullTitle = trim($__env->yieldContent('title', 'RoadResQ Web'));
        $parts = preg_split('/\s+[—-]\s+/u', $fullTitle, 2);
        $rawPageTitle = $parts[0] ?: $fullTitle;
    }
@endphp

<header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
    <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            {{-- Mobile Sidebar Toggle --}}
            <button type="button" id="sidebar-open-btn"
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                    aria-label="Buka Menu" aria-expanded="false" aria-controls="app-sidebar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>

            {{-- Desktop Sidebar Collapse Toggle --}}
            <button type="button" id="sidebar-collapse-btn"
                    class="hidden lg:inline-flex items-center justify-center p-2 rounded-xl border border-slate-200/80 bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition cursor-pointer"
                    aria-label="Sembunyikan/Tampilkan Sidebar" title="Perkecil / Perluas Sidebar">
                <svg class="sidebar-collapse-icon w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5"/>
                </svg>
            </button>

            <div class="flex items-center gap-2.5 min-w-0">
                <span class="font-semibold text-sm sm:text-base text-[#0B132B] truncate">{{ $rawPageTitle }}</span>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#E9F7FB] text-[#1C2541] border border-[#5BC0DE]/45 shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#5BC0DE]"></span>
                    Provinsi Lampung
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            @if($authUser)
                @if(! $authUser->isSuperAdmin())
                    <a href="{{ route('notifications.index') }}"
                       class="relative inline-flex items-center justify-center p-2 rounded-xl border border-slate-200/80 bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition"
                       title="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center shadow-xs">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-[#1C2541] hover:bg-[#F2F5F9] text-xs sm:text-sm font-medium transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-3.5 py-1.5 rounded-xl bg-[#D97706] text-white hover:bg-[#B45309] text-xs sm:text-sm font-semibold transition shadow-xs">
                    Daftar
                </a>
            @endif
        </div>
    </div>
</header>
