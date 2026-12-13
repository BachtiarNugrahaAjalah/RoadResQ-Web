@extends('layouts.app')
@section('title', $report->report_code.' — Detail Laporan Saya')
@section('page_title', 'Detail Laporan Saya')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <a href="{{ route('masyarakat.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs sm:text-sm font-semibold text-[#1C2541] hover:bg-[#F2F5F9] transition shadow-xs">
                &larr; Kembali ke Laporan Saya
            </a>
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="font-mono text-xs sm:text-sm px-3 py-1 rounded-xl bg-[#0B132B] text-white font-semibold">{{ $report->report_code }}</span>
                @include('components.status-badge', ['status' => $report->status])
                @include('components.urgency-badge', ['urgency' => $report->urgency])
                @if($report->isArchived())
                    <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700 border border-slate-300">Diarsipkan (Hanya-Baca)</span>
                @endif
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#0B132B]">{{ $report->title }}</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1.5">
                {{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }} &bull;
                Kecamatan {{ $report->district?->name }}, {{ $report->regency?->name }} &bull;
                {{ $report->created_at?->format('d M Y H:i') }} WIB
            </p>
        </div>

        @if(! $report->isArchived() && $report->status === \App\Enums\ReportStatus::MenungguVerifikasi)
            <form method="POST" action="{{ route('masyarakat.reports.cancel', $report) }}"
                  onsubmit="return confirm('Yakin ingin membatalkan laporan ini? Tindakan tidak dapat dibatalkan.')"
                  class="bg-rose-50 border border-rose-200 rounded-2xl p-4 sm:p-5 space-y-3 sm:w-80 shrink-0 shadow-xs">
                @csrf
                <p class="text-xs font-bold uppercase tracking-wider text-rose-800">Pembatalan Laporan</p>
                <input type="text" name="reason" placeholder="Alasan pembatalan (opsional)"
                       class="w-full rounded-xl border border-rose-200 bg-white px-3.5 py-2.5 text-sm">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition cursor-pointer">
                    Batalkan Laporan
                </button>
            </form>
        @endif
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-4">
                <h2 class="text-lg font-bold text-[#0B132B]">Deskripsi Kerusakan</h2>
                <p class="font-secondary text-sm sm:text-base text-slate-700 whitespace-pre-line leading-relaxed">{{ $report->description }}</p>
                @if($report->address)
                    <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">
                        <strong class="text-[#1C2541]">Alamat / Keterangan:</strong> {{ $report->address }}
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-4">Foto Awal ({{ $report->initialImages->count() }})</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($report->initialImages as $img)
                        <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 aspect-square bg-slate-100">
                            <img src="{{ $img->url() }}" alt="Foto awal" class="w-full h-full object-cover hover:scale-105 transition">
                        </a>
                    @endforeach
                </div>
            </div>

            @if($report->completionImages->isNotEmpty())
                <div class="bg-white rounded-3xl border border-emerald-200 shadow-xs p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-emerald-900 mb-4">Foto Bukti Penyelesaian ({{ $report->completionImages->count() }})</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($report->completionImages as $img)
                            <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-emerald-200 aspect-square bg-slate-100">
                                <img src="{{ $img->url() }}" alt="Foto penyelesaian" class="w-full h-full object-cover hover:scale-105 transition">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Status History (Catatan Perkembangan & Alasan Penolakan — TANPA Catatan Internal) --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-5">Riwayat Status &amp; Catatan Perkembangan</h2>
                <div class="space-y-4">
                    @foreach($report->statusHistories as $hist)
                        <div class="border-l-2 border-[#5BC0DE] pl-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                                <span class="font-bold text-[#0B132B]">{{ $hist->newStatusLabel() }}</span>
                                <span class="text-slate-400 tabular-nums">{{ $hist->created_at?->format('d M Y H:i') }} WIB</span>
                            </div>
                            @if($hist->public_note)
                                <p class="font-secondary mt-1.5 text-sm sm:text-base text-slate-700 whitespace-pre-line">{{ $hist->public_note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Priority History (dari Pegawai Dinas) --}}
            @if($report->priorityHistories->isNotEmpty())
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-[#0B132B] mb-5">Riwayat Penetapan &amp; Perubahan Urgensi (Pegawai Dinas)</h2>
                    <div class="space-y-4">
                        @foreach($report->priorityHistories as $ph)
                            <div class="border-l-2 border-[#D97706] pl-4 text-sm">
                                <div class="text-xs text-slate-500 tabular-nums">{{ $ph->created_at?->format('d M Y H:i') }} WIB</div>
                                <p class="font-bold text-[#0B132B] mt-0.5">{{ $ph->oldUrgencyLabel() }} &rarr; {{ $ph->newUrgencyLabel() }}</p>
                                <p class="font-secondary text-sm text-slate-600 mt-0.5">Alasan: {{ $ph->reason }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B132B]">Peta Lokasi</h2>
                <div id="reporter-detail-map" class="w-full h-72 rounded-2xl border border-slate-200 overflow-hidden"></div>
                <div class="rounded-2xl bg-[#F2F5F9] border border-slate-200/70 p-4 text-sm text-slate-700 space-y-1.5 font-secondary">
                    <div><strong class="text-[#1C2541]">Kabupaten/Kota:</strong> {{ $report->regency?->name }}</div>
                    <div><strong class="text-[#1C2541]">Kecamatan:</strong> {{ $report->district?->name }}</div>
                    <div><strong class="text-[#1C2541]">Koordinat:</strong> <span class="font-mono text-xs">{{ number_format($report->latitude, 6) }}, {{ number_format($report->longitude, 6) }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.RoadResQMap?.initDetailMap(
            'reporter-detail-map',
            {{ $report->latitude }},
            {{ $report->longitude }},
            @json($report->report_code . ' — Kec. ' . ($report->district?->name ?? ''))
        );
    });
</script>
@endpush
