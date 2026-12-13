<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->appNotifications()
            ->with('report')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function open(Request $request, AppNotification $notification): RedirectResponse
    {
        $user = $request->user();
        if ($notification->user_id !== $user->id) {
            abort(403);
        }

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        if ($notification->report) {
            $report = $notification->report;

            if ($user->isMasyarakat() && $report->reporter_id === $user->id) {
                return redirect()->route('masyarakat.reports.show', $report);
            }
            if ($user->isDinas()) {
                return redirect()->route('dinas.reports.show', $report);
            }
            if ($user->isPengawas() && $report->isAssignedTo($user) && ! $report->isArchived()) {
                return redirect()->route('pengawas.reports.show', $report);
            }
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()
            ->appNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
