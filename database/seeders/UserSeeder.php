<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\District;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Super Admin
        User::updateOrCreate(
            ['email' => 'admin@roadresq.lampung.local'],
            [
                'name' => 'Super Admin RoadResQ',
                'password' => $password,
                'role' => UserRole::SuperAdmin,
                'district_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Pegawai Dinas Provinsi Lampung
        User::updateOrCreate(
            ['email' => 'dinas@roadresq.lampung.local'],
            [
                'name' => 'Pegawai Dinas PU Lampung',
                'password' => $password,
                'role' => UserRole::PegawaiDinas,
                'district_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Masyarakat (Demo Pelapor)
        User::updateOrCreate(
            ['email' => 'warga@roadresq.lampung.local'],
            [
                'name' => 'Budi Santoso (Warga Lampung)',
                'password' => $password,
                'role' => UserRole::Masyarakat,
                'district_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 4. Pengawas Lapangan berbasis Kecamatan (seluruh 20 Kecamatan Kota Bandar Lampung + kecamatan utama di kabupaten/kota lain)
        $targetDistrictCodes = [
            // Kota Bandar Lampung (semua 20 kecamatan)
            '18.71.01', '18.71.02', '18.71.03', '18.71.04', '18.71.05',
            '18.71.06', '18.71.07', '18.71.08', '18.71.09', '18.71.10',
            '18.71.11', '18.71.12', '18.71.13', '18.71.14', '18.71.15',
            '18.71.16', '18.71.17', '18.71.18', '18.71.19', '18.71.20',
            // Kota Metro (semua 5 kecamatan)
            '18.72.01', '18.72.02', '18.72.03', '18.72.04', '18.72.05',
            // Kabupaten utama sekitar Bandar Lampung & ibu kota kabupaten
            '18.01.01', // Natar
            '18.01.02', // Tanjung Bintang
            '18.01.03', // Kalianda
            '18.01.08', // Jati Agung
            '18.02.04', // Gunung Sugih
            '18.02.07', // Terbanggi Besar
            '18.03.02', // Kotabumi
            '18.04.01', // Balik Bukit
            '18.05.01', // Menggala
            '18.06.01', // Kota Agung
            '18.07.01', // Sukadana
            '18.08.01', // Blambangan Umpu
            '18.09.01', // Gedong Tataan
            '18.10.01', // Pringsewu
            '18.11.05', // Simpang Pematang
            '18.12.01', // Tulang Bawang Tengah
            '18.13.01', // Pesisir Tengah
        ];

        $districts = District::query()
            ->with('regency')
            ->whereIn('code', $targetDistrictCodes)
            ->get();

        foreach ($districts as $district) {
            $slug = Str::slug($district->name);
            User::updateOrCreate(
                ['email' => "pengawas.{$slug}@roadresq.lampung.local"],
                [
                    'name' => "Pengawas Kecamatan {$district->name}",
                    'password' => $password,
                    'role' => UserRole::PengawasLapangan,
                    'district_id' => $district->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
