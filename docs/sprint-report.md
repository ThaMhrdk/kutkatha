# Sprint Report — Proyek Inovasi Kota Cerdas II (`KUTKATHA` — Kelompok 6)

## Ringkasan Sprint Terkini: Wadah Machine Learning & Tata Kelola GitHub
- **Branch Kerja:** `feature/modul-konseling-naive-bayes`
- **PIC Modul Konseling & Psikolog:** Muhammad Anantha Mahardika Ridwan (`707012400122`)

### 1. Target & Realisasi Sprint

| Item Pekerjaan | Status | Bukti Teknis |
| :--- | :---: | :--- |
| Audit keamanan kredensial repositori | Selesai | `.env.production` di-untrack dari indeks Git, `.gitignore` diperketat, `.env.production.example` & sanitasi `create_admin.sql` ditambahkan. |
| Lapisan 1: Skema DB & Model Eloquent | Selesai | Migrasi `2026_12_02_000001` menambah `sentiment_label` & `priority_score` pada `bookings` serta `sentiment_label` pada `forum_topics`; model `Booking`, `ForumTopic`, `Schedule` diperbarui. |
| Lapisan 2: Pipeline ML Naive Bayes + TF-IDF Real | Selesai | Dataset & skrip latih `ml/train_naive_bayes.py` (`scikit-learn` + `Sastrawi`), layanan `ml/app.py`, serta inferensi matematis PHP `NaiveBayesSentimentService` memakai model terlatih `storage/app/ml/naive_bayes_model.json`. |
| Lapisan 3: Integrasi Web, API, & Unduh Aplikasi Android | Selesai | Triase `/psikolog/booking`, modal `#rescheduleModal`, rekomendasi `/articles` & `/user/dashboard`, API chat `'ongoing'` diperbaiki, seksi unduh APK (`/download/mobile`) selaras Ocean-Teal, serta perbaikan kontras heading footer. |
| Dokumentasi & CI Workflow PHP 8.5 | Selesai | `README.md`, `docs/*.md`, `.github/ISSUE_TEMPLATE/`, `pull_request_template.md`, dan `.github/workflows/ci.yml` pada PHP `8.5`. |
| Automated Test PHPUnit | Selesai | Seluruh unit test & feature test lulus 100% pada PHP `8.5` (`php artisan test`). |

### 2. Hal yang Masih Berlanjut ke Sprint Berikutnya
- Penyatuan akhir kode modul anggota kelompok (`Hani` & `Tyas`) melalui mekanisme *Pull Request* di GitHub.
- Pengumpulan respons kuesioner **UAT lintas kelompok** dari 3 responden Kelompok 7 (`Eben`, `Riris`, `Fadhil`) melalui Google Form terpisah per modul untuk melengkapi Bab IV & Bab V laporan.
