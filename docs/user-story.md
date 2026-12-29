# Persona & User Story — Modul Akun, Pencarian & Rekomendasi Psikolog (KNN), dan Booking (`KUTKATHA`)

Dokumen ini merangkum kebutuhan pengguna, *user story*, dan kebutuhan non-fungsional pada **Modul Akun, Pencarian & Rekomendasi Psikolog, serta Booking Konsultasi** (`SKB-F-01` s.d. `SKB-F-09` dan `SKB-NF-01` s.d. `SKB-NF-08`) yang dikelola oleh **Hani Nadia Hendra** (`707012400104`).

---

## 1. Profil Pemangku Kepentingan (Persona)

1. **Masyarakat / Pasien (`role: user`):** Pengguna utama yang mendaftarkan akun, masuk ke sistem, mengelola profil serta preferensi akun, mencari psikolog terverifikasi, menggunakan rekomendasi Top-3 KNN sesuai spesialisasi dan tipe konsultasi, memeriksa jadwal tersedia, mengajukan pemesanan (*booking*), serta memantau riwayat pemesanan.
2. **Psikolog / Konselor (`role: psikolog`):** Penyedia layanan yang menyediakan data profil praktik terverifikasi (spesialisasi, pengalaman, tarif, rating) dan ketersediaan slot jadwal konsultasi (*online*, *offline*, *chat*) serta meninjau pemesanan masuk.
3. **Administrator Platform (`role: admin`):** Pengelola operasional yang memastikan ketersediaan, verifikasi akun psikolog (`verification_status = verified`), dan konsistensi data layanan.

---

## 2. Daftar Kebutuhan Fungsional & Acceptance Criteria (`SKB-F-01` s.d. `SKB-F-09`)

| Kode | Aktor Utama | User Story | Acceptance Criteria Utama |
| :--- | :--- | :--- | :--- |
| **SKB-F-01** | Masyarakat | Sebagai calon pengguna, saya ingin mendaftarkan akun baru (*Masyarakat* atau *Psikolog*) dengan data valid agar dapat menggunakan layanan KUTKATHA. | - Validasi nama, keunikan email, kata sandi terkonfirmasi (`min:8`), serta nomor STR & bidang spesialisasi untuk pendaftar psikolog dalam transaksi atomik.<br>- Email duplikat ditolak dengan pesan kesalahan validasi pada `/register`. |
| **SKB-F-02** | Masyarakat | Sebagai pengguna terdaftar, saya ingin masuk (*login*) dan memulihkan akses akun dengan aman agar dapat mengakses dasbor sesuai peran. | - Autentikasi email & kata sandi (`Hash`) memverifikasi status aktif (`is_active`).<br>- Pengguna `user` diarahkan ke `/user/dashboard`; kata sandi salah ditolak tanpa sesi aktif. |
| **SKB-F-03** | Masyarakat | Sebagai pengguna aktif, saya ingin melihat dan memperbarui profil (nama, telepon, alamat, foto) serta kata sandi pada pengaturan maupun REST API. | - Endpoint `/settings/profile`, `/settings/password`, `PUT/POST /api/user/profile`, dan `PUT /api/user/password` memvalidasi kata sandi lama dan tipe unggahan gambar.<br>- Kegagalan unggah foto (`422`) tidak menghapus nama/email/data profil yang sudah tersimpan. |
| **SKB-F-04** | Masyarakat | Sebagai pengguna, saya ingin mencari dan menyaring psikolog terverifikasi berdasarkan nama, spesialisasi, pengalaman, serta tarif agar mudah menemukan konselor yang sesuai. | - Rute `/user/psikolog` dan `GET /api/psikologs` hanya menampilkan psikolog berstatus `verified`.<br>- Kueri tanpa hasil menampilkan *empty state* yang informatif tanpa galat. |
| **SKB-F-05** | Masyarakat | Sebagai pengguna, saya ingin mendapatkan rekomendasi Top-3 psikolog terurut menggunakan algoritma KNN berdasarkan preferensi spesialisasi dan tipe konsultasi. | - `App\Services\RecommendationService` memakai bobot `w_spec = 0,65` dan `w_type = 0,35` (normalisasi `1,0` bila hanya satu preferensi diisi).<br>- Mengembalikan `Top-3` (`K = 3`) lengkap dengan `similarity_score`, `distance`, `match_label`, dan `match_reasons` via web maupun `GET /api/psikologs/recommended`. |
| **SKB-F-06** | Masyarakat | Sebagai pengguna, saya ingin melihat detail profil psikolog (STR, pengalaman, tarif, rating, ringkasan jadwal) sebelum memilih slot konsultasi. | - Halaman `/user/psikolog/{psikolog}` dan `GET /api/psikologs/{psikolog}` hanya dapat membuka psikolog terverifikasi dan menampilkan ringkasan ulasan serta profil. |
| **SKB-F-07** | Masyarakat | Sebagai pengguna, saya ingin melihat daftar slot jadwal konsultasi mendatang (*Online*, *Offline*, *Chat*) yang masih tersedia. | - Halaman `/user/psikolog/{psikolog}` dan `GET /api/psikologs/{psikolog}/schedules` menampilkan slot `is_available = true` pada tanggal mendatang beserta jenis layanan dan lokasi/biaya. |
| **SKB-F-08** | Masyarakat | Sebagai pengguna, saya ingin mengajukan *booking* konsultasi pada slot yang tersedia dengan menuliskan keluhan minimal 10 karakter agar jadwal terkunci untuk saya. | - Validasi keluhan wajib diisi (`min:10`).<br>- Penyimpanan berjalan dalam transaksi DB (`DB::beginTransaction()`) untuk mencegah pemesanan ganda pada satu slot (`isBooked()`), membuat `Payment` berstatus `pending`, dan mengubah `schedules.is_available = false`. |
| **SKB-F-09** | Masyarakat | Sebagai pengguna, saya ingin memantau daftar riwayat *booking* beserta detail, pembayaran, dan pembatalan jika diperlukan. | - Halaman `/user/booking` menampilkan daftar *booking* milik akun aktif berawalan kode `KTH-`, serta `/user/booking/{booking}` menampilkan rincian status, tombol pembayaran, dan pembatalan milik pemilik akun. |

