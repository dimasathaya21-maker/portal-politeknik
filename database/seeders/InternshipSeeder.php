<?php

namespace Database\Seeders;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        $partners = Partner::query()->pluck('id', 'slug');

        $internships = [
            [
                'partner_slug' => 'pt-teknologi-nusantara-tbk',
                'title' => 'Frontend Engineer Intern',
                'slug' => 'frontend-engineer-intern',
                'description' => "Peserta magang akan bergabung dengan tim produk digital PT Teknologi Nusantara Tbk untuk merancang dan mengembangkan antarmuka aplikasi web layanan publik serta dasbor analitik berbasis komponen modern.\n\nSelama program pemagangan bersertifikat, mahasiswa akan didampingi oleh mentor engineer senior, mengikuti sprint pengembangan mingguan, serta berkontribusi langsung pada kode produksi.",
                'requirements' => "Mahasiswa aktif Politeknik Nusantara semester 6 atau 7 program studi Rekayasa Perangkat Lunak atau Desain Media Digital.\nMemahami dasar HTML5, CSS3/Tailwind CSS, serta JavaScript atau TypeScript modern.\nMemiliki portofolio proyek kuliah atau repositori Git yang dapat ditinjau saat wawancara.\nIndeks Prestasi Kumulatif (IPK) minimal 3,00 dan mendapat persetujuan dosen pembimbing akademik.",
                'location' => 'Jakarta Selatan',
                'quota' => 6,
                'deadline' => now()->addDays(23)->toDateString(),
                'apply_url' => 'https://teknologinusantara.co.id/karir/magang-frontend',
                'is_published' => true,
            ],
            [
                'partner_slug' => 'pt-karya-manufaktur-indonesia',
                'title' => 'Teknisi Otomasi PLC',
                'slug' => 'teknisi-otomasi-plc',
                'description' => "Bergabung dengan divisi rekayasa pabrik untuk membantu pemrograman, pengujian, dan pemeliharaan sistem kendali PLC pada lini perakitan otomatis.\n\nMahasiswa akan memperoleh pengalaman langsung membaca diagram kelistrikan industri, kalibrasi sensor, serta integrasi SCADA di lingkungan manufaktur nyata.",
                'requirements' => "Mahasiswa aktif semester 6 program studi Teknik Otomasi Industri atau Teknik Mekatronika.\nMemahami dasar logika tangga (ladder diagram) PLC dan rangkaian listrik industri.\nDisiplin dalam menerapkan prosedur keselamatan dan kesehatan kerja (K3).\nBersedia ditempatkan secara penuh waktu di kawasan industri Bekasi.",
                'location' => 'Bekasi, Jawa Barat',
                'quota' => 4,
                'deadline' => now()->addDays(28)->toDateString(),
                'apply_url' => 'https://karyamanufaktur.co.id/karir/teknisi-plc',
                'is_published' => true,
            ],
            [
                'partner_slug' => 'bank-dana-mandiri',
                'title' => 'Analis Keuangan Korporat',
                'slug' => 'analis-keuangan-korporat',
                'description' => "Mendukung tim analisis kredit dan keuangan korporat dalam menyusun laporan keuangan, pemodelan arus kas, serta evaluasi kinerja portofolio nasabah bisnis.\n\nProgram ini dirancang untuk memperkenalkan praktik audit digital dan tata kelola risiko di industri perbankan nasional.",
                'requirements' => "Mahasiswa aktif semester 6 atau 7 program studi Akuntansi Sektor Publik atau Keuangan Perbankan.\nMahir mengoperasikan aplikasi spreadsheet (Microsoft Excel) untuk pengolahan data keuangan.\nMemiliki ketelitian tinggi, kemampuan analisis yang baik, serta komunikasi profesional.\nMelampirkan transkrip nilai sementara dengan IPK minimal 3,10.",
                'location' => 'Bandung',
                'quota' => 3,
                'deadline' => now()->addDays(10)->toDateString(),
                'apply_url' => 'https://bankdanamandiri.co.id/magang/analis-keuangan',
                'is_published' => true,
            ],
            [
                'partner_slug' => 'pt-energi-hijau-prima',
                'title' => 'Asisten Insinyur Sistem Surya',
                'slug' => 'asisten-insinyur-sistem-surya',
                'description' => "Terlibat dalam survei lokasi, perencanaan tata letak panel surya atap, simulasi produksi daya listrik, dan pemantauan performa instalasi PLTS industri.\n\nPeserta magang akan bekerja bersama tim lapangan dan perancang energi untuk memastikan proyek memenuhi standar efisiensi serta keamanan.",
                'requirements' => "Mahasiswa aktif semester 6 jurusan Teknik Elektro, Teknik Otomasi, atau Teknik Energi.\nMemahami prinsip dasar kelistrikan arus searah (DC) dan arus bolak-balik (AC).\nMampu membaca gambar teknik sederhana atau mengoperasikan AutoCAD menjadi nilai tambah.\nMemiliki minat pada bidang energi terbarukan dan keberlanjutan lingkungan.",
                'location' => 'Karawang',
                'quota' => 5,
                'deadline' => now()->addDays(33)->toDateString(),
                'apply_url' => 'https://energihijauprima.id/karir/magang-surya',
                'is_published' => true,
            ],
            [
                'partner_slug' => 'studio-kreatif-aksara',
                'title' => 'UI/UX Product Designer Intern',
                'slug' => 'ui-ux-product-designer-intern',
                'description' => "Berkolaborasi dengan peneliti pengguna dan pengembang perangkat lunak untuk menyusun wireframe, prototipe interaktif, serta sistem desain produk web dan mobile.\n\nMahasiswa akan dibimbing langsung melalui sesi kritik desain rutin dan uji kegunaan bersama pengguna akhir.",
                'requirements' => "Mahasiswa aktif semester 5, 6, atau 7 program studi Desain Media Digital atau Rekayasa Perangkat Lunak.\nTerbiasa menggunakan Figma untuk perancangan antarmuka dan prototyping.\nMelampirkan portofolio minimal 2 proyek desain UI/UX atau studi kasus riset pengguna.\nMampu bekerja secara kolaboratif dan menerima umpan balik secara konstruktif.",
                'location' => 'Bandung',
                'quota' => 2,
                'deadline' => now()->addDays(25)->toDateString(),
                'apply_url' => 'https://aksarastudio.id/careers/ui-ux-intern',
                'is_published' => true,
            ],
            [
                'partner_slug' => 'pt-teknologi-nusantara-tbk',
                'title' => 'Cloud Infrastructure Intern',
                'slug' => 'cloud-infrastructure-intern',
                'description' => "Membantu tim DevOps dan infrastruktur dalam pengelolaan server Linux, konfigurasi kontainer, pemantauan performa sistem, serta otomatisasi pipeline deployment.\n\nCocok bagi mahasiswa yang ingin mendalami arsitektur komputasi awan dan keandalan layanan skala produksi.",
                'requirements' => "Mahasiswa aktif semester 6 atau 7 program studi Rekayasa Perangkat Lunak atau Teknik Komputer.\nMemahami perintah dasar Linux, jaringan komputer (TCP/IP, HTTP, DNS), dan Git.\nMengenal konsep Docker atau layanan cloud menjadi nilai tambah.\nMemiliki semangat belajar tinggi dan bersedia mengikuti jadwal piket pemantauan terjadwal.",
                'location' => 'Jakarta Selatan',
                'quota' => 4,
                'deadline' => now()->addDays(31)->toDateString(),
                'apply_url' => 'https://teknologinusantara.co.id/karir/cloud-intern',
                'is_published' => true,
            ],
            // Contoh lowongan yang sudah lewat batas daftar (tidak tampil di publik)
            [
                'partner_slug' => 'pt-logistik-cepat-raya',
                'title' => 'Analis Rantai Pasok (Ditutup)',
                'slug' => 'analis-rantai-pasok-ditutup',
                'description' => 'Lowongan ini digunakan sebagai contoh data yang batas pendaftarannya sudah berakhir sehingga tidak ditampilkan di halaman publik.',
                'requirements' => "Mahasiswa aktif semester 6.\nMemahami manajemen operasional logistik.",
                'location' => 'Jakarta Utara',
                'quota' => 2,
                'deadline' => now()->subDays(5)->toDateString(),
                'apply_url' => 'https://logistikcepat.co.id/karir/ditutup',
                'is_published' => true,
            ],
            // Contoh lowongan belum dipublikasikan (tidak tampil di publik)
            [
                'partner_slug' => 'pt-logistik-cepat-raya',
                'title' => 'Staff Sistem Gudang (Draf)',
                'slug' => 'staff-sistem-gudang-draf',
                'description' => 'Lowongan draf yang belum dipublikasikan sehingga tidak ditampilkan di halaman publik.',
                'requirements' => "Mahasiswa aktif semester 6.\nTeliti dan menguasai pengolahan data.",
                'location' => 'Jakarta Utara',
                'quota' => 3,
                'deadline' => now()->addDays(40)->toDateString(),
                'apply_url' => 'https://logistikcepat.co.id/karir/draf',
                'is_published' => false,
            ],
            // Contoh lowongan dari mitra nonaktif (tidak tampil di publik)
            [
                'partner_slug' => 'pt-arsip-mitra-nonaktif',
                'title' => 'Asisten Riset Pasar (Mitra Nonaktif)',
                'slug' => 'asisten-riset-pasar-mitra-nonaktif',
                'description' => 'Lowongan ini berasal dari mitra nonaktif sehingga disembunyikan di halaman publik.',
                'requirements' => "Mahasiswa aktif semester 6.",
                'location' => 'Surabaya',
                'quota' => 1,
                'deadline' => now()->addDays(20)->toDateString(),
                'apply_url' => 'https://arsipmitra.example.id/karir',
                'is_published' => true,
            ],
        ];

        foreach ($internships as $item) {
            $partnerId = $partners[$item['partner_slug']] ?? null;
            if (! $partnerId) {
                continue;
            }

            unset($item['partner_slug']);
            $item['partner_id'] = $partnerId;

            Internship::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
