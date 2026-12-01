# Rencana & Dokumentasi Pengujian (`KUTKATHA`)

Dokumen ini memaparkan strategi verifikasi perangkat lunak pada **Modul Pelaksanaan Konseling & Psikolog** sesuai kaidah mata kuliah *Software Testing* dan *Proyek Inovasi II*.

---

## 1. Lapisan Pengujian yang Diterapkan

### A. Pengujian Otomatis Backend (PHPUnit — CI & Lokal)
Menggunakan basis data SQLite `:memory:` (`phpunit.xml`) agar terisolasi dan aman dijalankan di GitHub Actions maupun mesin lokal:
- **Unit Test (`tests/Unit/NaiveBayesSentimentServiceTest.php`):**
  - Verifikasi pengelompokan tepat untuk ke-4 kelas (`Depresi/Mendesak 0.91`, `Stres Berat 0.82`, `Kecemasan 0.78`, `Umum/Stabil 0.60`).
  - Verifikasi metadata warna badge (`bg-danger`, `#fd7e14`, `bg-warning`, `bg-success`).
  - Verifikasi kategorisasi teks topik forum (`categorizeForumTopic`) dan rekomendasi artikel personal maupun *fallback* (`recommendArticlesForUser`).
- **Feature Test (`tests/Feature/ModulKonselingMlTest.php`):**
  - `FR-07`: Pembuatan booking otomatis mengisi `sentiment_label` & `priority_score`; halaman `/psikolog/booking` mengurutkan prioritas tertinggi di baris awal serta filter `?sentiment=` bekerja.
  - `FR-02`: `POST /user/booking/{booking}/reschedule` (Web) dan `POST /api/user/bookings/{booking}/reschedule` (API) memindahkan slot jadwal secara atomik (`is_available` lama -> `true`, baru -> `false`) sekaligus melakukan re-klasifikasi sentimen.
  - `FR-11`: Halaman `/articles` dan `/user/dashboard` menampilkan blok **Rekomendasi Artikel Untuk Anda**; `GET /api/articles` tetap kompatibel dan `GET /api/user/articles/recommended` mengembalikan daftar rekomendasi terstruktur.
  - `FR-10`: Pembuatan topik di Web (`/forum/store`) dan API (`/api/forum/topics`) mengisi `sentiment_label` otomatis serta mendukung filter `?sentiment=`.
  - `RBAC`: Pembatasan akses peran (`user` mengakses `/psikolog/booking` ditolak dengan HTTP `403`).

### B. Pengujian Black Box Antarmuka (Selenium WebDriver)
- **Skrip Python Selenium:** Berfokus pada teknik *Equivalence Partitioning* dan validasi *State Transition* mencakup seluruh 11 Use Case (`FR-01` s.d. `FR-11`), navigasi sidebar/dashboard, pembatasan hak akses RBAC, serta 4 skenario wadah *Machine Learning*.
- **Metrik:** Perhitungan `Pass Rate = (Jumlah Test Case PASS / Total Test Case) × 100%`, pencatatan *Actual Result*, serta penyimpanan bukti tangkapan layar (*screenshot*) browser otomatis saat eksekusi *live* pada `http://127.0.0.1:8000`.

### C. Evaluasi Model Klasifikasi & Kebergunaan Sistem (SUS / UAT)
- **Evaluasi Model Naive Bayes (`3.5.2`):** Pengukuran *Confusion Matrix*, *Accuracy*, *Precision*, *Recall*, dan *F1-Score* pada dataset uji keluhan berbahasa Indonesia.
- **Evaluasi Pengguna (`3.5.3`):**
  > **Status Terbuka (Menunggu Responsi Dosen):** Format pemisahan instrumen **10 butir SUS** (5 positif ganjil, 5 negatif genap) terhadap **pernyataan UAT positif** (minimal 8 pernyataan dan 10 responden untuk rumus persentase `UAT = (SA / SM) × 100%` beserta analisis per butir) menunggu konfirmasi akhir dosen pembimbing sebelum pengumpulan data kuesioner final.
