<?php
namespace App\Controllers;

use App\Core\Database;
use PDO;
use PDOException;
use Exception;
use Throwable;
use DateTime;
use DateTimeImmutable;
use DateInterval;
use InvalidArgumentException;
use RuntimeException;

final class FotoProfilController extends BasePublicController
{
    /** Halaman lama: foto_profil.php */
    public function index(): void
    {
        extract($this->boot());

/**
 * Melayani foto profil milik staf yang sedang login (admin, resepsionis, karyawan).
 * Hanya foto milik sendiri yang dapat diakses; jika belum ada, kembali 404.
 */

$idStaf = (int) ($_SESSION['id_karyawan'] ?? 0);
$peranStaf = in_array($_SESSION['role'] ?? '', ['admin', 'manajer', 'resepsionis', 'receptionist', 'karyawan'], true);
session_write_close();

if ($idStaf <= 0 || !$peranStaf) {
    http_response_code(404);
    exit;
}

try {
    $path = hk_foto_path($pdo, $idStaf);
} catch (PDOException $ex) {
    error_log('[foto_profil.php] ' . $ex->getMessage());
    http_response_code(404);
    exit;
}

$berkas = hk_foto_berkas($path);
if ($berkas === '') {
    http_response_code(404);
    exit;
}

$etag = '"' . md5($path . '|' . filemtime($berkas)) . '"';
header('ETag: ' . $etag);
header('Cache-Control: private, no-cache');

if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}

$tipe = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
$ekstensi = strtolower(pathinfo($berkas, PATHINFO_EXTENSION));
header('Content-Type: ' . ($tipe[$ekstensi] ?? 'application/octet-stream'));
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($berkas));
readfile($berkas);

    }
}
