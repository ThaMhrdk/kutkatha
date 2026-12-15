# Arsitektur Sistem & Kontrak API (`KUTKATHA`)

## 1. Gambaran Arsitektur 2-Lapis Inferensi ML (*Multinomial Naive Bayes + TF-IDF*)

Untuk menjamin keandalan inferensi baik saat server Python Flask menyala maupun di VPS CloudPanel PHP `8.5` tanpa proses Python terpisah, logika *Machine Learning* dipisahkan ke dalam lapisan *Service* (`app/Services/NaiveBayesSentimentService.php`) dengan arsitektur 2 lapis:

```text
Blade UI (https://kutkatha.sikc.my.id) / Mobile Flutter APK (kutkatha_mobile)
        │
        ▼
Web & REST API Controllers (Home, User\Booking, Psikolog\Booking, Article, Forum, Api\*)
        │
        ▼
Service Layer: App\Services\NaiveBayesSentimentService
  ├── Lapis 1 (Opsional): HTTP Python Flask (ml/app.py -> Sastrawi + scikit-learn Pipeline)
  └── Lapis 2 (Otomatis/Fallback): Vektor TF-IDF + Posterior Softmax MultinomialNB
      di PHP menggunakan model terlatih `storage/app/ml/naive_bayes_model.json`
        │
        ▼
MySQL 8 / Eloquent Models (bookings, consultations, forum_topics, articles, schedules)
```

### Skema Pembaruan Basis Data (`2026_12_02_000001`)

| Tabel SQL Aktual | Kolom Baru | Tipe & Aturan | Kegunaan |
| :--- | :--- | :--- | :--- |
| `bookings` | `sentiment_label` | `VARCHAR(50) NULL` | Menyimpan kelas hasil klasifikasi (`Depresi/Mendesak`, `Stres Berat`, `Kecemasan`, `Umum/Stabil`) |
| `bookings` | `priority_score` | `DECIMAL(4,2) NULL` | Skor probabilitas posterior $P(c \mid d)$ hasil Multinomial Naive Bayes untuk pengurutan antrean triase |
| `forum_topics` | `sentiment_label` | `VARCHAR(50) NULL` | Menyimpan label deteksi emosi/urgensi otomatis saat topik dibuat |

### Standar Kelas Sentimen & Warna Badge Bootstrap 5

| Kelas Sentimen (`sentiment_label`) | Skor Prioritas | Warna Badge | Class / Style UI |
| :--- | :---: | :--- | :--- |
| `Depresi/Mendesak` | `0.91` (`91%`) | Merah | `badge bg-danger` |
| `Stres Berat` | `0.82` (`82%`) | Oranye | `badge text-white` (`background-color: #fd7e14;`) |
| `Kecemasan` | `0.78` (`78%`) | Kuning | `badge bg-warning text-dark` |
| `Umum/Stabil` | `0.60` (`60%`) | Hijau | `badge bg-success` |

---

## 2. Peta Rute Web & REST API Modul Konseling

### A. Rute Web Terkait Wadah ML (`routes/web.php`)
- `POST /user/booking` (`user.booking.store`) — Klasifikasi otomatis keluhan saat booking dibuat.
- `POST /user/booking/{booking}/reschedule` (`user.booking.reschedule`) — Pengunduran jadwal atomik & re-klasifikasi keluhan via modal `#rescheduleModal`.
- `GET /psikolog/booking` (`psikolog.booking.index`) — Antrian terurut prioritas sentimen + filter `?status=` & `?sentiment=`.
- `GET /articles` (`articles.index`) & `GET /user/dashboard` (`user.dashboard`) — Blok **Rekomendasi Artikel Untuk Anda**.
- `GET /forum` (`forum.index`) & `POST /forum/store` (`forum.store`) — Kategorisasi sentimen topik + filter `?sentiment=` & `?sort=urgent`.

### B. Kontrak REST API & Kompatibilitas `kutkatha_mobile` (PPBL)

| Method & Endpoint | Aktor | Status Kontrak | Penjelasan Kompatibilitas Mobile |
| :--- | :--- | :--- | :--- |
| `POST /api/user/bookings` | `user` | Diperkaya (*backward-compatible*) | Tetap menerima `schedule_id`, `complaint`, `notes`; response `Booking` menambah atribut *nullable* `sentiment_label` & `priority_score`. |
| `POST /api/user/bookings/{booking}/reschedule` | `user` | Diperkaya | Mengizinkan `pending`, `confirmed`, `rescheduled`; menerima `new_schedule_id` + opsional `complaint`; mengubah `status` ke `'rescheduled'` & memperbarui sentimen. |
| `GET /api/articles` | Publik | **Tidak berubah** | Format paginated array `data` dipertahankan 100% agar `ArticleRepository` di `kutkatha_mobile` tetap kompatibel. |
| `GET /api/user/articles/recommended` | `user` | **Endpoint baru** | Mengembalikan rekomendasi personal (`sentiment_label`, `reason`, `is_fallback`, `is_dummy`, `articles`) siap konsumsi mobile. |
| `GET /api/forum/topics` & `POST /api/forum/topics` | Auth | Diperkaya (*backward-compatible*) | Mendukung filter opsional `?sentiment=` & `?sort=urgent`, serta mengisi `sentiment_label` otomatis saat topik dibuat dari web maupun mobile. |
| `GET /api/psikolog/bookings` | `psikolog` | Diperkaya | Terurut dari `priority_score DESC`, mendukung filter `?sentiment=`, serta konfirmasi/tolak untuk status `rescheduled`. |

> **Catatan Integrasi untuk Aplikasi Mobile (`kutkatha_mobile` — Mata Kuliah PPBL):**
> Saat pengguna melakukan pengunduran jadwal di Web Laravel, nilai kolom `bookings.status` berubah menjadi `'rescheduled'`. Pada penyesuaian lanjutan di sisi Flutter (`BookingListPage` & `Booking.statusLabel`), status `'rescheduled'` perlu dipetakan agar tetap muncul pada tab **Aktif** bersama `'pending'` dan `'confirmed'`.
