<?php
/**
 * Konfigurasi PostgreSQL. Nilai bawaan sama dengan koneksi.php versi lama,
 * sehingga instalasi XAMPP yang sudah berjalan tidak perlu diubah.
 * Untuk menimpa, buat berkas .env (lihat .env.example) atau set environment variable.
 */
use App\Core\Env;

$databaseUrl = (string) Env::get('DATABASE_URL', '');
if ($databaseUrl !== '') {
    $parts = parse_url($databaseUrl);
    if (!is_array($parts) || empty($parts['host']) || empty($parts['user']) || empty($parts['path'])) {
        throw new InvalidArgumentException('Format DATABASE_URL tidak valid.');
    }

    $query = [];
    parse_str($parts['query'] ?? '', $query);

    return [
        'host'     => $parts['host'],
        'port'     => (string) ($parts['port'] ?? 5432),
        'dbname'   => rawurldecode(ltrim($parts['path'], '/')),
        'username' => rawurldecode($parts['user']),
        'password' => rawurldecode($parts['pass'] ?? ''),
        // Reverhost mewajibkan TLS untuk koneksi Postgres dari aplikasi.
        'sslmode'  => (string) ($query['sslmode'] ?? 'require'),
    ];
}

return [
    'host'     => Env::get('DB_HOST', 'localhost'),
    'port'     => Env::get('DB_PORT', '5432'),
    'dbname'   => Env::get('DB_NAME', 'sistem_reservasi_hotel'),
    'username' => Env::get('DB_USER', 'postgres'),
    'password' => Env::get('DB_PASS', 'admin'),
    'sslmode'  => Env::get('DB_SSLMODE', ''),
];
