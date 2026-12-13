@extends('layouts.app')
@section('title', $report->report_code.' — Koordinasi Pegawai Dinas')
@section('page_title', 'Koordinasi Laporan')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <a href="{{ route('dinas.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs sm:text-sm font-semibold text-[#1C2541] hover:bg-[#F2F5F9] transition shadow-xs">
            &larr; Kembali ke Daftar Global
        </a>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="font-mono text-xs sm:text-sm px-3 py-1 rounded-xl bg-[#0B132B] text-white font-semibold">{{ $report->report_code }}</span>
            @include('components.status-badge', ['status' => $report->status])
            @include('components.urgency-badge', ['urgency' => $report->urgency])
            @if($report->isArchived())
                <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Diarsipkan</span>
            @endif
        </div>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#0B132B]">{{ $report->title }}</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1.5">
            {{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }} &bull;
            <strong class="text-[#1C2541]">Kecamatan {{ $report->district?->name }}, {{ $report->regency?->name }}</strong> &bull;
            Pelapor: {{ $report->reporter?->name }} ({{ $report->reporter?->email }})
        </p>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Left Column: Report Details & Histories --}}
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-4">
                <h2 class="text-lg font-bold text-[#0B132B]">Informasi Laporan</h2>
                <p class="font-secondary text-sm sm:text-base text-slate-700 whitespace-pre-line leading-relaxed">{{ $report->description }}</p>
                <div class="grid sm:grid-cols-2 gap-3 pt-4 border-t border-slate-100 rounded-2xl bg-[#F2F5F9] p-4 text-sm text-slate-700 font-secondary">
                    <div><strong class="text-[#1C2541]">Kabupaten/Kota:</strong> {{ $report->regency?->name }}</div>
                    <div><strong class="text-[#1C2541]">Kecamatan:</strong> {{ $report->district?->name }} ({{ $report->district_detection_source === 'auto' ? 'Terdeteksi Otomatis' : 'Pilihan Manual' }})</div>
                    <div><strong class="text-[#1C2541]">Koordinat:</strong> <span class="font-mono text-xs">{{ number_format($report->latitude, 6) }}, {{ number_format($report->longitude, 6) }}</span></div>
                    <div><strong class="text-[#1C2541]">Alamat Tambahan:</strong> {{ $report->address ?: '-' }}</div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-4">Peta Lokasi Kejadian</h2>
                <div id="dinas-detail-map" class="w-full h-72 rounded-2xl border border-slate-200 overflow-hidden"></div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
                <h2 class="text-lg font-bold text-[#0B132B]">Foto Awal ({{ $report->initialImages->count() }})</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($report->initialImages as $img)
                        <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 aspect-square bg-slate-100">
                            <img src="{{ $img->url() }}" alt="Foto awal" class="w-full h-full object-cover hover:scale-105 transition">
                        </a>
                    @endforeach
                </div>

                @if($report->completionImages->isNotEmpty())
                    <h3 class="text-base font-bold text-emerald-900 pt-4 border-t border-slate-100">Foto Bukti Penyelesaian ({{ $report->completionImages->count() }})</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach($report->completionImages as $img)
                            <a href="{{ $img->url() }}" target="_blank" class="block rounded-2xl overflow-hidden border border-emerald-200 aspect-square bg-slate-100">
                                <img src="{{ $img->url() }}" alt="Foto penyelesaian" class="w-full h-full object-cover hover:scale-105 transition">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Status & Internal Notes History --}}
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
                                <p class="font-secondary text-sm sm:text-base text-slate-700"><span class="text-xs font-bold text-[#3A506B]">[Publik]</span> {{ $hist->public_note }}</p>
                            @endif
                            @if($hist->internal_note)
                                <p class="font-secondary text-sm text-[#0B132B] bg-[#FDF6EC] border border-[#F4D6B0] rounded-xl px-4 py-2.5"><span class="text-xs font-bold text-[#B45309]">[Catatan Internal]</span> {{ $hist->internal_note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Priority & Assignment Histories --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
                    <h2 class="font-bold text-[#0B132B] mb-4 text-base">Histori Urgensi</h2>
                    <div class="space-y-3 text-xs sm:text-sm">
                        @forelse($report->priorityHistories as $ph)
                            <div class="border-l-2 border-[#D97706] pl-3.5">
                                <div class="font-bold text-[#0B132B]">{{ $ph->oldUrgencyLabel() }} &rarr; {{ $ph->newUrgencyLabel() }}</div>
                                <div class="font-secondary text-slate-600 mt-0.5">{{ $ph->reason }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $ph->actor?->name }} &bull; {{ $ph->created_at?->format('d/m/Y H:i') }}</div>
                            </div>
                        @empty
                            <p class="text-slate-500">Belum ditetapkan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
                    <h2 class="font-bold text-[#0B132B] mb-4 text-base">Histori Penugasan Pengawas</h2>
                    <div class="space-y-3 text-xs sm:text-sm">
                        @forelse($report->assignments as $asgn)
                            <div class="border-l-2 {{ $asgn->isActive() ? 'border-[#5BC0DE]' : 'border-slate-300' }} pl-3.5">
                                <div class="font-bold text-[#0B132B]">
                                    {{ $asgn->fieldSupervisor?->name }}
                                    @if($asgn->isActive()) <span class="text-emerald-700">(Aktif)</span> @endif
                                </div>
                                <div class="font-secondary text-slate-600">
                                    Kec. {{ $asgn->fieldSupervisor?->district?->name ?? '-' }}
                                    @if($asgn->is_override_district) &bull; <span class="text-[#B45309] font-semibold">Ubah Kecamatan Manual</span> @endif
                                </div>
                                <div class="text-xs text-slate-400">Oleh {{ $asgn->assignedByDinas?->name }} &bull; {{ $asgn->assigned_at?->format('d/m/Y H:i') }}</div>
                                @if($asgn->ended_at)
                                    <div class="text-xs text-rose-600 mt-0.5">Berakhir {{ $asgn->ended_at->format('d/m/Y H:i') }}: {{ $asgn->end_reason }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="text-slate-500">Belum ada penugasan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Dinas Actions (Urgency & District-Recommended Supervisor Assignment) --}}
        <div class="lg:col-span-5 xl:col-span-4 space-y-6">
            @if(! $report->isArchived() && ! $report->isFinal())
                @if(! $report->activeAssignment)
                    {{-- PANEL UTAMA: Penentuan Urgensi & Penugasan Otomatis Pengawas Kecamatan --}}
                    <div class="bg-white rounded-3xl border-2 border-[#D97706] p-6 sm:p-7 space-y-5 shadow-sm">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Tindakan Pegawai Dinas</span>
                            <h2 class="text-xl font-extrabold text-[#0B132B] mt-0.5">Tentukan Urgensi &amp; Tugaskan Pengawas</h2>
                        </div>

                        <form method="POST" action="{{ route('dinas.reports.assign', $report) }}" class="space-y-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-bold text-[#1C2541] mb-2">1. Tingkat Urgensi <span class="text-rose-500">*</span></label>
                                <div class="space-y-2.5">
                                    @foreach($urgencies as $urg)
                                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 hover:bg-[#F2F5F9] transition cursor-pointer">
                                            <input type="radio" name="urgency" value="{{ $urg->value }}" @checked(old('urgency') === $urg->value) required class="mt-1">
                                            <div class="text-xs sm:text-sm">
                                                <span class="font-bold text-[#0B132B]">{{ $urg->label() }}</span>
                                                <p class="font-secondary text-slate-500 mt-0.5 leading-relaxed">{{ $urg->description() }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 space-y-3">
                                <label class="block text-sm font-bold text-[#1C2541]">2. Pengawas Lapangan Kecamatan <span class="text-rose-500">*</span></label>

                                @if($recommendation['has_active'])
                                    <div class="rounded-2xl bg-[#E9F7FB] border border-[#5BC0DE]/60 p-4 text-xs sm:text-sm text-[#1C2541] space-y-1">
                                        <div class="font-bold">&#x2705; Rekomendasi Otomatis (Kec. {{ $report->district?->name }})</div>
                                        <div>Pengawas: <strong>{{ $recommendation['primary']->name }}</strong></div>
                                        <div class="text-[#3A506B]">{{ $recommendation['primary']->email }}</div>
                                    </div>

                                    <input type="hidden" id="recommended_supervisor_id_val" value="{{ $recommendation['primary']->id }}">

                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs text-slate-600">Sesuai lokasi kejadian di Kec. {{ $report->district?->name }}</span>
                                        <button type="button" id="toggle-override-btn"
                                                class="text-xs font-bold text-[#3A506B] hover:text-[#1C2541] hover:underline cursor-pointer">
                                            Ubah Pengawas Kecamatan
                                        </button>
                                    </div>

                                    <div id="supervisor-select-wrapper" class="hidden space-y-2">
                                        <label for="field_supervisor_id" class="block text-xs font-semibold text-[#1C2541]">Pilih Pengawas Lapangan (Kecamatan Lain / Manual):</label>
                                        <select id="field_supervisor_id" name="field_supervisor_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                            @foreach($allSupervisors as $sup)
                                                <option value="{{ $sup->id }}" @selected(old('field_supervisor_id', $recommendation['primary']->id) == $sup->id)>
                                                    Kec. {{ $sup->district?->name ?? 'Belum Dipetakan' }} ({{ $sup->district?->regency?->name ?? '-' }}) — {{ $sup->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @else
                                    <div class="rounded-2xl bg-[#FDF6EC] border border-[#F4D6B0] p-4 text-xs sm:text-sm text-[#0B132B]">
                                        <strong>Belum ada Pengawas Lapangan aktif di Kecamatan {{ $report->district?->name }}.</strong>
                                        Silakan pilih Pengawas Lapangan dari kecamatan terdekat/lainnya di Provinsi Lampung:
                                    </div>
                                    <select id="field_supervisor_id" name="field_supervisor_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                        <option value="">-- Pilih Pengawas Lapangan --</option>
                                        @foreach($allSupervisors as $sup)
                                            <option value="{{ $sup->id }}" @selected(old('field_supervisor_id') == $sup->id)>
                                                Kec. {{ $sup->district?->name ?? 'Belum Dipetakan' }} ({{ $sup->district?->regency?->name ?? '-' }}) — {{ $sup->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-[#1C2541] mb-1.5">Catatan Penugasan (Opsional)</label>
                                <textarea name="assignment_note" rows="3" placeholder="Instruksi khusus untuk Pengawas Lapangan..."
                                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('assignment_note') }}</textarea>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-xl bg-[#1C2541] text-white text-sm sm:text-base font-bold hover:bg-[#3A506B] transition cursor-pointer shadow-xs">
                                Simpan Urgensi &amp; Tugaskan Pengawas
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Current Active Supervisor Summary --}}
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-2.5">
                        <h2 class="font-bold text-[#0B132B] text-base">Pengawas Lapangan Aktif</h2>
                        <div class="text-base font-extrabold text-[#1C2541]">{{ $report->activeAssignment->fieldSupervisor?->name }}</div>
                        <div class="font-secondary text-sm text-slate-600">
                            Wilayah: Kec. {{ $report->activeAssignment->fieldSupervisor?->district?->name ?? '-' }}, {{ $report->activeAssignment->fieldSupervisor?->district?->regency?->name ?? '-' }}
                        </div>
                        @if($report->activeAssignment->is_override_district)
                            <span class="inline-block text-xs px-2.5 py-0.5 rounded-full bg-[#FDF6EC] text-[#B45309] border border-[#F4D6B0] font-semibold">Penugasan Lintas Kecamatan</span>
                        @endif
                        @if(! $report->activeAssignment->fieldSupervisor?->is_active)
                            <div class="text-xs sm:text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl p-3 mt-2">
                                Akun pengawas ini sedang nonaktif. Harap segera alihkan ke Pengawas Lapangan aktif lainnya.
                            </div>
                        @endif
                    </div>

                    {{-- Form Ubah Urgensi (Eksklusif Pegawai Dinas) --}}
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                        <h2 class="font-bold text-[#0B132B] text-base">Ubah Tingkat Urgensi</h2>
                        <form method="POST" action="{{ route('dinas.reports.urgency', $report) }}" class="space-y-3.5">
                            @csrf
                            <select name="urgency" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                @foreach($urgencies as $urg)
                                    <option value="{{ $urg->value }}" @selected($report->urgency === $urg)>{{ $urg->label() }}</option>
                                @endforeach
                            </select>
                            <textarea name="reason" rows="3" required minlength="5" placeholder="Alasan perubahan urgensi (wajib, terlihat oleh pelapor & pengawas)..."
                                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#D97706] text-white text-sm font-bold hover:bg-[#B45309] transition cursor-pointer">
                                Perbarui Urgensi
                            </button>
                        </form>
                    </div>

                    {{-- Form Alihkan Pengawas Lapangan --}}
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                        <h2 class="font-bold text-[#0B132B] text-base">Alihkan ke Pengawas Kecamatan Lain</h2>
                        <form method="POST" action="{{ route('dinas.reports.reassign', $report) }}" class="space-y-3.5">
                            @csrf
                            <select name="field_supervisor_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                <option value="">-- Pilih Pengawas Pengganti --</option>
                                @foreach($allSupervisors as $sup)
                                    @if($sup->id !== $report->activeAssignment->field_supervisor_id)
                                        <option value="{{ $sup->id }}">
                                            Kec. {{ $sup->district?->name ?? '-' }} ({{ $sup->district?->regency?->name ?? '-' }}) — {{ $sup->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <textarea name="end_reason" rows="3" required minlength="5" placeholder="Alasan pengalihan penugasan (wajib)..."
                                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                            <input type="text" name="assignment_note" placeholder="Catatan untuk pengawas baru (opsional)"
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer">
                                Alihkan Penugasan
                            </button>
                        </form>
                    </div>
                @endif
            @else
                <div class="bg-[#F2F5F9] rounded-3xl border border-slate-200 p-6 text-sm text-slate-600">
                    Laporan ini sudah berstatus final atau diarsipkan sehingga tingkat urgensi dan penugasan tidak dapat diubah lagi.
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
            'dinas-detail-map',
            {{ $report->latitude }},
            {{ $report->longitude }},
            @json($report->report_code . ' — Kec. ' . ($report->district?->name ?? ''))
        );

        const toggleBtn = document.getElementById('toggle-override-btn');
        const wrapper = document.getElementById('supervisor-select-wrapper');
        const selectEl = document.getElementById('field_supervisor_id');
        const recVal = document.getElementById('recommended_supervisor_id_val')?.value;

        toggleBtn?.addEventListener('click', () => {
            const isHidden = wrapper.classList.toggle('hidden');
            if (isHidden && recVal && selectEl) {
                selectEl.value = recVal;
                toggleBtn.textContent = 'Ubah Pengawas Kecamatan';
            } else {
                toggleBtn.textContent = 'Gunakan Rekomendasi Otomatis';
            }
        });
    });
</script>
@endpush
