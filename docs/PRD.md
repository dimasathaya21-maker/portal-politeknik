# PRD: Portal Politeknik (Project 2)

## 1. Ringkasan
Portal web politeknik (nama contoh: **Politeknik Nusantara**, silakan ganti) berisi informasi kampus, mitra industri, dan lowongan magang.

**Pengguna:** calon mahasiswa, mahasiswa, mitra/masyarakat, dan admin kampus.

## 2. Fitur publik (tanpa login)
- Hero, sambutan direktur, visi-misi
- Berita dan pengumuman (daftar dan detail)
- Program studi dan fasilitas
- **Mitra industri:** daftar logo, nama, bidang, dan situs web
- **Lowongan magang:** daftar, pencarian posisi, filter mitra, halaman detail (deskripsi, syarat, kuota, batas daftar, tautan daftar)
- Footer: alamat, kontak, media sosial

## 3. Fitur admin (wajib login)
- Login dan logout
- Dashboard: jumlah mitra, lowongan aktif, berita
- CRUD mitra industri dan lowongan magang
- CRUD berita, pengumuman, program studi, fasilitas
- Ubah sambutan dan visi-misi

## 4. Hak akses
| Peran | Hak |
|---|---|
| Pengunjung | Hanya melihat halaman publik |
| Admin | Mengelola semua data |

Pendaftaran akun admin tidak dibuka untuk umum; akun dibuat lewat seeder.

## 5. Data
**partners:** id, name, slug, sector, logo_path, website, address, description, is_active, timestamps

**internships:** id, partner_id (FK), title, slug, description, requirements, location, quota, deadline, apply_url, is_published, timestamps

Relasi: satu mitra memiliki banyak lowongan.

**Data pendukung:** users, news, announcements, study_programs, facilities, settings.

## 6. Aturan
- Lowongan tampil jika `is_published` aktif, mitranya aktif, dan batas daftar belum lewat.
- Mitra yang masih memiliki lowongan tidak bisa dihapus.
- Kuota minimal 1. Logo berupa JPG/PNG/WebP, maksimal 1 MB.

## 7. Teknis
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online). Query harus jalan di MySQL dan PostgreSQL. File unggahan versi online disimpan di Supabase Storage, karena penyimpanan Vercel tidak permanen.

## 8. Kriteria selesai
- [ ] Semua fitur publik tampil dengan data dari database
- [ ] CRUD mitra dan lowongan berjalan dengan validasi
- [ ] Halaman admin tidak bisa dibuka tanpa login
- [ ] Rapi di lebar 360 px dan 1366 px
- [ ] Bisa diakses online
- [ ] `.env` dan API key tidak ada di GitHub
