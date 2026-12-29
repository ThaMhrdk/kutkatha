# KUTKATHA — Layanan Konseling & Kesehatan Mental Digital

Platform kesehatan mental berbasis **Smart Living & Smart Society (SDGs 3 & 9)** untuk Kabupaten Kutai Kartanegara. Cabang (*branch*) ini memuat integrasi aplikasi web & REST API **Modul Akun, Pencarian & Rekomendasi Psikolog (KNN), serta Booking Konsultasi** (`SKB-F-01` s.d. `SKB-F-09`) lengkap dengan antarmuka Ocean-Teal, **RecommendationService KNN terbobot**, serta dokumentasi pengujian otomatis PHPUnit dan Selenium IDE.

## Tim Pengembang (Kelompok 6 — Proyek Inovasi Kota Cerdas II)
| Nama | Akun GitHub | Peran |
| :--- | :--- | :--- |
| **Hani Nadia Hendra** | `@haninadia005` | **PIC Modul Akun, Pencarian & Rekomendasi Psikolog KNN, serta Booking (`SKB-F-01`–`SKB-F-09`)** |
| Muhammad Anantha Mahardika Ridwan | `@ThaMhrdk` | Ketua Kelompok & PIC Modul Pelaksanaan Konseling & Psikolog (Integrasi & Code Review) |
| Mumpuni Nur Idzati | `@MumpuniNurIdzati` | Anggota Kelompok 6 (Modul Artikel, Forum & Pengawasan Pemerintah, Integrasi & Code Review) |

## Teknologi Utama
- **Backend & API:** PHP `8.5` (kompatibel `>= 8.2`), Laravel `12`, Laravel Sanctum `4`
- **Antarmuka Web:** Laravel Blade, Bootstrap 5, Vite (`public/build` tersedia)
- **Aplikasi Mobile:** Flutter `3.x` ([`ThaMhrdk/kutkatha_mobile`](https://github.com/ThaMhrdk/kutkatha_mobile), `flutter analyze`: 0 issues, `flutter test`: `31/31 passed`, default produksi `https://kutkatha.sikc.my.id/api`)
- **Basis Data & Pengujian:** MySQL (dump kanonik `kutkatha.sql`, 26 tabel), SQLite `:memory:` (`PHPUnit 11`), Selenium IDE (Mozilla Firefox)
- **Layanan Rekomendasi KNN:** `App\Services\RecommendationService` (*Weighted Categorical Mismatch Distance*, bobot `w_spec = 0,65` dan `w_type = 0,35`, `K = 3`)

## Cara Instalasi & Menjalankan Lokal
```bash
git clone https://github.com/ThaMhrdk/kutkatha.git && cd kutkatha
git checkout feature/modul-akun-pencarian-booking-knn
composer install
cp .env.example .env && php artisan key:generate
# Sesuaikan konfigurasi DB_* pada .env, lalu jalankan:
php artisan migrate --seed
php artisan db:seed --class=KnnPsikologDemoSeeder
php artisan storage:link
php artisan serve
```
Menjalankan pengujian otomatis backend: `php artisan test`

## Tautan Demo & Akun Pengujian
- **Demo Produksi:** https://kutkatha.sikc.my.id
- **Repo Mobile Resmi:** https://github.com/ThaMhrdk/kutkatha_mobile
- **Akun Seeder Lokal** (kata sandi `password`):
  - Masyarakat (Pasien Hani): `nadia@kutkatha.com` (`user`)
  - Psikolog (Akun Hani): `hani@kutkatha.com` (`psikolog`)
  - Masyarakat (Pasien Uji 2): `dika@kutkatha.com` (`user`)
  - Psikolog Klinis: `anantha@kutkatha.com` (`psikolog`)
  - Admin: `admin@kutkatha.com` (`admin`)
  - Pemerintah: `dinkes@kutkatha.com` (`pemerintah`)
- **Keamanan Kredensial:** File `.env`, `.env.production`, dan berkas debug tidak di-track oleh Git; gunakan `.env.example` atau `.env.production.example` sebagai templat. Dokumen sensitif disimpan pada disk `local` melalui `/private/...`.

## Dokumentasi & Alur Kolaborasi
- **Dokumentasi Proyek:** [User Story](docs/user-story.md) · [Arsitektur & API](docs/architecture.md) · [Pengujian](docs/testing.md) · [Sprint Report](docs/sprint-report.md)
- **Alur Git:** `Issue -> Branch -> Pull Request -> Code Review (>= 1 Reviewer) -> Merge ke main` (format pesan commit: `feat:`, `fix:`, `docs:`, `style:`, `refactor:`, `test:`, `chore:`).

## Transparansi Library & Alat Bantu
- Paket inti menggunakan Laravel Framework, Sanctum, PHPUnit (Composer), serta Bootstrap 5 pada antarmuka Blade.
- Penyusunan dokumentasi, templat alur kerja GitHub, dan perapihan skrip pengujian dibantu asisten AI serta telah diverifikasi ulang oleh pengembang dan diuji melalui `php artisan test` serta Selenium IDE Firefox.
