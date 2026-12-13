@extends('layouts.app')
@section('title', 'Ekspor Rekapitulasi Tugas — Pengawas Lapangan')
@section('page_title', 'Ekspor Tugas')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Ekspor Rekapitulasi Laporan Ditugaskan</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Unduh rekapitulasi PDF atau XLSX yang hanya mencakup laporan yang ditugaskan kepada Anda.</p>
        </div>
        @if(!empty(array_filter($filters ?? [])))
            <a href="{{ route('pengawas.exports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('pengawas.exports.index') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-6 text-sm">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Kata kunci..." class="rounded-xl border border-slate-300 px-4 py-2.5">

            <select name="infrastructure_category_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(($filters['infrastructure_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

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

            <div>
                <label class="block text-xs font-semibold text-[#1C2541] mb-1.5">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1C2541] mb-1.5">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
            </div>
        </div>

        <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm sm:text-base text-slate-600">
                Jumlah laporan ditugaskan sesuai filter: <strong class="text-[#0B132B] tabular-nums">{{ $previewCount }} laporan</strong>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-[#1C2541] font-semibold hover:bg-[#F2F5F9] transition cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('pengawas.exports.pdf', $filters) }}" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700 transition shadow-xs">
                    Unduh PDF
                </a>
                <a href="{{ route('pengawas.exports.xlsx', $filters) }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-xs">
                    Unduh Excel (XLSX)
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
