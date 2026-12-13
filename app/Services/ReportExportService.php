<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use App\Models\District;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Models\Report;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public function scopedQueryForUser(User $user, array $filters): Builder
    {
        $query = Report::query()
            ->with([
                'regency',
                'district',
                'infrastructureCategory',
                'damageCategory',
                'activeAssignment.fieldSupervisor.district',
            ]);

        if ($user->isPengawas()) {
            $query->notArchived()->assignedTo($user->id);
        } elseif ($user->isDinas()) {
            if (empty($filters['include_archived'])) {
                $query->notArchived();
            }
        } else {
            abort(403, 'Role Anda tidak memiliki hak ekspor rekapitulasi laporan.');
        }

        return $query->applyFilters($filters)->orderByDesc('created_at');
    }

    public function exportPdf(User $user, array $filters): StreamedResponse
    {
        $reports = $this->scopedQueryForUser($user, $filters)->get();
        $meta = $this->buildMetadata($user, $filters, $reports->count());

        $html = view('exports.reports-pdf', [
            'reports' => $reports,
            'meta' => $meta,
        ])->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = sprintf('rekap-laporan-roadresq-%s.pdf', now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function exportXlsx(User $user, array $filters): StreamedResponse
    {
        $reports = $this->scopedQueryForUser($user, $filters)->get();
        $meta = $this->buildMetadata($user, $filters, $reports->count());

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Laporan');

        $sheet->setCellValue('A1', 'REKAPITULASI LAPORAN KERUSAKAN INFRASTRUKTUR — ROADRESQ WEB PROVINSI LAMPUNG');
        $sheet->mergeCells('A1:L1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $sheet->setCellValue('A2', 'Cakupan: '.$meta['scope_label']);
        $sheet->setCellValue('A3', 'Diekspor oleh: '.$meta['exported_by'].' | Waktu: '.$meta['generated_at']);
        $sheet->setCellValue('A4', 'Filter: '.$meta['filter_summary'].' | Total Data: '.$meta['total_count']);
        $sheet->mergeCells('A2:L2');
        $sheet->mergeCells('A3:L3');
        $sheet->mergeCells('A4:L4');

        $headers = [
            'No',
            'Kode Laporan',
            'Tanggal Lapor',
            'Judul',
            'Kabupaten/Kota',
            'Kecamatan',
            'Kategori Infrastruktur',
            'Jenis Kerusakan',
            'Tingkat Urgensi',
            'Status',
            'Pengawas Lapangan',
            'Koordinat',
        ];

        $headerRow = 6;
        foreach ($headers as $colIndex => $title) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1).$headerRow;
            $sheet->setCellValue($cell, $title);
        }

        $sheet->getStyle("A{$headerRow}:L{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $rowNum = $headerRow + 1;
        foreach ($reports as $idx => $report) {
            $supervisorName = $report->activeAssignment?->fieldSupervisor?->name ?? 'Belum Ditugaskan';
            $sheet->fromArray([
                $idx + 1,
                $report->report_code,
                $report->created_at?->format('d/m/Y H:i'),
                $report->title,
                $report->regency?->name ?? '-',
                $report->district?->name ?? '-',
                $report->infrastructureCategory?->name ?? '-',
                $report->damageCategory?->name ?? '-',
                $report->urgencyLabel(),
                $report->status->label().($report->isArchived() ? ' (Diarsipkan)' : ''),
                $supervisorName,
                sprintf('%.6f, %.6f', $report->latitude, $report->longitude),
            ], null, "A{$rowNum}");
            $rowNum++;
        }

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = sprintf('rekap-laporan-roadresq-%s.xlsx', now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMetadata(User $user, array $filters, int $totalCount): array
    {
        $scopeLabel = $user->isPengawas()
            ? 'Laporan yang Ditugaskan kepada '.$user->name.($user->district ? " (Kecamatan {$user->district->name})" : '')
            : 'Seluruh Laporan Provinsi Lampung ('.(! empty($filters['include_archived']) ? 'Termasuk Arsip' : 'Tidak Termasuk Arsip').')';

        $parts = [];
        if (! empty($filters['q'])) {
            $parts[] = 'Kata kunci: "'.$filters['q'].'"';
        }
        if (! empty($filters['regency_id'])) {
            $reg = Regency::query()->find((int) $filters['regency_id']);
            if ($reg) {
                $parts[] = 'Kab/Kota: '.$reg->name;
            }
        }
        if (! empty($filters['district_id'])) {
            $dist = District::query()->find((int) $filters['district_id']);
            if ($dist) {
                $parts[] = 'Kecamatan: '.$dist->name;
            }
        }
        if (! empty($filters['infrastructure_category_id'])) {
            $cat = InfrastructureCategory::query()->find((int) $filters['infrastructure_category_id']);
            if ($cat) {
                $parts[] = 'Kategori: '.$cat->name;
            }
        }
        if (! empty($filters['status'])) {
            $parts[] = 'Status: '.(ReportStatus::tryFrom((string) $filters['status'])?->label() ?? $filters['status']);
        }
        if (! empty($filters['urgency'])) {
            $parts[] = 'Urgensi: '.($filters['urgency'] === 'unset'
                ? 'Belum Ditentukan'
                : (ReportUrgency::tryFrom((string) $filters['urgency'])?->label() ?? $filters['urgency']));
        }
        if (! empty($filters['date_from']) || ! empty($filters['date_to'])) {
            $parts[] = 'Periode: '.($filters['date_from'] ?? '...').' s.d. '.($filters['date_to'] ?? '...');
        }

        return [
            'scope_label' => $scopeLabel,
            'exported_by' => $user->name.' ('.$user->role->label().')',
            'generated_at' => now()->format('d/m/Y H:i').' WIB',
            'filter_summary' => $parts !== [] ? implode(' | ', $parts) : 'Semua data sesuai cakupan',
            'total_count' => $totalCount,
        ];
    }
}
