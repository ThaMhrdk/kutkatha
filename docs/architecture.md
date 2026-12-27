# Arsitektur Sistem & Kontrak API (`KUTKATHA` — Modul Tyas, Kelompok 6)

## 1. Gambaran Arsitektur & Ruang Lingkup Opsi A

Cabang `feature/modul-forum-admin-pemerintah-topik` menangani **Forum Komunitas, Artikel Edukasi, Moderasi Admin, Verifikasi Psikolog, Laporan & Kampanye Pemerintah, serta Monitoring IoT ESP32-DHT22** (`Laravel 12` + `PHP 8.5` + `MySQL 8`):

```text
Blade UI (https://kutkatha.sikc.my.id) / Mobile Flutter (ThaMhrdk/kutkatha_mobile)
        │
        ▼
Middleware: Sanctum + EnsureUserIsActive ('active') + RoleMiddleware + Throttle
        │
        ▼
Controllers (Forum, ForumTopicClassifier, Admin\{ForumManagement, Article, UserManagement,
             PsikologVerification, Report, SensorMonitoring}, Pemerintah\{Dashboard, Campaign},
             Api\{Forum, ForumTopicClassifier, ModerationLog, SensorLog, Report, Campaign, Article})
        │
        ▼
Service Layer: App\Services\ForumTopicClassifierService (Web-Only, Opsi A)
  └── Multinomial Naive Bayes + TF-IDF 5 Topik Forum + Fallback 'Lainnya'
        │
        ▼
MySQL 8 (`kutkatha.sql`, 26 tabel termasuk `moderation_logs` & `sensor_logs`)
Disk 'local' untuk dokumen privat (`/private/...`)
```

> **Catatan Opsi A & Transparansi Korpus `ForumTopicClassifierService`:**
> - Layanan klasifikasi topik forum **`ForumTopicClassifierService`** hanya diaktifkan pada **Web Laravel** (Opsi A). Aplikasi Mobile Flutter menampilkan antarmuka murni Forum & Artikel tanpa label klasifikasi ML.
> - Pada **UI Masyarakat (`resources/views/forum/create.blade.php` & `POST /api/forum/classify-topic`)**, label yang ditampilkan bersifat netral (`"Deteksi Kategori Otomatis"` / `"Prediksi Kategori:"`) tanpa menyebut istilah algoritma internal.
> - **Transparansi Dataset Internal:** Korpus pelatihan internal di dalam kode berisi **`20` kalimat kurasi** (`4` kalimat × `5` topik: `Kecemasan`, `Depresi`, `Stres Kerja`, `Hubungan`, `Karier`), **`150` kosakata (`|V|`)**, **`53` stopword**, serta pembobotan **judul `2×`**.

---

## 2. Tabel Tambahan & Penguatan Integritas

- **`moderation_logs`**: menyimpan riwayat audit aksi moderasi Admin (`admin_id`, `action`, `target_type`, `target_id`, `reason`, `metadata`). Indeks redundan `moderation_logs_target_type_index` dibersihkan melalui migrasi `2026_12_24_000001_harden_schema_constraints_and_indexes.php`.
- **`sensor_logs`**: menyimpan telemetri IoT ESP32-DHT22 (`device_id`, `location`, `temperature`, `humidity`, `status`, `recorded_at` menggunakan `useCurrent()` tanpa auto-overwrite `ON UPDATE`).
- **`forum_comments`**: mendukung komentar anonim (`is_anonymous`) dan tanda jawaban psikolog (`is_psikolog_answer`). Identitas asli disamarkan melalui accessor `$comment->author_name`.

---

## 3. Keamanan & Kontrak REST API Utama

- **Dokumen Privat (`PrivateDocumentController`):** STR/sertifikat psikolog (`certificates/`, `str-documents/`), bukti bayar (`payment-proofs/`), dan lampiran chat (`chat-attachments/`) dipindahkan ke disk `local` dan diakses via `/private/...` ber-auth & Policy.
- **Pencabutan Sesi saat Deaktivasi:** `Admin\UserManagementController::toggleActive` mencabut token Sanctum dan menghapus baris `sessions` saat akun dinonaktifkan.
- **Kontrak API Publik & Terproteksi:**
  - `POST /api/forum/classify-topic` — saran kategori netral untuk Masyarakat.
  - `GET /api/admin/moderation-logs` — paginasi *flat JSON* log moderasi Admin.
  - `GET|POST /api/admin/sensor-logs` & `GET /api/government/sensor-logs` — paginasi *flat JSON* telemetri DHT22.
  - `GET /api/government/reports/{report}` — hanya menampilkan laporan `status = 'sent'` (`404` bila `draft`).
  - `GET /api/campaigns/{campaign}` — hanya menampilkan kampanye aktif bagi publik (`404` bila nonaktif).
