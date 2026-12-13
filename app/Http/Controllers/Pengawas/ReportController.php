<?php

namespace App\Http\Controllers\Pengawas;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Http\Controllers\Controller;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Services\ReportExportService;
use App\Services\ReportWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportWorkflowService $workflow,
        private readonly ReportExportService $exporter,
    ) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user()->load('district.regency');

        $statusCounts = Report::query()
            ->notArchived()
            ->assignedTo($user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $urgencyCounts = Report::query()
            ->notArchived()
            ->assignedTo($user->id)
            ->whereNotNull('urgency')
            ->selectRaw('urgency, count(*) as total')
            ->groupBy('urgency')
            ->pluck('total', 'urgency');

        $recentAssigned = Report::query()
            ->notArchived()
            ->assignedTo($user->id)
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $recentNotifications = $user->appNotifications()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('pengawas.dashboard', compact(
            'user', 'statusCounts', 'urgencyCounts', 'recentAssigned', 'recentNotifications'
        ));
    }

    public function index(Request $request): View
    {
        $user = $request->user()->load('district.regency');
        $filters = $request->only([
            'q', 'infrastructure_category_id', 'status', 'urgency', 'date_from', 'date_to',
        ]);

        $reports = Report::query()
            ->notArchived()
            ->assignedTo($user->id)
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory', 'activeAssignment'])
            ->applyFilters($filters)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $categories = InfrastructureCategory::active()->get();
        $statuses = ReportStatus::cases();
        $urgencies = ReportUrgency::cases();

        return view('pengawas.reports.index', compact(
            'user', 'reports', 'filters', 'categories', 'statuses', 'urgencies'
        ));
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $report->load([
            'reporter',
            'regency',
            'district',
            'infrastructureCategory',
            'damageCategory',
            'initialImages.uploader',
            'completionImages.uploader',
            'activeAssignment.assignedByDinas',
            'statusHistories.actor',
            'priorityHistories.actor',
        ]);

        return view('pengawas.reports.show', compact('report'));
    }

    public function verify(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $validated = $request->validate([
            'public_note' => ['nullable', 'string', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->workflow->verifyReport(
            supervisor: $request->user(),
            report: $report,
            publicNote: $validated['public_note'] ?? null,
            internalNote: $validated['internal_note'] ?? null,
        );

        return redirect()->route('pengawas.reports.show', $report)
            ->with('success', 'Laporan berhasil diverifikasi dan kini dipublikasikan di halaman publik.');
    }

    public function reject(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $this->workflow->rejectReport(
            supervisor: $request->user(),
            report: $report,
            reason: $validated['reason'],
            internalNote: $validated['internal_note'] ?? null,
        );

        return redirect()->route('pengawas.reports.show', $report)
            ->with('success', 'Laporan telah ditolak dengan alasan yang diteruskan ke pelapor.');
    }

    public function startHandling(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $validated = $request->validate([
            'public_note' => ['nullable', 'string', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->workflow->startHandling(
            supervisor: $request->user(),
            report: $report,
            publicNote: $validated['public_note'] ?? null,
            internalNote: $validated['internal_note'] ?? null,
        );

        return redirect()->route('pengawas.reports.show', $report)
            ->with('success', 'Status laporan diperbarui menjadi Dalam Penanganan.');
    }

    public function progress(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $maxPhotos = (int) config('roadresq.photos.max_completion', 15);
        $maxKb = (int) config('roadresq.photos.max_size_kb', 1024);

        $validated = $request->validate([
            'public_note' => ['nullable', 'string', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array', "max:{$maxPhotos}"],
            'images.*' => ['file', 'mimetypes:image/jpeg,image/webp', "max:{$maxKb}"],
        ]);

        $this->workflow->addProgressUpdate(
            supervisor: $request->user(),
            report: $report,
            publicNote: $validated['public_note'] ?? null,
            internalNote: $validated['internal_note'] ?? null,
            completionFiles: $request->file('images', []),
        );

        return redirect()->route('pengawas.reports.show', $report)
            ->with('success', 'Catatan progres dan/atau foto penyelesaian berhasil disimpan.');
    }

    public function complete(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeAssignedReport($request->user(), $report);

        $maxPhotos = (int) config('roadresq.photos.max_completion', 15);
        $maxKb = (int) config('roadresq.photos.max_size_kb', 1024);

        $validated = $request->validate([
            'public_note' => ['nullable', 'string', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array', "max:{$maxPhotos}"],
            'images.*' => ['file', 'mimetypes:image/jpeg,image/webp', "max:{$maxKb}"],
        ]);

        $this->workflow->completeReport(
            supervisor: $request->user(),
            report: $report,
            publicNote: $validated['public_note'] ?? null,
            internalNote: $validated['internal_note'] ?? null,
            completionFiles: $request->file('images', []),
        );

        return redirect()->route('pengawas.reports.show', $report)
            ->with('success', 'Laporan berhasil dinyatakan Selesai! Pelapor telah diberi notifikasi.');
    }

    public function exportsIndex(Request $request): View
    {
        $filters = $request->only([
            'q', 'infrastructure_category_id', 'status', 'urgency', 'date_from', 'date_to',
        ]);

        $previewCount = $this->exporter->scopedQueryForUser($request->user(), $filters)->count();
        $categories = InfrastructureCategory::active()->get();
        $statuses = ReportStatus::cases();
        $urgencies = ReportUrgency::cases();

        return view('pengawas.exports.index', compact(
            'filters', 'previewCount', 'categories', 'statuses', 'urgencies'
        ));
    }

    public function exportPdf(Request $request): StreamedResponse
    {
        return $this->exporter->exportPdf($request->user(), $request->all());
    }

    public function exportXlsx(Request $request): StreamedResponse
    {
        return $this->exporter->exportXlsx($request->user(), $request->all());
    }

    private function authorizeAssignedReport($user, Report $report): void
    {
        if ($report->isArchived() || ! $report->isAssignedTo($user)) {
            abort(403, 'Anda hanya dapat mengakses laporan yang memiliki penugasan aktif kepada Anda.');
        }
    }
}
