<?php

namespace App\Enums;

enum ReportUrgency: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Emergency = 'emergency';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Rendah',
            self::Medium => 'Sedang',
            self::High => 'Tinggi',
            self::Emergency => 'Darurat',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Low => 'Kerusakan ringan yang tidak mengganggu fungsi utama atau keselamatan pengguna',
            self::Medium => 'Kerusakan mulai mengganggu kenyamanan/fungsi, perlu dijadwalkan perbaikan',
            self::High => 'Kerusakan signifikan yang menghambat aktivitas publik atau berisiko menimbulkan bahaya',
            self::Emergency => 'Kerusakan parah yang mengancam keselamatan jiwa/akses vital dan membutuhkan penanganan segera',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-slate-100 text-slate-700 border-slate-200',
            self::Medium => 'bg-[#FDF6EC] text-[#B45309] border-[#F4D6B0]',
            self::High => 'bg-orange-50 text-[#D97706] border-orange-200',
            self::Emergency => 'bg-rose-50 text-rose-800 border-rose-200 font-semibold',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
