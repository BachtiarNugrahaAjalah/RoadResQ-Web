<?php

namespace App\Enums;

enum ReportStatus: string
{
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Diverifikasi = 'diverifikasi';
    case DalamPenanganan = 'dalam_penanganan';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::Diverifikasi => 'Diverifikasi',
            self::DalamPenanganan => 'Dalam Penanganan',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Ditolak',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::MenungguVerifikasi => 'bg-[#FDF6EC] text-[#B45309] border-[#F4D6B0]',
            self::Diverifikasi => 'bg-[#E9F7FB] text-[#1C2541] border-[#5BC0DE]/60',
            self::DalamPenanganan => 'bg-[#EEF3F8] text-[#1C2541] border-[#3A506B]/40',
            self::Selesai => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Ditolak => 'bg-rose-50 text-rose-800 border-rose-200',
            self::Dibatalkan => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, self::finalStatuses(), true);
    }

    public function isPublic(): bool
    {
        return in_array($this, self::publicStatuses(), true);
    }

    /** @return list<self> */
    public static function publicStatuses(): array
    {
        return [self::Diverifikasi, self::DalamPenanganan, self::Selesai];
    }

    /** @return list<string> */
    public static function publicValues(): array
    {
        return array_map(fn (self $s) => $s->value, self::publicStatuses());
    }

    /** @return list<self> */
    public static function finalStatuses(): array
    {
        return [self::Selesai, self::Ditolak, self::Dibatalkan];
    }

    /** @return list<string> */
    public static function finalValues(): array
    {
        return array_map(fn (self $s) => $s->value, self::finalStatuses());
    }

    /** @return list<self> */
    public static function activeStatuses(): array
    {
        return [self::MenungguVerifikasi, self::Diverifikasi, self::DalamPenanganan];
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
