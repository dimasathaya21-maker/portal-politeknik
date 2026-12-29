<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Journal;
use Illuminate\Database\Seeder;

class IssueSeeder extends Seeder
{
    public function run(): void
    {
        $issuesByJournal = [
            'jurnal-teknologi-terapan-nusantara' => [
                [
                    'volume' => 4,
                    'number' => 1,
                    'year' => 2026,
                    'title' => 'Inovasi Otomasi dan Efisiensi Energi Manufaktur',
                    'file_url' => 'https://example.org/jurnal/jttn-vol4-no1-2026.pdf',
                    'published_at' => '2026-04-15 09:00:00',
                ],
                [
                    'volume' => 4,
                    'number' => 2,
                    'year' => 2026,
                    'title' => 'Sistem Kendali Cerdas dan Teknologi Energi Terbarukan',
                    'file_url' => 'https://example.org/jurnal/jttn-vol4-no2-2026.pdf',
                    'published_at' => '2026-10-20 09:00:00',
                ],
            ],
            'jurnal-rekayasa-informatika-komputasi' => [
                [
                    'volume' => 3,
                    'number' => 1,
                    'year' => 2026,
                    'title' => 'Arsitektur Web Modern dan Pengamanan Aplikasi',
                    'file_url' => 'https://example.org/jurnal/jrik-vol3-no1-2026.pdf',
                    'published_at' => '2026-05-10 09:00:00',
                ],
                [
                    'volume' => 3,
                    'number' => 2,
                    'year' => 2026,
                    'title' => 'Pembelajaran Mesin Terapan dan Analitik Data Kampus',
                    'file_url' => 'https://example.org/jurnal/jrik-vol3-no2-2026.pdf',
                    'published_at' => '2026-11-12 09:00:00',
                ],
            ],
            'jurnal-akuntansi-manajemen-vokasi' => [
                [
                    'volume' => 2,
                    'number' => 1,
                    'year' => 2026,
                    'title' => 'Transformasi Digital Pelaporan Keuangan UMKM',
                    'file_url' => 'https://example.org/jurnal/jamv-vol2-no1-2026.pdf',
                    'published_at' => '2026-03-25 09:00:00',
                ],
                [
                    'volume' => 2,
                    'number' => 2,
                    'year' => 2026,
                    'title' => 'Tata Kelola Organisasi dan Strategi Bisnis Berkelanjutan',
                    'file_url' => 'https://example.org/jurnal/jamv-vol2-no2-2026.pdf',
                    'published_at' => '2026-09-28 09:00:00',
                ],
            ],
        ];

        foreach ($issuesByJournal as $slug => $issues) {
            $journal = Journal::query()->where('slug', $slug)->first();

            if (! $journal) {
                continue;
            }

            foreach ($issues as $issue) {
                Issue::updateOrCreate(
                    [
                        'journal_id' => $journal->id,
                        'volume' => $issue['volume'],
                        'number' => $issue['number'],
                        'year' => $issue['year'],
                    ],
                    [
                        'title' => $issue['title'],
                        'file_url' => $issue['file_url'],
                        'published_at' => $issue['published_at'],
                    ]
                );
            }
        }
    }
}
