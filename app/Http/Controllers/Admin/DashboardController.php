<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Regency;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $regencyId = $request->query('regency_id');

        $baseQuery = Report::query()
            ->when($dateFrom, fn ($q) => $q->whereDate('reports.created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('reports.created_at', '<=', $dateTo))
            ->when($regencyId, fn ($q) => $q->where('reports.regency_id', (int) $regencyId));

        $totals = [
            'all' => (clone $baseQuery)->count(),
            'active_records' => (clone $baseQuery)->whereNull('archived_at')->count(),
            'archived_records' => (clone $baseQuery)->whereNotNull('archived_at')->count(),
            'users_total' => User::query()->count(),
            'supervisors_active' => User::query()->activeSupervisors()->count(),
            'districts_active' => District::active()->count(),
        ];

        $byStatus = (clone $baseQuery)
            ->whereNull('archived_at')
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byUrgency = (clone $baseQuery)
            ->whereNull('archived_at')
            ->selectRaw("COALESCE(urgency, 'unset') as urgency_key, count(*) as total")
            ->groupBy('urgency_key')
            ->pluck('total', 'urgency_key');

        $byCategory = (clone $baseQuery)
            ->whereNull('reports.archived_at')
            ->join('infrastructure_categories', 'infrastructure_categories.id', '=', 'reports.infrastructure_category_id')
            ->select('infrastructure_categories.name', DB::raw('count(reports.id) as total'))
            ->groupBy('infrastructure_categories.id', 'infrastructure_categories.name')
            ->orderByDesc('total')
            ->get();

        $byRegency = (clone $baseQuery)
            ->whereNull('reports.archived_at')
            ->join('regencies', 'regencies.id', '=', 'reports.regency_id')
            ->select('regencies.name', DB::raw('count(reports.id) as total'))
            ->groupBy('regencies.id', 'regencies.name')
            ->orderByDesc('total')
            ->get();

        $byDistrict = (clone $baseQuery)
            ->whereNull('reports.archived_at')
            ->join('districts', 'districts.id', '=', 'reports.district_id')
            ->join('regencies', 'regencies.id', '=', 'districts.regency_id')
            ->select('districts.name as district_name', 'regencies.name as regency_name', DB::raw('count(reports.id) as total'))
            ->groupBy('districts.id', 'districts.name', 'regencies.name')
            ->orderByDesc('total')
            ->limit(15)
            ->get();

        $regencies = Regency::active()->get();
        $statuses = ReportStatus::cases();
        $urgencies = ReportUrgency::cases();
        $roles = UserRole::cases();

        return view('admin.dashboard', compact(
            'totals', 'byStatus', 'byUrgency', 'byCategory', 'byRegency', 'byDistrict',
            'regencies', 'statuses', 'urgencies', 'roles', 'dateFrom', 'dateTo', 'regencyId'
        ));
    }
}
