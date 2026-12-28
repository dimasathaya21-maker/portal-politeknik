<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'code' => 'TRPL-D4',
                'name' => 'Rekayasa Perangkat Lunak',
                'slug' => 'rekayasa-perangkat-lunak',
                'level' => 'D4 · Sarjana Terapan',
                'faculty' => 'Jurusan Teknik Informatika',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Pengembangan sistem web, komputasi awan, dan keamanan aplikasi enterprise.',
                'icon' => 'code',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'TOI-D4',
                'name' => 'Teknik Otomasi Industri',
                'slug' => 'teknik-otomasi-industri',
                'level' => 'D4 · Sarjana Terapan',
                'faculty' => 'Jurusan Teknik Elektro',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Sistem kontrol PLC, robotika manufaktur, dan Internet of Things industri.',
                'icon' => 'precision_manufacturing',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'ASP-D4',
                'name' => 'Akuntansi Sektor Publik',
                'slug' => 'akuntansi-sektor-publik',
                'level' => 'D4 · Sarjana Terapan',
                'faculty' => 'Jurusan Akuntansi & Bisnis',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Audit digital, sistem informasi akuntansi, dan tata kelola keuangan korporasi.',
                'icon' => 'account_balance',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'DMD-D3',
                'name' => 'Desain Media Digital',
                'slug' => 'desain-media-digital',
                'level' => 'D3 · Ahli Madya',
                'faculty' => 'Jurusan Desain & Komunikasi',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Desain antarmuka produk digital, identitas visual, dan produksi konten interaktif.',
                'icon' => 'design_services',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
