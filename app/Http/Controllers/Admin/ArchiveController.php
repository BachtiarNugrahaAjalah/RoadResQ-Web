<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Regency;
use App\Models\Report;
use App\Services\ReportWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function __construct(
        private readonly ReportWorkflowService $workflow,
    ) {}

    /**
     * Non-PII administrative index of FINAL reports only (Selesai, Ditolak, Dibatalkan).
     */
    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->only(['q', 'regency_id', 'status', 'archive_state']);

        $query = Report::query()
            ->select([
                'id', 'report_code', 'regency_id', 'district_id',
                'infrastructure_category_id', 'damage_category_id',
                'title', 'status', 'created_at', 'archived_at', 'archived_by',
            ])
            ->finalStatuses()
            ->with([
                'regency',
                'district',
                'infrastructureCategory',
                'damageCategory',
                'archiveHistories.actor',
            ]);

        if (! empty($filters['status']) && in_array($filters['status'], ReportStatus::finalValues(), true)) {
            $query->where('status', $filters['status']);
        }

        if (($filters['archive_state'] ?? '') === 'archived') {
            $query->onlyArchived();
        } elseif (($filters['archive_state'] ?? '') === 'unarchived') {
            $query->notArchived();
        }

        if (! empty($filters['regency_id'])) {
            $query->where('regency_id', (int) $filters['regency_id']);
        }

        if (! empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $query->where(function ($q) use ($search) {
                $q->where('report_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $reports = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $reports->getCollection()->map(fn (Report $r) => $r->toArchiveIndexArray())->values(),
            ]);
        }

        $regencies = Regency::active()->get();
        $finalStatuses = ReportStatus::finalStatuses();

        return view('admin.archives.index', compact('reports', 'filters', 'regencies', 'finalStatuses'));
    }

    public function archive(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reason.required' => 'Alasan pengarsipan wajib diisi.',
        ]);

        $this->workflow->archiveReport($request->user(), $report, $validated['reason']);

        return back()->with('success', "Laporan {$report->report_code} berhasil diarsipkan (tanpa penghapusan permanen).");
    }

    public function restore(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reason.required' => 'Alasan pemulihan arsip wajib diisi.',
        ]);

        $this->workflow->restoreReport($request->user(), $report, $validated['reason']);

        return back()->with('success', "Laporan {$report->report_code} berhasil dipulihkan dari arsip.");
    }
}
