@extends('layouts.app')
@section('title', 'Dashboard Pegawai Dinas — RoadResQ Web Provinsi Lampung')
@section('page_title', 'Dashboard Pegawai Dinas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Dashboard Pegawai Dinas Provinsi Lampung</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Tinjau laporan masuk, tetapkan tingkat urgensi, dan distribusikan ke Pengawas Lapangan per kecamatan.</p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('dinas.reports.index', ['assignment_state' => 'unassigned']) }}" class="px-5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold text-sm hover:bg-[#B45309] transition shadow-xs">
                Laporan Belum Ditugaskan ({{ $unassignedCount }})
            </a>
            <a href="{{ route('dinas.exports.index') }}" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold text-sm hover:bg-[#3A506B] transition shadow-xs">
                Ekspor PDF/XLSX
            </a>
        </div>
    </div>

    @if($deactivatedWithWork > 0)
        <div class="rounded-2xl border border-[#F4D6B0] border-l-4 border-l-[#D97706] bg-[#FDF6EC] p-5 text-sm text-[#0B132B] shadow-xs">
            <strong>Perhatian:</strong> Terdapat <strong>{{ $deactivatedWithWork }}</strong> laporan aktif yang pengawasnya sedang dinonaktifkan. Silakan tinjau dan alihkan penugasan ke Pengawas Lapangan lain.
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-[#F4D6B0] p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-[#B45309]">Belum Ditugaskan</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#B45309] tabular-nums">{{ $unassignedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
            <p class="text-sm font-medium text-slate-500">Menunggu Verifikasi</p>
            <p class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#0B132B] tabular-nums">{{ $statusCounts['menunggu_verifikasi'] ?? 0 }}</p>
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
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-[#0B132B]">Laporan Baru Menunggu Penilaian Urgensi &amp; Penugasan</h2>
                <a href="{{ route('dinas.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline shrink-0">Semua Laporan &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($pendingReports as $report)
                    <a href="{{ route('dinas.reports.show', $report) }}" class="group py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-[#F2F5F9]/70 rounded-2xl px-3 -mx-3 transition">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-slate-400">{{ $report->report_code }}</span>
                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#FDF6EC] text-[#B45309] border border-[#F4D6B0] font-semibold">Perlu Urgensi &amp; Pengawas</span>
                            </div>
                            <p class="font-bold text-sm sm:text-base text-[#0B132B] group-hover:text-[#3A506B] transition mt-1.5">{{ $report->title }}</p>
                            <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-0.5">Kec. {{ $report->district?->name }}, {{ $report->regency?->name }} &bull; {{ $report->infrastructureCategory?->name }}</p>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-[#D97706] group-hover:translate-x-0.5 transition shrink-0">Tinjau &amp; Tugaskan &rarr;</span>
                    </a>
                @empty
                    <p class="py-12 text-center text-sm text-slate-500">Semua laporan baru sudah ditugaskan.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7">
                <h2 class="text-base font-bold text-[#0B132B] mb-4">Ringkasan Urgensi</h2>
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
                <h2 class="text-base font-bold text-[#0B132B] mb-4">Sebaran Kabupaten/Kota Terbanyak</h2>
                @php
                    $maxTopRegency = max(1, (int) $topRegencies->max('total'));
                @endphp
                <div class="space-y-3.5 text-sm">
                    @forelse($topRegencies as $reg)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-700 font-medium">{{ $reg->name }}</span>
                                <span class="font-bold text-[#0B132B] tabular-nums">{{ $reg->total }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#3A506B] to-[#5BC0DE]" style="width: {{ round(($reg->total / $maxTopRegency) * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-500 text-sm">Belum ada data.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
