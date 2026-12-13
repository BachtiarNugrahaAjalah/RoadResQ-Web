<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Regency;
use Illuminate\Database\Seeder;

class LampungRegionSeeder extends Seeder
{
    /**
     * Master data seluruh 15 Kabupaten/Kota dan 229 Kecamatan di Provinsi Lampung.
     */
    public function run(): void
    {
        $regions = [
            '18.01' => [
                'name' => 'Kabupaten Lampung Selatan',
                'districts' => [
                    'Natar', 'Tanjung Bintang', 'Kalianda', 'Sidomulyo', 'Katibung',
                    'Penengahan', 'Palas', 'Jati Agung', 'Ketapang', 'Sragi',
                    'Raja Basa', 'Candipuro', 'Merbau Mataram', 'Bakauheni',
                    'Tanjung Sari', 'Way Sulan', 'Way Panji',
                ],
            ],
            '18.02' => [
                'name' => 'Kabupaten Lampung Tengah',
                'districts' => [
                    'Kalirejo', 'Bangunrejo', 'Padang Ratu', 'Gunung Sugih', 'Trimurjo',
                    'Punggur', 'Terbanggi Besar', 'Seputih Raman', 'Rumbia', 'Seputih Banyak',
                    'Seputih Mataram', 'Seputih Surabaya', 'Terusan Nunyai', 'Bumi Ratu Nuban',
                    'Bekri', 'Seputih Agung', 'Way Pengubuan', 'Bandar Mataram', 'Pubian',
                    'Selagai Lingga', 'Anak Tuha', 'Sendang Agung', 'Kota Gajah', 'Bumi Nabung',
                    'Way Seputih', 'Bandar Surabaya', 'Anak Ratu Aji', 'Putra Rumbia',
                ],
            ],
            '18.03' => [
                'name' => 'Kabupaten Lampung Utara',
                'districts' => [
                    'Bukit Kemuning', 'Kotabumi', 'Sungkai Selatan', 'Tanjung Raja',
                    'Abung Timur', 'Abung Barat', 'Abung Selatan', 'Sungkai Utara',
                    'Kotabumi Utara', 'Kotabumi Selatan', 'Abung Tengah', 'Abung Tinggi',
                    'Abung Semuli', 'Abung Surakarta', 'Muara Sungkai', 'Bunga Mayang',
                    'Hulu Sungkai', 'Sungkai Tengah', 'Abung Pekurun', 'Sungkai Jaya',
                    'Sungkai Barat', 'Abung Kunang', 'Blambangan Pagar',
                ],
            ],
            '18.04' => [
                'name' => 'Kabupaten Lampung Barat',
                'districts' => [
                    'Balik Bukit', 'Sumber Jaya', 'Belalau', 'Way Tenong', 'Sekincau',
                    'Suoh', 'Batu Brak', 'Sukau', 'Gedung Surian', 'Kebun Tebu',
                    'Air Hitam', 'Pagar Dewa', 'Batu Ketulis', 'Lumbok Seminung',
                    'Bandar Negeri Suoh',
                ],
            ],
            '18.05' => [
                'name' => 'Kabupaten Tulang Bawang',
                'districts' => [
                    'Menggala', 'Gedung Aji', 'Banjar Agung', 'Gedung Meneng',
                    'Rawa Jitu Selatan', 'Penawar Tama', 'Rawa Jitu Timur', 'Banjar Margo',
                    'Rawa Pitu', 'Penawar Aji', 'Dente Teladas', 'Meraksa Aji',
                    'Gedung Aji Baru', 'Banjar Baru', 'Menggala Timur',
                ],
            ],
            '18.06' => [
                'name' => 'Kabupaten Tanggamus',
                'districts' => [
                    'Kota Agung', 'Talang Padang', 'Wonosobo', 'Pulau Panggung', 'Cukuh Balak',
                    'Pugung', 'Semaka', 'Sumberejo', 'Ulu Belu', 'Pematang Sawa',
                    'Klumbayan', 'Kota Agung Barat', 'Kota Agung Timur', 'Gisting',
                    'Gunung Alip', 'Limau', 'Bandar Negeri Semuong', 'Air Naningan',
                    'Bulok', 'Klumbayan Barat',
                ],
            ],
            '18.07' => [
                'name' => 'Kabupaten Lampung Timur',
                'districts' => [
                    'Sukadana', 'Labuhan Maringgai', 'Jabung', 'Pekalongan', 'Sekampung',
                    'Batanghari', 'Way Jepara', 'Purbolinggo', 'Raman Utara', 'Metro Kibang',
                    'Marga Tiga', 'Sekampung Udik', 'Batanghari Nuban', 'Bumi Agung',
                    'Bandar Sribhawono', 'Mataram Baru', 'Melinting', 'Gunung Pelindung',
                    'Pasir Sakti', 'Waway Karya', 'Labuhan Ratu', 'Braja Selebah',
                    'Way Bungur', 'Marga Sekampung',
                ],
            ],
            '18.08' => [
                'name' => 'Kabupaten Way Kanan',
                'districts' => [
                    'Blambangan Umpu', 'Kasui', 'Banjit', 'Baradatu', 'Bahuga',
                    'Pakuan Ratu', 'Negeri Agung', 'Way Tuba', 'Rebang Tangkas',
                    'Gunung Labuhan', 'Negara Batin', 'Negeri Besar', 'Buay Bahuga',
                    'Bumi Agung', 'Umpu Semenguk',
                ],
            ],
            '18.09' => [
                'name' => 'Kabupaten Pesawaran',
                'districts' => [
                    'Gedong Tataan', 'Negeri Katon', 'Tegineneng', 'Way Lima',
                    'Padang Cermin', 'Punduh Pidada', 'Kedondong', 'Marga Punduh',
                    'Way Khilau', 'Teluk Pandan', 'Way Ratai',
                ],
            ],
            '18.10' => [
                'name' => 'Kabupaten Pringsewu',
                'districts' => [
                    'Pringsewu', 'Gading Rejo', 'Ambarawa', 'Pardasuka', 'Pagelaran',
                    'Banyumas', 'Adiluwih', 'Sukoharjo', 'Pagelaran Utara',
                ],
            ],
            '18.11' => [
                'name' => 'Kabupaten Mesuji',
                'districts' => [
                    'Mesuji', 'Mesuji Timur', 'Rawa Jitu Utara', 'Way Serdang',
                    'Simpang Pematang', 'Panca Jaya', 'Tanjung Raya',
                ],
            ],
            '18.12' => [
                'name' => 'Kabupaten Tulang Bawang Barat',
                'districts' => [
                    'Tulang Bawang Tengah', 'Tumijajar', 'Tulang Bawang Udik', 'Gunung Terang',
                    'Gunung Agung', 'Way Kenanga', 'Lambu Kibang', 'Pagar Dewa', 'Batu Putih',
                ],
            ],
            '18.13' => [
                'name' => 'Kabupaten Pesisir Barat',
                'districts' => [
                    'Pesisir Tengah', 'Pesisir Selatan', 'Lemong', 'Pesisir Utara',
                    'Karya Penggawa', 'Pulaupisang', 'Way Krui', 'Krui Selatan',
                    'Ngambur', 'Ngaras', 'Bangkunat',
                ],
            ],
            '18.71' => [
                'name' => 'Kota Bandar Lampung',
                'districts' => [
                    'Kedaton', 'Sukarame', 'Tanjung Karang Barat', 'Panjang',
                    'Tanjung Karang Timur', 'Tanjung Karang Pusat', 'Teluk Betung Selatan',
                    'Teluk Betung Barat', 'Teluk Betung Utara', 'Rajabasa',
                    'Tanjung Senang', 'Labuhan Ratu', 'Sukabumi', 'Kemiling',
                    'Langkapura', 'Enggal', 'Kedamaian', 'Teluk Betung Timur',
                    'Way Halim', 'Bumi Waras',
                ],
            ],
            '18.72' => [
                'name' => 'Kota Metro',
                'districts' => [
                    'Metro Pusat', 'Metro Utara', 'Metro Barat', 'Metro Timur', 'Metro Selatan',
                ],
            ],
        ];

        foreach ($regions as $regencyCode => $regencyData) {
            $regency = Regency::updateOrCreate(
                ['code' => $regencyCode],
                ['name' => $regencyData['name'], 'is_active' => true]
            );

            foreach ($regencyData['districts'] as $index => $districtName) {
                $districtCode = sprintf('%s.%02d', $regencyCode, $index + 1);
                District::updateOrCreate(
                    ['code' => $districtCode],
                    [
                        'regency_id' => $regency->id,
                        'name' => $districtName,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
