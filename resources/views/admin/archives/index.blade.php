@extends('layouts.app')
@section('title', 'Arsip & Pemulihan Laporan Final — Super Admin')
@section('page_title', 'Arsip Laporan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Indeks Administrasi Arsip Laporan Final</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Hanya menampilkan metadata indeks non-privat untuk laporan berstatus final (Selesai, Ditolak, Dibatalkan). Tidak menampilkan identitas pelapor maupun catatan internal. Pengarsipan bukan penghapusan permanen.</p>
        </div>
        @if(!empty(array_filter($filters ?? [])))
            <a href="{{ route('admin.archives.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('admin.archives.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode atau judul..." class="rounded-xl border border-slate-300 px-3.5 py-2.5">
        <select name="regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kab/Kota</option>
            @foreach($regencies as $reg)
                <option value="{{ $reg->id }}" @selected(($filters['regency_id'] ?? '') == $reg->id)>{{ $reg->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Status Final</option>
            @foreach($finalStatuses as $st)
                <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="archive_state" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kondisi Arsip</option>
            <option value="unarchived" @selected(($filters['archive_state'] ?? '') === 'unarchived')>Belum Diarsipkan</option>
            <option value="archived" @selected(($filters['archive_state'] ?? '') === 'archived')>Sudah Diarsipkan</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($reports as $report)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs px-3 py-1 rounded-xl bg-[#0B132B] text-white font-semibold">{{ $report->report_code }}</span>
                        @include('components.status-badge', ['status' => $report->status])
                        @if($report->isArchived())
                            <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-800">Diarsipkan ({{ $report->archived_at?->format('d/m/Y H:i') }})</span>
                        @else
                            <span class="px-3 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">Aktif (Belum Diarsipkan)</span>
                        @endif
                    </div>
                    <h2 class="text-base font-bold text-[#0B132B]">{{ $report->title }}</h2>
                    <p class="font-secondary text-xs sm:text-sm text-slate-500">
                        {{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }} &bull;
                        Kec. {{ $report->district?->name }}, {{ $report->regency?->name }} &bull;
                        Dibuat {{ $report->created_at?->format('d/m/Y H:i') }}
                    </p>
                    @if($report->archiveHistories->isNotEmpty())
                        <div class="pt-2 text-xs text-slate-500 space-y-0.5">
                            @foreach($report->archiveHistories->take(2) as $ah)
                                <div>
                                    <strong>{{ $ah->action === 'archive' ? 'Diarsipkan' : 'Dipulihkan' }}</strong>
                                    oleh {{ $ah->actor?->name }} ({{ $ah->created_at?->format('d/m/Y H:i') }}): "{{ $ah->reason }}"
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(! $report->isArchived())
                    <form method="POST" action="{{ route('admin.archives.archive', $report) }}" class="flex flex-col sm:flex-row gap-2.5 shrink-0 lg:w-[26rem]">
                        @csrf
                        <input type="text" name="reason" required minlength="5" placeholder="Alasan pengarsipan (wajib)..."
                               class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer shrink-0">
                            Arsipkan
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.archives.restore', $report) }}" class="flex flex-col sm:flex-row gap-2.5 shrink-0 lg:w-[26rem]">
                        @csrf
                        <input type="text" name="reason" required minlength="5" placeholder="Alasan pemulihan arsip (wajib)..."
                               class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer shrink-0">
                            Pulihkan
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-12 text-center text-sm text-slate-500">
                Tidak ada laporan berstatus final yang cocok dengan filter.
            </div>
        @endforelse
    </div>

    <div>{{ $reports->links() }}</div>
</div>
@endsection
