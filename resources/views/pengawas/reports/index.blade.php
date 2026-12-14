@extends('layouts.app')
@section('title', 'Daftar Tugas Saya — Pengawas Lapangan')
@section('page_title', 'Tugas Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Daftar Laporan yang Ditugaskan</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Ruang kerja internal khusus untuk laporan yang ditugaskan kepada Anda (Kec. {{ $user->district?->name ?? '-' }}).</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if(!empty(array_filter($filters ?? [])))
                <a href="{{ route('pengawas.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline">
                    Reset Filter
                </a>
            @endif
            <a href="{{ route('pengawas.exports.index', $filters) }}" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition shadow-xs">
                Ekspor PDF/XLSX Tugas Saya
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pengawas.reports.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode atau judul..." class="rounded-xl border border-slate-300 px-3.5 py-2.5">
        <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="urgency" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Urgensi</option>
            @foreach($urgencies as $urg)
                <option value="{{ $urg->value }}" @selected(($filters['urgency'] ?? '') === $urg->value)>{{ $urg->label() }}</option>
            @endforeach
        </select>
        <select name="infrastructure_category_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($filters['infrastructure_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider text-[#1C2541] uppercase">
                    <tr>
                        <th class="px-5 py-4">Laporan</th>
                        <th class="px-5 py-4">Lokasi</th>
                        <th class="px-5 py-4">Urgensi (Dari Dinas)</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Ditugaskan</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $report)
                        <tr class="hover:bg-[#F2F5F9]/70 transition">
                            <td class="px-5 py-4">
                                <span class="font-mono text-xs text-slate-400 block">{{ $report->report_code }}</span>
                                <span class="font-bold text-[#0B132B]">{{ $report->title }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">{{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-600">
                                <div class="font-semibold text-[#1C2541]">Kec. {{ $report->district?->name }}</div>
                                <div>{{ $report->regency?->name }}</div>
                            </td>
                            <td class="px-5 py-4">@include('components.urgency-badge', ['urgency' => $report->urgency])</td>
                            <td class="px-5 py-4">@include('components.status-badge', ['status' => $report->status])</td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-500 tabular-nums">{{ $report->activeAssignment?->assigned_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('pengawas.reports.show', $report) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#EEF3F8] text-[#1C2541] text-xs font-semibold hover:bg-[#1C2541] hover:text-white transition">
                                    Buka &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada laporan yang ditugaskan kepada Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $reports->links() }}</div>
</div>
@endsection
