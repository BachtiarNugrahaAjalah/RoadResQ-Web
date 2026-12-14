@extends('layouts.app')
@section('title', $report->report_code.' — Penanganan Pengawas Lapangan')
@section('page_title', 'Penanganan Lapangan')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <a href="{{ route('pengawas.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs sm:text-sm font-semibold text-[#1C2541] hover:bg-[#F2F5F9] transition shadow-xs">
            &larr; Kembali ke Tugas Saya
        </a>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="font-mono text-xs sm:text-sm px-3 py-1 rounded-xl bg-[#0B132B] text-white font-semibold">{{ $report->report_code }}</span>
            @include('components.status-badge', ['status' => $report->status])
            @include('components.urgency-badge', ['urgency' => $report->urgency])
        </div>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#0B132B]">{{ $report->title }}</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1.5">
            {{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }} &bull;
            Kecamatan {{ $report->district?->name }}, {{ $report->regency?->name }} &bull;
            Pelapor: {{ $report->reporter?->name }} ({{ $report->reporter?->email }})
        </p>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Left Column --}}
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-[#0B132B]">Detail Laporan</h2>
                    <span class="text-xs font-medium text-slate-500">Urgensi ditetapkan Pegawai Dinas (hanya-baca)</span>
                </div>
                <p class="font-secondary text-sm sm:text-base text-slate-700 whitespace-pre-line leading-relaxed">{{ $report->description }}</p>
                <div class="grid sm:grid-cols-2 gap-3 pt-4 border-t border-slate-100 rounded-2xl bg-[#F2F5F9] p-4 text-sm text-slate-700 font-secondary">
                    <div><strong class="text-[#1C2541]">Kabupaten/Kota:</strong> {{ $report->regency?->name }}</div>
                    <div><strong class="text-[#1C2541]">Kecamatan:</strong> {{ $report->district?->name }}</div>
                    <div><strong class="text-[#1C2541]">Koordinat:</strong> <span class="font-mono text-xs">{{ number_format($report->latitude, 6) }}, {{ number_format($report->longitude, 6) }}</span></div>
                    <div><strong class="text-[#1C2541]">Alamat:</strong> {{ $report->address ?: '-' }}</div>
                </div>
                @if($report->activeAssignment?->assignment_note)
                    <div class="rounded-2xl bg-[#E9F7FB] border border-[#5BC0DE]/60 p-4 text-sm text-[#1C2541] font-secondary">
                        <strong>Catatan Penugasan dari Pegawai Dinas ({{ $report->activeAssignment->assignedByDinas?->name }}):</strong>
                        {{ $report->activeAssignment->assignment_note }}
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-4">Peta Lokasi Kejadian</h2>
                <div id="pengawas-detail-map" class="w-full h-72 rounded-2xl border border-slate-200 overflow-hidden"></div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
                <h2 class="text-lg font-bold text-[#0B132B]">Foto Awal ({{ $report->initialImages->count() }}/15)</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($report->initialImages as $img)
                        <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 aspect-square bg-slate-100">
                            <img src="{{ $img->url() }}" alt="Foto awal" class="w-full h-full object-cover hover:scale-105 transition">
                        </a>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-base font-bold text-emerald-900 mb-3">Foto Bukti Penyelesaian ({{ $report->completionImages->count() }}/15 — Kuota Terpisah)</h3>
                    @if($report->completionImages->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($report->completionImages as $img)
                                <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-emerald-200 aspect-square bg-slate-100">
                                    <img src="{{ $img->url() }}" alt="Foto penyelesaian" class="w-full h-full object-cover hover:scale-105 transition">
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="font-secondary text-sm text-slate-500">Belum ada foto penyelesaian yang diunggah (minimal 1 wajib sebelum Selesai).</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-5">Riwayat Status, Catatan Perkembangan &amp; Catatan Internal</h2>
                <div class="space-y-4">
                    @foreach($report->statusHistories as $hist)
                        <div class="border-l-2 border-[#5BC0DE] pl-4 space-y-1.5">
                            <div class="text-xs sm:text-sm flex flex-wrap items-center gap-2">
                                <span class="font-bold text-[#0B132B]">{{ $hist->newStatusLabel() }}</span>
                                <span class="text-slate-500">oleh {{ $hist->actor?->name }}</span>
                                <span class="text-slate-400 tabular-nums">{{ $hist->created_at?->format('d M Y H:i') }} WIB</span>
                            </div>
                            @if($hist->public_note)
                                <p class="font-secondary text-sm sm:text-base text-slate-700"><span class="text-xs font-bold text-[#3A506B]">[Publik/Pelapor]</span> {{ $hist->public_note }}</p>
                            @endif
                            @if($hist->internal_note)
                                <p class="font-secondary text-sm text-[#0B132B] bg-[#FDF6EC] border border-[#F4D6B0] rounded-xl px-4 py-2.5"><span class="text-xs font-bold text-[#B45309]">[Catatan Internal]</span> {{ $hist->internal_note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Operational Actions (NO Urgency Edit!) --}}
        <div class="lg:col-span-5 xl:col-span-4 space-y-6">
            <div class="bg-[#0B132B] text-white rounded-3xl p-6 space-y-1.5 shadow-sm border border-[#3A506B]/60">
                <p class="text-xs uppercase tracking-wider text-[#5BC0DE] font-semibold">Tingkat Urgensi (Ditetapkan Pegawai Dinas)</p>
                <p class="text-xl font-extrabold text-[#F4D6B0]">{{ $report->urgencyLabel() }}</p>
                @if($report->urgency)
                    <p class="font-secondary text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $report->urgency->description() }}</p>
                @endif
            </div>

            @if($report->status === \App\Enums\ReportStatus::MenungguVerifikasi)
                {{-- Verifikasi --}}
                <div class="bg-white rounded-3xl border border-[#5BC0DE]/60 shadow-xs p-6 space-y-4">
                    <h2 class="text-lg font-bold text-[#0B132B]">Verifikasi Laporan</h2>
                    <form method="POST" action="{{ route('pengawas.reports.verify', $report) }}" class="space-y-3.5">
                        @csrf
                        <textarea name="public_note" rows="3" placeholder="Catatan perkembangan untuk pelapor/publik (opsional)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                        <textarea name="internal_note" rows="2" placeholder="Catatan internal untuk Dinas/Pengawas (tidak tampil ke publik)..." class="w-full rounded-xl border border-[#F4D6B0] bg-[#FDF6EC]/50 px-3.5 py-2.5 text-sm"></textarea>
                        <button type="submit" class="w-full py-3 rounded-xl bg-[#1C2541] text-white text-sm font-bold hover:bg-[#3A506B] transition cursor-pointer">
                            ✓ Verifikasi &amp; Publikasikan
                        </button>
                    </form>
                </div>

                {{-- Tolak --}}
                <div class="bg-white rounded-3xl border border-rose-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-lg font-bold text-rose-900">Tolak Laporan</h2>
                    <form method="POST" action="{{ route('pengawas.reports.reject', $report) }}" class="space-y-3.5">
                        @csrf
                        <textarea name="reason" rows="3" required minlength="5" placeholder="Alasan penolakan (WAJIB, ditampilkan ke pelapor)..." class="w-full rounded-xl border border-rose-300 px-3.5 py-2.5 text-sm"></textarea>
                        <textarea name="internal_note" rows="2" placeholder="Catatan internal tambahan (opsional)..." class="w-full rounded-xl border border-[#F4D6B0] bg-[#FDF6EC]/50 px-3.5 py-2.5 text-sm"></textarea>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition cursor-pointer">
                            Tolak Laporan
                        </button>
                    </form>
                </div>
            @elseif($report->status === \App\Enums\ReportStatus::Diverifikasi)
                <div class="bg-white rounded-3xl border border-[#3A506B]/40 shadow-xs p-6 space-y-4">
                    <h2 class="text-lg font-bold text-[#0B132B]">Mulai Penanganan Lapangan</h2>
                    <form method="POST" action="{{ route('pengawas.reports.start', $report) }}" class="space-y-3.5">
                        @csrf
                        <textarea name="public_note" rows="3" placeholder="Catatan perkembangan untuk pelapor/publik (opsional)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                        <textarea name="internal_note" rows="2" placeholder="Catatan internal (khusus internal)..." class="w-full rounded-xl border border-[#F4D6B0] bg-[#FDF6EC]/50 px-3.5 py-2.5 text-sm"></textarea>
                        <button type="submit" class="w-full py-3 rounded-xl bg-[#1C2541] text-white text-sm font-bold hover:bg-[#3A506B] transition cursor-pointer">
                            Ubah ke Dalam Penanganan
                        </button>
                    </form>
                </div>
            @elseif($report->status === \App\Enums\ReportStatus::DalamPenanganan)
                {{-- Pembaruan Progres Berkala & Upload Foto Penyelesaian --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                    <h2 class="font-bold text-[#0B132B] text-base">Tambah Catatan Progres / Unggah Foto Penyelesaian</h2>
                    <form method="POST" action="{{ route('pengawas.reports.progress', $report) }}" enctype="multipart/form-data" class="space-y-3.5">
                        @csrf
                        <textarea name="public_note" rows="3" placeholder="Catatan perkembangan (terlihat pelapor & publik)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                        <textarea name="internal_note" rows="2" placeholder="Catatan internal (khusus Pengawas & Pegawai Dinas)..." class="w-full rounded-xl border border-[#F4D6B0] bg-[#FDF6EC]/50 px-3.5 py-2.5 text-sm"></textarea>
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-[#1C2541] mb-1.5">Unggah Foto Penyelesaian (JPEG/WebP, maks 1 MB/foto)</label>
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/webp" class="w-full text-xs sm:text-sm">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer">
                            Simpan Progres
                        </button>
                    </form>
                </div>

                {{-- Selesaikan Laporan --}}
                <div class="bg-white rounded-3xl border-2 border-emerald-500 shadow-xs p-6 space-y-4">
                    <h2 class="text-lg font-bold text-emerald-900">Selesaikan Laporan</h2>
                    <p class="font-secondary text-xs sm:text-sm text-slate-600">Wajib tersedia minimal 1 foto penyelesaian (maks 15 foto, JPEG/WebP, maks 1 MB/foto). Saat ini tersedia: <strong>{{ $report->completionImages->count() }} foto</strong>.</p>
                    <form method="POST" action="{{ route('pengawas.reports.complete', $report) }}" enctype="multipart/form-data" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-[#1C2541] mb-1.5">Foto Penyelesaian {{ $report->completionImages->isEmpty() ? '(Wajib minimal 1)' : '(Tambah opsional)' }}</label>
                            <input type="file" name="images[]" multiple @required($report->completionImages->isEmpty()) accept="image/jpeg,image/webp" class="w-full text-xs sm:text-sm">
                        </div>
                        <textarea name="public_note" rows="3" placeholder="Ringkasan penyelesaian untuk pelapor & publik..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                        <textarea name="internal_note" rows="2" placeholder="Catatan internal penyelesaian (opsional)..." class="w-full rounded-xl border border-[#F4D6B0] bg-[#FDF6EC]/50 px-3.5 py-2.5 text-sm"></textarea>
                        <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition cursor-pointer">
                            ✓ Tandai Selesai
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-[#F2F5F9] rounded-3xl border border-slate-200 p-6 text-sm text-slate-600">
                    Laporan ini telah berstatus final (<strong>{{ $report->status->label() }}</strong>) dan tidak dapat diubah lagi.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.RoadResQMap?.initDetailMap(
            'pengawas-detail-map',
            {{ $report->latitude }},
            {{ $report->longitude }},
            @json($report->report_code . ' — Kec. ' . ($report->district?->name ?? ''))
        );
    });
</script>
@endpush
