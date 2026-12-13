@extends('layouts.app')
@section('title', 'Profil Saya — RoadResQ Web')
@section('page_title', 'Profil Saya')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Profil &amp; Keamanan Akun</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Kelola informasi dasar dan kata sandi akun Anda.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8">
            <h2 class="text-lg font-bold text-[#0B132B] mb-5">Informasi Akun</h2>
            <div class="mb-6 text-sm text-slate-700 space-y-2 bg-[#F2F5F9] p-4 sm:p-5 rounded-2xl border border-slate-200/80 font-secondary">
                <div><strong class="text-[#1C2541]">Email:</strong> {{ $user->email }}</div>
                <div><strong class="text-[#1C2541]">Role:</strong> {{ $user->role->label() }}</div>
                @if($user->isPengawas())
                    <div>
                        <strong class="text-[#1C2541]">Wilayah Kecamatan:</strong>
                        @if($user->district)
                            Kecamatan {{ $user->district->name }}, {{ $user->district->regency?->name }}
                        @else
                            <span class="text-[#B45309] font-medium">Belum dipetakan</span>
                        @endif
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#1C2541] mb-2">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm sm:text-base">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer shadow-xs">
                    Simpan Nama
                </button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8">
            <h2 class="text-lg font-bold text-[#0B132B] mb-5">Ubah Kata Sandi</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-[#1C2541] mb-2">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm sm:text-base">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#1C2541] mb-2">Kata Sandi Baru (min. 8 karakter)</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm sm:text-base">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#1C2541] mb-2">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm sm:text-base">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer shadow-xs">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
