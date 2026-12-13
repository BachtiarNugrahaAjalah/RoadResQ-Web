@extends('layouts.auth')
@section('title', 'Registrasi Masyarakat — RoadResQ Web')
@section('auth_headline')
Mulai laporkan kerusakan di sekitar Anda
@endsection
@section('auth_description', 'Dengan satu akun gratis, kirim laporan kerusakan lengkap dengan titik peta GPS dan foto serta pantau penanganannya secara real-time.')

@section('content')
<div>
    <div class="mb-7">
        <h1 class="text-3xl font-extrabold text-[#0B132B] tracking-tight">Buat akun masyarakat</h1>
        <p class="font-secondary text-sm text-slate-500 mt-1.5 leading-relaxed">
            Daftar gratis untuk mengirim dan memantau laporan infrastruktur di Provinsi Lampung.
        </p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-[#1C2541] mb-1.5">
                Nama Lengkap <span class="text-rose-500">*</span>
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   placeholder="Masukkan nama lengkap"
                   class="w-full rounded-xl bg-white border border-slate-300 px-4 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-[#1C2541] mb-1.5">
                Email <span class="text-rose-500">*</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   placeholder="nama@email.com"
                   class="w-full rounded-xl bg-white border border-slate-300 px-4 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-[#1C2541] mb-1.5">
                Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required minlength="8"
                       placeholder="Minimal 8 karakter"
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

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-[#1C2541] mb-1.5">
                Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                       placeholder="Ulangi kata sandi"
                       class="w-full rounded-xl bg-white border border-slate-300 pl-4 pr-12 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
                <button type="button"
                        data-toggle-password="password_confirmation"
                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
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

        <button type="submit" class="w-full mt-2 py-3.5 rounded-xl bg-[#D97706] text-white text-sm sm:text-base font-bold hover:bg-[#B45309] transition cursor-pointer shadow-sm shadow-[#D97706]/25">
            Daftar Akun Masyarakat
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-[#1C2541] font-bold hover:text-[#3A506B] hover:underline">Masuk sekarang</a>
    </p>
</div>
@endsection
