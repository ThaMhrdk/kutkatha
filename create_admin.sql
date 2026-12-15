-- Script SQL template untuk membuat akun Admin dan Pemerintah awal.
-- Jalankan di phpMyAdmin atau MySQL client, ATAU gunakan Laravel Seeder:
--   php artisan db:seed
--
-- PENTING (Keamanan):
-- 1. Jangan menyimpan kata sandi plaintext di dalam repositori Git.
-- 2. Ganti hash bcrypt placeholder di bawah ini dengan hash kata sandi
--    yang dihasilkan melalui `php artisan tinker` -> `Hash::make('...')`,
--    lalu segera rotasi kata sandi setelah login perdana.

-- 1. BUAT ADMIN
INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at)
VALUES (
    'Admin Kutkatha',
    'admin@kutkatha.com',
    '$2y$12$REPLACE_WITH_BCRYPT_HASH_GENERATED_LOCALLY',
    'admin',
    NOW(),
    NOW(),
    NOW()
);

-- 2. BUAT PEMERINTAH
INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at)
VALUES (
    'Dinas Kesehatan Kukar',
    'dinkes@kutkatha.com',
    '$2y$12$REPLACE_WITH_BCRYPT_HASH_GENERATED_LOCALLY',
    'pemerintah',
    NOW(),
    NOW(),
    NOW()
);
