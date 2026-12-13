@extends('layouts.app')
@section('title', 'Kategori Infrastruktur & Kerusakan — Super Admin')
@section('page_title', 'Kategori Infrastruktur')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Manajemen Kategori Infrastruktur &amp; Jenis Kerusakan</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Menonaktifkan kategori infrastruktur otomatis menyembunyikan kategori beserta seluruh jenis kerusakan di bawahnya pada form laporan baru tanpa menghapus histori lama.</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <h2 class="font-bold text-[#0B132B] text-base">Tambah Kategori Infrastruktur</h2>
            <form method="POST" action="{{ route('admin.categories.infra.store') }}" class="space-y-3.5 text-sm">
                @csrf
                <input type="text" name="name" placeholder="Nama kategori (mis. Taman Kota)" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                <input type="text" name="description" placeholder="Deskripsi singkat (opsional)" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">+ Tambah Kategori</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-4">
            <h2 class="font-bold text-[#0B132B] text-base">Tambah Jenis Kerusakan</h2>
            <form method="POST" action="{{ route('admin.categories.damage.store') }}" class="space-y-3.5 text-sm">
                @csrf
                <select name="infrastructure_category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                    <option value="">-- Pilih Kategori Infrastruktur --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="name" placeholder="Nama jenis kerusakan" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                <input type="text" name="description" placeholder="Deskripsi singkat (opsional)" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">+ Tambah Jenis Kerusakan</button>
            </form>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach($categories as $cat)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-[#0B132B]">{{ $cat->name }}</h3>
                        <p class="font-secondary text-xs sm:text-sm text-slate-500 mt-0.5">{{ $cat->description }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.categories.infra.toggle', $cat) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer transition {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                            {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                </div>

                <div class="pt-3.5 border-t border-slate-100 space-y-2 text-xs sm:text-sm">
                    @forelse($cat->damageCategories as $dmg)
                        <div class="flex items-center justify-between py-1">
                            <span class="{{ $dmg->is_active && $cat->is_active ? 'text-slate-800 font-medium' : 'text-slate-400 line-through' }}">{{ $dmg->name }}</span>
                            <form method="POST" action="{{ route('admin.categories.damage.toggle', $dmg) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-xl text-xs font-semibold cursor-pointer transition {{ $dmg->is_active ? 'bg-[#E9F7FB] text-[#1C2541] border border-[#5BC0DE]/60 hover:bg-[#5BC0DE]/25' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                    {{ $dmg->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-slate-400 text-sm">Belum ada jenis kerusakan.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
