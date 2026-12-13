<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Enums\UserRole;
use App\Models\DamageCategory;
use App\Models\District;
use App\Models\Report;
use App\Models\ReportArchiveHistory;
use App\Models\ReportAssignment;
use App\Models\ReportPriorityHistory;
use App\Models\ReportStatusHistory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReportWorkflowService
{
    public function __construct(
        private readonly ImageProcessingService $imageService,
        private readonly NotificationDispatcherService $notifier,
    ) {}

    /**
     * Find recommended active Pengawas Lapangan for a specific Lampung district.
     *
     * @return array{supervisors: Collection<int, User>, primary: ?User, has_active: bool}
     */
    public function recommendSupervisorsForDistrict(int $districtId): array
    {
        $supervisors = User::query()
            ->with('district.regency')
            ->activeSupervisors()
            ->where('district_id', $districtId)
            ->orderBy('name')
            ->get();

        return [
            'supervisors' => $supervisors,
            'primary' => $supervisors->first(),
            'has_active' => $supervisors->isNotEmpty(),
        ];
    }

    /**
     * Create a new report by Masyarakat (NO urgency chosen by reporter; notifies Pegawai Dinas immediately).
     *
     * @param  array<int, UploadedFile>  $initialPhotos
     */
    public function createReport(User $reporter, array $data, array $initialPhotos): Report
    {
        if (! $reporter->isMasyarakat()) {
            throw ValidationException::withMessages(['role' => 'Hanya akun Masyarakat yang dapat membuat laporan.']);
        }

        if (count($initialPhotos) < (int) config('roadresq.photos.min_initial', 1)) {
            throw ValidationException::withMessages(['images' => 'Minimal 1 foto awal wajib diunggah.']);
        }

        $district = District::query()->with('regency')->active()->find($data['district_id'] ?? null);
        if (! $district || (int) $district->regency_id !== (int) ($data['regency_id'] ?? 0)) {
            throw ValidationException::withMessages(['district_id' => 'Kecamatan tidak valid atau tidak sesuai dengan Kabupaten/Kota di Provinsi Lampung.']);
        }

        $damage = DamageCategory::query()->active()->find($data['damage_category_id'] ?? null);
        if (! $damage || (int) $damage->infrastructure_category_id !== (int) ($data['infrastructure_category_id'] ?? 0)) {
            throw ValidationException::withMessages(['damage_category_id' => 'Jenis kerusakan tidak valid atau tidak aktif untuk kategori infrastruktur yang dipilih.']);
        }

        $report = DB::transaction(function () use ($reporter, $data, $initialPhotos, $district, $damage) {
            $report = Report::create([
                'report_code' => $this->generateUniqueReportCode(),
                'reporter_id' => $reporter->id,
                'regency_id' => $district->regency_id,
                'district_id' => $district->id,
                'district_detection_source' => in_array($data['district_detection_source'] ?? 'manual', ['auto', 'manual'], true)
                    ? $data['district_detection_source']
                    : 'manual',
                'infrastructure_category_id' => $damage->infrastructure_category_id,
                'damage_category_id' => $damage->id,
                'title' => trim((string) $data['title']),
                'description' => trim((string) $data['description']),
                'urgency' => null, // Eksklusif ditentukan oleh Pegawai Dinas
                'status' => ReportStatus::MenungguVerifikasi,
                'address' => isset($data['address']) && trim((string) $data['address']) !== '' ? trim((string) $data['address']) : null,
                'latitude' => (float) $data['latitude'],
                'longitude' => (float) $data['longitude'],
            ]);

            $this->imageService->storeReportImages($report, $reporter, $initialPhotos, 'initial');

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'actor_id' => $reporter->id,
                'old_status' => null,
                'new_status' => ReportStatus::MenungguVerifikasi->value,
                'public_note' => 'Laporan baru dikirim oleh masyarakat dan menunggu penilaian urgensi serta penugasan Pegawai Dinas.',
                'internal_note' => null,
                'created_at' => now(),
            ]);

            return $report->load(['regency', 'district', 'infrastructureCategory', 'damageCategory']);
        });

        // Segera kirim notifikasi dalam aplikasi dan email kepada seluruh Pegawai Dinas aktif
        $dinasUsers = User::query()->activeDinas()->get();
        foreach ($dinasUsers as $dinasUser) {
            $title = "Laporan Baru Masuk: {$report->report_code}";
            $message = "Laporan baru \"{$report->title}\" di Kecamatan {$report->district->name}, {$report->regency->name} telah masuk. Silakan tinjau, tentukan tingkat urgensi, dan tetapkan Pengawas Lapangan.";

            $this->notifier->notifyInApp($dinasUser, $report, 'new_report_submitted', $title, $message);
            $this->notifier->queueEmail(
                user: $dinasUser,
                report: $report,
                eventType: 'new_report_submitted',
                recipientEmail: $dinasUser->email,
                subject: $title,
                body: $message."\n\nKategori: {$report->infrastructureCategory->name} — {$report->damageCategory->name}\nKoordinat: {$report->latitude}, {$report->longitude}",
                actionUrl: route('dinas.reports.show', $report),
                actionLabel: 'Tinjau & Tugaskan Laporan',
            );
        }

        return $report;
    }

    /**
     * Cancel report by reporter while still Menunggu Verifikasi.
     */
    public function cancelReport(User $reporter, Report $report, ?string $reason = null): Report
    {
        $endedSupervisor = null;

        DB::transaction(function () use ($reporter, $report, $reason, &$endedSupervisor) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if ($locked->reporter_id !== $reporter->id || ! $reporter->isMasyarakat()) {
                throw ValidationException::withMessages(['report' => 'Anda tidak berwenang membatalkan laporan ini.']);
            }

            if ($locked->isArchived() || $locked->status !== ReportStatus::MenungguVerifikasi) {
                throw ValidationException::withMessages(['status' => 'Laporan hanya dapat dibatalkan saat masih berstatus Menunggu Verifikasi.']);
            }

            $oldStatus = $locked->status->value;
            $locked->update(['status' => ReportStatus::Dibatalkan]);

            ReportStatusHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $reporter->id,
                'old_status' => $oldStatus,
                'new_status' => ReportStatus::Dibatalkan->value,
                'public_note' => $reason && trim($reason) !== ''
                    ? 'Laporan dibatalkan oleh pelapor: '.trim($reason)
                    : 'Laporan dibatalkan oleh pelapor sebelum verifikasi.',
                'internal_note' => null,
                'created_at' => now(),
            ]);

            $activeAssignment = $locked->activeAssignment()->with('fieldSupervisor')->first();
            if ($activeAssignment) {
                $activeAssignment->update([
                    'ended_at' => now(),
                    'ended_by' => $reporter->id,
                    'end_reason' => 'Laporan dibatalkan oleh pelapor sebelum verifikasi.',
                ]);
                $endedSupervisor = $activeAssignment->fieldSupervisor;
            }
        });

        $report->refresh()->load(['district', 'regency']);

        if ($endedSupervisor) {
            $title = "Laporan Dibatalkan Pelapor: {$report->report_code}";
            $message = "Laporan \"{$report->title}\" (Kecamatan {$report->district->name}) yang sempat ditugaskan kepada Anda telah dibatalkan oleh pelapor sebelum verifikasi. Penugasan otomatis berakhir.";

            $this->notifier->notifyInApp($endedSupervisor, $report, 'report_cancelled', $title, $message);
            $this->notifier->queueEmail(
                user: $endedSupervisor,
                report: $report,
                eventType: 'report_cancelled',
                recipientEmail: $endedSupervisor->email,
                subject: $title,
                body: $message,
                actionUrl: route('pengawas.dashboard'),
                actionLabel: 'Buka Dashboard Pengawas',
            );
        }

        return $report;
    }

    /**
     * Pegawai Dinas sets initial urgency AND assigns 1 active Pengawas Lapangan (recommended by district or overridden).
     */
    public function assignAndSetUrgency(
        User $dinas,
        Report $report,
        ReportUrgency $urgency,
        User $supervisor,
        ?string $assignmentNote = null,
    ): Report {
        if (! $dinas->isDinas()) {
            throw ValidationException::withMessages(['role' => 'Hanya Pegawai Dinas yang dapat menentukan urgensi dan menetapkan penugasan.']);
        }

        if (! $supervisor->isPengawas() || ! $supervisor->is_active) {
            throw ValidationException::withMessages(['field_supervisor_id' => 'Pengawas Lapangan yang dipilih tidak valid atau tidak aktif.']);
        }

        $previousSupervisor = null;

        DB::transaction(function () use ($dinas, $report, $urgency, $supervisor, $assignmentNote, &$previousSupervisor) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if ($locked->isArchived() || $locked->isFinal()) {
                throw ValidationException::withMessages(['status' => 'Penentuan urgensi dan penugasan tidak dapat dilakukan pada laporan final atau diarsipkan.']);
            }

            $oldUrgency = $locked->urgency?->value;
            $locked->update(['urgency' => $urgency]);

            if ($oldUrgency !== $urgency->value) {
                ReportPriorityHistory::create([
                    'report_id' => $locked->id,
                    'actor_id' => $dinas->id,
                    'old_urgency' => $oldUrgency,
                    'new_urgency' => $urgency->value,
                    'reason' => $oldUrgency === null
                        ? 'Penetapan tingkat urgensi awal oleh Pegawai Dinas.'
                        : 'Penyesuaian tingkat urgensi saat penugasan oleh Pegawai Dinas.',
                    'created_at' => now(),
                ]);
            }

            $recommendation = $this->recommendSupervisorsForDistrict($locked->district_id);
            $recommendedId = $recommendation['primary']?->id;
            $isOverride = (int) $supervisor->district_id !== (int) $locked->district_id;

            $existingActive = $locked->activeAssignment()->with('fieldSupervisor')->first();
            if ($existingActive) {
                if ((int) $existingActive->field_supervisor_id === (int) $supervisor->id) {
                    $existingActive->update([
                        'assignment_note' => $assignmentNote ?: $existingActive->assignment_note,
                    ]);

                    return;
                }

                $previousSupervisor = $existingActive->fieldSupervisor;
                $existingActive->update([
                    'ended_at' => now(),
                    'ended_by' => $dinas->id,
                    'end_reason' => 'Dialihkan ke Pengawas Lapangan lain oleh Pegawai Dinas.',
                ]);
            }

            ReportAssignment::create([
                'report_id' => $locked->id,
                'field_supervisor_id' => $supervisor->id,
                'recommended_supervisor_id' => $recommendedId,
                'is_override_district' => $isOverride,
                'assigned_by_dinas_id' => $dinas->id,
                'assigned_at' => now(),
                'assignment_note' => $assignmentNote ? trim($assignmentNote) : null,
            ]);
        });

        $report->refresh()->load(['district', 'regency', 'reporter', 'infrastructureCategory', 'damageCategory']);

        // Notifikasi in-app + email ke Pengawas Lapangan terpilih (termasuk info urgensi & kecamatan!)
        $supervisorTitle = "Penugasan Baru ({$report->urgencyLabel()}): {$report->report_code}";
        $supervisorMsg = "Anda ditugaskan menangani laporan \"{$report->title}\" di Kecamatan {$report->district->name}, {$report->regency->name}.\nTingkat Urgensi (ditetapkan Pegawai Dinas): {$report->urgencyLabel()}."
            .($assignmentNote ? "\nCatatan Penugasan: {$assignmentNote}" : '');

        $this->notifier->notifyInApp($supervisor, $report, 'assignment_created', $supervisorTitle, $supervisorMsg);
        $this->notifier->queueEmail(
            user: $supervisor,
            report: $report,
            eventType: 'assignment_created',
            recipientEmail: $supervisor->email,
            subject: $supervisorTitle,
            body: $supervisorMsg."\n\nKategori: {$report->infrastructureCategory->name} — {$report->damageCategory->name}\nKoordinat: {$report->latitude}, {$report->longitude}",
            actionUrl: route('pengawas.reports.show', $report),
            actionLabel: 'Buka Detail Penugasan',
        );

        // Jika sebelumnya ada pengawas lain, beri tahu pengalihan
        if ($previousSupervisor && $previousSupervisor->id !== $supervisor->id) {
            $oldTitle = "Penugasan Dialihkan: {$report->report_code}";
            $oldMsg = "Penugasan Anda pada laporan \"{$report->title}\" telah dialihkan oleh Pegawai Dinas kepada {$supervisor->name}.";
            $this->notifier->notifyInApp($previousSupervisor, $report, 'assignment_reassigned', $oldTitle, $oldMsg);
            $this->notifier->queueEmail(
                user: $previousSupervisor,
                report: $report,
                eventType: 'assignment_reassigned',
                recipientEmail: $previousSupervisor->email,
                subject: $oldTitle,
                body: $oldMsg,
            );
        }

        // Beri tahu pelapor via notifikasi dalam aplikasi bahwa urgensi telah ditetapkan
        $this->notifier->notifyInApp(
            $report->reporter,
            $report,
            'urgency_set',
            "Tingkat Urgensi Ditetapkan: {$report->report_code}",
            "Pegawai Dinas telah meninjau laporan \"{$report->title}\" dan menetapkan tingkat urgensi: {$report->urgencyLabel()}."
        );

        return $report;
    }

    /**
     * Pegawai Dinas exclusively updates urgency on non-final report with mandatory reason.
     */
    public function updateUrgency(User $dinas, Report $report, ReportUrgency $newUrgency, string $reason): Report
    {
        if (! $dinas->isDinas()) {
            throw ValidationException::withMessages(['role' => 'Hanya Pegawai Dinas yang berwenang mengubah tingkat urgensi.']);
        }

        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan perubahan urgensi wajib diisi.']);
        }

        $oldLabel = '';

        DB::transaction(function () use ($dinas, $report, $newUrgency, $trimmedReason, &$oldLabel) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if ($locked->isArchived() || $locked->isFinal()) {
                throw ValidationException::withMessages(['status' => 'Urgensi tidak dapat diubah pada laporan berstatus final atau diarsipkan.']);
            }

            if ($locked->urgency === $newUrgency) {
                throw ValidationException::withMessages(['urgency' => 'Tingkat urgensi baru harus berbeda dari tingkat urgensi saat ini.']);
            }

            $oldUrgency = $locked->urgency?->value;
            $oldLabel = $locked->urgencyLabel();
            $locked->update(['urgency' => $newUrgency]);

            ReportPriorityHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $dinas->id,
                'old_urgency' => $oldUrgency,
                'new_urgency' => $newUrgency->value,
                'reason' => $trimmedReason,
                'created_at' => now(),
            ]);
        });

        $report->refresh()->load(['reporter', 'activeAssignment.fieldSupervisor']);

        $title = "Perubahan Urgensi: {$report->report_code}";
        $message = "Tingkat urgensi laporan \"{$report->title}\" diubah oleh Pegawai Dinas dari {$oldLabel} menjadi {$report->urgencyLabel()}. Alasan: {$trimmedReason}";

        // Notifikasi in-app ke pelapor
        $this->notifier->notifyInApp($report->reporter, $report, 'urgency_changed', $title, $message);

        // Notifikasi in-app ke Pengawas Lapangan yang sedang menangani
        if ($report->activeAssignment?->fieldSupervisor) {
            $this->notifier->notifyInApp($report->activeAssignment->fieldSupervisor, $report, 'urgency_changed', $title, $message);
        }

        return $report;
    }

    /**
     * Pegawai Dinas reassigns report to another Pengawas Lapangan (another district) with mandatory reason.
     */
    public function reassignSupervisor(
        User $dinas,
        Report $report,
        User $newSupervisor,
        string $reason,
        ?string $assignmentNote = null,
    ): Report {
        if (! $dinas->isDinas()) {
            throw ValidationException::withMessages(['role' => 'Hanya Pegawai Dinas yang dapat mengalihkan penugasan.']);
        }

        if (! $newSupervisor->isPengawas() || ! $newSupervisor->is_active) {
            throw ValidationException::withMessages(['field_supervisor_id' => 'Pengawas Lapangan pengganti tidak valid atau tidak aktif.']);
        }

        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages(['end_reason' => 'Alasan pengalihan penugasan wajib diisi.']);
        }

        $oldSupervisor = null;

        DB::transaction(function () use ($dinas, $report, $newSupervisor, $trimmedReason, $assignmentNote, &$oldSupervisor) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if ($locked->isArchived() || $locked->isFinal()) {
                throw ValidationException::withMessages(['status' => 'Penugasan tidak dapat dialihkan pada laporan final atau diarsipkan.']);
            }

            if ($locked->urgency === null) {
                throw ValidationException::withMessages(['urgency' => 'Tetapkan tingkat urgensi terlebih dahulu sebelum mengalihkan penugasan.']);
            }

            $current = $locked->activeAssignment()->with('fieldSupervisor')->first();
            if ($current && (int) $current->field_supervisor_id === (int) $newSupervisor->id) {
                throw ValidationException::withMessages(['field_supervisor_id' => 'Pengawas Lapangan yang dipilih sudah sedang menangani laporan ini.']);
            }

            if ($current) {
                $oldSupervisor = $current->fieldSupervisor;
                $current->update([
                    'ended_at' => now(),
                    'ended_by' => $dinas->id,
                    'end_reason' => $trimmedReason,
                ]);
            }

            $recommendation = $this->recommendSupervisorsForDistrict($locked->district_id);
            ReportAssignment::create([
                'report_id' => $locked->id,
                'field_supervisor_id' => $newSupervisor->id,
                'recommended_supervisor_id' => $recommendation['primary']?->id,
                'is_override_district' => (int) $newSupervisor->district_id !== (int) $locked->district_id,
                'assigned_by_dinas_id' => $dinas->id,
                'assigned_at' => now(),
                'assignment_note' => $assignmentNote ? trim($assignmentNote) : null,
            ]);
        });

        $report->refresh()->load(['district', 'regency', 'infrastructureCategory', 'damageCategory']);

        if ($oldSupervisor) {
            $oldTitle = "Penugasan Dialihkan: {$report->report_code}";
            $oldMsg = "Penugasan Anda pada laporan \"{$report->title}\" telah dialihkan ke {$newSupervisor->name}. Alasan: {$trimmedReason}";
            $this->notifier->notifyInApp($oldSupervisor, $report, 'assignment_reassigned', $oldTitle, $oldMsg);
            $this->notifier->queueEmail(
                user: $oldSupervisor,
                report: $report,
                eventType: 'assignment_reassigned',
                recipientEmail: $oldSupervisor->email,
                subject: $oldTitle,
                body: $oldMsg,
            );
        }

        $newTitle = "Penugasan Pengalihan ({$report->urgencyLabel()}): {$report->report_code}";
        $newMsg = "Anda ditugaskan menangani laporan \"{$report->title}\" di Kecamatan {$report->district->name}, {$report->regency->name}.\nTingkat Urgensi (ditetapkan Pegawai Dinas): {$report->urgencyLabel()}.\nAlasan pengalihan: {$trimmedReason}"
            .($assignmentNote ? "\nCatatan: {$assignmentNote}" : '');

        $this->notifier->notifyInApp($newSupervisor, $report, 'assignment_created', $newTitle, $newMsg);
        $this->notifier->queueEmail(
            user: $newSupervisor,
            report: $report,
            eventType: 'assignment_created',
            recipientEmail: $newSupervisor->email,
            subject: $newTitle,
            body: $newMsg,
            actionUrl: route('pengawas.reports.show', $report),
            actionLabel: 'Buka Detail Penugasan',
        );

        return $report;
    }

    /**
     * Pengawas Lapangan verifies report (Menunggu Verifikasi -> Diverifikasi).
     */
    public function verifyReport(User $supervisor, Report $report, ?string $publicNote = null, ?string $internalNote = null): Report
    {
        return $this->transitionBySupervisor(
            supervisor: $supervisor,
            report: $report,
            expectedCurrentStatus: ReportStatus::MenungguVerifikasi,
            targetStatus: ReportStatus::Diverifikasi,
            publicNote: $publicNote ? trim($publicNote) : 'Laporan telah diverifikasi oleh Pengawas Lapangan.',
            internalNote: $internalNote ? trim($internalNote) : null,
        );
    }

    /**
     * Pengawas Lapangan rejects report with mandatory reason visible to reporter (Menunggu Verifikasi -> Ditolak).
     */
    public function rejectReport(User $supervisor, Report $report, string $reason, ?string $internalNote = null): Report
    {
        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan penolakan wajib diisi.']);
        }

        return $this->transitionBySupervisor(
            supervisor: $supervisor,
            report: $report,
            expectedCurrentStatus: ReportStatus::MenungguVerifikasi,
            targetStatus: ReportStatus::Ditolak,
            publicNote: $trimmedReason,
            internalNote: $internalNote ? trim($internalNote) : null,
        );
    }

    /**
     * Pengawas Lapangan moves report from Diverifikasi -> Dalam Penanganan.
     */
    public function startHandling(User $supervisor, Report $report, ?string $publicNote = null, ?string $internalNote = null): Report
    {
        return $this->transitionBySupervisor(
            supervisor: $supervisor,
            report: $report,
            expectedCurrentStatus: ReportStatus::Diverifikasi,
            targetStatus: ReportStatus::DalamPenanganan,
            publicNote: $publicNote ? trim($publicNote) : 'Laporan mulai masuk tahap penanganan di lapangan.',
            internalNote: $internalNote ? trim($internalNote) : null,
        );
    }

    /**
     * Pengawas Lapangan adds periodic progress note (public &/or internal) and/or uploads completion photos without changing status.
     *
     * @param  array<int, UploadedFile>  $completionFiles
     */
    public function addProgressUpdate(
        User $supervisor,
        Report $report,
        ?string $publicNote = null,
        ?string $internalNote = null,
        array $completionFiles = [],
    ): Report {
        $pub = $publicNote !== null && trim($publicNote) !== '' ? trim($publicNote) : null;
        $int = $internalNote !== null && trim($internalNote) !== '' ? trim($internalNote) : null;

        if ($pub === null && $int === null && $completionFiles === []) {
            throw ValidationException::withMessages(['public_note' => 'Isi minimal satu catatan perkembangan, catatan internal, atau unggah foto penyelesaian.']);
        }

        DB::transaction(function () use ($supervisor, $report, $pub, $int, $completionFiles) {
            $locked = $this->lockAndVerifySupervisorAccess($supervisor, $report);

            if (! in_array($locked->status, [ReportStatus::Diverifikasi, ReportStatus::DalamPenanganan], true)) {
                throw ValidationException::withMessages(['status' => 'Pembaruan progres hanya dapat ditambahkan saat laporan berstatus Diverifikasi atau Dalam Penanganan.']);
            }

            if ($completionFiles !== []) {
                $this->imageService->storeReportImages($locked, $supervisor, $completionFiles, 'completion');
            }

            if ($pub !== null || $int !== null) {
                ReportStatusHistory::create([
                    'report_id' => $locked->id,
                    'actor_id' => $supervisor->id,
                    'old_status' => $locked->status->value,
                    'new_status' => $locked->status->value,
                    'public_note' => $pub,
                    'internal_note' => $int,
                    'created_at' => now(),
                ]);
            }
        });

        return $report->refresh();
    }

    /**
     * Pengawas Lapangan completes report (Dalam Penanganan -> Selesai), enforcing >= 1 completion photo.
     *
     * @param  array<int, UploadedFile>  $completionFiles
     */
    public function completeReport(
        User $supervisor,
        Report $report,
        ?string $publicNote = null,
        ?string $internalNote = null,
        array $completionFiles = [],
    ): Report {
        DB::transaction(function () use ($supervisor, $report, $publicNote, $internalNote, $completionFiles) {
            $locked = $this->lockAndVerifySupervisorAccess($supervisor, $report);

            if ($locked->status !== ReportStatus::DalamPenanganan) {
                throw ValidationException::withMessages(['status' => 'Laporan hanya dapat diselesaikan dari status Dalam Penanganan.']);
            }

            if ($completionFiles !== []) {
                $this->imageService->storeReportImages($locked, $supervisor, $completionFiles, 'completion');
            }

            $completionCount = $locked->completionImages()->count();
            if ($completionCount < (int) config('roadresq.photos.min_completion', 1)) {
                throw ValidationException::withMessages([
                    'images' => 'Minimal 1 foto penyelesaian wajib diunggah sebelum status diubah menjadi Selesai.',
                ]);
            }

            $oldStatus = $locked->status->value;
            $locked->update(['status' => ReportStatus::Selesai]);

            ReportStatusHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $supervisor->id,
                'old_status' => $oldStatus,
                'new_status' => ReportStatus::Selesai->value,
                'public_note' => $publicNote && trim($publicNote) !== ''
                    ? trim($publicNote)
                    : 'Penanganan kerusakan telah selesai dan dilengkapi bukti foto penyelesaian.',
                'internal_note' => $internalNote && trim($internalNote) !== '' ? trim($internalNote) : null,
                'created_at' => now(),
            ]);
        });

        $report->refresh()->load('reporter');
        $this->notifyReporterStatusChange($report, $publicNote);

        return $report;
    }

    /**
     * Super Admin archives a final report with mandatory reason.
     */
    public function archiveReport(User $admin, Report $report, string $reason): Report
    {
        if (! $admin->isSuperAdmin()) {
            throw ValidationException::withMessages(['role' => 'Hanya Super Admin yang dapat mengarsipkan laporan.']);
        }

        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan pengarsipan wajib diisi.']);
        }

        DB::transaction(function () use ($admin, $report, $trimmedReason) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if (! $locked->isFinal()) {
                throw ValidationException::withMessages(['status' => 'Hanya laporan berstatus final (Selesai, Ditolak, atau Dibatalkan) yang dapat diarsipkan.']);
            }

            if ($locked->isArchived()) {
                throw ValidationException::withMessages(['status' => 'Laporan ini sudah berada di dalam arsip.']);
            }

            $locked->update([
                'archived_at' => now(),
                'archived_by' => $admin->id,
            ]);

            ReportArchiveHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $admin->id,
                'action' => 'archive',
                'reason' => $trimmedReason,
                'created_at' => now(),
            ]);
        });

        return $report->refresh();
    }

    /**
     * Super Admin restores an archived report with mandatory reason.
     */
    public function restoreReport(User $admin, Report $report, string $reason): Report
    {
        if (! $admin->isSuperAdmin()) {
            throw ValidationException::withMessages(['role' => 'Hanya Super Admin yang dapat memulihkan laporan dari arsip.']);
        }

        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan pemulihan arsip wajib diisi.']);
        }

        DB::transaction(function () use ($admin, $report, $trimmedReason) {
            $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

            if (! $locked->isArchived()) {
                throw ValidationException::withMessages(['status' => 'Laporan ini tidak sedang berada di dalam arsip.']);
            }

            $locked->update([
                'archived_at' => null,
                'archived_by' => null,
            ]);

            ReportArchiveHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $admin->id,
                'action' => 'restore',
                'reason' => $trimmedReason,
                'created_at' => now(),
            ]);
        });

        return $report->refresh();
    }

    /**
     * Notify Pegawai Dinas when Super Admin deactivates a Pengawas who still has unfinished reports.
     */
    public function notifyDinasIfSupervisorDeactivatedWithActiveWork(User $supervisor): void
    {
        if (! $supervisor->isPengawas() || $supervisor->is_active) {
            return;
        }

        $unfinishedCount = Report::query()
            ->notArchived()
            ->whereIn('status', array_map(fn (ReportStatus $s) => $s->value, ReportStatus::activeStatuses()))
            ->assignedTo($supervisor->id)
            ->count();

        if ($unfinishedCount === 0) {
            return;
        }

        $dinasUsers = User::query()->activeDinas()->get();
        foreach ($dinasUsers as $dinasUser) {
            $this->notifier->notifyInApp(
                $dinasUser,
                null,
                'supervisor_deactivated',
                "Pengawas Lapangan Dinonaktifkan: {$supervisor->name}",
                "Akun {$supervisor->name} telah dinonaktifkan oleh Super Admin namun masih memiliki {$unfinishedCount} laporan belum selesai. Silakan alihkan penugasan ke Pengawas Lapangan lain."
            );
        }
    }

    private function transitionBySupervisor(
        User $supervisor,
        Report $report,
        ReportStatus $expectedCurrentStatus,
        ReportStatus $targetStatus,
        ?string $publicNote,
        ?string $internalNote,
    ): Report {
        DB::transaction(function () use ($supervisor, $report, $expectedCurrentStatus, $targetStatus, $publicNote, $internalNote) {
            $locked = $this->lockAndVerifySupervisorAccess($supervisor, $report);

            if ($locked->status !== $expectedCurrentStatus) {
                throw ValidationException::withMessages([
                    'status' => "Status laporan saat ini adalah {$locked->status->label()}, tidak dapat diubah menjadi {$targetStatus->label()}.",
                ]);
            }

            $oldStatus = $locked->status->value;
            $locked->update(['status' => $targetStatus]);

            ReportStatusHistory::create([
                'report_id' => $locked->id,
                'actor_id' => $supervisor->id,
                'old_status' => $oldStatus,
                'new_status' => $targetStatus->value,
                'public_note' => $publicNote,
                'internal_note' => $internalNote,
                'created_at' => now(),
            ]);
        });

        $report->refresh()->load('reporter');
        $this->notifyReporterStatusChange($report, $publicNote);

        return $report;
    }

    private function lockAndVerifySupervisorAccess(User $supervisor, Report $report): Report
    {
        if (! $supervisor->isPengawas() || ! $supervisor->is_active) {
            throw ValidationException::withMessages(['role' => 'Hanya Pengawas Lapangan aktif yang dapat melakukan tindakan operasional ini.']);
        }

        $locked = Report::query()->lockForUpdate()->findOrFail($report->id);

        if ($locked->isArchived()) {
            throw ValidationException::withMessages(['status' => 'Laporan yang telah diarsipkan tidak dapat diubah.']);
        }

        if (! $locked->isAssignedTo($supervisor)) {
            throw ValidationException::withMessages(['assignment' => 'Laporan ini tidak memiliki penugasan aktif kepada Anda.']);
        }

        if ($locked->urgency === null) {
            throw ValidationException::withMessages(['urgency' => 'Tingkat urgensi belum ditetapkan oleh Pegawai Dinas.']);
        }

        return $locked;
    }

    private function notifyReporterStatusChange(Report $report, ?string $publicNote = null): void
    {
        $statusLabel = $report->status->label();
        $title = "Status Laporan Diperbarui ({$statusLabel}): {$report->report_code}";
        $noteLine = $publicNote && trim($publicNote) !== '' ? "\nKeterangan: ".trim($publicNote) : '';
        $message = "Status laporan Anda \"{$report->title}\" ({$report->report_code}) kini berubah menjadi {$statusLabel}.{$noteLine}";

        $this->notifier->notifyInApp($report->reporter, $report, 'status_changed', $title, $message);
        $this->notifier->queueEmail(
            user: $report->reporter,
            report: $report,
            eventType: 'status_changed',
            recipientEmail: $report->reporter->email,
            subject: $title,
            body: $message,
            actionUrl: route('masyarakat.reports.show', $report),
            actionLabel: 'Lihat Riwayat Laporan',
        );
    }

    private function generateUniqueReportCode(): string
    {
        $year = now()->format('Y');
        do {
            $code = sprintf('RRQ-%s-%s', $year, strtoupper(Str::random(6)));
        } while (Report::query()->where('report_code', $code)->exists());

        return $code;
    }
}
