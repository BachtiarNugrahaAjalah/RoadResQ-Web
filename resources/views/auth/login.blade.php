@extends('layouts.auth')
@section('title', 'Masuk — RoadResQ Web')
@section('auth_headline')
Laporkan cepat, pantau perbaikan infrastruktur Lampung
@endsection
@section('auth_description', 'Sampaikan laporan kerusakan jalan, jembatan, drainase, dan fasilitas publik secara transparan hingga ditangani dinas terkait.')

@section('content')
<div>
    <div class="mb-7">
        <h1 class="text-3xl font-extrabold text-[#0B132B] tracking-tight">Selamat datang kembali</h1>
        <p class="font-secondary text-sm text-slate-500 mt-1.5 leading-relaxed">
            Masuk untuk melanjutkan pelaporan dan pemantauan infrastruktur di Provinsi Lampung.
        </p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-[#1C2541] mb-2">
                Email <span class="text-rose-500">*</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@email.com"
                   class="w-full rounded-xl bg-white border border-slate-300 px-4 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-semibold text-[#1C2541]">
                    Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] hover:underline">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl bg-white border border-slate-300 pl-4 pr-12 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
                <button type="button"
                        data-toggle-password="password"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#1C2541] transition cursor-pointer">
                    <svg data-eye-show class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <svg data-eye-hide class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                </button>
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm text-slate-600 cursor-pointer select-none">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#1C2541] focus:ring-[#5BC0DE]">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#1C2541] text-white text-sm sm:text-base font-bold hover:bg-[#0B132B] transition cursor-pointer shadow-sm">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-[#D97706] font-bold hover:text-[#B45309] hover:underline">Daftar gratis</a>
    </p>
</div>
@endsection
