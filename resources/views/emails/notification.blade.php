<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $mailSubject }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f1f5f9; margin: 0; padding: 24px; color: #1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
        <tr>
            <td style="background: #0f172a; color: #ffffff; padding: 20px 24px;">
                <h2 style="margin: 0; font-size: 20px;">RoadResQ Web — Provinsi Lampung</h2>
                <p style="margin: 4px 0 0; font-size: 12px; color: #cbd5e1;">Sistem Informasi Pelaporan &amp; Monitoring Kerusakan Infrastruktur Publik</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                <h3 style="margin: 0 0 12px; font-size: 16px; color: #0f172a;">{{ $mailSubject }}</h3>
                <div style="font-size: 14px; line-height: 1.65; white-space: pre-line; color: #334155;">{{ $mailBody }}</div>

                @if($actionUrl)
                    <div style="margin-top: 24px;">
                        <a href="{{ $actionUrl }}" style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-size: 14px; font-weight: bold;">
                            {{ $actionLabel ?? 'Buka Laporan di RoadResQ Web' }}
                        </a>
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td style="background: #f8fafc; padding: 16px 24px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b;">
                Email ini dikirim secara otomatis oleh RoadResQ Web Provinsi Lampung. Mohon tidak membalas langsung email ini.
            </td>
        </tr>
    </table>
</body>
</html>
