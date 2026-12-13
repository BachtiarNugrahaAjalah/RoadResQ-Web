@extends('layouts.app')
@section('title', 'Dashboard Masyarakat — RoadResQ Web')
@section('page_title', 'Dashboard Masyarakat')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Halo, {{ auth()->user()->name }}</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Pantau perkembangan laporan kerusakan infrastruktur yang telah Anda kirim.</p>
        </div>
        <a href="{{ route('masyarakat.reports.create') }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#D97706] text-white font-bold text-sm sm:text-base hover:bg-[#B45309] transition shadow-sm shadow-[#D97706]/25 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Buat Laporan Kerusakan
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Laporan Saya</p>
                    <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#0B132B] tabular-nums">{{ $stats['total'] }}</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F2F5F9] text-[#1C2541] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#F4D6B0] p-6 shadow-xs hover:shadow-md transition">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-[#B45309]">Menunggu Verifikasi</p>
                    <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#B45309] tabular-nums">{{ $stats['menunggu'] }}</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FDF6EC] text-[#D97706] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#5BC0DE]/50 p-6 shadow-xs hover:shadow-md transition">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-[#1C2541]">Diverifikasi / Ditangani</p>
                    <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#1C2541] tabular-nums">{{ $stats['diproses'] }}</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E9F7FB] text-[#1C2541] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-200/90 p-6 shadow-xs hover:shadow-md transition">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-emerald-700">Selesai</p>
                    <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-emerald-900 tabular-nums">{{ $stats['selesai'] }}</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0B132B]">Laporan Terbaru Saya</h2>
                <a href="{{ route('masyarakat.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline">Lihat semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentReports as $report)
                    <a href="{{ route('masyarakat.reports.show', $report) }}" class="group py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-[#F2F5F9]/70 rounded-2xl px-3 -mx-3 transition">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-slate-400">{{ $report->report_code }}</span>
                                @include('components.status-badge', ['status' => $report->status])
                                @include('components.urgency-badge', ['urgency' => $report->urgency])
                            </div>
                            <p class="font-bold text-sm sm:text-base text-[#0B132B] group-hover:text-[#3A506B] transition mt-1.5">{{ $report->title }}</p>
                            <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-0.5">Kec. {{ $report->district?->name }}, {{ $report->regency?->name }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="text-xs text-slate-400 tabular-nums">{{ $report->created_at?->format('d/m/Y H:i') }}</span>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-[#3A506B] transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </a>
                @empty
                    <div class="py-12 text-center space-y-2">
                        <p class="text-sm font-semibold text-slate-700">Anda belum mengirim laporan.</p>
                        <p class="font-secondary text-xs sm:text-sm text-slate-500">Klik "Buat Laporan Kerusakan" untuk mulai melaporkan infrastruktur rusak.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0B132B]">Notifikasi Terbaru</h2>
                <a href="{{ route('notifications.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline">Semua</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse($recentNotifications as $notif)
                    <div class="py-3.5 {{ $notif->isUnread() ? 'font-medium' : 'text-slate-600' }}">
                        <div class="flex items-center gap-2">
                            @if($notif->isUnread())
                                <span class="w-2 h-2 rounded-full bg-[#D97706] shrink-0"></span>
                            @endif
                            <p class="text-sm font-semibold text-[#0B132B]">{{ $notif->title }}</p>
                        </div>
                        <p class="font-secondary text-xs sm:text-sm text-slate-600 line-clamp-2 mt-1">{{ $notif->message }}</p>
                        <p class="text-xs text-slate-400 mt-1 tabular-nums">{{ $notif->created_at?->format('d M H:i') }}</p>
                    </div>
                @empty
                    <p class="py-10 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
