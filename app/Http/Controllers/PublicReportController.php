<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Models\District;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function home(): View
    {
        $stats = [
            'total_published' => Report::query()->published()->count(),
            'diverifikasi' => Report::query()->published()->where('status', ReportStatus::Diverifikasi->value)->count(),
            'dalam_penanganan' => Report::query()->published()->where('status', ReportStatus::DalamPenanganan->value)->count(),
            'selesai' => Report::query()->published()->where('status', ReportStatus::Selesai->value)->count(),
            'regencies_count' => Regency::active()->count(),
            'districts_count' => District::active()->count(),
        ];

        $latestReports = Report::query()
            ->published()
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory', 'initialImages'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('public.home', compact('stats', 'latestReports'));
    }

    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->only([
            'q', 'regency_id', 'district_id', 'infrastructure_category_id',
            'status', 'urgency', 'date_from', 'date_to',
        ]);

        // Restrict status filter on public endpoint to published statuses only
        if (! empty($filters['status']) && ! in_array($filters['status'], ReportStatus::publicValues(), true)) {
            $filters['status'] = null;
        }

        $reports = Report::query()
            ->published()
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory', 'initialImages'])
            ->applyFilters($filters)
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $reports->getCollection()->map(fn (Report $r) => $r->toPublicArray())->values(),
                'meta' => [
                    'current_page' => $reports->currentPage(),
                    'last_page' => $reports->lastPage(),
                    'total' => $reports->total(),
                ],
            ]);
        }

        $regencies = Regency::active()->get();
        $districts = ! empty($filters['regency_id'])
            ? District::query()->where('regency_id', (int) $filters['regency_id'])->active()->get()
            : collect();
        $categories = InfrastructureCategory::active()->get();
        $publicStatuses = ReportStatus::publicStatuses();
        $urgencies = ReportUrgency::cases();

        return view('public.reports.index', compact(
            'reports', 'filters', 'regencies', 'districts', 'categories', 'publicStatuses', 'urgencies'
        ));
    }

    public function show(Request $request, Report $report): View|JsonResponse
    {
        if (! $report->isPubliclyVisible()) {
            abort(404, 'Laporan publik tidak ditemukan.');
        }

        $report->load([
            'regency',
            'district',
            'infrastructureCategory',
            'damageCategory',
            'initialImages',
            'completionImages',
            'statusHistories',
        ]);

        $publicData = $report->toPublicArray();

        if ($request->expectsJson()) {
            return response()->json(['data' => $publicData]);
        }

        return view('public.reports.show', [
            'report' => $report,
            'publicData' => $publicData,
        ]);
    }
}
