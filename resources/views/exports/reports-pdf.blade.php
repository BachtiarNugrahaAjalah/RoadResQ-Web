<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Laporan RoadResQ Web</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #1e293b; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 15px; color: #0f172a; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #475569; }
        .meta { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 10px; margin-bottom: 12px; font-size: 9.5px; }
        .meta div { margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; vertical-align: top; }
        th { background: #0f172a; color: #ffffff; text-align: left; font-size: 9.5px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .center { text-align: center; }
        .muted { color: #64748b; font-size: 8.5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAPITULASI LAPORAN KERUSAKAN INFRASTRUKTUR PUBLIK</h1>
        <p>RoadResQ Web — Wilayah Provinsi Lampung</p>
    </div>

    <div class="meta">
        <div><strong>Cakupan:</strong> {{ $meta['scope_label'] }}</div>
        <div><strong>Diekspor oleh:</strong> {{ $meta['exported_by'] }} &nbsp;|&nbsp; <strong>Waktu Pembuatan:</strong> {{ $meta['generated_at'] }}</div>
        <div><strong>Parameter Filter:</strong> {{ $meta['filter_summary'] }} &nbsp;|&nbsp; <strong>Total Laporan:</strong> {{ $meta['total_count'] }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;" class="center">No</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 17%;">Judul</th>
                <th style="width: 13%;">Kab/Kota &amp; Kecamatan</th>
                <th style="width: 13%;">Kategori &amp; Kerusakan</th>
                <th style="width: 8%;">Urgensi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Pengawas</th>
                <th style="width: 7%;">Koordinat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $idx => $report)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $report->report_code }}</strong></td>
                    <td>{{ $report->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $report->title }}</td>
                    <td>
                        {{ $report->regency?->name }}<br>
                        <span class="muted">Kec. {{ $report->district?->name }}</span>
                    </td>
                    <td>
                        {{ $report->infrastructureCategory?->name }}<br>
                        <span class="muted">{{ $report->damageCategory?->name }}</span>
                    </td>
                    <td>{{ $report->urgencyLabel() }}</td>
                    <td>
                        {{ $report->status->label() }}
                        @if($report->isArchived())
                            <br><span class="muted">(Diarsipkan)</span>
                        @endif
                    </td>
                    <td>{{ $report->activeAssignment?->fieldSupervisor?->name ?? 'Belum Ditugaskan' }}</td>
                    <td class="muted">{{ number_format($report->latitude, 5) }},<br>{{ number_format($report->longitude, 5) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">Tidak ada data laporan yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
