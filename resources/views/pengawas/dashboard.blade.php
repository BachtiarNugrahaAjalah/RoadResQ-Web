@extends('layouts.app')
@section('title', 'Dashboard Pengawas Lapangan — RoadResQ Web')
@section('page_title', 'Dashboard Pengawas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold bg-[#1C2541] text-white">
                <span class="w-2 h-2 rounded-full bg-[#5BC0DE]"></span>
                Wilayah Tugas: Kecamatan {{ $user->district?->name ?? 'Belum Dipetakan' }}
                @if($user->district?->regency) &bull; {{ $user->district->regency->name }} @endif
            </span>
            <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Dashboard {{ $user->name }}</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Menampilkan hanya laporan yang ditugaskan kepada Anda beserta tingkat urgensi dari Pegawai Dinas.</p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('pengawas.reports.index') }}" class="px-5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold text-sm hover:bg-[#B45309] transition shadow-xs">Daftar Tugas Saya</a>
            <a href="{{ route('pengawas.exports.index') }}" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold text-sm hover:bg-[#3A506B] transition shadow-xs">Ekspor PDF/XLSX</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-[#F4D6B0] p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-[#B45309]">Menunggu Verifikasi</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#B45309] tabular-nums">{{ $statusCounts['menunggu_verifikasi'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#5BC0DE]/50 p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-[#1C2541]">Diverifikasi</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#1C2541] tabular-nums">{{ $statusCounts['diverifikasi'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#3A506B]/30 p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-[#3A506B]">Dalam Penanganan</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#0B132B] tabular-nums">{{ $statusCounts['dalam_penanganan'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200/90 p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-emerald-700">Selesai</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-emerald-900 tabular-nums">{{ $statusCounts['selesai'] ?? 0 }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0B132B]">Laporan Ditugaskan Terbaru</h2>
                <a href="{{ route('pengawas.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline">Lihat semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentAssigned as $report)
                    <a href="{{ route('pengawas.reports.show', $report) }}" class="group py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-[#F2F5F9]/70 rounded-2xl px-3 -mx-3 transition">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-slate-400">{{ $report->report_code }}</span>
                                @include('components.status-badge', ['status' => $report->status])
                                @include('components.urgency-badge', ['urgency' => $report->urgency])
                            </div>
                            <p class="font-bold text-sm sm:text-base text-[#0B132B] group-hover:text-[#3A506B] transition mt-1.5">{{ $report->title }}</p>
                            <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-0.5">Kec. {{ $report->district?->name }}, {{ $report->regency?->name }} &bull; {{ $report->infrastructureCategory?->name }}</p>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-[#D97706] shrink-0">Tangani &rarr;</span>
                    </a>
                @empty
                    <p class="py-12 text-center text-sm text-slate-500">Belum ada laporan yang ditugaskan kepada Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7">
                <h2 class="text-base font-bold text-[#0B132B] mb-4">Urgensi Tugas (Dari Pegawai Dinas)</h2>
                <div class="space-y-3 text-sm">
                    @foreach(\App\Enums\ReportUrgency::cases() as $urg)
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-xs border {{ $urg->badgeClasses() }}">{{ $urg->label() }}</span>
                            <span class="font-bold text-[#0B132B] tabular-nums">{{ $urgencyCounts[$urg->value] ?? 0 }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold text-[#0B132B]">Notifikasi Terbaru</h2>
                    <a href="{{ route('notifications.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-slate-100 text-sm">
                    @forelse($recentNotifications as $notif)
                        <div class="py-3">
                            <div class="font-semibold text-[#0B132B]">{{ $notif->title }}</div>
                            <p class="font-secondary text-xs sm:text-sm text-slate-600 line-clamp-2 mt-0.5">{{ $notif->message }}</p>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
