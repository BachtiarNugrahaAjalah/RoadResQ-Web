@extends('layouts.app')
@section('title', 'Buat Laporan Kerusakan — RoadResQ Web Provinsi Lampung')
@section('page_title', 'Buat Laporan Baru')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Buat Laporan Kerusakan Infrastruktur</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">
            Tandai lokasi kerusakan pada peta Provinsi Lampung dan unggah bukti foto. Tingkat urgensi akan dinilai dan ditetapkan secara objektif oleh Pegawai Dinas setelah laporan diterima.
        </p>
    </div>

    <form method="POST" action="{{ route('masyarakat.reports.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. Kategori & Deskripsi --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-5">
            <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#D97706] text-white text-sm font-bold shrink-0 shadow-xs">1</span>
                <div>
                    <h2 class="text-lg font-bold text-[#0B132B]">Detail Kerusakan</h2>
                    <p class="font-secondary text-xs sm:text-sm text-slate-500">Pilih kategori infrastruktur, jenis kerusakan, serta jelaskan kondisi di lapangan.</p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="infrastructure_category_id" class="block text-sm font-semibold text-[#1C2541] mb-2">Kategori Infrastruktur <span class="text-rose-500">*</span></label>
                    <select id="infrastructure_category_id" name="infrastructure_category_id" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
                        <option value="">-- Pilih Kategori Infrastruktur --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('infrastructure_category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="damage_category_id" class="block text-sm font-semibold text-[#1C2541] mb-2">Jenis Kerusakan <span class="text-rose-500">*</span></label>
                    <select id="damage_category_id" name="damage_category_id" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
                        <option value="">-- Pilih Jenis Kerusakan --</option>
                        @foreach($oldDamages as $dmg)
                            <option value="{{ $dmg->id }}" @selected(old('damage_category_id') == $dmg->id)>{{ $dmg->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="title" class="block text-sm font-semibold text-[#1C2541] mb-2">Judul Laporan <span class="text-rose-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="200"
                       placeholder="Contoh: Jalan berlubang parah di depan Pasar Kedaton"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#1C2541] mb-2">Deskripsi Kerusakan <span class="text-rose-500">*</span></label>
                <textarea id="description" name="description" rows="4" required minlength="10"
                          placeholder="Jelaskan kondisi kerusakan, perkiraan ukuran, dampak ke pengguna jalan, atau patokan sekitar..."
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">{{ old('description') }}</textarea>
            </div>
        </div>

        {{-- 2. Lokasi Peta Interaktif Leaflet + OpenStreetMap + Nominatim --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#1C2541] text-[#5BC0DE] text-sm font-bold shrink-0 shadow-xs">2</span>
                    <div>
                        <h2 class="text-lg font-bold text-[#0B132B]">Lokasi Kejadian (Peta Provinsi Lampung)</h2>
                        <p class="font-secondary text-xs sm:text-sm text-slate-500">Peta langsung memusat ke lokasi Anda saat ini. Klik peta atau geser pin untuk menandai titik kerusakan.</p>
                    </div>
                </div>
                <button type="button" id="btn-locate-me"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#5BC0DE] text-[#0B132B] text-xs sm:text-sm font-bold hover:bg-[#3FAFD1] transition cursor-pointer shrink-0 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    Lokasi Saya Sekarang
                </button>
            </div>

            <div id="map-geocode-status" class="text-xs sm:text-sm px-4 py-2.5 rounded-xl border bg-[#E9F7FB] text-[#1C2541] border-[#5BC0DE]/50">
                Memuat peta dan mengambil lokasi Anda saat ini...
            </div>

            <div id="report-picker-map" class="w-full h-96 sm:h-[440px] rounded-2xl border border-slate-300 overflow-hidden"></div>

            <input type="hidden" id="district_detection_source" name="district_detection_source" value="{{ old('district_detection_source', 'manual') }}">

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-[#1C2541] mb-2">Latitude <span class="text-rose-500">*</span></label>
                    <input id="latitude" type="number" step="any" name="latitude" value="{{ old('latitude') }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base font-mono">
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-[#1C2541] mb-2">Longitude <span class="text-rose-500">*</span></label>
                    <input id="longitude" type="number" step="any" name="longitude" value="{{ old('longitude') }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base font-mono">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="regency_id" class="block text-sm font-semibold text-[#1C2541] mb-2">Kabupaten/Kota (Provinsi Lampung) <span class="text-rose-500">*</span></label>
                    <select id="regency_id" name="regency_id" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                        @foreach($regencies as $reg)
                            <option value="{{ $reg->id }}" @selected(old('regency_id') == $reg->id)>{{ $reg->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="district_id" class="block text-sm font-semibold text-[#1C2541] mb-2">Kecamatan <span class="text-rose-500">*</span></label>
                    <select id="district_id" name="district_id" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($oldDistricts as $dist)
                            <option value="{{ $dist->id }}" @selected(old('district_id') == $dist->id)>{{ $dist->name }}</option>
                        @endforeach
                    </select>
                    <p class="font-secondary text-xs text-slate-500 mt-1.5">Otomatis terisi dari titik peta via Nominatim; Anda tetap dapat mengoreksinya secara manual.</p>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-semibold text-[#1C2541] mb-2">Alamat / Keterangan Lokasi Tambahan (Opsional)</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}" maxlength="500"
                       placeholder="Contoh: Jl. Teuku Umar No. 12, dekat jembatan penyeberangan"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:text-base">
            </div>
        </div>

        {{-- 3. Unggah Foto Awal --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-5">
            <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#3A506B] text-[#F4D6B0] text-sm font-bold shrink-0 shadow-xs">3</span>
                <div>
                    <h2 class="text-lg font-bold text-[#0B132B]">Bukti Foto Awal <span class="text-rose-500">*</span></h2>
                    <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-0.5">Wajib minimal 1 dan maksimal 15 foto. Format JPEG atau WebP, ukuran maksimal 1 MB per foto. Metadata EXIF dihapus otomatis demi privasi Anda.</p>
                </div>
            </div>

            <div class="rounded-2xl border-2 border-dashed border-[#3A506B]/35 bg-[#F2F5F9] p-6 hover:border-[#5BC0DE] transition">
                <input id="images" type="file" name="images[]" multiple required accept="image/jpeg,image/webp"
                       class="block w-full text-sm text-slate-700 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs sm:file:text-sm file:font-semibold file:bg-[#1C2541] file:text-white hover:file:bg-[#3A506B] cursor-pointer">
            </div>
            <div id="photo-preview" class="grid grid-cols-3 sm:grid-cols-5 gap-3.5"></div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="font-secondary text-xs sm:text-sm text-slate-600">Catatan: Setelah dikirim, laporan tidak dapat diedit (namun dapat dibatalkan selama berstatus Menunggu Verifikasi).</p>
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#D97706] text-white font-bold text-base hover:bg-[#B45309] transition cursor-pointer shadow-sm shadow-[#D97706]/25 shrink-0">
                Kirim Laporan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Cascading Kategori Infrastruktur -> Jenis Kerusakan
        const infraSelect = document.getElementById('infrastructure_category_id');
        const damageSelect = document.getElementById('damage_category_id');

        infraSelect?.addEventListener('change', async () => {
            const val = infraSelect.value;
            if (!val) {
                damageSelect.innerHTML = '<option value="">-- Pilih Jenis Kerusakan --</option>';
                return;
            }
            damageSelect.innerHTML = '<option value="">Memuat jenis kerusakan...</option>';
            const res = await fetch(`/lookup/infrastructure-categories/${val}/damages`, {
                headers: { Accept: 'application/json' },
            });
            const json = await res.json();
            damageSelect.innerHTML = '<option value="">-- Pilih Jenis Kerusakan --</option>';
            for (const item of (json.data || [])) {
                damageSelect.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            }
        });

        // 2. Leaflet + OpenStreetMap + Nominatim auto-center picker
        window.RoadResQMap?.initReportPicker({
            mapId: 'report-picker-map',
            defaultLat: {{ config('roadresq.region.default_lat', -5.4292) }},
            defaultLng: {{ config('roadresq.region.default_lng', 105.2610) }},
            defaultZoom: {{ config('roadresq.region.default_zoom', 11) }},
            userZoom: {{ config('roadresq.region.user_location_zoom', 16) }},
            latInputId: 'latitude',
            lngInputId: 'longitude',
            regencySelectId: 'regency_id',
            districtSelectId: 'district_id',
            detectionSourceInputId: 'district_detection_source',
            addressInputId: 'address',
            statusElementId: 'map-geocode-status',
            locateBtnId: 'btn-locate-me',
            districtsUrlBase: '/lookup/regencies',
            reverseGeocodeUrl: '/lookup/reverse-geocode',
        });

        // 3. Client-side photo preview & instant feedback
        const fileInput = document.getElementById('images');
        const previewEl = document.getElementById('photo-preview');
        fileInput?.addEventListener('change', () => {
            previewEl.innerHTML = '';
            const files = Array.from(fileInput.files || []);
            if (files.length > 15) {
                alert('Maksimal 15 foto awal per laporan.');
            }
            files.slice(0, 15).forEach((file) => {
                const card = document.createElement('div');
                card.className = 'rounded-xl border border-slate-200 overflow-hidden bg-slate-50 text-xs p-1.5';
                const img = document.createElement('img');
                img.className = 'w-full h-24 object-cover rounded-lg';
                img.src = URL.createObjectURL(file);
                const label = document.createElement('div');
                const sizeKb = Math.round(file.size / 1024);
                label.className = 'mt-1.5 truncate ' + (file.size > 1024 * 1024 ? 'text-rose-600 font-bold' : 'text-slate-600');
                label.textContent = `${sizeKb} KB`;
                card.appendChild(img);
                card.appendChild(label);
                previewEl.appendChild(card);
            });
        });
    });
</script>
@endpush
