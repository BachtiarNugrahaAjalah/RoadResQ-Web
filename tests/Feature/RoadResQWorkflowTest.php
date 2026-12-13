<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Enums\UserRole;
use App\Models\AppNotification;
use App\Models\DamageCategory;
use App\Models\District;
use App\Models\EmailNotificationLog;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoadResQWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Regency $regency;

    private District $kedaton;

    private District $rajabasa;

    private InfrastructureCategory $infra;

    private DamageCategory $damage;

    private User $warga;

    private User $dinas;

    private User $pengawasKedaton;

    private User $pengawasRajabasa;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Mail::fake();

        $this->regency = Regency::create(['code' => '18.71', 'name' => 'Kota Bandar Lampung', 'is_active' => true]);
        $this->kedaton = District::create(['regency_id' => $this->regency->id, 'code' => '18.71.01', 'name' => 'Kedaton', 'is_active' => true]);
        $this->rajabasa = District::create(['regency_id' => $this->regency->id, 'code' => '18.71.10', 'name' => 'Rajabasa', 'is_active' => true]);

        $this->infra = InfrastructureCategory::create(['name' => 'Jalan', 'is_active' => true]);
        $this->damage = DamageCategory::create(['infrastructure_category_id' => $this->infra->id, 'name' => 'Berlubang', 'is_active' => true]);

        $this->warga = User::factory()->role(UserRole::Masyarakat)->create(['name' => 'Pelapor Rahasia', 'email' => 'pelapor.rahasia@test.local']);
        $this->dinas = User::factory()->role(UserRole::PegawaiDinas)->create(['name' => 'Pegawai Dinas Lampung', 'email' => 'dinas@test.local']);
        $this->pengawasKedaton = User::factory()->role(UserRole::PengawasLapangan, $this->kedaton->id)->create(['name' => 'Pengawas Kecamatan Kedaton', 'email' => 'kedaton@test.local']);
        $this->pengawasRajabasa = User::factory()->role(UserRole::PengawasLapangan, $this->rajabasa->id)->create(['name' => 'Pengawas Kecamatan Rajabasa', 'email' => 'rajabasa@test.local']);
        $this->superAdmin = User::factory()->role(UserRole::SuperAdmin)->create(['name' => 'Super Admin', 'email' => 'admin@test.local']);
    }

    private function fakeJpeg(string $name = 'damage.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 200, 200);
    }

    private function submitSampleReport(): Report
    {
        $response = $this->actingAs($this->warga)->post(route('masyarakat.reports.store'), [
            'infrastructure_category_id' => $this->infra->id,
            'damage_category_id' => $this->damage->id,
            'title' => 'Jalan Berlubang Depan Pasar Kedaton',
            'description' => 'Lubang cukup dalam di lajur kiri jalan utama, membahayakan pengendara motor.',
            'latitude' => -5.3821,
            'longitude' => 105.2583,
            'regency_id' => $this->regency->id,
            'district_id' => $this->kedaton->id,
            'district_detection_source' => 'auto',
            'address' => 'Jl. Teuku Umar Kedaton',
            'images' => [$this->fakeJpeg()],
        ]);

        $response->assertRedirect();

        return Report::query()->latest('id')->firstOrFail();
    }

    public function test_full_end_to_end_workflow_with_strict_privacy_and_role_isolation(): void
    {
        // 1. Masyarakat submits report (NO urgency chosen) -> Pegawai Dinas receives in-app + email notification
        $report = $this->submitSampleReport();

        $this->assertNull($report->urgency);
        $this->assertSame(ReportStatus::MenungguVerifikasi, $report->status);
        $this->assertSame(1, $report->initialImages()->count());

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->dinas->id,
            'report_id' => $report->id,
            'type' => 'new_report_submitted',
        ]);
        $this->assertDatabaseHas('email_notification_logs', [
            'user_id' => $this->dinas->id,
            'report_id' => $report->id,
            'event_type' => 'new_report_submitted',
        ]);

        // Unverified report MUST NOT appear publicly
        $this->get(route('public.reports.show', $report))->assertNotFound();

        // 2. Pegawai Dinas sees automatic district recommendation (Pengawas Kecamatan Kedaton), sets urgency & assigns
        $this->actingAs($this->dinas)
            ->get(route('dinas.reports.show', $report))
            ->assertOk()
            ->assertSee('Rekomendasi Otomatis (Kec. Kedaton)')
            ->assertSee('Pengawas Kecamatan Kedaton');

        $this->actingAs($this->dinas)->post(route('dinas.reports.assign', $report), [
            'urgency' => ReportUrgency::High->value,
            'field_supervisor_id' => $this->pengawasKedaton->id,
            'assignment_note' => 'Prioritaskan survei pagi ini.',
        ])->assertRedirect(route('dinas.reports.show', $report));

        $report->refresh();
        $this->assertSame(ReportUrgency::High, $report->urgency);
        $this->assertDatabaseHas('report_assignments', [
            'report_id' => $report->id,
            'field_supervisor_id' => $this->pengawasKedaton->id,
            'recommended_supervisor_id' => $this->pengawasKedaton->id,
            'is_override_district' => false,
            'ended_at' => null,
        ]);

        // Pengawas Rajabasa (not assigned) MUST get 403
        $this->actingAs($this->pengawasRajabasa)
            ->get(route('pengawas.reports.show', $report))
            ->assertForbidden();

        // Pengawas Kedaton CANNOT change urgency (route belongs to Dinas -> 403)
        $this->actingAs($this->pengawasKedaton)
            ->post(route('dinas.reports.urgency', $report), [
                'urgency' => ReportUrgency::Low->value,
                'reason' => 'Coba ubah sendiri',
            ])->assertForbidden();

        // 3. Pegawai Dinas updates urgency with mandatory reason -> notifies Pelapor & Pengawas Kedaton
        $this->actingAs($this->dinas)
            ->post(route('dinas.reports.urgency', $report), [
                'urgency' => ReportUrgency::Emergency->value,
                'reason' => 'Lubang makin melebar pasca hujan deras.',
            ])->assertRedirect();

        $report->refresh();
        $this->assertSame(ReportUrgency::Emergency, $report->urgency);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->pengawasKedaton->id,
            'report_id' => $report->id,
            'type' => 'urgency_changed',
        ]);

        // 4. Pengawas Kedaton verifies report with both public_note and internal_note
        $this->actingAs($this->pengawasKedaton)
            ->post(route('pengawas.reports.verify', $report), [
                'public_note' => 'Tim sudah melakukan survei awal di lokasi.',
                'internal_note' => 'RAHASIA-INTERNAL-DINAS: Butuh alat berat tambal sulam.',
            ])->assertRedirect();

        $report->refresh();
        $this->assertSame(ReportStatus::Diverifikasi, $report->status);

        // Public portal now shows report, WITH public_note, WITHOUT reporter PII or internal_note
        $this->get(route('public.reports.show', $report))
            ->assertOk()
            ->assertSee($report->report_code)
            ->assertSee('Tim sudah melakukan survei awal di lokasi.')
            ->assertDontSee('Pelapor Rahasia')
            ->assertDontSee('pelapor.rahasia@test.local')
            ->assertDontSee('RAHASIA-INTERNAL-DINAS');

        // Pelapor also MUST NOT see internal_note
        $this->actingAs($this->warga)
            ->get(route('masyarakat.reports.show', $report))
            ->assertOk()
            ->assertSee('Tim sudah melakukan survei awal di lokasi.')
            ->assertDontSee('RAHASIA-INTERNAL-DINAS');

        // 5. Pengawas moves to Dalam Penanganan and tries to complete WITHOUT completion photo -> MUST fail
        $this->actingAs($this->pengawasKedaton)
            ->post(route('pengawas.reports.start', $report), ['public_note' => 'Pengerjaan dimulai'])
            ->assertRedirect();

        $this->actingAs($this->pengawasKedaton)
            ->post(route('pengawas.reports.complete', $report), ['public_note' => 'Selesai tanpa foto'])
            ->assertSessionHasErrors('images');

        // Upload completion photo & complete -> succeeds
        $this->actingAs($this->pengawasKedaton)
            ->post(route('pengawas.reports.complete', $report), [
                'public_note' => 'Jalan sudah diaspal kembali.',
                'images' => [$this->fakeJpeg('selesai.jpg')],
            ])->assertRedirect();

        $report->refresh();
        $this->assertSame(ReportStatus::Selesai, $report->status);
        $this->assertSame(1, $report->completionImages()->count());

        // Assignment remains attached after Selesai so Pengawas can still view & export
        $this->actingAs($this->pengawasKedaton)
            ->get(route('pengawas.reports.show', $report))
            ->assertOk();

        // 6. Exports PDF & XLSX work for Pengawas & Dinas, forbidden for Super Admin
        $this->actingAs($this->pengawasKedaton)->get(route('pengawas.exports.pdf'))->assertOk();
        $this->actingAs($this->pengawasKedaton)->get(route('pengawas.exports.xlsx'))->assertOk();
        $this->actingAs($this->dinas)->get(route('dinas.exports.pdf'))->assertOk();
        $this->actingAs($this->dinas)->get(route('dinas.exports.xlsx'))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('dinas.exports.pdf'))->assertForbidden();

        // 7. Super Admin archives final report with mandatory reason -> hidden from public, non-PII index
        $this->actingAs($this->superAdmin)
            ->get(route('admin.archives.index'))
            ->assertOk()
            ->assertSee($report->report_code)
            ->assertDontSee('Pelapor Rahasia')
            ->assertDontSee('pelapor.rahasia@test.local')
            ->assertDontSee('RAHASIA-INTERNAL-DINAS');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.archives.archive', $report), ['reason' => 'Arsip triwulan selesai ditangani.'])
            ->assertRedirect();

        $report->refresh();
        $this->assertTrue($report->isArchived());
        $this->get(route('public.reports.show', $report))->assertNotFound();

        // Super Admin restores -> publicly visible again
        $this->actingAs($this->superAdmin)
            ->post(route('admin.archives.restore', $report), ['reason' => 'Diperlukan untuk audit publik.'])
            ->assertRedirect();

        $this->get(route('public.reports.show', $report))->assertOk();
    }

    public function test_dinas_can_override_district_supervisor_and_enforce_single_active_assignment(): void
    {
        $report = $this->submitSampleReport();

        // Dinas overrides Kedaton recommendation to assign Rajabasa supervisor
        $this->actingAs($this->dinas)->post(route('dinas.reports.assign', $report), [
            'urgency' => ReportUrgency::Medium->value,
            'field_supervisor_id' => $this->pengawasRajabasa->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('report_assignments', [
            'report_id' => $report->id,
            'field_supervisor_id' => $this->pengawasRajabasa->id,
            'recommended_supervisor_id' => $this->pengawasKedaton->id,
            'is_override_district' => true,
            'ended_at' => null,
        ]);

        // Reassign back to Kedaton -> old assignment ended, only 1 active assignment remains
        $this->actingAs($this->dinas)->post(route('dinas.reports.reassign', $report), [
            'field_supervisor_id' => $this->pengawasKedaton->id,
            'end_reason' => 'Pengawas Kedaton sudah kembali bertugas.',
        ])->assertRedirect();

        $this->assertSame(1, $report->assignments()->whereNull('ended_at')->count());
        $this->assertSame(1, $report->assignments()->whereNotNull('ended_at')->count());
        $this->actingAs($this->pengawasRajabasa)->get(route('pengawas.reports.show', $report))->assertForbidden();
        $this->actingAs($this->pengawasKedaton)->get(route('pengawas.reports.show', $report))->assertOk();
    }

    public function test_reporter_cancellation_ends_active_assignment_and_super_admin_cannot_archive_active_report(): void
    {
        $report = $this->submitSampleReport();

        // Super Admin MUST NOT archive non-final report
        $this->actingAs($this->superAdmin)
            ->post(route('admin.archives.archive', $report), ['reason' => 'Coba arsip paksa'])
            ->assertSessionHasErrors('status');

        // Dinas assigns Pengawas while still Menunggu Verifikasi
        $this->actingAs($this->dinas)->post(route('dinas.reports.assign', $report), [
            'urgency' => ReportUrgency::Low->value,
            'field_supervisor_id' => $this->pengawasKedaton->id,
        ])->assertRedirect();

        // Reporter cancels before verification -> ends assignment & notifies Pengawas
        $this->actingAs($this->warga)
            ->post(route('masyarakat.reports.cancel', $report), ['reason' => 'Sudah diperbaiki warga swadaya'])
            ->assertRedirect();

        $report->refresh();
        $this->assertSame(ReportStatus::Dibatalkan, $report->status);
        $this->assertSame(0, $report->assignments()->whereNull('ended_at')->count());
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->pengawasKedaton->id,
            'report_id' => $report->id,
            'type' => 'report_cancelled',
        ]);
    }

    public function test_rejects_non_jpeg_webp_photos(): void
    {
        $png = UploadedFile::fake()->image('bad.png', 100, 100);

        $this->actingAs($this->warga)->post(route('masyarakat.reports.store'), [
            'infrastructure_category_id' => $this->infra->id,
            'damage_category_id' => $this->damage->id,
            'title' => 'Laporan Format Salah',
            'description' => 'Deskripsi valid lebih dari sepuluh karakter.',
            'latitude' => -5.3821,
            'longitude' => 105.2583,
            'regency_id' => $this->regency->id,
            'district_id' => $this->kedaton->id,
            'images' => [$png],
        ])->assertSessionHasErrors('images.0');
    }
}
