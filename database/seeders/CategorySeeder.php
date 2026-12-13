<?php

namespace Database\Seeders;

use App\Models\DamageCategory;
use App\Models\InfrastructureCategory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Jalan' => [
                'description' => 'Kerusakan pada badan jalan, perkerasan aspal, beton, atau permukaan jalan umum.',
                'damages' => ['Berlubang', 'Retak', 'Amblas', 'Permukaan rusak'],
            ],
            'Jembatan' => [
                'description' => 'Kerusakan struktur, lantai, maupun pengaman jembatan publik.',
                'damages' => ['Struktur retak', 'Pagar pengaman rusak', 'Lantai jembatan rusak'],
            ],
            'Drainase' => [
                'description' => 'Kerusakan atau sumbatan pada saluran air dan gorong-gorong.',
                'damages' => ['Tersumbat', 'Saluran retak', 'Saluran rusak', 'Aliran tidak lancar'],
            ],
            'Trotoar' => [
                'description' => 'Kerusakan jalur pejalan kaki dan fasilitas pendukungnya.',
                'damages' => ['Pecah', 'Berlubang', 'Permukaan tidak rata'],
            ],
            'Penerangan Jalan Umum' => [
                'description' => 'Gangguan atau kerusakan pada lampu dan tiang PJU.',
                'damages' => ['Lampu mati', 'Tiang rusak', 'Instalasi bermasalah'],
            ],
            'Fasilitas Umum' => [
                'description' => 'Kerusakan halte, rambu, atau fasilitas publik lainnya.',
                'damages' => ['Halte rusak', 'Rambu lalu lintas rusak', 'Fasilitas publik lainnya'],
            ],
        ];

        foreach ($categories as $infraName => $data) {
            $infra = InfrastructureCategory::updateOrCreate(
                ['name' => $infraName],
                ['description' => $data['description'], 'is_active' => true]
            );

            foreach ($data['damages'] as $damageName) {
                DamageCategory::updateOrCreate(
                    [
                        'infrastructure_category_id' => $infra->id,
                        'name' => $damageName,
                    ],
                    [
                        'description' => "Kerusakan {$damageName} pada {$infraName}.",
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