---

## 3. Kebutuhan Non-Fungsional Utama (`SKB-NF-01` s.d. `SKB-NF-08`)

- **SKB-NF-01 (*Functional Suitability*):** Seluruh skenario fungsional utama berjalan sesuai spesifikasi pada pengujian Black Box Selenium IDE (`100%` *pass rate*).
- **SKB-NF-02 (*Usability*):** Antarmuka Ocean-Teal konsisten pada Web Blade maupun klien Mobile Flutter serta siap dievaluasi via instrumen SUS dan UAT.
- **SKB-NF-03 (*Performance Efficiency*):** Pemrosesan rekomendasi KNN Top-3 berlangsung sub-detik (*mean latency* `32,16 ms` pada 8 skenario evaluasi).
- **SKB-NF-04 (*Security*):** Kata sandi di-*hash* dengan Bcrypt (`Hash`), token API dikelola via Laravel Sanctum, dan rahasia `.env` tidak disimpan di Git.
- **SKB-NF-05 (*Reliability*):** Transaksi basis data menjaga konsistensi status slot jadwal saat pembuatan maupun pembatalan pemesanan.
- **SKB-NF-06 (*Compatibility*):** Antarmuka dapat diakses pada peramban web modern desktop maupun klien mobile Flutter Android melalui REST API JSON.
- **SKB-NF-07 (*Integration*):** Data pengguna, profil psikolog, jadwal, rekomendasi KNN, dan *booking* terintegrasi di skema basis data MySQL/SQLite tanpa mengubah tabel inti.
- **SKB-NF-08 (*Privacy and Access Control*):** Pengecekan kepemilikan (`(int) $booking->user_id === (int) Auth::id()`) dan `RoleMiddleware` mencegah akses IDOR dan lintas peran (HTTP `403`).
