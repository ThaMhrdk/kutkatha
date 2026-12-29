# Arsitektur Sistem & Kontrak API (`KUTKATHA` — Modul Hani)

## 1. Gambaran Arsitektur 3 Lapis Modul Akun, Pencarian KNN, & Booking

Untuk menjaga pemisahan tanggung jawab (*separation of concerns*) antara tampilan Web/Mobile, pengendali HTTP, dan perhitungan pemeringkatan psikolog, logika **K-Nearest Neighbors (KNN)** ditempatkan pada lapisan *Service* (`app/Services/RecommendationService.php`):

```text
Blade UI (Ocean-Teal) / Mobile Flutter (PPBL kutkatha_mobile)
        │
        ▼
Web & REST API Controllers (AuthController, SettingsController, User\PsikologController,
                            User\BookingController, Api\AuthController, Api\PsikologController)
        │
        ▼
Service Layer: App\Services\RecommendationService
  ├── encodePreferences(array $preferences)      -> vektor preferensi & bobot aktif ter-normalisasi
  ├── calculateDistance(Psikolog $p, array $q)   -> jarak kategorikal terbobot D(q, p)
  ├── rankCandidates(Collection $psikologs, $q)  -> urut jarak + 4 tie-breaker deterministik
  └── getTopK(array $preferences, int $k = 3)    -> mengembalikan Top-K kandidat & metadata kemiripan
        │
        ▼
MySQL / SQLite Models (users, psikologs, schedules, bookings, payments)
```

### Formula & Konfigurasi `RecommendationService`
- **Jarak Kategorikal Terbobot (*Weighted Categorical Mismatch Distance*):**
  $$D(q, p_i) = w_{\text{spec}} \cdot \delta_{\text{spec}}(q, p_i) + w_{\text{type}} \cdot \delta_{\text{type}}(q, p_i)$$
- **Bobot Default:** $w_{\text{spec}} = 0{,}65$ (`DEFAULT_SPECIALIZATION_WEIGHT`) dan $w_{\text{type}} = 0{,}35$ (`DEFAULT_CONSULTATION_TYPE_WEIGHT`). Bila pengguna hanya mengisi salah satu preferensi, bobot aktif dinormalisasi otomatis menjadi `1,0` pada atribut yang aktif.
- **Evaluasi Ketidakcocokan Biner ($\delta \in \{0, 1\}$):**
  - Spesialisasi (`isSpecializationMatched()`): `0,0` jika cocok persis atau termuat sebagai *substring*, dan `1,0` jika berbeda.
  - Tipe Konsultasi (`online`, `offline`, `chat`): `0,0` jika tersedia pada slot jadwal aktif mendatang psikolog, dan `1,0` jika tidak tersedia.
- **Skor Kemiripan & Label:** `similarity_score = round((1 - distance) * 100, 2)` (`Sangat Cocok` untuk $\ge 80\%$, `Cukup Cocok` untuk $\ge 50\%$, dan `Alternatif Terdekat` di bawahnya).
- **4 Lapis Tie-Breaker Deterministik:** (1) `available_slots_count > 0`, (2) `average_rating` tertinggi, (3) `experience_years` terlama, dan (4) `id` psikolog terkecil. Ukuran rekomendasi default adalah `DEFAULT_K = 3`.

---

## 2. Skema Basis Data (19 Migrasi Baku)

- **Dump SQL Kanonik:** `kutkatha.sql` (`26` tabel terintegrasi untuk kompatibilitas demo lintas tim). Cabang `feature/modul-akun-pencarian-booking-knn` mempertahankan **19 berkas migrasi baku** proyek (`0001_01_01_000000` hingga `2025_12_23_095630`) ditambah migrasi penguatan indeks `2026_12_24_000001_harden_schema_constraints_and_indexes.php`:
- **`users`** (`2024_01_02_000015_add_profile_fields_to_users_table`): menyimpan `phone`, `address`, `photo`, `is_active`, dan kolom JSON `preferences` (preferensi tema/dark mode dan konfigurasi pengguna).
- **`psikologs`**: menyimpan `user_id`, `str_number`, `specialization`, `experience_years`, `consultation_fee`, `bio`, `verification_status` (`pending|verified|rejected`), dan `average_rating`.
- **`schedules`**: menyimpan `psikolog_id`, `date`, `start_time`, `end_time`, `consultation_type` (`online|offline|chat`), `location`, dan `is_available`.
- **`bookings` & `payments`**: menyimpan kode booking (`KTH-*`), `user_id`, `schedule_id`, `complaint` (minimal 10 karakter), `notes`, `status` (`pending|confirmed|rescheduled|completed|cancelled|rejected`), serta bukti dan status pembayaran.

---

## 3. Peta Rute Web & Kontrak REST API Modul Hani

### A. Rute Web (`routes/web.php`)
- `GET /login`, `POST /login`, `GET /register/{role}`, `POST /register`, `GET /forgot-password` — Autentikasi & registrasi *Masyarakat* / *Psikolog*.
- `GET /settings`, `PUT /settings/profile`, `PUT /settings/photo`, `PUT /settings/password`, `POST /settings/dark-mode` — Kelola profil, foto, sandi, dan tema.
- `GET /user/psikolog` — Pencarian & filter psikolog terverifikasi (`search`, `specialization`, `consultation_type`, `max_fee`, serta alias `?recommend=1`).
- `GET /user/psikolog/recommendations` — Pemeringkatan Top-K Rekomendasi KNN berdasarkan `pref_specialization`, `pref_consultation_type`, dan `k`.
- `GET /user/psikolog/{psikolog}` & `GET /user/psikolog/{psikolog}/schedules` — Detail profil & slot jadwal tersedia.
- `GET /user/booking`, `GET /user/booking/create/{schedule}`, `POST /user/booking`, `GET /user/booking/{booking}`, `POST /user/booking/{booking}/payment`, `POST /user/booking/{booking}/cancel` — Pengajuan, pembayaran, riwayat, dan pembatalan booking.

### B. Kontrak REST API (`routes/api.php`)
| Method & Endpoint | Aktor | Status Kontrak | Penjelasan Kompatibilitas Web & Mobile |
| :--- | :--- | :--- | :--- |
| `POST /api/login`, `POST /api/register`, `POST /api/forgot-password` | Publik | Stabil | Mengembalikan token Laravel Sanctum dan data relasi `psikolog`. |
| `GET /api/psikologs` | Publik | **Tidak berubah** | Format paginated JSON dipertahankan 100% agar `kutkatha_mobile` kompatibel. |
| `GET /api/psikologs/recommended` | Publik | **Endpoint baru KNN** | Menerima `specialization`, `consultation_type`, dan `k` (`1..10`); mengembalikan `algorithm`, `weights`, `total_candidates`, serta array `recommendations`. |
| `GET /api/psikologs/{psikolog}` & `.../schedules` | Publik | Diperkaya | Mengembalikan profil terverifikasi dan slot jadwal tersedia tanpa jadwal lampau. |
| `PUT/POST /api/user/profile` & `PUT /api/user/password` | Auth Sanctum | Diperkuat | Mendukung unggahan foto multipart (`POST` maupun `PUT`) dan menjaga integritas field saat validasi foto gagal (`422`). |
| `/api/user/bookings` & `.../cancel`, `.../payment` | `role:user` | Stabil | Pengajuan booking (`min:10` karakter keluhan), pembayaran, dan pelepasan slot saat pembatalan. |
