# Sprint Report — Proyek Inovasi Kota Cerdas II (`KUTKATHA` — Modul Tyas, Kelompok 6)

## Ringkasan Sprint Terkini: Keamanan, Tata Kelola GitHub/CI, & Sinkronisasi Paket
- **Branch Kerja:** `feature/modul-forum-admin-pemerintah-topik`
- **PIC Modul:** Mumpuni Nur Idzati (`707012400089` / `@MumpuniNurIdzati`)

### 1. Target & Realisasi Sprint

| Item Pekerjaan | Status | Bukti Teknis |
| :--- | :---: | :--- |
| Pembersihan kredensial & berkas debug (`X-01`, `X-02`) | Selesai | `.env`, `.env.production`, `public/debug-auth.php`, `public/index.php.production`, `bootstrap/app.php.production`, dan `laravel.log` dihapus & di-untrack; `.gitignore` diperketat. |
| Perbaikan keamanan UI Forum & komentar anonim (`T-07`, `NT-01`) | Selesai | Label `"Naive Bayes"` dihapus dari UI Masyarakat (`forum/create.blade.php` & `Api\ForumTopicClassifierController`) & `innerHTML` diganti DOM aman; checkbox `is_anonymous` + masking `$comment->author_name` + badge `Anonim` Admin ditambahkan. |
| Perbaikan keamanan & data nyata Admin/Pemerintah (`NX-01`, `NX-02`, `NX-10`, `NX-13`) | Selesai | Laporan non-`sent` & kampanye nonaktif diblokir `404`; deaktivasi user mencabut token Sanctum/sesi; paginasi `ModerationLog`/`SensorLog` diratakan; grafik Admin Report memakai data nyata DB; `pemerintah/report.blade.php` yatim dihapus; `sensor_logs.recorded_at` memakai `useCurrent()`. |
| Tata kelola GitHub & CI PHP 8.5 (`X-06`, `NX-04`) | Selesai | `README.md` lengkap, folder `docs/` (4 berkas), `.github/ISSUE_TEMPLATE/`, `pull_request_template.md`, dan `.github/workflows/ci.yml` (PHP `8.5` + ekstensi `gd`) ditambahkan. |
| Sinkronisasi SQL kanonik & Mobile Flutter (`X-07`, `X-10`) | Selesai | `kutkatha.sql` kanonik (`26` tabel + 3 kolom ML) disalin; remote `kutkatha_mobile` diarahkan ke `https://github.com/ThaMhrdk/kutkatha_mobile.git`. |

### 2. Tindak Lanjut & Pembaruan Terbaru
- Gunakan konvensi commit baku (`feat:`, `fix:`, `docs:`, `test:`, `chore:` — hindari prefix non-baku seperti `seed:`).
- Pembaruan `.side` (`TC-04` anonim & `TC-20` notifikasi), polish kode `NX-18` (rating psikolog, fallback gambar campaign, `ForumPost::incrementViews()`, CORS `CORS_ALLOWED_ORIGINS`, `rel="noopener noreferrer"`, penghapusan berkas mati), serta `P-15` (komentar mobile bebas `"Triase"`) telah disinkronkan.
