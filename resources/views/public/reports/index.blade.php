@extends(auth()->check() ? 'layouts.app' : 'layouts.public')
@section('title', 'Daftar Laporan Publik — RoadResQ Web Provinsi Lampung')
@section('page_title', 'Laporan Publik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Laporan Publik Terverifikasi</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Transparansi tindak lanjut kerusakan infrastruktur di seluruh Provinsi Lampung. Identitas pelapor dan catatan internal tidak ditampilkan.</p>
        </div>
        @if(!empty(array_filter($filters ?? [])))
            <a href="{{ route('public.reports.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('public.reports.index') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4 text-sm">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode, judul, atau alamat..."
                       class="w-full rounded-xl border border-slate-300 pl-10 pr-4 py-2.5 text-sm">
            </div>

            <select name="regency_id" id="filter_regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="">Semua Kabupaten/Kota</option>
                @foreach($regencies as $reg)
                    <option value="{{ $reg->id }}" @selected(($filters['regency_id'] ?? '') == $reg->id)>{{ $reg->name }}</option>
                @endforeach
            </select>

            <select name="district_id" id="filter_district_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="">Semua Kecamatan</option>
                @foreach($districts as $dist)
                    <option value="{{ $dist->id }}" @selected(($filters['district_id'] ?? '') == $dist->id)>{{ $dist->name }}</option>
                @endforeach
            </select>

            <select name="infrastructure_category_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(($filters['infrastructure_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="">Semua Status Publik</option>
                @foreach($publicStatuses as $st)
                    <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>

            <select name="urgency" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="">Semua Tingkat Urgensi</option>
                @foreach($urgencies as $urg)
                    <option value="{{ $urg->value }}" @selected(($filters['urgency'] ?? '') === $urg->value)>{{ $urg->label() }}</option>
                @endforeach
            </select>

            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" title="Dari tanggal">
            <div class="flex gap-2">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" title="Sampai tanggal">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer shrink-0">Filter</button>
            </div>
        </div>
    </form>

    @if($reports->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-14 text-center">
            <p class="text-base font-semibold text-[#0B132B]">Tidak ada laporan publik yang cocok dengan kriteria pencarian Anda.</p>
            <p class="font-secondary text-sm text-slate-500 mt-1.5">Coba ubah filter wilayah, kategori, atau kata kunci pencarian.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($reports as $report)
                <a href="{{ route('public.reports.show', $report) }}"
                   class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition duration-200 flex flex-col">
                    <div class="relative h-52 bg-slate-100 overflow-hidden">
                        @if($report->initialImages->first())
                            <img src="{{ $report->initialImages->first()->url() }}" alt="{{ $report->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Tidak ada foto</div>
                        @endif
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-xl bg-[#0B132B]/85 backdrop-blur-xs text-white font-mono text-xs font-medium shadow-xs border border-[#3A506B]/60">
                            {{ $report->report_code }}
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                @include('components.status-badge', ['status' => $report->status])
                                @include('components.urgency-badge', ['urgency' => $report->urgency])
                            </div>
                            <h2 class="text-base font-bold text-[#0B132B] group-hover:text-[#3A506B] transition line-clamp-2">{{ $report->title }}</h2>
                            <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-1.5">{{ $report->infrastructureCategory?->name }} &bull; {{ $report->damageCategory?->name }}</p>
                        </div>
                        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs text-slate-500 font-secondary">
                            <span class="inline-flex items-center gap-1.5 truncate">
                                <svg class="w-4 h-4 text-[#3A506B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                </svg>
                                <span class="truncate">Kec. {{ $report->district?->name }}, {{ $report->regency?->name }}</span>
                            </span>
                            <span class="shrink-0 tabular-nums">{{ $report->created_at?->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div>{{ $reports->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('filter_regency_id')?.addEventListener('change', async function () {
        const districtEl = document.getElementById('filter_district_id');
        if (!this.value) {
            districtEl.innerHTML = '<option value="">Semua Kecamatan</option>';
            return;
        }
        const res = await fetch(`/lookup/regencies/${this.value}/districts`, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        districtEl.innerHTML = '<option value="">Semua Kecamatan</option>';
        for (const d of (json.data || [])) {
            districtEl.innerHTML += `<option value="${d.id}">${d.name}</option>`;
        }
    });
</script>
@endpush
