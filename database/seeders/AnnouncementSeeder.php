<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Pembukaan Pendaftaran Magang Industri Gelombang I Tahun 2027',
                'slug' => 'pembukaan-pendaftaran-magang-industri-gelombang-1-tahun-2027',
                'summary' => 'Pendaftaran dibuka melalui portal lowongan magang bagi mahasiswa semester 6 dan 7.',
                'content' => "Diumumkan kepada seluruh mahasiswa aktif semester 6 dan 7 bahwa pendaftaran Program Magang Industri Gelombang I Tahun 2027 telah resmi dibuka.\n\nMahasiswa dapat meninjau daftar posisi yang tersedia dari mitra industri aktif pada halaman Lowongan Magang, memeriksa syarat pendaftaran masing-masing posisi, serta melengkapi pengajuan melalui tautan pendaftaran resmi perusahaan.\n\nPastikan surat persetujuan dosen wali dan transkrip nilai sementara telah disiapkan sebelum batas waktu pendaftaran masing-masing lowongan berakhir.",
                'published_at' => now()->subDay(),
                'is_important' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'summary' => 'Mahasiswa wajib berkonsultasi dengan dosen wali sebelum batas akhir pengisian KRS.',
                'content' => "Biro Akademik menginformasikan bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dilaksanakan secara daring mulai tanggal 2 hingga 10 Januari 2027.\n\nSeluruh mahasiswa diwajibkan melakukan konsultasi akademik bersama dosen wali sebelum melakukan pengesahan KRS. Bagi mahasiswa yang mengikuti program magang konversi SKS, harap melampirkan bukti penerimaan dari mitra industri.\n\nKendala teknis terkait akun akademik dapat dilaporkan ke loket layanan Biro Akademik pada jam kerja.",
                'published_at' => now()->subDays(5),
                'is_important' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Beasiswa Prestasi Vokasi Mitra Industri Semester Genap',
                'slug' => 'beasiswa-prestasi-vokasi-mitra-industri-semester-genap',
                'summary' => 'Berkas pengajuan diterima Bagian Kemahasiswaan paling lambat 15 Januari 2027.',
                'content' => "Politeknik Nusantara bekerja sama dengan konsorsium mitra industri kembali membuka kesempatan Beasiswa Prestasi Vokasi untuk Semester Genap 2026/2027.\n\nPersyaratan utama meliputi status mahasiswa aktif minimal semester 3, IPK minimal 3,30, serta rekam jejak keaktifan organisasi atau prestasi kompetisi bidang vokasi.\n\nBerkas pendaftaran dalam format PDF dapat diserahkan ke Bagian Kemahasiswaan Gedung Rektorat Lantai 2 paling lambat tanggal 15 Januari 2027 pukul 15.00 WIB.",
                'published_at' => now()->subDays(13),
                'is_important' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Sistem Informasi Akademik',
                'slug' => 'pemeliharaan-terjadwal-sistem-informasi-akademik',
                'summary' => 'Layanan portal akademik tidak dapat diakses sementara pada akhir pekan pukul 22.00–02.00 WIB.',
                'content' => "Dalam rangka peningkatan keamanan dan performa server, Unit Teknologi Informasi akan melakukan pemeliharaan rutin Sistem Informasi Akademik pada hari Sabtu pukul 22.00 hingga Minggu pukul 02.00 WIB.\n\nSelama jadwal tersebut, akses pengisian nilai dan unduh dokumen akademik akan dihentikan sementara. Portal informasi publik dan daftar lowongan magang tetap dapat diakses seperti biasa.",
                'published_at' => now()->subDays(20),
                'is_important' => false,
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
