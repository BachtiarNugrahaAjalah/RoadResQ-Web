@extends('layouts.app')
@section('title', 'Laporan Saya — RoadResQ Web')
@section('page_title', 'Laporan Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Daftar Laporan Saya</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Kelola dan pantau seluruh laporan yang telah Anda kirimkan.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if(!empty(array_filter($filters ?? [])))
                <a href="{{ route('masyarakat.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline">
                    Reset Filter
                </a>
            @endif
            <a href="{{ route('masyarakat.reports.create') }}" class="px-5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold text-sm hover:bg-[#B45309] transition shadow-xs">
                + Buat Laporan Baru
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('masyarakat.reports.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode atau judul..." class="rounded-xl border border-slate-300 px-3.5 py-2.5">
        <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="infrastructure_category_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($filters['infrastructure_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="regency_id" class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5">
                <option value="">Semua Kab/Kota</option>
                @foreach($regencies as $reg)
                    <option value="{{ $reg->id }}" @selected(($filters['regency_id'] ?? '') == $reg->id)>{{ $reg->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer shrink-0">Filter</button>
        </div>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider text-[#1C2541] uppercase">
                    <tr>
                        <th class="px-5 py-4">Laporan</th>
                        <th class="px-5 py-4">Wilayah Lampung</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Status &amp; Urgensi</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $report)
                        <tr class="hover:bg-[#F2F5F9]/70 transition">
                            <td class="px-5 py-4">
                                <span class="font-mono text-xs text-slate-400 block">{{ $report->report_code }}</span>
                                <span class="font-bold text-[#0B132B]">{{ $report->title }}</span>
                                @if($report->isArchived())
                                    <span class="ml-1 inline-block text-[10px] px-2 py-0.5 rounded bg-slate-200 text-slate-700">Diarsipkan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-600">
                                <div class="font-semibold text-[#1C2541]">Kec. {{ $report->district?->name }}</div>
                                <div>{{ $report->regency?->name }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-600">
                                <div>{{ $report->infrastructureCategory?->name }}</div>
                                <div class="text-slate-400 text-xs">{{ $report->damageCategory?->name }}</div>
                            </td>
                            <td class="px-5 py-4 space-y-1.5">
                                <div>@include('components.status-badge', ['status' => $report->status])</div>
                                <div>@include('components.urgency-badge', ['urgency' => $report->urgency])</div>
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-500 tabular-nums">{{ $report->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('masyarakat.reports.show', $report) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#EEF3F8] text-[#1C2541] text-xs font-semibold hover:bg-[#1C2541] hover:text-white transition">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada laporan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $reports->links() }}</div>
</div>
@endsection
