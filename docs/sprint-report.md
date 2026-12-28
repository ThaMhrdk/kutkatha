# Sprint Report — Proyek Inovasi Kota Cerdas II (`KUTKATHA` — Kelompok 6)

## Ringkasan Sprint Terkini: Wadah Machine Learning & Tata Kelola GitHub
- **Branch Kerja:** `feature/modul-konseling-naive-bayes`
- **PIC Modul Konseling & Psikolog:** Muhammad Anantha Mahardika Ridwan (`707012400122`)

### 1. Target & Realisasi Sprint

| Item Pekerjaan | Status | Bukti Teknis |
| :--- | :---: | :--- |
| Audit keamanan kredensial repositori | Selesai | `.env.production` & `create_admin.sql` dihapus dari indeks Git, `.gitignore` mengabaikan `.env*`, `*.sql`, `*.zip`, `*.backup`, `vendor/`, dan `node_modules/`. |
| Lapisan 1: Skema DB & Model Eloquent | Selesai | 22 migrasi & 26 tabel mencakup `sentiment_label` dan `priority_score` pada `bookings` serta `sentiment_label` pada `forum_topics`; model `Booking`, `ForumTopic`, `Schedule`, `Consultation`, `Feedback`, dan `Article` diperbarui. |
| Lapisan 2: Pipeline ML Naive Bayes + TF-IDF Real | Selesai | Korpus 480 sampel sintetis (`ml/train_naive_bayes.py`), layanan `ml/app.py`, serta inferensi PHP in-process `NaiveBayesSentimentService` (`storage/app/ml/naive_bayes_model.json`): Accuracy **`92,71%`**, Macro F1 **`92,63%`**, Recall Krisis **`100,00%`**. |
| Lapisan 3: Integrasi Web, API, & Keamanan | Selesai | Antrean prioritas `/psikolog/booking`, reschedule atomik `DB::transaction`, penyimpanan lampiran chat privat `disk('local')`, sanitasi PII API, rekomendasi `/articles` tanpa bocor label klinis, dan seksi unduh APK (`/download/mobile`). |
| Dokumentasi & CI Workflow PHP 8.5 | Selesai | `README.md`, `docs/*.md`, `.github/ISSUE_TEMPLATE/`, `pull_request_template.md`, dan `.github/workflows/ci.yml` berjalan hijau pada PHP `8.5` + ekstensi `gd`. |
| Pengujian Otomatis, Black Box, UAT, & SUS | Selesai | **`33/33` PHPUnit (`296 assertions`)** modul lulus, **`31/31` Black Box PASS** (`22` Selenium IDE + `9` Mobile Flutter), **UAT Modul `99,05%` (`208/210`)**, dan **SUS `95,00` (`Grade A`, `N = 3` Kelompok 7)**. |

### 2. Tahap Finalisasi Kolaborasi GitHub
- Pengajuan **Pull Request** dari `feature/modul-konseling-naive-bayes` ke `main` untuk *code review* rekan kelompok sebelum *merge* ke `main`.
- Pemeliharaan integrasi kontrak REST API lintas modul pada repositori tim.
