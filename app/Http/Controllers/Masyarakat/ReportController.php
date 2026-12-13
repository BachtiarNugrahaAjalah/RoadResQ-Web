<?php

namespace App\Http\Controllers\Masyarakat;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\DamageCategory;
use App\Models\District;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Models\Report;
use App\Services\ReportWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportWorkflowService $workflow,
    ) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $counts = Report::query()
            ->where('reporter_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => $counts->sum(),
            'menunggu' => $counts[ReportStatus::MenungguVerifikasi->value] ?? 0,
            'diproses' => ($counts[ReportStatus::Diverifikasi->value] ?? 0) + ($counts[ReportStatus::DalamPenanganan->value] ?? 0),
            'selesai' => $counts[ReportStatus::Selesai->value] ?? 0,
        ];

        $recentReports = Report::query()
            ->where('reporter_id', $user->id)
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentNotifications = $user->appNotifications()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('masyarakat.dashboard', compact('stats', 'recentReports', 'recentNotifications'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only([
            'q', 'regency_id', 'district_id', 'infrastructure_category_id',
            'status', 'date_from', 'date_to',
        ]);

        $reports = Report::query()
            ->where('reporter_id', $user->id)
            ->with(['regency', 'district', 'infrastructureCategory', 'damageCategory', 'initialImages'])
            ->applyFilters($filters)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $regencies = Regency::active()->get();
        $districts = ! empty($filters['regency_id'])
            ? District::query()->where('regency_id', (int) $filters['regency_id'])->active()->get()
            : collect();
        $categories = InfrastructureCategory::active()->get();
        $statuses = ReportStatus::cases();

        return view('masyarakat.reports.index', compact(
            'reports', 'filters', 'regencies', 'districts', 'categories', 'statuses'
        ));
    }

    public function create(): View
    {
        $categories = InfrastructureCategory::active()->get();
        $regencies = Regency::active()->get();

        $oldDamages = old('infrastructure_category_id')
            ? DamageCategory::query()->where('infrastructure_category_id', (int) old('infrastructure_category_id'))->active()->get()
            : collect();

        $oldDistricts = old('regency_id')
            ? District::query()->where('regency_id', (int) old('regency_id'))->active()->get()
            : collect();

        return view('masyarakat.reports.create', compact('categories', 'regencies', 'oldDamages', 'oldDistricts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $maxPhotos = (int) config('roadresq.photos.max_initial', 15);
        $maxKb = (int) config('roadresq.photos.max_size_kb', 1024);

        $validated = $request->validate([
            'infrastructure_category_id' => ['required', 'integer', 'exists:infrastructure_categories,id'],
            'damage_category_id' => ['required', 'integer', 'exists:damage_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'regency_id' => ['required', 'integer', 'exists:regencies,id'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'district_detection_source' => ['nullable', 'in:auto,manual'],
            'address' => ['nullable', 'string', 'max:500'],
            'images' => ['required', 'array', 'min:1', "max:{$maxPhotos}"],
            'images.*' => ['required', 'file', 'mimetypes:image/jpeg,image/webp', "max:{$maxKb}"],
        ], [
            'images.required' => 'Minimal 1 foto awal wajib diunggah.',
            'images.min' => 'Minimal 1 foto awal wajib diunggah.',
            'images.max' => "Maksimal {$maxPhotos} foto awal per laporan.",
            'images.*.mimetypes' => 'Foto hanya boleh berformat JPEG atau WebP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 1 MB.',
            'regency_id.required' => 'Kabupaten/Kota di Provinsi Lampung wajib dipilih.',
            'district_id.required' => 'Kecamatan di Provinsi Lampung wajib dipilih.',
        ]);

        $report = $this->workflow->createReport(
            reporter: $request->user(),
            data: $validated,
            initialPhotos: $request->file('images', []),
        );

        return redirect()->route('masyarakat.reports.show', $report)
            ->with('success', "Laporan {$report->report_code} berhasil dikirim! Pegawai Dinas telah diberi notifikasi untuk meninjau, menetapkan urgensi, dan menugaskan Pengawas Lapangan.");
    }

    public function show(Request $request, Report $report): View
    {
        if ($report->reporter_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat melihat laporan milik Anda sendiri.');
        }

        $report->load([
            'regency',
            'district',
            'infrastructureCategory',
            'damageCategory',
            'initialImages',
            'completionImages',
            'statusHistories',
            'priorityHistories',
        ]);

        return view('masyarakat.reports.show', compact('report'));
    }

    public function cancel(Request $request, Report $report): RedirectResponse
    {
        if ($report->reporter_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->workflow->cancelReport($request->user(), $report, $validated['reason'] ?? null);

        return redirect()->route('masyarakat.reports.show', $report)
            ->with('success', 'Laporan berhasil dibatalkan.');
    }
}
