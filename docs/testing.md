# Rencana & Dokumentasi Pengujian (`KUTKATHA` — Modul Hani)

Dokumen ini merangkum verifikasi perangkat lunak pada **Modul Akun, Pencarian & Rekomendasi Psikolog (KNN), dan Booking Konsultasi** (`feature/modul-akun-pencarian-booking-knn`) sesuai kaidah pengujian *Software Testing* dan *Proyek Inovasi II*.

---

## 1. Lapisan Pengujian yang Diterapkan

### A. Pengujian Otomatis Backend (PHPUnit — CI & Lokal)
Menggunakan basis data SQLite `:memory:` (`phpunit.xml`) agar terisolasi dan aman dijalankan di GitHub Actions (`.github/workflows/ci.yml`, PHP **`8.5`** + ekstensi **`gd`**) maupun mesin lokal:
- **Unit Test (`tests/Unit/RecommendationServiceTest.php`):**
  - Verifikasi `encodePreferences()` dalam menormalisasi spasi/kapitalisasi dan penyesuaian bobot otomatis ke `1,0` bila hanya satu preferensi aktif.
  - Verifikasi `calculateDistance()` untuk ketidakcocokan kategorikal terbobot `w_spec = 0,65` dan `w_type = 0,35`.
  - Verifikasi pengurutan empat lapis *tie-breaker* (`available_slots_count`, `average_rating`, `experience_years`, `id`) dan pemotongan `getTopK(K = 3)`.
- **Feature Test (`tests/Feature/ModulAkunPencarianKnnTest.php`, `tests/Feature/ApiProfileUpdateTest.php`, `tests/Feature/HaniUiAndAuthTest.php`):**
  - Uji tampilan halaman rekomendasi `/user/psikolog/recommendations`, alias `/user/psikolog?recommend=1`, serta respons JSON `GET /api/psikologs` dan `GET /api/psikologs/recommended`.
  - Uji registrasi & login akun `nadia@kutkatha.com`, halaman publik/autentikasi `user` & `admin`, pembaruan profil & foto API tanpa menghilangkan field pengguna saat validasi gagal (`422`), serta proteksi IDOR & RBAC (`403`).

### B. Pengujian Black Box Antarmuka (Selenium IDE Mozilla Firefox)
- **Berkas Uji:** `Kutkatha_Hani_SeleniumIDE.side` (dijalankan melalui ekstensi Selenium IDE pada Mozilla Firefox tanpa perintah `type`, menggunakan DOM setter `executeScript` yang memicu event `input` dan `change`).
- **Cakupan:** **18 kasus uji** (`10 Positive`, `8 Negative`) mencakup registrasi, login, perbarui profil & sandi, pencarian/filter psikolog, rekomendasi KNN Top-3, detail profil psikolog, pengajuan *booking* beserta batas minimum keluhan 10 karakter, riwayat & detail *booking*, hingga otorisasi IDOR dan RBAC (`TC-HNI-001` s.d. `TC-HNI-018`).
- **Hasil Verifikasi Aktual:** **`18 / 18` PASS (`100%` *Pass Rate*)**, waktu respons minimum `152 ms`, rata-rata **`1.063,8 ms`**, maksimum `4.970 ms` pada skenario pendaftaran & redirect awal.

### C. Evaluasi Empiris Model Pemeringkatan KNN (`RecommendationService::getTopK`)
Evaluasi empiris dilakukan terhadap 6 profil psikolog terverifikasi (`KnnPsikologDemoSeeder`) pada **8 skenario kueri terstruktur (`S1` s.d. `S8`)** dengan ukuran peringkat `K = 3`:
- **Rata-rata `Precision@3`:** **`66,67%`**
- **Rata-rata `Recall@3`:** **`85,00%`**
- **Rata-rata Latensi Inferensi:** **`32,16 ms`**
- Seluruh kandidat relevan pada 5 skenario preferensi sempit (`S1–S5`, `|R| = 1..2`) menempati peringkat puncak (`Recall@3 = 100,00%`, `D = 0,00`), sedangkan 3 skenario preferensi tunggal (`S6–S8`, `|R| = 5`) mengisi penuh Top-3 kandidat relevan (`Precision@3 = 100,00%`, `Recall@3 = 60,00%`).

### D. Evaluasi Kebergunaan Sistem (SUS & UAT)
- **UAT Modul Hani (`14` butir, `N = 3`, Kelompok 7):** **`206 / 210` (`98,10%` — Sangat Baik)**; **UAT Terpadu (`26` butir):** **`376 / 390` (`96,41%` — Sangat Baik)**.
- **System Usability Scale (`10` butir `P1–P10`, `N = 3`):** **`95,00` (`Acceptable — Grade A`)** (`R1 97,50`, `R2 92,50`, `R3 95,00`).
