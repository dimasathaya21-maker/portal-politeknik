<?php

namespace Database\Seeders;

use App\Models\Journal;
use Illuminate\Database\Seeder;

class JournalSeeder extends Seeder
{
    public function run(): void
    {
        $journals = [
            [
                'name' => 'Jurnal Teknologi Terapan Nusantara',
                'slug' => 'jurnal-teknologi-terapan-nusantara',
                'issn' => '2721-1045',
                'description' => 'Memuat hasil penelitian terapan di bidang otomasi industri, teknik mesin, elektro, dan energi terbarukan yang dikembangkan oleh dosen, mahasiswa, serta peneliti.',
                'cover_image' => null,
            ],
            [
                'name' => 'Jurnal Rekayasa Informatika & Komputasi',
                'slug' => 'jurnal-rekayasa-informatika-komputasi',
                'issn' => '2746-2280',
                'description' => 'Fokus pada publikasi ilmiah bidang rekayasa perangkat lunak, kecerdasan buatan terapan, keamanan siber, dan infrastruktur jaringan komputer.',
                'cover_image' => null,
            ],
            [
                'name' => 'Jurnal Akuntansi & Manajemen Vokasi',
                'slug' => 'jurnal-akuntansi-manajemen-vokasi',
                'issn' => '2809-3312',
                'description' => 'Mewadahi kajian ilmiah terkait akuntansi keuangan terapan, perpajakan, tata kelola organisasi, serta inovasi bisnis dan kewirausahaan.',
                'cover_image' => null,
            ],
        ];

        foreach ($journals as $journal) {
            Journal::updateOrCreate(
                ['slug' => $journal['slug']],
                $journal
            );
        }
    }
}
