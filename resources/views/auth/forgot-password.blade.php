@extends('layouts.auth')
@section('title', 'Lupa Kata Sandi — RoadResQ Web')
@section('auth_headline')
Pulihkan akses akun RoadResQ Anda
@endsection
@section('auth_description', 'Kami akan mengirimkan tautan pemulihan kata sandi ke alamat email yang terdaftar pada akun RoadResQ Web Anda.')

@section('content')
<div>
    <div class="mb-7">
        <h1 class="text-3xl font-extrabold text-[#0B132B] tracking-tight">Lupa kata sandi</h1>
        <p class="font-secondary text-sm text-slate-500 mt-1.5 leading-relaxed">
            Masukkan email terdaftar untuk menerima tautan pengaturan ulang kata sandi.
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-[#1C2541] mb-2">
                Email Terdaftar <span class="text-rose-500">*</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@email.com"
                   class="w-full rounded-xl bg-white border border-slate-300 px-4 py-3 text-sm sm:text-base text-[#0B132B] placeholder:text-slate-400 focus:border-[#3A506B] focus:ring-2 focus:ring-[#5BC0DE]/35 focus:outline-none transition">
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#1C2541] text-white text-sm sm:text-base font-bold hover:bg-[#0B132B] transition cursor-pointer shadow-sm">
            Kirim Tautan Reset
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Ingat kata sandi Anda?
        <a href="{{ route('login') }}" class="text-[#3A506B] font-bold hover:text-[#1C2541] hover:underline">Kembali ke Masuk</a>
    </p>
</div>
@endsection
