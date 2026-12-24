# Rencana & Dokumentasi Pengujian (`KUTKATHA`)

Dokumen ini memaparkan strategi verifikasi perangkat lunak pada **Modul Pelaksanaan Konseling & Psikolog** sesuai kaidah mata kuliah *Software Testing* dan *Proyek Inovasi II*.

---

## 1. Lapisan Pengujian yang Diterapkan

### A. Pengujian Otomatis Backend (PHPUnit — CI & Lokal)
Menggunakan basis data SQLite `:memory:` (`phpunit.xml`) agar terisolasi dan aman dijalankan di GitHub Actions (`.github/workflows/ci.yml`, PHP **`8.5`** + ekstensi **`gd`**) maupun mesin lokal:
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

### B. Pengujian Black Box Antarmuka (Selenium IDE & Mobile Flutter)
- **Selenium IDE Mozilla Firefox:** Mencakup **22 skenario pengujian Web** pada teknik *Equivalence Partitioning* dan *State Transition* untuk seluruh 11 *Use Case* (`FR-01` s.d. `FR-11`), RBAC, dan integrasi ML menggunakan perintah DOM setter `execute script`.
- **Pengujian Mobile Flutter:** Menguji alur antarmuka *Light/Dark Mode*, login 2 peran (Masyarakat & Psikolog), sinkronisasi REST API, dan cache SQLite luring.
- **Metrik:** Perhitungan `Pass Rate = (Jumlah Test Case PASS / Total Test Case) × 100%`, pencatatan *Actual Result*, serta tangkapan layar eksekusi.

### C. Evaluasi Model Klasifikasi & Kebergunaan Sistem (UAT)
- **Evaluasi Model Naive Bayes (`3.5.3`):** Pengukuran *Confusion Matrix*, *Accuracy*, *Precision*, *Recall*, dan *F1-Score* dari pipa pelatihan nyata `ml/train_naive_bayes.py` pada dataset keluhan berbahasa Indonesia (`ml/dataset_keluhan_kutkatha.csv`).
- **Evaluasi Pengguna (`3.5.4`):** Menggunakan instrumen **User Acceptance Test (UAT)** 14 butir skala Likert `1–5` dalam 5 aspek mutu (model evaluasi Kawaltani) untuk pengujian silang antar-kelompok (**Kelompok 6 ↔ Kelompok 7**).
