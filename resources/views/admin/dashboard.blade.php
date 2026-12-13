@extends('layouts.app')
@section('title', 'Agregat Sistem — Super Admin RoadResQ Web')
@section('page_title', 'Agregat Sistem')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Laporan Agregat Tingkat Sistem — Provinsi Lampung</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Ringkasan agregasi sistem tanpa akses data pribadi pelapor, catatan internal, maupun aksi operasional.</p>
        </div>
        @if($regencyId || $dateFrom || $dateTo)
            <a href="{{ route('admin.dashboard') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 grid sm:grid-cols-4 gap-4 text-sm">
        <select name="regency_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <option value="">Semua Kab/Kota Provinsi Lampung</option>
            @foreach($regencies as $reg)
                <option value="{{ $reg->id }}" @selected($regencyId == $reg->id)>{{ $reg->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-xl border border-slate-300 px-3.5 py-2.5" title="Dari tanggal">
        <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-xl border border-slate-300 px-3.5 py-2.5" title="Sampai tanggal">
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Terapkan Filter</button>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-slate-500 font-medium">Total Laporan</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#0B132B] mt-2 tabular-nums">{{ $totals['all'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#5BC0DE]/50 p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-[#1C2541] font-medium">Non-Arsip</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#1C2541] mt-2 tabular-nums">{{ $totals['active_records'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-300 p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-slate-600 font-medium">Diarsipkan</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-2 tabular-nums">{{ $totals['archived_records'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#3A506B]/30 p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-[#3A506B] font-medium">Total Pengguna</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#0B132B] mt-2 tabular-nums">{{ $totals['users_total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200/90 p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-emerald-700 font-medium">Pengawas Aktif</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-emerald-900 mt-2 tabular-nums">{{ $totals['supervisors_active'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#F4D6B0] p-5 shadow-xs">
            <p class="text-xs sm:text-sm text-[#B45309] font-medium">Kecamatan Aktif</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#B45309] mt-2 tabular-nums">{{ $totals['districts_active'] }}</p>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-[#0B132B] mb-4 text-base">Berdasarkan Status (Non-Arsip)</h2>
            <div class="space-y-3 text-sm">
                @foreach($statuses as $st)
                    <div class="flex items-center justify-between">
                        <span>@include('components.status-badge', ['status' => $st])</span>
                        <span class="font-bold text-[#0B132B] tabular-nums">{{ $byStatus[$st->value] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-[#0B132B] mb-4 text-base">Berdasarkan Urgensi (Non-Arsip)</h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-slate-100 text-slate-600 border border-slate-200">Belum Ditentukan</span>
                    <span class="font-bold text-[#0B132B] tabular-nums">{{ $byUrgency['unset'] ?? 0 }}</span>
                </div>
                @foreach($urgencies as $urg)
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded-full text-xs border {{ $urg->badgeClasses() }}">{{ $urg->label() }}</span>
                        <span class="font-bold text-[#0B132B] tabular-nums">{{ $byUrgency[$urg->value] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-[#0B132B] mb-4 text-base">Berdasarkan Kategori Infrastruktur</h2>
            @php
                $maxCat = max(1, (int) $byCategory->max('total'));
            @endphp
            <div class="space-y-3.5 text-sm">
                @forelse($byCategory as $row)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700 font-medium">{{ $row->name }}</span>
                            <span class="font-bold text-[#0B132B] tabular-nums">{{ $row->total }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#1C2541]" style="width: {{ round(($row->total / $maxCat) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-[#0B132B] mb-4 text-base">Agregat per Kabupaten/Kota (Provinsi Lampung)</h2>
            @php
                $maxReg = max(1, (int) $byRegency->max('total'));
            @endphp
            <div class="space-y-3.5 text-sm">
                @forelse($byRegency as $row)
                    <div class="space-y-1.5 border-b border-slate-100 pb-2.5 last:border-b-0 last:pb-0">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700 font-medium">{{ $row->name }}</span>
                            <span class="font-bold text-[#0B132B] tabular-nums">{{ $row->total }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#D97706]" style="width: {{ round(($row->total / $maxReg) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada data laporan.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-[#0B132B] mb-4 text-base">Top 15 Kecamatan (Non-Arsip)</h2>
            @php
                $maxDist = max(1, (int) $byDistrict->max('total'));
            @endphp
            <div class="space-y-3.5 text-sm">
                @forelse($byDistrict as $row)
                    <div class="space-y-1.5 border-b border-slate-100 pb-2.5 last:border-b-0 last:pb-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-700 font-medium">Kec. {{ $row->district_name }} <span class="text-slate-400 font-normal">({{ $row->regency_name }})</span></span>
                            <span class="font-bold text-[#0B132B] shrink-0 tabular-nums">{{ $row->total }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#5BC0DE]" style="width: {{ round(($row->total / $maxDist) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada data laporan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
