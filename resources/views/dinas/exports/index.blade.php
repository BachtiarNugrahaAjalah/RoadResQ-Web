@extends('layouts.app')
@section('title', 'Rekapitulasi & Ekspor Global — Pegawai Dinas')
@section('page_title', 'Rekap & Ekspor')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Rekapitulasi &amp; Ekspor Global Provinsi Lampung</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Filter laporan di seluruh Provinsi Lampung lalu unduh rekapitulasi resmi dalam format PDF atau Excel (XLSX).</p>
        </div>
        @if(!empty(array_filter($filters ?? [])))
            <a href="{{ route('dinas.exports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('dinas.exports.index') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-6 text-sm">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Kata kunci..." class="rounded-xl border border-slate-300 px-4 py-2.5">

            <select name="regency_id" id="exp_regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                <option value="">Semua Kab/Kota</option>
                @foreach($regencies as $reg)
                    <option value="{{ $reg->id }}" @selected(($filters['regency_id'] ?? '') == $reg->id)>{{ $reg->name }}</option>
                @endforeach
            </select>

            <select name="district_id" id="exp_district_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                <option value="">Semua Kecamatan</option>
                @foreach($districts as $dist)
                    <option value="{{ $dist->id }}" @selected(($filters['district_id'] ?? '') == $dist->id)>{{ $dist->name }}</option>
                @endforeach
            </select>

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
                <option value="unset" @selected(($filters['urgency'] ?? '') === 'unset')>Belum Ditentukan</option>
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

            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm text-slate-700 pb-2.5 cursor-pointer">
                    <input type="checkbox" name="include_archived" value="1" @checked(!empty($filters['include_archived'])) class="rounded">
                    <span>Sertakan laporan diarsipkan</span>
                </label>
            </div>
        </div>

        <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm sm:text-base text-slate-600">
                Jumlah data sesuai filter saat ini: <strong class="text-[#0B132B] tabular-nums">{{ $previewCount }} laporan</strong>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-[#1C2541] font-semibold hover:bg-[#F2F5F9] transition cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('dinas.exports.pdf', $filters) }}" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700 transition shadow-xs">
                    Unduh PDF
                </a>
                <a href="{{ route('dinas.exports.xlsx', $filters) }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-xs">
                    Unduh Excel (XLSX)
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('exp_regency_id')?.addEventListener('change', async function () {
        const distEl = document.getElementById('exp_district_id');
        if (!this.value) {
            distEl.innerHTML = '<option value="">Semua Kecamatan</option>';
            return;
        }
        const res = await fetch(`/lookup/regencies/${this.value}/districts`, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        distEl.innerHTML = '<option value="">Semua Kecamatan</option>';
        for (const d of (json.data || [])) {
            distEl.innerHTML += `<option value="${d.id}">${d.name}</option>`;
        }
    });
</script>
@endpush
