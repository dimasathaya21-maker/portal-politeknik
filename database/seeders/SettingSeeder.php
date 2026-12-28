<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identitas Kampus
            ['key' => 'site_name', 'value' => 'Politeknik Nusantara', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Pendidikan Vokasi Unggul', 'group' => 'general'],

            // Hero
            ['key' => 'hero_badge', 'value' => 'Penerimaan & Magang Industri 2027', 'group' => 'hero'],
            ['key' => 'hero_title', 'value' => 'Mencetak Talenta Vokasi Siap Industri & Berdaya Saing Global', 'group' => 'hero'],
            ['key' => 'hero_subtitle', 'value' => 'Politeknik Nusantara menghubungkan kurikulum terapan berbasis praktik langsung dengan lebih dari 120 mitra industri nasional dan multinasional.', 'group' => 'hero'],
            ['key' => 'hero_image', 'value' => 'images/hero_kampus.jpg', 'group' => 'hero'],
            ['key' => 'hero_stat_partners', 'value' => '124+', 'group' => 'hero'],
            ['key' => 'hero_stat_absorption', 'value' => '94%', 'group' => 'hero'],
            ['key' => 'hero_stat_programs', 'value' => '16', 'group' => 'hero'],

            // Sambutan Direktur
            ['key' => 'director_name', 'value' => 'Dr. Ir. Hendra Wijaya, M.T.', 'group' => 'director'],
            ['key' => 'director_title', 'value' => 'Direktur Politeknik Nusantara', 'group' => 'director'],
            ['key' => 'director_photo', 'value' => 'images/direktur_portrait.jpg', 'group' => 'director'],
            ['key' => 'director_greeting_title', 'value' => 'Sinergi Kampus dan Industri untuk Kemandirian Teknologi Bangsa', 'group' => 'director'],
            ['key' => 'director_greeting_body', 'value' => "Selamat datang di portal resmi Politeknik Nusantara. Sebagai institusi pendidikan tinggi vokasi, kami berkomitmen menyelenggarakan pembelajaran berbasis proyek nyata dan pemagangan terstruktur agar setiap lulusan memiliki kompetensi teknis yang relevan dengan kebutuhan industri masa kini.\n\nMelalui portal terpadu ini, mahasiswa dapat mengakses informasi akademik, menjalin kolaborasi dengan mitra industri, serta mendaftar program magang bersertifikat secara transparan dan mudah.", 'group' => 'director'],

            // Visi & Misi
            ['key' => 'vision', 'value' => 'Menjadi Politeknik Unggulan Berstandar Internasional yang Inovatif dan Adaptif terhadap Industri pada Tahun 2035.', 'group' => 'vision_mission'],
            ['key' => 'mission', 'value' => "Menyelenggarakan pendidikan vokasi berbasis proyek dan sertifikasi kompetensi industri.\nMengembangkan riset terapan yang menjawab kebutuhan nyata sektor manufaktur dan digital.\nMemperluas kemitraan strategis dengan dunia usaha dan dunia industri (DUDI).\nMembentuk lulusan berintegritas, profesional, dan berjiwa kewirausahaan teknologi.", 'group' => 'vision_mission'],

            // Bagian Fasilitas
            ['key' => 'facility_section_title', 'value' => 'Fasilitas Laboratorium Berstandar Industri', 'group' => 'facilities'],
            ['key' => 'facility_section_subtitle', 'value' => 'Setiap jurusan dilengkapi bengkel kerja dan laboratorium terapan yang dirancang menyerupai lingkungan kerja nyata di perusahaan mitra.', 'group' => 'facilities'],
            ['key' => 'facility_section_image', 'value' => 'images/fasilitas_lab.jpg', 'group' => 'facilities'],

            // Kontak, Alamat & Media Sosial (Footer)
            ['key' => 'address', 'value' => 'Jl. Soekarno-Hatta No. 145, Kota Bandung, Jawa Barat 40235. Pusat Pendidikan Vokasi dan Kemitraan Industri Nasional.', 'group' => 'footer'],
            ['key' => 'email', 'value' => 'humas@poltek-nusantara.ac.id', 'group' => 'footer'],
            ['key' => 'phone', 'value' => '(022) 731-4580', 'group' => 'footer'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/polteknusantara', 'group' => 'footer'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@polteknusantara', 'group' => 'footer'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/school/politeknik-nusantara', 'group' => 'footer'],
            ['key' => 'footer_copyright', 'value' => '© 2026 Politeknik Nusantara. Hak Cipta Dilindungi.', 'group' => 'footer'],
            ['key' => 'footer_tagline', 'value' => 'Portal Akademik & Pemagangan Industri', 'group' => 'footer'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
