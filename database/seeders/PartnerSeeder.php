<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'PT Teknologi Nusantara Tbk',
                'slug' => 'pt-teknologi-nusantara-tbk',
                'sector' => 'Teknologi Informasi & Cloud',
                'logo_path' => 'images/partners/teknologi-nusantara.svg',
                'website' => 'https://teknologinusantara.co.id',
                'address' => 'Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan',
                'description' => 'Perusahaan penyedia layanan perangkat lunak, komputasi awan, dan transformasi digital untuk sektor publik serta korporasi di Indonesia.',
                'is_active' => true,
            ],
            [
                'name' => 'PT Karya Manufaktur Indonesia',
                'slug' => 'pt-karya-manufaktur-indonesia',
                'sector' => 'Manufaktur & Otomasi',
                'logo_path' => 'images/partners/karya-manufaktur.svg',
                'website' => 'https://karyamanufaktur.co.id',
                'address' => 'Kawasan Industri Jababeka Blok K-12, Bekasi, Jawa Barat',
                'description' => 'Industri manufaktur presisi dan sistem otomasi pabrik yang mengembangkan solusi robotika dan pengendalian mutu berbasis industri 4.0.',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Dana Mandiri',
                'slug' => 'bank-dana-mandiri',
                'sector' => 'Perbankan & Keuangan Digital',
                'logo_path' => 'images/partners/bank-dana-mandiri.svg',
                'website' => 'https://bankdanamandiri.co.id',
                'address' => 'Jl. Asia Afrika No. 118, Kota Bandung, Jawa Barat',
                'description' => 'Lembaga perbankan nasional yang berfokus pada layanan keuangan korporasi, inklusi keuangan UMKM, dan ekosistem perbankan digital.',
                'is_active' => true,
            ],
            [
                'name' => 'PT Energi Hijau Prima',
                'slug' => 'pt-energi-hijau-prima',
                'sector' => 'Energi Terbarukan',
                'logo_path' => 'images/partners/energi-hijau-prima.svg',
                'website' => 'https://energihijauprima.id',
                'address' => 'Kawasan Industri KIIC Lot B-8, Karawang, Jawa Barat',
                'description' => 'Pengembang infrastruktur energi surya, manajemen efisiensi daya industri, dan solusi transisi energi bersih untuk kawasan bisnis.',
                'is_active' => true,
            ],
            [
                'name' => 'PT Logistik Cepat Raya',
                'slug' => 'pt-logistik-cepat-raya',
                'sector' => 'Logistik & Rantai Pasok',
                'logo_path' => 'images/partners/logistik-cepat-raya.svg',
                'website' => 'https://logistikcepat.co.id',
                'address' => 'Jl. Raya Pelabuhan No. 45, Jakarta Utara',
                'description' => 'Penyedia jasa logistik terpadu, pergudangan cerdas, dan manajemen rantai pasok berbasis analitik data untuk pasar nasional.',
                'is_active' => true,
            ],
            [
                'name' => 'Studio Kreatif Aksara',
                'slug' => 'studio-kreatif-aksara',
                'sector' => 'Media & Desain Produk',
                'logo_path' => 'images/partners/studio-kreatif-aksara.svg',
                'website' => 'https://aksarastudio.id',
                'address' => 'Jl. Dago Pakar Barat No. 19, Kota Bandung, Jawa Barat',
                'description' => 'Studio desain produk digital, riset pengalaman pengguna (UX), dan produksi identitas visual untuk perusahaan teknologi dan institusi pendidikan.',
                'is_active' => true,
            ],
            [
                'name' => 'PT Arsip Mitra Nonaktif',
                'slug' => 'pt-arsip-mitra-nonaktif',
                'sector' => 'Konsultan Bisnis',
                'logo_path' => null,
                'website' => 'https://arsipmitra.example.id',
                'address' => 'Jl. Merdeka No. 10, Surabaya, Jawa Timur',
                'description' => 'Contoh mitra yang sedang nonaktif untuk memastikan aturan tampilan publik berjalan sesuai PRD.',
                'is_active' => false,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(
                ['slug' => $partner['slug']],
                $partner
            );
        }
    }
}
