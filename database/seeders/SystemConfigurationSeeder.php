<?php

namespace Database\Seeders;

use App\Models\SystemConfiguration;
use Illuminate\Database\Seeder;

class SystemConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            [
                'key' => 'region_name',
                'value' => 'Provinsi Lampung',
                'description' => 'Nama wilayah cakupan utama sistem RoadResQ Web.',
            ],
            [
                'key' => 'region_code',
                'value' => '18',
                'description' => 'Kode wilayah administrasi BPS/Kemendagri Provinsi Lampung.',
            ],
            [
                'key' => 'default_map_lat',
                'value' => '-5.4292',
                'description' => 'Latitude default pusat peta Provinsi Lampung (fallback jika GPS tidak diizinkan).',
            ],
            [
                'key' => 'default_map_lng',
                'value' => '105.2610',
                'description' => 'Longitude default pusat peta Provinsi Lampung (fallback jika GPS tidak diizinkan).',
            ],
            [
                'key' => 'map_provider',
                'value' => 'Leaflet + OpenStreetMap + Nominatim',
                'description' => 'Penyedia peta dan layanan reverse geocoding yang digunakan.',
            ],
        ];

        foreach ($configs as $item) {
            SystemConfiguration::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'description' => $item['description']]
            );
        }
    }
}
