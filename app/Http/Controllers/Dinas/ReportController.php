<?php

namespace App\Http\Controllers\Dinas;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Models\Report;
use App\Models\User;
use App\Services\ReportExportService;
use App\Services\ReportWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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
        $unassignedCount = Report::query()
            ->notArchived()
            ->whereIn('status', array_map(fn (ReportStatus $s) => $s->value, ReportStatus::activeStatuses()))
            ->whereDoesntHave('activeAssignment')
            ->count();

        $statusCounts = Report::query()
            ->notArchived()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $urgencyCounts = Report::query()
            ->notArchived()
            ->whereNotNull('urgency')
            ->selectRaw('urgency, count(*) as total')
            ->groupBy('urgency')
            ->pluck('total', 'urgency');

        $deactivatedWithWork = Report::query()
            ->notArchived()
            ->whereIn('status', array_map(fn (ReportStatus $s) => $s->value, ReportStatus::activeStatuses()))
            ->whereHas('activeAssignment.fieldSupervisor', fn ($q) => $q->where('is_active', false))
            ->count();

        $topRegencies = Report::query()
            ->notArchived()
            ->join('regencies', 'regencies.id', '=', 'reports.regency_id')
            ->select('regencies.name', DB::raw('count(reports.id) as total'))
            ->groupBy('regencies.id', 'regencies.name')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $pendingReports = Report::query()
            ->notArchived()
            ->where('status', ReportStatus::MenungguVerifikasi->value)
            ->whereDoesntHave('activeAssignment')
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $recentNotifications = $request->user()
            ->appNotifications()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dinas.dashboard', compact(
            'unassignedCount',
            'statusCounts',
            'urgencyCounts',
            'deactivatedWithWork',
            'topRegencies',
            'pendingReports',
            'recentNotifications',
        ));
    }

    public function index(Request $request): View
    {
        $filters = $request->only([
            'q', 'regency_id', 'district_id', 'infrastructure_category_id',
            'status', 'urgency', 'assignment_state', 'date_from', 'date_to', 'include_archived',
        ]);

        $query = Report::query()
            ->with([
                'regency',
                'district',
                'infrastructureCategory',
                'damageCategory',
                'activeAssignment.fieldSupervisor.district',
            ]);

        if (empty($filters['include_archived'])) {
            $query->notArchived();
        }

        $reports = $query->applyFilters($filters)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $regencies = Regency::active()->get();
        $districts = ! empty($filters['regency_id'])
            ? District::query()->where('regency_id', (int) $filters['regency_id'])->active()->get()
            : collect();
        $categories = InfrastructureCategory::active()->get();
        $statuses = ReportStatus::cases();
        $urgencies = ReportUrgency::cases();

        return view('dinas.reports.index', compact(
            'reports', 'filters', 'regencies', 'districts', 'categories', 'statuses', 'urgencies'
        ));
    }

    public function show(Report $report): View
    {
        $report->load([
            'reporter',
            'regency',
            'district',
            'infrastructureCategory',
            'damageCategory',
            'initialImages.uploader',
            'completionImages.uploader',
            'activeAssignment.fieldSupervisor.district.regency',
            'activeAssignment.recommendedSupervisor',
            'activeAssignment.assignedByDinas',
            'assignments.fieldSupervisor.district',
            'assignments.assignedByDinas',
            'assignments.endedByUser',
            'statusHistories.actor',
            'priorityHistories.actor',
        ]);

        $recommendation = $this->workflow->recommendSupervisorsForDistrict($report->district_id);

        $allSupervisors = User::query()
            ->with('district.regency')
            ->activeSupervisors()
            ->orderBy('name')
            ->get()
            ->sortBy(fn (User $u) => ($u->district?->regency?->name ?? 'ZZZ').' - '.($u->district?->name ?? 'ZZZ').' - '.$u->name)
            ->values();

        $urgencies = ReportUrgency::cases();

        return view('dinas.reports.show', compact(
            'report', 'recommendation', 'allSupervisors', 'urgencies'
        ));
    }

    public function assign(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'urgency' => ['required', Rule::in(ReportUrgency::values())],
            'field_supervisor_id' => ['required', 'integer', 'exists:users,id'],
            'assignment_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'urgency.required' => 'Tingkat urgensi wajib ditentukan oleh Pegawai Dinas.',
            'field_supervisor_id.required' => 'Pengawas Lapangan wajib dipilih.',
        ]);

        $supervisor = User::query()->findOrFail((int) $validated['field_supervisor_id']);

        $this->workflow->assignAndSetUrgency(
            dinas: $request->user(),
            report: $report,
            urgency: ReportUrgency::from($validated['urgency']),
            supervisor: $supervisor,
            assignmentNote: $validated['assignment_note'] ?? null,
        );

        return redirect()->route('dinas.reports.show', $report)
            ->with('success', "Urgensi ditetapkan dan laporan berhasil ditugaskan kepada {$supervisor->name}. Notifikasi telah dikirim.");
    }

    public function updateUrgency(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'urgency' => ['required', Rule::in(ReportUrgency::values())],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reason.required' => 'Alasan perubahan urgensi wajib diisi.',
        ]);

        $this->workflow->updateUrgency(
            dinas: $request->user(),
            report: $report,
            newUrgency: ReportUrgency::from($validated['urgency']),
            reason: $validated['reason'],
        );

        return redirect()->route('dinas.reports.show', $report)
            ->with('success', 'Tingkat urgensi berhasil diperbarui dan diberitahukan kepada pelapor serta Pengawas Lapangan.');
    }

    public function reassign(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'field_supervisor_id' => ['required', 'integer', 'exists:users,id'],
            'end_reason' => ['required', 'string', 'min:5', 'max:1000'],
            'assignment_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'end_reason.required' => 'Alasan pengalihan Pengawas Lapangan wajib diisi.',
        ]);

        $newSupervisor = User::query()->findOrFail((int) $validated['field_supervisor_id']);

        $this->workflow->reassignSupervisor(
            dinas: $request->user(),
            report: $report,
            newSupervisor: $newSupervisor,
            reason: $validated['end_reason'],
            assignmentNote: $validated['assignment_note'] ?? null,
        );

        return redirect()->route('dinas.reports.show', $report)
            ->with('success', "Penugasan berhasil dialihkan kepada {$newSupervisor->name}.");
    }

    public function exportsIndex(Request $request): View
    {
        $filters = $request->only([
            'q', 'regency_id', 'district_id', 'infrastructure_category_id',
            'status', 'urgency', 'date_from', 'date_to', 'include_archived',
        ]);

        $previewCount = $this->exporter->scopedQueryForUser($request->user(), $filters)->count();
        $regencies = Regency::active()->get();
        $districts = ! empty($filters['regency_id'])
            ? District::query()->where('regency_id', (int) $filters['regency_id'])->active()->get()
            : collect();
        $categories = InfrastructureCategory::active()->get();
        $statuses = ReportStatus::cases();
        $urgencies = ReportUrgency::cases();

        return view('dinas.exports.index', compact(
            'filters', 'previewCount', 'regencies', 'districts', 'categories', 'statuses', 'urgencies'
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
}
