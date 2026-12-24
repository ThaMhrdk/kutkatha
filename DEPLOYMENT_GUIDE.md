# Panduan Deployment Kutkatha ke CloudPanel VPS

Panduan ringkas deployment aplikasi **Kutkatha** (Laravel 12 + PHP 8.5 + MySQL + Vite Assets) pada server **CloudPanel (Ubuntu 24.04 + Nginx)** untuk domain `https://kutkatha.sikc.my.id`.

---

## 1. Spesifikasi Lingkungan Server
- **Panel:** CloudPanel (Ubuntu 24.04)
- **Web Server:** Nginx + PHP-FPM **8.5**
- **Database:** MySQL 8.x (dump kanonik: `kutkatha.sql`, 26 tabel + 3 kolom ML)
- **Domain:** `https://kutkatha.sikc.my.id`
- **Site User:** `kutkatha`
- **Direktori Situs:** `/home/kutkatha/htdocs/kutkatha.sikc.my.id`

---

## 2. Struktur Folder yang Benar (Penting agar Tidak 403 Forbidden)

Letakkan **root proyek Laravel** langsung di dalam `/home/kutkatha/htdocs/kutkatha.sikc.my.id/` (JANGAN memasukkan seluruh folder proyek ke dalam subfolder `public/`), kemudian arahkan **Root Directory** pada pengaturan Vhost CloudPanel ke `/public`.

> **Catatan `.htaccess`:** Karena server produksi menggunakan **Nginx**, berkas `.htaccess` Apache di **root** proyek tidak digunakan dan telah dihapus. Pertahankan hanya `public/.htaccess` untuk kompatibilitas server lokal Apache/XAMPP.

```text
/home/kutkatha/htdocs/kutkatha.sikc.my.id/   <-- Root proyek Laravel
├── app/
├── bootstrap/
├── config/
├── database/
├── public/                                 <-- Root Directory Vhost CloudPanel
│   ├── build/                              <-- Aset hasil Vite build
│   ├── downloads/Kutkatha-Mobile-v1.0.0.apk
│   ├── images/
│   ├── storage -> ../storage/app/public    <-- Symlink (dibuat di server)
│   ├── .htaccess                           <-- Untuk Apache/XAMPP lokal
│   └── index.php
├── resources/
├── routes/
├── storage/
│   ├── app/ml/naive_bayes_model.json       <-- Model JSON Naive Bayes (in-process PHP)
│   ├── app/private/                        <-- Dokumen privat (STR, sertifikat, bukti bayar, lampiran chat)
│   └── app/public/                         <-- Aset publik (foto profil, cover artikel, kampanye)
├── vendor/
├── .env                                    <-- Konfigurasi produksi server (TIDAK di-track Git)
├── artisan
└── composer.json
```

---

## 3. Penyimpanan Dokumen Privat (Keamanan)

Berkas sensitif berikut disimpan pada disk **`local`** (`storage/app/private/` di Laravel 12) dan **tidak** diekspos langsung melalui `/storage/...`:
- `certificates/` & `str-documents/` (dokumen registrasi psikolog)
- `payment-proofs/` (bukti pembayaran konsultasi)
- `chat-attachments/` (lampiran ruang konsultasi)

Seluruh akses dokumen tersebut melalui rute terautentikasi dan terotorisasi:
- `GET /private/psikolog/{psikolog}/document/{type}` (`type`: `str` | `certificate`)
- `GET /private/payments/{payment}/proof`
- `GET /private/chat-messages/{chatMessage}/attachment`

---

## 4. Pengaturan CloudPanel yang Wajib Dicek

1. **Vhost / Settings -> Root Directory:**
   - Pastikan mengarah ke: `/home/kutkatha/htdocs/kutkatha.sikc.my.id/public`
2. **PHP Settings:**
   - Pilih **PHP 8.5**.
3. **SSL/TLS:**
   - Aktifkan sertifikat Let's Encrypt / SSL untuk `kutkatha.sikc.my.id`.
