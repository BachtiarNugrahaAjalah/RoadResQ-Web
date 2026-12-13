<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailNotificationLog;
use App\Models\SystemConfiguration;
use App\Services\NotificationDispatcherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemController extends Controller
{
    public function __construct(
        private readonly NotificationDispatcherService $notifier,
    ) {}

    public function emailLogs(Request $request): View
    {
        $status = $request->query('delivery_status');
        $event = $request->query('event_type');

        $logs = EmailNotificationLog::query()
            ->with(['report:id,report_code'])
            ->when($status, fn ($q) => $q->where('delivery_status', $status))
            ->when($event, fn ($q) => $q->where('event_type', $event))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.email-logs.index', compact('logs', 'status', 'event'));
    }

    public function retryEmail(EmailNotificationLog $log): RedirectResponse
    {
        $this->notifier->retryEmail($log);

        return back()->with('success', "Email #{$log->id} dimasukkan kembali ke antrean pengiriman.");
    }

    public function settings(): View
    {
        $configs = SystemConfiguration::query()->with('updatedByUser')->orderBy('key')->get();

        return view('admin.settings.index', compact('configs'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'configs' => ['required', 'array'],
            'configs.*' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['configs'] as $key => $value) {
            SystemConfiguration::query()
                ->where('key', $key)
                ->update([
                    'value' => $value !== null ? trim($value) : null,
                    'updated_by' => $request->user()->id,
                ]);
        }

        return back()->with('success', 'Konfigurasi sistem berhasil disimpan.');
    }
}
