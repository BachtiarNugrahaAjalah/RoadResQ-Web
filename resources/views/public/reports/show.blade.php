@extends(auth()->check() ? 'layouts.app' : 'layouts.public')
@section('title', $publicData['report_code'].' — Detail Laporan Publik')
@section('page_title', 'Detail Laporan Publik')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <a href="{{ route('public.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs sm:text-sm font-semibold text-[#1C2541] hover:bg-[#F2F5F9] transition shadow-xs">
            &larr; Kembali ke Daftar Laporan Publik
        </a>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="font-mono text-xs sm:text-sm px-3 py-1 rounded-xl bg-[#0B132B] text-white font-semibold">{{ $publicData['report_code'] }}</span>
            @include('components.status-badge', ['status' => $report->status])
            @include('components.urgency-badge', ['urgency' => $report->urgency])
        </div>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#0B132B]">{{ $publicData['title'] }}</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1.5">
            {{ $publicData['infrastructure_category'] }} &bull; {{ $publicData['damage_category'] }} &bull;
            Kecamatan {{ $publicData['district'] }}, {{ $publicData['regency'] }} &bull;
            Dilaporkan {{ $report->created_at?->format('d M Y H:i') }} WIB
        </p>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            {{-- Description --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-4">
                <h2 class="text-lg font-bold text-[#0B132B]">Deskripsi Kerusakan</h2>
                <p class="font-secondary text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $publicData['description'] }}</p>
                @if($publicData['address'])
                    <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">
                        <span class="font-semibold text-[#1C2541]">Keterangan Alamat:</span> {{ $publicData['address'] }}
                    </div>
                @endif
            </div>

            {{-- Initial Photos --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-4">Foto Awal Kerusakan ({{ count($publicData['initial_images']) }})</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($publicData['initial_images'] as $img)
                        <a href="{{ $img['url'] }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 aspect-square bg-slate-100">
                            <img src="{{ $img['url'] }}" alt="Foto awal" class="w-full h-full object-cover hover:scale-105 transition">
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Completion Photos --}}
            @if(count($publicData['completion_images']) > 0)
                <div class="bg-white rounded-3xl border border-emerald-200 shadow-xs p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-emerald-900 mb-4">Foto Bukti Penyelesaian ({{ count($publicData['completion_images']) }})</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($publicData['completion_images'] as $img)
                            <a href="{{ $img['url'] }}" target="_blank" class="block rounded-2xl overflow-hidden border border-emerald-200 aspect-square bg-slate-100">
                                <img src="{{ $img['url'] }}" alt="Foto penyelesaian" class="w-full h-full object-cover hover:scale-105 transition">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Public Status Timeline --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#0B132B] mb-5">Riwayat Status &amp; Catatan Perkembangan</h2>
                <div class="space-y-4">
                    @foreach($report->statusHistories as $hist)
                        <div class="border-l-2 border-[#5BC0DE] pl-4 pb-1">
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
        </div>

        {{-- Sidebar Map --}}
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B132B]">Peta Lokasi Kejadian</h2>
                <div id="public-detail-map" class="w-full h-72 rounded-2xl border border-slate-200 overflow-hidden"></div>
                <div class="rounded-2xl bg-[#F2F5F9] border border-slate-200/70 p-4 text-sm text-slate-700 space-y-1.5 font-secondary">
                    <div><strong class="text-[#1C2541]">Kabupaten/Kota:</strong> {{ $publicData['regency'] }}</div>
                    <div><strong class="text-[#1C2541]">Kecamatan:</strong> {{ $publicData['district'] }}</div>
                    <div><strong class="text-[#1C2541]">Koordinat:</strong> <span class="font-mono text-xs">{{ number_format($publicData['latitude'], 6) }}, {{ number_format($publicData['longitude'], 6) }}</span></div>
                </div>
                <a href="https://www.openstreetmap.org/?mlat={{ $publicData['latitude'] }}&mlon={{ $publicData['longitude'] }}#map=16/{{ $publicData['latitude'] }}/{{ $publicData['longitude'] }}"
                   target="_blank" rel="noopener"
                   class="block text-center py-2.5 rounded-xl bg-[#1C2541] text-white text-xs sm:text-sm font-semibold hover:bg-[#3A506B] transition">
                    Buka di OpenStreetMap &nearr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.RoadResQMap?.initDetailMap(
            'public-detail-map',
            {{ $publicData['latitude'] }},
            {{ $publicData['longitude'] }},
            @json($publicData['report_code'] . ' — Kec. ' . $publicData['district'])
        );
    });
</script>
@endpush
