@extends('layouts.app')
@section('title', 'Manajemen Pengguna & Pengawas Kecamatan — Super Admin')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Manajemen Pengguna, Role &amp; Pengawas Kecamatan</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Kelola akun internal/masyarakat serta pemetaan wilayah Kecamatan untuk setiap Pengawas Lapangan di Provinsi Lampung.</p>
        </div>
        @if($search || $roleFilter)
            <a href="{{ route('admin.users.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    {{-- Form Tambah Akun --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7">
        <h2 class="text-lg font-bold text-[#0B132B] mb-4">Tambah Pengguna Baru</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3.5 text-sm">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" required class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <input type="password" name="password" placeholder="Kata sandi (min 8)" required minlength="8" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            <select name="role" id="new_user_role" required class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                @foreach($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            <select name="district_id" id="new_user_district" class="rounded-xl border border-slate-300 px-3.5 py-2.5">
                <option value="">-- Kecamatan (Wajib utk Pengawas) --</option>
                @foreach($districts as $dist)
                    <option value="{{ $dist->id }}" @selected(old('district_id') == $dist->id)>
                        {{ $dist->regency?->name }} — Kec. {{ $dist->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#D97706] text-white font-bold hover:bg-[#B45309] transition cursor-pointer shadow-xs">+ Tambah</button>
        </form>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-wrap gap-3.5 text-sm">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 flex-1 min-w-[220px]">
        <select name="role" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5">
            <option value="">Semua Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->value }}" @selected($roleFilter === $role->value)>{{ $role->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Filter</button>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider uppercase text-[#1C2541]">
                    <tr>
                        <th class="px-5 py-4">Pengguna</th>
                        <th class="px-5 py-4">Role</th>
                        <th class="px-5 py-4">Kecamatan (Pengawas)</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Reset Sandi (Opsional)</th>
                        <th class="px-5 py-4 text-right">Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-[#F2F5F9]/60 transition">
                            <td class="px-5 py-3.5" colspan="6">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="grid lg:grid-cols-12 gap-3 items-center">
                                    @csrf
                                    @method('PUT')
                                    <div class="lg:col-span-3 space-y-1">
                                        <input type="text" name="name" value="{{ $u->name }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-[#0B132B]">
                                        <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                    </div>
                                    <div class="lg:col-span-2">
                                        <select name="role" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->value }}" @selected($u->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="lg:col-span-3">
                                        <select name="district_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm">
                                            <option value="">-- Tidak ada --</option>
                                            @foreach($districts as $dist)
                                                <option value="{{ $dist->id }}" @selected($u->district_id == $dist->id)>
                                                    {{ $dist->regency?->name }} — Kec. {{ $dist->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <select name="is_active" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs sm:text-sm">
                                            <option value="1" @selected($u->is_active)>Aktif</option>
                                            <option value="0" @selected(! $u->is_active)>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="lg:col-span-2">
                                        <input type="password" name="password" placeholder="Sandi baru..." minlength="8" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm">
                                    </div>
                                    <div class="lg:col-span-1 text-right">
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#1C2541] text-white text-xs sm:text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>
</div>
@endsection
