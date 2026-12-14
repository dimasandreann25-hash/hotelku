<?php
/**
 * Konfigurasi umum aplikasi Hotelku.
 * Nilai dapat ditimpa lewat environment variable atau berkas .env di root proyek.
 */
return [
    'name'     => 'Hotelku',
    'timezone' => 'Asia/Jakarta',
    'debug'    => filter_var(App\Core\Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    // Kosongkan agar dideteksi otomatis dari lokasi public/index.php (cocok untuk XAMPP di subfolder).
    'base_url' => App\Core\Env::get('APP_BASE_URL', ''),
];
