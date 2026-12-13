@extends('layouts.app')
@section('title', 'Pusat Notifikasi — RoadResQ Web')
@section('page_title', 'Notifikasi')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Pusat Notifikasi</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Riwayat pemberitahuan dalam aplikasi untuk akun Anda.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-[#1C2541] hover:bg-[#F2F5F9] transition cursor-pointer shadow-xs">
                Tandai Semua Sudah Dibaca
            </button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $item)
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start justify-between gap-4 {{ $item->isUnread() ? 'bg-[#FDF6EC]/70' : '' }} hover:bg-slate-50/70 transition">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        @if($item->isUnread())
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D97706] inline-block shrink-0"></span>
                        @endif
                        <h2 class="font-bold text-sm sm:text-base text-[#0B132B]">{{ $item->title }}</h2>
                    </div>
                    <p class="font-secondary text-sm text-slate-600 whitespace-pre-line leading-relaxed">{{ $item->message }}</p>
                    <p class="text-xs text-slate-400 tabular-nums">{{ $item->created_at?->format('d M Y H:i') }} WIB</p>
                </div>
                <form method="POST" action="{{ route('notifications.open', $item) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#1C2541] text-white text-xs sm:text-sm font-semibold hover:bg-[#3A506B] transition cursor-pointer">
                        Buka
                    </button>
                </form>
            </div>
        @empty
            <div class="p-14 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
        @endforelse
    </div>

    <div>{{ $notifications->links() }}</div>
</div>
@endsection
