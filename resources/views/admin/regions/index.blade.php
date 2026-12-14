@extends('layouts.app')
@section('title', 'Master Wilayah Provinsi Lampung — Super Admin')
@section('page_title', 'Wilayah Lampung')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Master Wilayah Provinsi Lampung</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Kelola daftar Kabupaten/Kota dan Kecamatan di Provinsi Lampung serta lihat ketersediaan Pengawas Lapangan per kecamatan.</p>
        </div>
        @if($selectedRegencyId || $search)
            <a href="{{ route('admin.regions.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <h2 class="font-bold text-[#0B132B] text-base">Tambah Kabupaten/Kota</h2>
            <form method="POST" action="{{ route('admin.regions.regencies.store') }}" class="flex flex-wrap gap-3 text-sm">
                @csrf
                <input type="text" name="code" placeholder="Kode (mis. 18.73)" required class="w-36 rounded-xl border border-slate-300 px-3.5 py-2.5">
                <input type="text" name="name" placeholder="Nama Kabupaten/Kota" required class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Tambah</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <h2 class="font-bold text-[#0B132B] text-base">Tambah Kecamatan</h2>
            <form method="POST" action="{{ route('admin.regions.districts.store') }}" class="grid sm:grid-cols-4 gap-3 text-sm">
                @csrf
                <select name="regency_id" required class="rounded-xl border border-slate-300 px-3 py-2.5">
                    <option value="">Pilih Kab/Kota</option>
                    @foreach($regencies as $reg)
                        <option value="{{ $reg->id }}">{{ $reg->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="code" placeholder="Kode (mis. 18.71.21)" required class="rounded-xl border border-slate-300 px-3 py-2.5">
                <input type="text" name="name" placeholder="Nama Kecamatan" required class="rounded-xl border border-slate-300 px-3 py-2.5">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Tambah</button>
            </form>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Regencies List --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <h2 class="font-bold text-[#0B132B] text-base">Kabupaten/Kota ({{ $regencies->count() }})</h2>
            <div class="divide-y divide-slate-100 text-xs sm:text-sm max-h-[580px] overflow-y-auto pr-1">
                @foreach($regencies as $reg)
                    <div class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <a href="{{ route('admin.regions.index', ['regency_id' => $reg->id]) }}" class="font-bold text-[#0B132B] hover:text-[#3A506B] transition">{{ $reg->name }}</a>
                            <div class="text-xs text-slate-500 mt-0.5"><span class="font-mono">{{ $reg->code }}</span> &bull; {{ $reg->districts_count }} kec.</div>
                        </div>
                        <form method="POST" action="{{ route('admin.regions.regencies.toggle', $reg) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-xl text-xs font-semibold cursor-pointer transition {{ $reg->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                                {{ $reg->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Districts List --}}
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-5">
            <form method="GET" action="{{ route('admin.regions.index') }}" class="flex flex-wrap gap-3 text-sm">
                <select name="regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                    <option value="">Semua Kab/Kota</option>
                    @foreach($regencies as $reg)
                        <option value="{{ $reg->id }}" @selected($selectedRegencyId == $reg->id)>{{ $reg->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama kecamatan..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Filter</button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm text-left">
                    <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider uppercase text-[#1C2541]">
                        <tr>
                            <th class="px-4 py-3.5">Kode</th>
                            <th class="px-4 py-3.5">Kecamatan</th>
                            <th class="px-4 py-3.5">Kab/Kota</th>
                            <th class="px-4 py-3.5">Pengawas Lapangan Aktif</th>
                            <th class="px-4 py-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($districts as $dist)
                            <tr class="hover:bg-[#F2F5F9]/70 transition">
                                <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $dist->code }}</td>
                                <td class="px-4 py-3 font-bold text-[#0B132B]">{{ $dist->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $dist->regency?->name }}</td>
                                <td class="px-4 py-3">
                                    @if($dist->activeSupervisors->isNotEmpty())
                                        @foreach($dist->activeSupervisors as $sup)
                                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#E9F7FB] text-[#1C2541] border border-[#5BC0DE]/60 text-xs font-medium">{{ $sup->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-slate-400">Belum ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.regions.districts.toggle', $dist) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-xl text-xs font-semibold cursor-pointer transition {{ $dist->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                                            {{ $dist->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $districts->links() }}</div>
        </div>
    </div>
</div>
@endsection
