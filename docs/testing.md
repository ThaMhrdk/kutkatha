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
- **Selenium IDE Mozilla Firefox:** Mencakup **22 skenario pengujian Web** (`14 EP, 5 BVA, 7 DT, 5 ST` gabungan bersama mobile) untuk seluruh 11 *Use Case* (`FR-01` s.d. `FR-11`), RBAC, dan integrasi ML menggunakan perintah DOM setter `executeScript`.
- **Pengujian Mobile Flutter:** Mencakup **9 skenario Mobile** (*Light/Dark Mode*, login 2 peran Masyarakat & Psikolog, antrean prioritas, sesi & hasil konsultasi, rekomendasi artikel, sinkronisasi REST API, dan cache SQLite luring).
- **Hasil Aktual:** **`31/31` PASS (`100,00%`)**, rata-rata waktu respons Selenium **`1.158,9 ms`** (`<= 3.000 ms`), serta **`33/33` PHPUnit (`296 assertions`)** lulus di branch modul (`CI SIKC2 Kutkatha` hijau pada PHP `8.5`).

### C. Evaluasi Model Klasifikasi & Kebergunaan Sistem (UAT & SUS)
- **Evaluasi Model Naive Bayes (`3.5.3`):** Dilatih via `ml/train_naive_bayes.py` pada korpus 480 sampel sintetis (`384` latih, `96` uji terstratifikasi, `4.085` fitur TF-IDF) dengan hasil **Accuracy `92,71%`**, **Macro F1-Score `92,63%`**, **5-Fold Cross-Validation `89,58% ± 2,95%`**, dan **Recall kelas krisis `Depresi/Mendesak` `100,00%` (`24/24`, `FN = 0`)**.
- **Evaluasi Pengguna (`3.5.4`):** Dilaksanakan lintas kelompok bersama `N = 3` responden Kelompok 7 (`16–17 Desember 2026`) dengan hasil **UAT Modul `208/210` (`99,05%`, Sangat Baik)** dan **System Usability Scale (SUS) rata-rata `95,00` (`Acceptable`, `Grade A`)**.
