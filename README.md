# KUTKATHA — Layanan Konseling & Kesehatan Mental Digital (Modul Forum, Admin, Pemerintah, & IoT)

Platform kesehatan mental berbasis **Smart Living & Smart Society (SDGs 3 & 9)** untuk Kabupaten Kutai Kartanegara. Branch **`feature/modul-forum-admin-pemerintah-topik`** ini memuat **Modul Forum Komunitas, Artikel Edukasi, Moderasi Admin, Verifikasi Psikolog, Laporan & Kampanye Pemerintah, serta Monitoring IoT ESP32-DHT22** dengan tema **Ocean-Teal** terbaru (`Laravel 12`, `PHP 8.5`, `MySQL 8`).

## Tim Pengembang (Kelompok 6 — Proyek Inovasi Kota Cerdas II)
| Nama | Akun GitHub | Peran |
| :--- | :--- | :--- |
| **Mumpuni Nur Idzati** | `@MumpuniNurIdzati` | **PIC Modul Forum, Artikel, Moderasi Admin, Pemerintah, & Monitoring IoT ESP32-DHT22** |
| Muhammad Anantha Mahardika Ridwan | `@ThaMhrdk` | Ketua Kelompok & PIC Modul Konseling & Psikolog (`NaiveBayesSentimentService`) |
| Hani Nadia Hendra | `@haninadia005` | PIC Modul Akun, Pencarian & Rekomendasi Psikolog (`RecommendationService` KNN), serta Booking |

## Ruang Lingkup Kecerdasan & IoT (Opsi A & Transparansi Korpus)
- **Web-Only (`ForumTopicClassifierService`):** Klasifikasi kategori topik forum (5 topik + `Lainnya`) hanya aktif pada Web Laravel. Pada antarmuka **Masyarakat**, label prediksi ditampilkan secara netral tanpa istilah algoritma internal.
- **Transparansi Korpus:** Model internal `ForumTopicClassifierService` dilatih pada **`20` kalimat kurasi** (`150` kosakata, `53` stopword, bobot judul `2×`). Perluasan dataset lapangan menjadi rekomendasi lanjutan.
- **IoT Lingkungan (`SensorLog`):** Pencatatan & pemantauan suhu/kelembapan ruang konseling berbasis **ESP32 & DHT22** dengan evaluasi status `NORMAL`/`WARNING`/`ALERT`.
- **Integrasi Mobile Flutter:** Repo resmi **`https://github.com/ThaMhrdk/kutkatha_mobile`** (default API produksi `https://kutkatha.sikc.my.id/api`, `flutter analyze`: 0 issues, `flutter test`: **`31/31 passed`**).

## Cara Instalasi & Menjalankan Lokal
```bash
git clone https://github.com/ThaMhrdk/kutkatha.git && cd kutkatha
git checkout feature/modul-forum-admin-pemerintah-topik
composer install
cp .env.example .env && php artisan key:generate
# Sesuaikan konfigurasi DB_* pada .env (gunakan dump kanonik kutkatha.sql)
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Menjalankan pengujian otomatis backend: `php artisan test` (integrasi penuh 3 modul + keamanan: **`68 passed / 849 assertions`**).

## Tautan Demo & Akun Pengujian (Password: `password`)
- **Demo Produksi:** https://kutkatha.sikc.my.id
- **Repo Mobile Resmi:** https://github.com/ThaMhrdk/kutkatha_mobile
- **Akun Uji Modul Tyas:**
  - Admin: `admin.tyas@kutkatha.com` (`admin`)
  - Pemerintah: `pemerintah@kutkatha.com` (`pemerintah`)
  - Masyarakat (Forum): `siti.warga@kutkatha.com` (`user`)
  - Calon Psikolog Pending STR: `calon.psikolog@kutkatha.com` (`psikolog`)
- **Keamanan Kredensial:** File `.env`, `.env.production`, dan berkas debug tidak di-track di Git; gunakan `.env.example` / `.env.production.example`.

## Dokumentasi & Alur Kolaborasi
- **Dokumentasi Proyek:** [User Story](docs/user-story.md) · [Arsitektur & API](docs/architecture.md) · [Pengujian](docs/testing.md) · [Sprint Report](docs/sprint-report.md)
- **Konvensi Commit (Baku):** `feat:`, `fix:`, `docs:`, `style:`, `refactor:`, `test:`, `chore:` (hindari prefix non-baku seperti `seed:`).