4. **Varnish Cache -> Nonaktifkan (Disable):**
   - Laravel memakai session cookie login dan token CSRF dinamis. Membiarkan Varnish Cache aktif pada halaman HTML dapat menyebabkan error `419 Page Expired` atau status login tidak sinkron.

---

## 5. Konfigurasi `.env` Produksi

Salin [`.env.production.example`](.env.production.example) menjadi `.env` di `/home/kutkatha/htdocs/kutkatha.sikc.my.id/.env`, lalu isi detail database yang dibuat melalui menu **Database** CloudPanel (jangan pernah menuliskan password asli di repositori):

```env
APP_NAME=KUTKATHA
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_PHP_ARTISAN_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://kutkatha.sikc.my.id

LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=NAMA_DATABASE_CLOUDPANEL
DB_USERNAME=USERNAME_DATABASE_CLOUDPANEL
DB_PASSWORD=PASSWORD_DATABASE_CLOUDPANEL

SESSION_DRIVER=database
SESSION_DOMAIN=kutkatha.sikc.my.id
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
FILESYSTEM_DISK=public
SANCTUM_STATEFUL_DOMAINS=kutkatha.sikc.my.id
SANCTUM_EXPIRATION=10080

ML_SERVICE_ENABLED=false
MOBILE_APP_VERSION=1.0.0
MOBILE_APP_APK_FILENAME=Kutkatha-Mobile-v1.0.0.apk
```

---

## 6. Perintah Pasca-Upload via SSH

Masuk ke server menggunakan user situs (`kutkatha`) lalu jalankan urutan berikut:

```bash
cd /home/kutkatha/htdocs/kutkatha.sikc.my.id

# 1. Install dependensi PHP produksi (jika vendor tidak ikut ter-upload)
composer install --no-dev --optimize-autoloader

# 2. Hapus folder/symlink public/storage bawaan Windows/Git lalu buat symlink Linux yang valid
rm -rf public/storage
php artisan storage:link

# 3. Generate APP_KEY (hanya saat setup pertama jika APP_KEY di .env masih kosong)
php artisan key:generate

# 4. Jalankan migrasi database (tambahkan db:seed hanya saat inisialisasi awal)
php artisan migrate --force
# php artisan db:seed --force

# 5. Pastikan izin tulis folder storage & cache
chmod -R 775 storage bootstrap/cache

# 6. Bersihkan cache lama setelah update kode atau perubahan .env
php artisan optimize:clear

# 7. Cache ulang konfigurasi, route, dan view untuk performa produksi
#    (jalankan optimize:clear dulu bila melakukan debugging di server)
php artisan optimize
```

> **Perbedaan `optimize:clear` vs `optimize`:**
> - Jalankan **`php artisan optimize:clear`** setiap kali selesai mengedit `.env`, debugging, atau mengunggah berkas baru agar Laravel tidak membaca cache lama.
> - Jalankan **`php artisan optimize`** sebagai **langkah terakhir** saat situs siap produksi agar konfigurasi, route, dan view ter-cache dengan cepat.

---

## 7. Upload Berkas APK Mobile

Karena berkas `*.apk` dikecualikan dari Git (`public/downloads/*.apk` di `.gitignore`), pastikan Anda mengunggah berkas rilis terbaru:

- **Sumber lokal:** `public/downloads/Kutkatha-Mobile-v1.0.0.apk`
- **Tujuan server:** `/home/kutkatha/htdocs/kutkatha.sikc.my.id/public/downloads/Kutkatha-Mobile-v1.0.0.apk`

```bash
chmod 755 public public/downloads
chmod 644 public/downloads/Kutkatha-Mobile-v1.0.0.apk
```

Unggah file APK tersebut melalui **SFTP / FileZilla** atau **Pengelola File CloudPanel** agar tombol **Unduh Aplikasi Android (APK)** di halaman beranda langsung bekerja.
