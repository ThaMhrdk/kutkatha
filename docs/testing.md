# Rencana & Dokumentasi Pengujian (`KUTKATHA` — Modul Tyas, Kelompok 6)

Dokumen ini memaparkan strategi dan hasil verifikasi pada **Modul Forum Komunitas, Artikel Edukasi, Moderasi Admin, Verifikasi Psikolog, Laporan & Kampanye Pemerintah, serta Monitoring IoT ESP32-DHT22**.

---

## 1. Pengujian Otomatis Backend (PHPUnit — CI & Lokal)

Dijalankan melalui SQLite `:memory:` (`phpunit.xml`) di lokal maupun GitHub Actions (`.github/workflows/ci.yml`, PHP **`8.5`** + ekstensi **`gd`**):
- **Unit Test (`tests/Unit/ForumTopicClassifierServiceTest.php`):** verifikasi tokenisasi, penghapusan **`53` stopword**, bobot judul **`2×`**, prediksi ke-5 topik forum, dan fallback kategori.
- **Feature Test (`tests/Feature/ModulForumAdminPemerintahTest.php`):** verifikasi CRUD/moderasi forum & artikel, audit `moderation_logs`, verifikasi psikolog, status aktif pengguna, laporan pemerintah, kampanye edukasi, dan API sensor IoT `sensor_logs`.
- **Terintegrasi (`htdocs\kutkatha`):** seluruh 3 modul + pengujian keamanan Gelombang 1 (`SecurityAndBusinessLogicTest`) lulus **`68 passed (849 assertions)`**.

## 2. Pengujian Otomatis Mobile Flutter (`kutkatha_mobile`)

- Repo resmi: `https://github.com/ThaMhrdk/kutkatha_mobile`
- Hasil terverifikasi: **`flutter analyze` → `No issues found!`**; **`flutter test` → `31 passed`**.

## 3. Pengujian Black Box Antarmuka (Selenium IDE Mozilla Firefox)

- Berkas uji: `Kutkatha_Tyas_SeleniumIDE.side` (memakai `executeScript` DOM setter, bebas perintah `type` lama).
- Cakupan saat ini: **`20` skenario (`TC-01` s.d. `TC-20`)**, sudah mencakup `TC-04` komentar anonim (`is_anonymous`) & `TC-20` notifikasi web (`A8`).

## 4. Evaluasi Klasifikasi Topik Forum & Transparansi Dataset (`T-19`)

- Hasil evaluasi skrip PHP terhadap 50 contoh uji terkurasi: **`48 / 50` benar (`96,00%`)**, Macro Precision `96,67%`, Macro Recall `96,00%`, Macro F1 `96,08%`.
- **Catatan Transparansi & Keterbatasan:** Korpus pelatihan internal `ForumTopicClassifierService` saat ini terdiri atas **`20` kalimat kurasi** (`150` vocab unik, `53` stopword). Karena terdapat tumpang tindih leksikal antara kalimat uji dan korpus kurasi kecil tersebut, angka `96,00%` merepresentasikan uji fungsional awal dan **bukan** estimasi generalisasi populasi nyata. Perluasan dataset dengan pesan forum anonim riil sangat direkomendasikan untuk pengembangan selanjutnya.
