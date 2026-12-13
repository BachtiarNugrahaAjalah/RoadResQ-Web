@extends('layouts.app')
@section('title', 'Daftar Global Laporan — Pegawai Dinas')
@section('page_title', 'Kelola Laporan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Kelola Laporan Provinsi Lampung</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Daftar global laporan untuk penilaian urgensi dan penugasan Pengawas Lapangan per kecamatan.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if(!empty(array_filter($filters ?? [])))
                <a href="{{ route('dinas.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline">
                    Reset Filter
                </a>
            @endif
            <a href="{{ route('dinas.exports.index', $filters) }}" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition shadow-xs">
                Ekspor Hasil Filter
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('dinas.reports.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode, judul, alamat..." class="rounded-xl border border-slate-300 px-3.5 py-2.5">

        <select name="regency_id" id="dinas_regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kab/Kota Lampung</option>
            @foreach($regencies as $reg)
                <option value="{{ $reg->id }}" @selected(($filters['regency_id'] ?? '') == $reg->id)>{{ $reg->name }}</option>
            @endforeach
        </select>

        <select name="district_id" id="dinas_district_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kecamatan</option>
            @foreach($districts as $dist)
                <option value="{{ $dist->id }}" @selected(($filters['district_id'] ?? '') == $dist->id)>{{ $dist->name }}</option>
            @endforeach
        </select>

        <select name="assignment_state" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Status Penugasan</option>
            <option value="unassigned" @selected(($filters['assignment_state'] ?? '') === 'unassigned')>Belum Ditugaskan</option>
            <option value="assigned" @selected(($filters['assignment_state'] ?? '') === 'assigned')>Sudah Ditugaskan</option>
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

        <select name="infrastructure_category_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($filters['infrastructure_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <div class="flex items-center justify-between gap-2">
            <label class="inline-flex items-center gap-2 text-xs sm:text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" name="include_archived" value="1" @checked(!empty($filters['include_archived'])) class="rounded">
                <span>Sertakan Arsip</span>
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer shrink-0">Filter</button>
        </div>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider text-[#1C2541] uppercase">
                    <tr>
                        <th class="px-5 py-4">Laporan</th>
                        <th class="px-5 py-4">Kecamatan / Kab-Kota</th>
                        <th class="px-5 py-4">Status &amp; Urgensi</th>
                        <th class="px-5 py-4">Pengawas Lapangan</th>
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
                                    <span class="ml-1 text-[10px] px-2 py-0.5 rounded bg-slate-200 text-slate-700">Diarsipkan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm">
                                <div class="font-semibold text-[#1C2541]">Kec. {{ $report->district?->name }}</div>
                                <div class="text-slate-500">{{ $report->regency?->name }}</div>
                            </td>
                            <td class="px-5 py-4 space-y-1.5">
                                <div>@include('components.status-badge', ['status' => $report->status])</div>
                                <div>@include('components.urgency-badge', ['urgency' => $report->urgency])</div>
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm">
                                @if($report->activeAssignment?->fieldSupervisor)
                                    <div class="font-semibold text-[#0B132B]">{{ $report->activeAssignment->fieldSupervisor->name }}</div>
                                    <div class="text-slate-500 text-xs">
                                        Kec. {{ $report->activeAssignment->fieldSupervisor->district?->name ?? '-' }}
                                        @if($report->activeAssignment->is_override_district)
                                            <span class="text-[#B45309] font-semibold">(Lintas Kec.)</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FDF6EC] text-[#B45309] border border-[#F4D6B0] font-semibold text-xs">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs sm:text-sm text-slate-500 tabular-nums">{{ $report->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('dinas.reports.show', $report) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#EEF3F8] text-[#1C2541] text-xs font-semibold hover:bg-[#1C2541] hover:text-white transition">
                                    Kelola &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Tidak ada laporan ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $reports->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('dinas_regency_id')?.addEventListener('change', async function () {
        const distEl = document.getElementById('dinas_district_id');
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
