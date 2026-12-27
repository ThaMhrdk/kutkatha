# Persona & User Story — Modul Forum Komunitas, Artikel Edukasi, Moderasi Admin, Pemerintah, & IoT (`KUTKATHA`)

Dokumen ini merangkum kebutuhan pengguna dan *user story* pada **Modul Forum Komunitas, Artikel Edukasi, Moderasi Admin, Verifikasi Psikolog, Laporan & Kampanye Pemerintah, serta Monitoring IoT ESP32-DHT22** (`KUTKATHA` — **Kelompok 6**, Proyek Inovasi Kota Cerdas II) yang dikelola oleh **Mumpuni Nur Idzati (`707012400089`)**.

---

## 1. Profil Pemangku Kepentingan (Persona)

1. **Masyarakat (`role: user`):** Membuat topik dan balasan forum (termasuk opsi **anonim** untuk melindungi privasi), memanfaatkan klasifikasi kategori otomatis netral saat membuat topik di Web, serta membaca artikel edukasi kesehatan mental.
2. **Psikolog Klinis (`role: psikolog`):** Menulis artikel edukasi kesehatan mental, menjawab topik diskusi komunitas, serta melampirkan dokumen STR/sertifikat untuk verifikasi Admin.
3. **Administrator (`role: admin`):** Memverifikasi STR/sertifikat psikolog (diakses lewat rute privat ber-auth), memoderasi topik/posting/komentar forum beserta log audit (`moderation_logs`), memoderasi status artikel (`admin/article`), mengelola status aktif pengguna (`admin/users` dengan pencabutan token Sanctum/sesi), menyusun & mengirim laporan ke Pemerintah, serta mencatat telemetri IoT ESP32-DHT22.
4. **Pemerintah / Dinkes (`role: pemerintah`):** Meninjau laporan resmi yang berstatus **`sent`**, memantau statistik layanan, mengelola kampanye edukasi masyarakat, dan memantau kondisi lingkungan ruang konseling (suhu & kelembapan DHT22).

---

## 2. Daftar User Story & Acceptance Criteria Utama

| Kode | Aktor | User Story | Acceptance Criteria Utama |
| :--- | :--- | :--- | :--- |
| **K1–K5** | Masyarakat & Psikolog | Sebagai pengguna forum, saya ingin membuat topik baru dengan bantuan saran kategori otomatis (Web), berdiskusi lintas topik, dan mengirim komentar secara **anonim**. | - Prediksi kategori otomatis ditampilkan secara netral di `forum/create` (tanpa istilah algoritma pada UI Masyarakat).<br>- Topik & komentar mendukung `is_anonymous`; identitas asli dimasking melalui accessor `$comment->author_name`.<br>- Admin tetap dapat melihat indikator `Anonim` untuk moderasi. |
| **K6–K7** | Masyarakat | Sebagai pengguna, saya ingin mencari, menyaring kategori, dan membaca artikel edukasi kesehatan mental yang telah dipublikasikan. | - Filter 5 kategori utama + `Lainnya` berjalan pada Web dan Mobile Flutter (`GET /api/articles`). |
| **A1–A3** | Admin | Sebagai Admin, saya ingin memverifikasi psikolog (STR/sertifikat privat), memoderasi forum & artikel, serta mencatat log audit. | - Dokumen STR/sertifikat diakses melalui `/private/psikolog/{psikolog}/document/{type}` (disk `local`).<br>- Setiap aksi moderasi (pin/close/reclassify/delete/verify/reject/toggle-active) tercatat pada `moderation_logs`. |
| **A4–A5** | Admin | Sebagai Admin, saya ingin mengelola status aktif pengguna dan membuat serta mengirim laporan statistik nyata ke Pemerintah. | - Menonaktifkan pengguna mencabut seluruh token Sanctum & sesi Web aktif.<br>- Grafik 6 bulan & daftar Top Psikolog bersumber dari data aktual DB. |
| **A6–A7** | Admin & Pemerintah | Sebagai Admin/Pemerintah, saya ingin mencatat & memantau data suhu dan kelembapan sensor **IoT ESP32 & DHT22**. | - Log telemetri tersimpan di `sensor_logs` dengan evaluasi ambang batas `NORMAL`/`WARNING`/`ALERT`.<br>- Indikator peringatan menampilkan jumlah gabungan `warning + alert`. |
| **P1–P3** | Pemerintah | Sebagai Pemerintah, saya ingin meninjau laporan resmi terkirim dan mengelola kampanye edukasi publik. | - `GET /api/government/reports/{report}` mengembalikan `404` untuk laporan non-`sent`.<br>- Kampanye nonaktif mengembalikan `404` bagi publik tanpa menaikkan `views_count`. |
