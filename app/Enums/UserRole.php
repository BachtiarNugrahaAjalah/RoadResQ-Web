<?php

namespace App\Enums;

enum UserRole: string
{
    case Masyarakat = 'masyarakat';
    case PengawasLapangan = 'pengawas_lapangan';
    case PegawaiDinas = 'pegawai_dinas';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Masyarakat => 'Masyarakat',
            self::PengawasLapangan => 'Pengawas Lapangan',
            self::PegawaiDinas => 'Pegawai Dinas',
            self::SuperAdmin => 'Super Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Masyarakat => 'masyarakat.dashboard',
            self::PengawasLapangan => 'pengawas.dashboard',
            self::PegawaiDinas => 'dinas.dashboard',
            self::SuperAdmin => 'admin.dashboard',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
