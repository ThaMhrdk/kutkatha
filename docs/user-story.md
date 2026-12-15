# Persona & User Story — Modul Pelaksanaan Konseling & Psikolog (`KUTKATHA`)

Dokumen ini merangkum kebutuhan pengguna dan *user story* pada **Modul Pelaksanaan Konseling & Psikolog** (`FR-01` s.d. `FR-11`) termasuk 4 titik integrasi *Machine Learning* (**Multinomial Naive Bayes & TF-IDF**).

---

## 1. Profil Pengguna (Persona)

1. **Masyarakat / Pasien (`role: user`):** Warga maupun mahasiswa di Kabupaten Kutai Kartanegara yang membutuhkan layanan konseling fleksibel (*online video call*, *tatap muka*, atau *chat*), kepastian pengunduran jadwal saat berhalangan, catatan hasil konseling tertulis, serta bacaan edukasi kesehatan mental yang relevan dengan kondisinya.
2. **Psikolog Klinis (`role: psikolog`):** Tenaga profesional psikologi klinis yang mengelola jadwal praktik, meninjau antrian pesanan masuk berdasarkan tingkat urgensi keluhan pasien, melaksanakan sesi konseling, menerbitkan dokumen hasil sesi, menulis artikel edukasi, dan menjawab pertanyaan prioritas di forum diskusi.

---

## 2. Daftar User Story & Acceptance Criteria (`FR-01` s.d. `FR-11`)

| Kode | Aktor | User Story | Acceptance Criteria Utama |
| :--- | :--- | :--- | :--- |
| **FR-01** | Masyarakat | Sebagai pengguna, saya ingin membatalkan jadwal booking yang tidak jadi saya hadiri agar slot praktik kembali tersedia. | - Alasan pembatalan minimal 10 karakter.<br>- Status booking menjadi `cancelled` dan `schedules.is_available` kembali `true`. |
| **FR-02** | Masyarakat | Sebagai pengguna, saya ingin mengundur jadwal booking (*reschedule*) dan memperbarui keluhan terkini **(Re-klasifikasi Naive Bayes)** agar antrian tetap akurat tanpa kehilangan hak layanan. | - Modal `#rescheduleModal` tersedia pada `/user/booking/{id}`.<br>- Slot lama dilepas & slot baru dikunci atomik dalam transaksi DB.<br>- `sentiment_label` & `priority_score` dihitung ulang bila keluhan diperbarui. |
| **FR-03** | Masyarakat & Psikolog | Sebagai pengguna dan psikolog, saya ingin melaksanakan sesi konseling sesuai tipe layanan (*Online*, *Offline*, *Chat*) agar komunikasi terapi berjalan lancar. | - Pesan chat tersimpan pada `chat_messages` dan tampil real-time di ruang sesi. |
| **FR-04** | Masyarakat | Sebagai pengguna, saya ingin menerima dokumen ringkasan, diagnosis, rekomendasi, dan tindak lanjut konseling agar saran psikolog mudah diingat. | - Kartu hasil konseling tampil pada `/user/consultation/{id}` setelah sesi selesai. |
| **FR-05** | Masyarakat | Sebagai pengguna, saya ingin memberi rating (1–5) dan ulasan terhadap sesi konseling selesai agar kualitas layanan terjaga. | - Rating wajib 1–5; satu sesi hanya menerima satu feedback. |
| **FR-06** | Psikolog | Sebagai psikolog, saya ingin menambah, mengubah, dan menghapus slot jadwal praktik agar ketersediaan saya terkelola rapi. | - Deteksi bentrok waktu dan proteksi hapus jadwal yang sudah dipesan (`isBooked()`). |
| **FR-07** | Psikolog | Sebagai psikolog, saya ingin meninjau booking masuk yang telah diurutkan prioritas urgensinya **(Triase Sentimen Naive Bayes)** agar keluhan kritis ditangani lebih cepat. | - Antrian `/psikolog/booking` menampilkan badge warna sentimen (`Depresi/Mendesak 91%`, `Stres Berat 82%`, `Kecemasan 78%`, `Umum/Stabil 60%`) dan terurut dari `priority_score` tertinggi. |
| **FR-08** | Psikolog | Sebagai psikolog, saya ingin mengirim ringkasan, diagnosis, dan rekomendasi guna menyelesaikan sesi konseling pasien. | - Validasi ringkasan dan rekomendasi minimal panjang yang ditentukan; status konsultasi & booking menjadi `completed`. |
| **FR-09** | Psikolog | Sebagai psikolog, saya ingin menulis dan mempublikasikan artikel edukasi kesehatan mental agar masyarakat memperoleh referensi kredibel. | - Validasi konten minimal 100 karakter; kategori mencakup *Kecemasan*, *Stres Berat*, *Depresi*, dan *Kesehatan Mental*. |
| **FR-10** | Psikolog & Masyarakat | Sebagai psikolog, saya ingin melihat label sentimen otomatis pada topik forum **(Kategorisasi Naive Bayes)** agar pertanyaan mendesak cepat terjawab. | - `ForumController@store` & API mengisi `forum_topics.sentiment_label` otomatis.<br>- Halaman `/forum` mendukung filter `sentiment` dan urut prioritas `sort=urgent`. |
| **FR-11** | Masyarakat | Sebagai pengguna, saya ingin memperoleh rekomendasi artikel kesehatan mental yang relevan dengan keluhan terakhir saya **(Rekomendasi Naive Bayes)**. | - Blok *Rekomendasi Artikel Untuk Anda* tampil pada `/articles`, `/user/dashboard`, dan endpoint `GET /api/user/articles/recommended`.<br>- Tersedia *fallback* artikel populer bila pengguna belum memiliki histori keluhan. |
