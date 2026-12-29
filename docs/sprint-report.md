# Sprint Report — Proyek Inovasi Kota Cerdas II (`KUTKATHA` — Modul Hani, Kelompok 6)

## Ringkasan Sprint Terkini: Modul Akun, Pencarian KNN, & Booking
- **Branch Kerja:** `feature/modul-akun-pencarian-booking-knn`
- **PIC Modul:** Hani Nadia Hendra (`707012400104` / `@haninadia005`)

### 1. Target & Realisasi Sprint

| Item Pekerjaan | Status | Bukti Teknis |
| :--- | :---: | :--- |
| Keamanan repositori & sanitasi kredensial | Selesai | `.env.production` dihapus dari indeks Git, `.gitignore` diperketat, `.env.production.example` & sanitasi `create_admin.sql` (tanpa kata sandi aktif) diterapkan. |
| Lapisan Service KNN (`RecommendationService`) | Selesai | `app/Services/RecommendationService.php` mengimplementasikan *Weighted Categorical Mismatch Distance* (`w_spec = 0,65`, `w_type = 0,35`), normalisasi bobot tunggal, 4 lapis tie-breaker, dan `getTopK(K = 3)`. |
| Integrasi Web UI & REST API Pencarian KNN | Selesai | Rute web `/user/psikolog/recommendations`, tampilan kartu Top-3 KNN, dan endpoint `GET /api/psikologs/recommended` beserta kompatibilitas `/api/psikologs` untuk `kutkatha_mobile`. |
| Perbaikan Registrasi, API Profil, & UI Ocean-Teal | Selesai | Transaksi DB saat registrasi psikolog, validasi `is_active`, `PUT/POST /api/user/profile` & `PUT /api/user/password`, `KnnPsikologDemoSeeder`, serta penyeragaman tema Ocean-Teal. |
| Dokumentasi & CI Workflow GitHub | Selesai | `README.md`, `docs/user-story.md`, `docs/architecture.md`, `docs/testing.md`, `docs/sprint-report.md`, `.github/ISSUE_TEMPLATE/`, `pull_request_template.md`, dan `.github/workflows/ci.yml`. |
| Pengujian PHPUnit, Evaluasi KNN, & Selenium IDE | Selesai | Seluruh unit/feature test PHPUnit lulus 100%, evaluasi 8 skenario KNN (`Precision@3 66,67%`, `Recall@3 85,00%`), serta `18/18` skenario Selenium IDE Firefox berstatus PASS. |

### 2. Rencana Tindak Lanjut ke Tahap Berikutnya
- Penyelesaian *Pull Request* dari branch `feature/modul-akun-pencarian-booking-knn` ke `main` setelah proses *code review* rekan kelompok selesai.
- Pengumpulan data kuesioner SUS dan UAT lintas kelompok pada tahap evaluasi pengguna (`BAB IV` dan `BAB V`).
