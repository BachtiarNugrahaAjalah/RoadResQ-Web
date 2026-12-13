@extends('layouts.public')
@section('title', 'RoadResQ Web — Pelaporan & Monitoring Infrastruktur Provinsi Lampung')

@section('hero')
    @php
        $totalPublished = max(0, (int) ($stats['total_published'] ?? 0));
        $completedCount = max(0, (int) ($stats['selesai'] ?? 0));
        $completionPercent = $totalPublished > 0 ? min(100, (int) round(($completedCount / $totalPublished) * 100)) : 0;
    @endphp

    <section class="relative overflow-hidden bg-gradient-to-br from-[#0B132B] via-[#1C2541] to-[#23395B] text-white border-b border-[#3A506B]/40">
        {{-- Ambient Glows & Subtle Grid --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
             style="background-image: radial-gradient(#5BC0DE 1px, transparent 1px); background-size: 26px 26px;"></div>
        <div class="pointer-events-none absolute -top-28 -right-24 h-96 w-96 rounded-full bg-[#5BC0DE]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-[#D97706]/20 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left Column: Value Proposition --}}
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#5BC0DE]/15 border border-[#5BC0DE]/40 text-[#5BC0DE] text-xs sm:text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-[#5BC0DE] animate-pulse"></span>
                        Portal Resmi Infrastruktur &bull; {{ $stats['regencies_count'] }} Kab/Kota &amp; {{ $stats['districts_count'] }} Kecamatan di Provinsi Lampung
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold leading-[1.1] tracking-tight text-white">
                        Laporkan &amp; Pantau Infrastruktur Publik
                        <span class="bg-gradient-to-r from-[#5BC0DE] via-[#F4D6B0] to-[#D97706] bg-clip-text text-transparent">
                            Provinsi Lampung
                        </span>
                    </h1>

                    <p class="font-secondary text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                        Sampaikan laporan jalan berlubang, jembatan rusak, drainase tersumbat, trotoar, atau PJU secara cepat dengan titik peta GPS dan bukti foto. Setiap laporan dinilai urgensinya oleh Pegawai Dinas dan ditangani oleh Pengawas Lapangan kecamatan setempat.
                    </p>

                    <div class="pt-2 flex flex-wrap gap-3.5">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                               class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-[#D97706] hover:bg-[#B45309] text-white font-bold text-base transition shadow-lg shadow-[#D97706]/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                                </svg>
                                Buka Dashboard Saya
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-[#D97706] hover:bg-[#B45309] text-white font-bold text-base transition shadow-lg shadow-[#D97706]/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                Buat Laporan Sekarang
                            </a>
                        @endauth

                        <a href="{{ route('public.reports.index') }}"
                           class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-[#3A506B]/45 hover:bg-[#3A506B]/75 border border-[#5BC0DE]/40 text-white font-semibold text-base transition">
                            <svg class="w-5 h-5 text-[#5BC0DE]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Lihat Laporan Publik Terverifikasi
                        </a>
                    </div>

                    {{-- Trust Indicators --}}
                    <div class="pt-4 flex flex-wrap items-center gap-x-6 gap-y-2.5 text-xs sm:text-sm text-slate-300">
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#5BC0DE]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                            Peta Interaktif GPS
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#F4D6B0]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            Privasi Pelapor Terjaga
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                            </svg>
                            Transparansi Foto Selesai
                        </span>
                    </div>
                </div>

                {{-- Right Column: Live Monitoring Bento Showcase --}}
                <div class="lg:col-span-5">
                    <div class="rounded-3xl bg-[#1C2541]/90 border border-[#3A506B]/80 backdrop-blur-md p-7 sm:p-8 shadow-2xl space-y-6">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#5BC0DE]">Monitoring Transparansi</p>
                                <h2 class="text-lg font-bold text-white mt-0.5">Statistik Publik Lampung</h2>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0B132B] border border-[#5BC0DE]/40 text-[#5BC0DE] text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-[#5BC0DE] animate-pulse"></span>
                                Live Data
                            </span>
                        </div>

                        <div class="rounded-2xl bg-[#0B132B]/80 border border-[#3A506B]/60 p-5 space-y-3">
                            <div class="flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-xs text-slate-400">Laporan Dipublikasikan</p>
                                    <p class="text-4xl font-extrabold text-white tabular-nums mt-1">{{ $stats['total_published'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-400">Rasio Selesai</p>
                                    <p class="text-lg font-bold text-[#F4D6B0] tabular-nums">{{ $completionPercent }}%</p>
                                </div>
                            </div>
                            <div class="h-2 w-full rounded-full bg-[#1C2541] overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#5BC0DE] to-[#D97706]" style="width: {{ $completionPercent }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-[#0B132B]/75 border border-[#3A506B]/50 p-4 sm:p-5">
                                <p class="text-xs font-medium text-[#5BC0DE]">Diverifikasi</p>
                                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-white tabular-nums">{{ $stats['diverifikasi'] }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#0B132B]/75 border border-[#3A506B]/50 p-4 sm:p-5">
                                <p class="text-xs font-medium text-[#F4D6B0]">Dalam Penanganan</p>
                                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-white tabular-nums">{{ $stats['dalam_penanganan'] }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#0B132B]/75 border border-[#3A506B]/50 p-4 sm:p-5">
                                <p class="text-xs font-medium text-emerald-400">Selesai Ditangani</p>
                                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-white tabular-nums">{{ $stats['selesai'] }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#0B132B]/75 border border-[#3A506B]/50 p-4 sm:p-5">
                                <p class="text-xs font-medium text-slate-300">Cakupan Wilayah</p>
                                <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-white tabular-nums">{{ $stats['districts_count'] }} <span class="text-xs font-semibold text-slate-400">Kec.</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
<div class="space-y-16 lg:space-y-20">
    {{-- Section 1: 3-Step Workflow --}}
    <section id="cara-kerja" class="scroll-mt-24 space-y-8">
        <div class="max-w-2xl space-y-2.5">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-[#FDF6EC] text-[#B45309] border border-[#F4D6B0]">
                Alur Penanganan Terpadu
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">
                Dari Laporan Warga Hingga Perbaikan Tuntas
            </h2>
            <p class="font-secondary text-sm sm:text-base text-slate-600 leading-relaxed">
                Setiap laporan melewati proses verifikasi berjenjang antara Pegawai Dinas dan Pengawas Lapangan agar penanganan tepat sasaran dan transparan.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-200 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#D97706] text-white font-extrabold text-lg shadow-sm shadow-[#D97706]/25">1</span>
                    <svg class="w-6 h-6 text-[#D97706]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#0B132B]">Laporkan Lokasi &amp; Foto</h3>
                <p class="font-secondary text-sm text-slate-600 leading-relaxed">
                    Tandai koordinat kerusakan pada peta interaktif Provinsi Lampung, sistem mendeteksi kecamatan otomatis via Nominatim, lalu unggah bukti foto awal.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-200 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#5BC0DE] text-[#0B132B] font-extrabold text-lg shadow-sm shadow-[#5BC0DE]/25">2</span>
                    <svg class="w-6 h-6 text-[#3A506B]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#0B132B]">Penilaian Urgensi &amp; Penugasan</h3>
                <p class="font-secondary text-sm text-slate-600 leading-relaxed">
                    Pegawai Dinas mengevaluasi tingkat urgensi secara objektif dan menugaskan Pengawas Lapangan yang bertugas di kecamatan lokasi kejadian.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-200 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1C2541] text-[#F4D6B0] font-extrabold text-lg shadow-sm">3</span>
                    <svg class="w-6 h-6 text-[#1C2541]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#0B132B]">Penanganan &amp; Transparansi</h3>
                <p class="font-secondary text-sm text-slate-600 leading-relaxed">
                    Pengawas memverifikasi kondisi lapangan, memperbarui progres perbaikan, dan mengunggah foto penyelesaian yang dapat dipantau publik tanpa data pribadi pelapor.
                </p>
            </div>
        </div>
    </section>

    {{-- Section 2: Infrastructure Coverage Banner --}}
    <section class="rounded-3xl bg-gradient-to-r from-[#0B132B] via-[#1C2541] to-[#243B5A] p-8 sm:p-10 text-white shadow-md">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-[#5BC0DE]">Jenis Infrastruktur yang Dapat Dilaporkan</p>
                <h2 class="text-2xl font-bold text-white">Cakupan Pengawasan Infrastruktur Publik Lampung</h2>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4D6B0]/15 text-[#F4D6B0] border border-[#F4D6B0]/35">Jalan Berlubang &amp; Ambles</span>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#5BC0DE]/15 text-[#5BC0DE] border border-[#5BC0DE]/35">Jembatan &amp; Gorong-gorong</span>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#3A506B]/60 text-slate-100 border border-[#3A506B]">Drainase &amp; Saluran Air</span>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4D6B0]/15 text-[#F4D6B0] border border-[#F4D6B0]/35">Trotoar &amp; Fasilitas Pejalan Kaki</span>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#5BC0DE]/15 text-[#5BC0DE] border border-[#5BC0DE]/35">Lampu Penerangan Jalan (PJU)</span>
                </div>
            </div>
            <a href="{{ route('public.reports.index') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-[#5BC0DE] text-[#0B132B] font-bold text-sm hover:bg-[#46B3D4] transition shrink-0 shadow-sm">
                Jelajahi Peta &amp; Laporan &rarr;
            </a>
        </div>
    </section>

    {{-- Section 3: Latest Published Reports --}}
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Laporan Publik Terbaru</h2>
                <p class="font-secondary text-sm text-slate-600 mt-1">Hanya menampilkan laporan yang telah diverifikasi dan tidak diarsipkan (tanpa data pribadi pelapor).</p>
            </div>
            <a href="{{ route('public.reports.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1C2541] hover:bg-[#3A506B] text-white text-sm font-semibold transition shrink-0 shadow-xs">
                Lihat Semua Laporan &rarr;
            </a>
        </div>

        @if($latestReports->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/80 p-14 text-center shadow-xs">
                <p class="text-base font-semibold text-[#0B132B]">Belum ada laporan terverifikasi yang dipublikasikan.</p>
                <p class="font-secondary text-sm text-slate-500 mt-1.5">Laporan masyarakat yang telah diverifikasi oleh Pengawas Lapangan akan muncul di sini.</p>
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                @foreach($latestReports as $report)
                    <a href="{{ route('public.reports.show', $report) }}"
                       class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col">
                        <div class="relative h-52 bg-slate-100 overflow-hidden">
                            @if($report->initialImages->first())
                                <img src="{{ $report->initialImages->first()->url() }}" alt="{{ $report->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Tidak ada foto</div>
                            @endif
                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-xl bg-[#0B132B]/85 backdrop-blur-xs text-white font-mono text-xs font-medium shadow-xs border border-[#3A506B]/60">
                                {{ $report->report_code }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                    @include('components.status-badge', ['status' => $report->status])
                                    @include('components.urgency-badge', ['urgency' => $report->urgency])
                                </div>
                                <h3 class="text-base font-bold text-[#0B132B] group-hover:text-[#3A506B] transition line-clamp-2">{{ $report->title }}</h3>
                                <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-1.5">
                                    {{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }}
                                </p>
                            </div>
                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs text-slate-500 font-secondary">
                                <span class="inline-flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 text-[#3A506B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                    <span class="truncate">Kec. {{ $report->district?->name }}, {{ $report->regency?->name }}</span>
                                </span>
                                <span class="shrink-0 tabular-nums">{{ $report->created_at?->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Section 4: Bottom CTA --}}
    <section class="rounded-3xl bg-gradient-to-br from-[#1C2541] via-[#3A506B] to-[#0B132B] p-8 sm:p-12 text-white shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F4D6B0]/20 text-[#F4D6B0] border border-[#F4D6B0]/30">
                    Partisipasi Masyarakat Lampung
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Temukan Kerusakan Infrastruktur di Sekitar Anda?</h2>
                <p class="font-secondary text-sm sm:text-base text-slate-200 leading-relaxed">
                    Daftar akun masyarakat dalam hitungan detik, tandai titik lokasi kerusakan pada peta, dan pantau penanganannya hingga tuntas.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                       class="px-7 py-3.5 rounded-2xl bg-[#D97706] hover:bg-[#B45309] text-white font-bold text-sm sm:text-base transition shadow-lg shadow-[#D97706]/30">
                        Buka Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-7 py-3.5 rounded-2xl bg-[#D97706] hover:bg-[#B45309] text-white font-bold text-sm sm:text-base transition shadow-lg shadow-[#D97706]/30">
                        Mulai Laporkan Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>
</div>
@endsection
