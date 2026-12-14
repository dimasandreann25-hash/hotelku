<?php
/**
 * Konfigurasi PostgreSQL. Nilai bawaan sama dengan koneksi.php versi lama,
 * sehingga instalasi XAMPP yang sudah berjalan tidak perlu diubah.
 * Untuk menimpa, buat berkas .env (lihat .env.example) atau set environment variable.
 */
use App\Core\Env;

return [
    'host'     => Env::get('DB_HOST', 'localhost'),
    'port'     => Env::get('DB_PORT', '5432'),
    'dbname'   => Env::get('DB_NAME', 'sistem_reservasi_hotel'),
    'username' => Env::get('DB_USER', 'postgres'),
    'password' => Env::get('DB_PASS', 'admin'),
];
