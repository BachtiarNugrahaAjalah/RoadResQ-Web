@extends('layouts.app')
@section('title', 'Log Pengiriman Email — Super Admin')
@section('page_title', 'Log Email')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B132B]">Monitoring Log Pengiriman Email (Mailpit / SMTP)</h1>
            <p class="font-secondary text-sm sm:text-base text-slate-600 mt-1">Pantau status pengiriman email antrean dan picu percobaan ulang manual apabila terjadi kegagalan.</p>
        </div>
        @if($status || $event)
            <a href="{{ route('admin.email-logs.index') }}" class="text-xs sm:text-sm font-semibold text-[#3A506B] hover:text-[#1C2541] underline shrink-0">
                Reset Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('admin.email-logs.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-wrap gap-3.5 text-sm">
        <select name="delivery_status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5">
            <option value="">Semua Status Pengiriman</option>
            <option value="queued" @selected($status === 'queued')>Queued</option>
            <option value="sent" @selected($status === 'sent')>Sent</option>
            <option value="failed" @selected($status === 'failed')>Failed</option>
        </select>
        <select name="event_type" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5">
            <option value="">Semua Event</option>
            <option value="new_report_submitted" @selected($event === 'new_report_submitted')>Laporan Baru ke Dinas</option>
            <option value="assignment_created" @selected($event === 'assignment_created')>Penugasan Pengawas</option>
            <option value="assignment_reassigned" @selected($event === 'assignment_reassigned')>Pengalihan Penugasan</option>
            <option value="status_changed" @selected($event === 'status_changed')>Perubahan Status ke Pelapor</option>
            <option value="report_cancelled" @selected($event === 'report_cancelled')>Pembatalan Laporan</option>
            <option value="password_reset" @selected($event === 'password_reset')>Reset Kata Sandi</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C2541] text-white font-semibold hover:bg-[#3A506B] transition cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm text-left">
                <thead class="bg-[#F2F5F9] border-b border-slate-200 text-xs font-semibold tracking-wider uppercase text-[#1C2541]">
                    <tr>
                        <th class="px-5 py-4">Waktu</th>
                        <th class="px-5 py-4">Event &amp; Laporan</th>
                        <th class="px-5 py-4">Penerima &amp; Subjek</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Error / Retry</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-[#F2F5F9]/70 transition">
                            <td class="px-5 py-3.5 text-slate-500 tabular-nums">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="font-mono text-xs bg-[#F2F5F9] text-[#1C2541] px-2 py-0.5 rounded">{{ $log->event_type }}</span>
                                @if($log->report)
                                    <div class="text-slate-500 text-xs mt-1 font-mono">{{ $log->report->report_code }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-[#0B132B]">{{ $log->recipient_email }}</div>
                                <div class="font-secondary text-slate-600 text-xs sm:text-sm">{{ $log->subject }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $log->delivery_status === 'sent' ? 'bg-emerald-100 text-emerald-800' : ($log->delivery_status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-[#FDF6EC] text-[#B45309] border border-[#F4D6B0]') }}">
                                    {{ strtoupper($log->delivery_status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-xs">
                                <div>Retry: {{ $log->retry_count }}</div>
                                @if($log->error_message)
                                    <div class="text-rose-600 truncate text-xs" title="{{ $log->error_message }}">{{ $log->error_message }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($log->delivery_status !== 'sent')
                                    <form method="POST" action="{{ route('admin.email-logs.retry', $log) }}">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#1C2541] text-white text-xs font-semibold hover:bg-[#3A506B] transition cursor-pointer">Retry</button>
                                    </form>
                                @else
                                    <span class="text-slate-400 tabular-nums">{{ $log->sent_at?->format('H:i:s') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada log pengiriman email.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $logs->links() }}</div>
</div>
@endsection
