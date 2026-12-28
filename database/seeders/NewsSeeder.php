<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Tim Mahasiswa Teknik Mesin Raih Juara Nasional Kontes Mobil Listrik 2026',
                'slug' => 'tim-mahasiswa-teknik-mesin-raih-juara-nasional-kontes-mobil-listrik-2026',
                'category' => 'Inovasi Riset',
                'excerpt' => 'Prototipe Nusantara-EV4 mencatatkan efisiensi daya terbaik pada lintasan uji nasional di Surabaya.',
                'content' => "Tim mahasiswa Politeknik Nusantara berhasil meraih peringkat pertama kategori efisiensi daya pada Kontes Mobil Listrik Indonesia 2026 yang diselenggarakan di Surabaya.\n\nKendaraan prototipe bernama Nusantara-EV4 dikembangkan selama delapan bulan oleh kolaborasi mahasiswa Teknik Otomasi Industri, Teknik Mesin, dan Rekayasa Perangkat Lunak. Inovasi utama terletak pada sistem manajemen baterai terintegrasi serta pengurangan bobot rangka menggunakan komposit ringan.\n\nCapaian ini menjadi bukti nyata penerapan kurikulum berbasis proyek (project-based learning) yang didukung penuh oleh laboratorium kampus dan mitra industri manufaktur nasional.",
                'image_path' => 'images/berita_prototipe.jpg',
                'author' => 'Humas Kampus',
                'published_at' => now()->subDays(2),
                'is_published' => true,
            ],
            [
                'title' => 'Penandatanganan MoU Magang Bersama 14 Perusahaan Manufaktur',
                'slug' => 'penandatanganan-mou-magang-bersama-14-perusahaan-manufaktur',
                'category' => 'Kerja Sama',
                'excerpt' => 'Membuka 180 kuota penempatan magang terstruktur untuk semester genap 2027.',
                'content' => "Politeknik Nusantara resmi menandatangani nota kesepahaman (MoU) dengan 14 perusahaan manufaktur dan otomasi industri terkemuka di wilayah Jawa Barat dan DKI Jakarta.\n\nMelalui kerja sama ini, sebanyak 180 kuota magang bersertifikat akan tersedia bagi mahasiswa semester enam dan tujuh mulai awal tahun 2027. Program dirancang selama satu semester penuh dengan konversi hingga 20 SKS serta pendampingan langsung oleh praktisi industri.\n\nSelain penempatan magang, kesepakatan ini juga mencakup penyelarasan kurikulum tahunan, kuliah tamu dari praktisi, dan fasilitasi rekrutmen langsung bagi lulusan terbaik.",
                'image_path' => null,
                'author' => 'Unit Kerja Sama Industri',
                'published_at' => now()->subDays(7),
                'is_published' => true,
            ],
            [
                'title' => 'Sertifikasi Kompetensi BNSP bagi 420 Mahasiswa Tingkat Akhir',
                'slug' => 'sertifikasi-kompetensi-bnsp-bagi-420-mahasiswa-tingkat-akhir',
                'category' => 'Akademik',
                'excerpt' => 'Lembaga Sertifikasi Profesi kampus menuntaskan uji kompetensi 8 skema keahlian.',
                'content' => "Sebanyak 420 mahasiswa tingkat akhir Politeknik Nusantara telah menyelesaikan rangkaian uji kompetensi yang diselenggarakan oleh Lembaga Sertifikasi Profesi (LSP) P1 kampus dengan lisensi resmi Badan Nasional Sertifikasi Profesi (BNSP).\n\nDelapan skema keahlian yang diujikan meliputi Pemrograman Web, Pengelolaan Jaringan Komputer, Teknisi Otomasi PLC, Desain Antarmuka Pengguna, Akuntansi Komputer, Audit Internal, Manajemen Rantai Pasok, dan Instalasi Energi Surya.\n\nSertifikat kompetensi ini diharapkan memperkuat daya saing lulusan saat memasuki dunia kerja nasional maupun internasional.",
                'image_path' => null,
                'author' => 'Biro Akademik',
                'published_at' => now()->subDays(10),
                'is_published' => true,
            ],
            [
                'title' => 'Kuliah Umum Keamanan Siber dan Arsitektur Cloud Bersama Praktisi Industri',
                'slug' => 'kuliah-umum-keamanan-siber-dan-arsitektur-cloud-bersama-praktisi-industri',
                'category' => 'Kegiatan Kampus',
                'excerpt' => 'Lebih dari 300 mahasiswa mengikuti diskusi praktik terbaik pengamanan aplikasi web modern.',
                'content' => "Jurusan Teknik Informatika Politeknik Nusantara menggelar kuliah umum bertema pengamanan aplikasi web dan arsitektur komputasi awan bersama tim insinyur dari PT Teknologi Nusantara Tbk.\n\nDalam sesi tersebut, mahasiswa diperkenalkan pada studi kasus nyata pengelolaan infrastruktur skala besar, pemantauan celah keamanan, serta budaya rekayasa perangkat lunak kolaboratif.\n\nKegiatan ditutup dengan sesi tanya jawab interaktif dan sosialisasi program magang bidang pengembangan aplikasi serta infrastruktur cloud.",
                'image_path' => null,
                'author' => 'Jurusan Teknik Informatika',
                'published_at' => now()->subDays(16),
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
