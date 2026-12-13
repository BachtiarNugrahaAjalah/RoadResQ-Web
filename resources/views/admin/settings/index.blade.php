@extends('layouts.app')
@section('title', 'Konfigurasi Sistem — Super Admin')
@section('page_title', 'Konfigurasi Sistem')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Konfigurasi Sistem &amp; Wilayah Provinsi Lampung</h1>
        <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Pengaturan parameter dasar aplikasi (kredensial database dan SMTP tetap dikelola aman melalui file <code>.env</code>).</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-7 sm:p-8 space-y-6">
        @csrf
        @method('PUT')
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($configs as $cfg)
                <div class="rounded-2xl bg-[#F2F5F9]/70 border border-slate-200/80 p-4 sm:p-5 space-y-2">
                    <label class="block text-sm font-bold text-[#0B132B] font-mono">{{ $cfg->key }}</label>
                    @if($cfg->description)
                        <p class="font-secondary text-xs text-slate-600 leading-relaxed">{{ $cfg->description }}</p>
                    @endif
                    <input type="text" name="configs[{{ $cfg->key }}]" value="{{ old("configs.{$cfg->key}", $cfg->value) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm">
                    @if($cfg->updatedByUser)
                        <p class="text-[11px] text-slate-500">Terakhir diperbarui oleh {{ $cfg->updatedByUser->name }} ({{ $cfg->updated_at?->format('d/m/Y H:i') }})</p>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1C2541] text-white text-sm sm:text-base font-bold hover:bg-[#3A506B] transition cursor-pointer shadow-xs">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>
@endsection
