<?php
namespace App\Core;

use PDO;
use PDOException;

/** Satu-satunya titik koneksi PostgreSQL (PDO) untuk seluruh aplikasi. */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $c = require BASE_PATH . '/config/database.php';
            try {
                $dsn = "pgsql:host={$c['host']};port={$c['port']};dbname={$c['dbname']}";
                if (!empty($c['sslmode'])) {
                    $dsn .= ";sslmode={$c['sslmode']}";
                }
                self::$pdo = new PDO(
                    $dsn,
                    $c['username'],
                    $c['password'],
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                // Kirim ke handler log SAPI agar pesan koneksi tampak di log container.
                error_log('Koneksi database gagal: ' . $e->getMessage(), 4);
                http_response_code(500);
                exit('Koneksi database gagal. Periksa pengaturan database PostgreSQL.');
            }
        }
        return self::$pdo;
    }
}
