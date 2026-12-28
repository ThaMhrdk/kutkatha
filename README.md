# KUTKATHA — Layanan Konseling & Kesehatan Mental Digital

Platform kesehatan mental berbasis **Smart Living (SDGs 3 & 9)** untuk Kabupaten Kutai Kartanegara. Repositori ini mencakup modul layanan konseling, forum komunitas, artikel edukasi, REST API untuk klien web & mobile Flutter, halaman unduh aplikasi Android (`.apk`), serta **model Machine Learning Multinomial Naive Bayes + TF-IDF** (`ml/app.py` + inferensi matematis PHP `storage/app/ml/naive_bayes_model.json`) untuk triase urgensi keluhan psikolog dan rekomendasi konten edukatif.

## Tim Pengembang (Kelompok 6 — Proyek Inovasi Kota Cerdas II)
| Nama | Akun GitHub | Peran |
| :--- | :--- | :--- |
| Muhammad Anantha Mahardika Ridwan | `@ThaMhrdk` | Ketua & PIC Modul Konseling & Psikolog (`FR-01`–`FR-11`, Model ML Naive Bayes) |
| Hani Nadia Hendra | `@haninadia005` | Anggota Kelompok 6 (Modul Akun, Pencarian KNN & Booking) |
| Mumpuni Nur Idzati | `@MumpuniNurIdzati` | Anggota Kelompok 6 (Modul Forum, Admin, Pemerintah & Monitoring IoT) |

## Teknologi Utama
- **Backend & API:** PHP `8.5` (kompatibel `>= 8.2`), Laravel `12`, Laravel Sanctum `4`
- **Antarmuka Web:** Laravel Blade, Bootstrap 5, Vite (`public/build` tersedia), seksi unduh aplikasi Android (`/download/mobile`)
- **Aplikasi Mobile:** Flutter `3.x` (`kutkatha_mobile`, BLoC/Cubit, Dio REST API, SQLite cache luring, Mode Gelap/Terang)
- **Basis Data & Pengujian:** MySQL (lokal/produksi), SQLite `:memory:` (`PHPUnit 11`), Selenium IDE
- **Machine Learning:** `App\Services\NaiveBayesSentimentService` (pipa 2-lapis Python Flask `scikit-learn` + fallback matematis JSON TF-IDF Multinomial Naive Bayes 4 kelas: `Depresi/Mendesak`, `Stres Berat`, `Kecemasan`, `Umum/Stabil`)

## Cara Instalasi & Menjalankan Lokal
```bash
git clone https://github.com/ThaMhrdk/kutkatha.git && cd kutkatha
composer install
cp .env.example .env && php artisan key:generate
php artisan storage:link
# Sesuaikan konfigurasi DB_* pada .env, lalu jalankan:
php artisan migrate --seed
php artisan serve
```
Menjalankan pengujian otomatis backend: `php artisan test`

## Tautan Demo, Lampiran, & Akun Pengujian
- **Demo Produksi:** https://kutkatha.sikc.my.id
- **Unduh Aplikasi Android:** https://kutkatha.sikc.my.id/download/mobile
- **Repo Mobile Resmi:** https://github.com/ThaMhrdk/kutkatha_mobile
- **Mockup Figma (Web & Mobile):** https://www.figma.com/design/0llE3T6NVtBNRMQEPQrwgh
- **Arsip Diagram Draw.io & BPMN:** https://drive.google.com/drive/folders/1xN-dPWxCW3C8heD90lm2wpqhkf8y1tJW
- **Akun Seeder Lokal** (kata sandi `password`): `dika@kutkatha.com` (`user`), `anantha@kutkatha.com` (`psikolog`), `admin@kutkatha.com` (`admin`), `dinkes@kutkatha.com` (`pemerintah`).
- **Keamanan Kredensial:** File `.env`, `.env.production`, `*.sql`, `*.zip`, dan biner `.apk` diabaikan oleh `.gitignore`; gunakan `.env.example` sebagai templat dan jalankan `php artisan migrate --seed` untuk inisialisasi akun.

## Dokumentasi & Alur Kolaborasi
- **Dokumentasi Proyek:** [User Story](docs/user-story.md) · [Arsitektur & API](docs/architecture.md) · [Pengujian](docs/testing.md) · [Sprint Report](docs/sprint-report.md)
- **Alur Git:** `Issue -> Branch -> Pull Request -> Code Review (>= 1 Reviewer) -> Merge ke main` (prefix commit: `feat:`, `fix:`, `docs:`, `test:`, `chore:`).

## Transparansi Library & Alat Bantu
- Paket inti menggunakan Laravel Framework, Sanctum, PHPUnit (Composer), serta Bootstrap 5 pada antarmuka Blade.
- Penyusunan dokumentasi, templat alur kerja GitHub, dan kerangka *scaffolding* ML dibantu asisten AI serta telah diverifikasi ulang oleh pengembang dan diuji via `php artisan test`.
