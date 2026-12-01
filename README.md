# KUTKATHA — Layanan Konseling & Kesehatan Mental Digital

Platform kesehatan mental berbasis **Smart Living (SDGs 3 & 9)** untuk Kabupaten Kutai Kartanegara. Repositori ini mencakup modul layanan konseling, forum komunitas, artikel edukasi, REST API untuk klien web & mobile, serta **wadah arsitektur 3-lapis Machine Learning (Naive Bayes + TF-IDF)** untuk triase urgensi keluhan dan rekomendasi konten.

## Tim Pengembang (Kelompok 8 — Proyek Inovasi II)
| Nama | Akun GitHub | Peran |
| :--- | :--- | :--- |
| Muhammad Anantha Mahardika Ridwan | `@ThaMhrdk` | Ketua & PIC Modul Konseling & Psikolog (`FR-01`–`FR-11`, Wadah ML) |
| Hani Nadia Hendra | `@haninadia005` | Anggota Kelompok 8 (Integrasi Modul & Code Review) |
| Mumpuni Nur Idzati | `@MumpuniNurIdzati` | Anggota Kelompok 8 (Integrasi Modul & Code Review) |

## Teknologi Utama
- **Backend & API:** PHP `>= 8.2`, Laravel `12`, Laravel Sanctum `4`
- **Antarmuka Web:** Laravel Blade, Bootstrap 5, Vite (`public/build` tersedia)
- **Basis Data & Pengujian:** MySQL (lokal/produksi), SQLite `:memory:` (`PHPUnit 11`), Selenium WebDriver
- **Wadah ML:** `App\Services\NaiveBayesSentimentService` (`Depresi/Mendesak`, `Stres Berat`, `Kecemasan`, `Umum/Stabil`)

## Cara Instalasi & Menjalankan Lokal
```bash
git clone https://github.com/ThaMhrdk/kutkatha.git && cd kutkatha
composer install
cp .env.example .env && php artisan key:generate
# Sesuaikan konfigurasi DB_* pada .env, lalu jalankan:
php artisan migrate --seed
php artisan db:seed --class=MlDemoSeeder
php artisan serve
```
Menjalankan pengujian otomatis backend: `php artisan test`

## Tautan Demo & Akun Pengujian
- **Demo Produksi:** https://kutkatha.sisteminformasikotacerdas.id
- **Akun Seeder Lokal** (kata sandi `password`): `dika@kutkatha.com` (`user`), `anantha@kutkatha.com` (`psikolog`), `admin@kutkatha.com` (`admin`), `dinkes@kutkatha.com` (`pemerintah`).
- **Keamanan Kredensial:** File `.env` dan `.env.production` tidak di-track oleh Git; gunakan `.env.example` atau `.env.production.example` sebagai templat.

## Dokumentasi & Alur Kolaborasi
- **Dokumentasi Proyek:** [User Story](docs/user-story.md) · [Arsitektur & API](docs/architecture.md) · [Pengujian](docs/testing.md) · [Sprint Report](docs/sprint-report.md)
- **Alur Git:** `Issue -> Branch -> Pull Request -> Code Review (>= 1 Reviewer) -> Merge ke main` (prefix commit: `feat:`, `fix:`, `docs:`, `test:`, `chore:`).

## Transparansi Library & Alat Bantu
- Paket inti menggunakan Laravel Framework, Sanctum, PHPUnit (Composer), serta Bootstrap 5 pada antarmuka Blade.
- Penyusunan dokumentasi, templat alur kerja GitHub, dan kerangka *scaffolding* ML dibantu asisten AI serta telah diverifikasi ulang oleh pengembang dan diuji via `php artisan test`.
