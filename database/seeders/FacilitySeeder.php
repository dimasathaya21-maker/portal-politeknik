<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Lab Otomasi & Robotika',
                'slug' => 'lab-otomasi-robotika',
                'description' => '24 stasiun kerja PLC dan lengan robot industri.',
                'image_path' => 'images/fasilitas_lab.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Studio Rekayasa Perangkat Lunak',
                'slug' => 'studio-rekayasa-perangkat-lunak',
                'description' => 'Server klaster lokal dan ruang kolaborasi agile.',
                'image_path' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Perpustakaan Digital Terpadu',
                'slug' => 'perpustakaan-digital-terpadu',
                'description' => 'Akses jurnal internasional dan ruang diskusi.',
                'image_path' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Teaching Factory Kampus',
                'slug' => 'teaching-factory-kampus',
                'description' => 'Unit produksi terapan dan pengembangan prototipe riset kampus.',
                'image_path' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                $facility
            );
        }
    }
}
