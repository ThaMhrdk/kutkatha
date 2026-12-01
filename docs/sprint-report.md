# Sprint Report — Proyek Inovasi Kota Cerdas II (`KUTKATHA`)

## Ringkasan Sprint Terkini: Wadah Machine Learning & Tata Kelola GitHub
- **Branch Kerja:** `feature/modul-konseling-naive-bayes`
- **PIC Modul Konseling & Psikolog:** Muhammad Anantha Mahardika Ridwan (`707012400122`)

### 1. Target & Realisasi Sprint

| Item Pekerjaan | Status | Bukti Teknis |
| :--- | :---: | :--- |
| Audit keamanan kredensial repositori | Selesai | `.env.production` di-untrack dari indeks Git, `.gitignore` diperketat, `.env.production.example` & sanitasi `create_admin.sql` ditambahkan. |
| Lapisan 1: Skema DB & Model Eloquent | Selesai | Migrasi `2026_12_02_000001` menambah `sentiment_label` & `priority_score` pada `bookings` serta `sentiment_label` pada `forum_topics`; model `Booking`, `ForumTopic`, `Schedule` diperbarui. |
| Lapisan 2: Service Stub Naive Bayes | Selesai | `app/Services/NaiveBayesSentimentService.php` dibuat dengan 4 kelas baku (`Depresi/Mendesak 0.91`, `Stres Berat 0.82`, `Kecemasan 0.78`, `Umum/Stabil 0.60`). |
| Lapisan 3: 4 Titik Integrasi Web UI & REST API | Selesai | Triase `/psikolog/booking`, modal `#rescheduleModal` + rute `user.booking.reschedule`, blok rekomendasi artikel `/articles` & `/user/dashboard` + `GET /api/user/articles/recommended`, serta badge & filter sentimen `/forum`. |
| Dokumentasi & CI Workflow GitHub | Selesai | `README.md`, `docs/*.md`, `.github/ISSUE_TEMPLATE/`, `pull_request_template.md`, dan `.github/workflows/ci.yml`. |
| Automated Test PHPUnit | Selesai | Unit test `NaiveBayesSentimentServiceTest` & Feature test `ModulKonselingMlTest` lulus 100%. |

### 2. Hal yang Masih Berlanjut ke Sprint Berikutnya
- Penyatuan kode modul anggota kelompok (`Hani` & `Tyas`) melalui mekanisme *Pull Request* dan *code review* di GitHub.
- Sinkronisasi skrip Selenium (`test_blackbox_selenium_anantha.py`) dan pengambilan tangkapan layar akhir pasca-responsi dosen untuk pemutakhiran Subbab `3.4`, `3.5`, `BAB IV`, dan `BAB V` laporan Tugas Akhir.
- Pengisian logika inferensi *Multinomial Naive Bayes + TF-IDF* terlatih secara penuh pada Semester 6 di dalam `NaiveBayesSentimentService`.
