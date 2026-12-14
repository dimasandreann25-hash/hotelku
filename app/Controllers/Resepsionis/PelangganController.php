<?php
namespace App\Controllers\Resepsionis;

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

final class PelangganController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/pelanggan.php */
    public function index(): void
    {
        extract($this->boot());

$kataKunci = trim($_GET['q'] ?? '');
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$perHalaman = 10;
$offset = ($halaman - 1) * $perHalaman;
$pelanggan = [];
$totalHasil = 0;
$totalHalaman = 1;
$totalPelanggan = 0;
$pelangganBulanIni = 0;
$pesanError = '';

try {
    $stat = $pdo->query("
        SELECT
            COUNT(*) AS total,
            COUNT(*) FILTER (
                WHERE tanggal_daftar >= date_trunc('month', CURRENT_DATE)::date
            ) AS bulan_ini
        FROM pelanggan
    ")->fetch(PDO::FETCH_ASSOC);
    $totalPelanggan = (int) ($stat['total'] ?? 0);
    $pelangganBulanIni = (int) ($stat['bulan_ini'] ?? 0);

    $whereSql = '';
    $params = [];
    if ($kataKunci !== '') {
        $whereSql = "WHERE nama_pelanggan ILIKE :nama
            OR email ILIKE :email
            OR no_telepon ILIKE :telepon";
        $term = '%' . $kataKunci . '%';
        $params = [':nama' => $term, ':email' => $term, ':telepon' => $term];
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM pelanggan $whereSql");
    $countStmt->execute($params);
    $totalHasil = (int) $countStmt->fetchColumn();
    $totalHalaman = max(1, (int) ceil($totalHasil / $perHalaman));
    $halaman = min($halaman, $totalHalaman);
    $offset = ($halaman - 1) * $perHalaman;

    $stmt = $pdo->prepare("SELECT
            id_pelanggan,
            nama_pelanggan,
            email,
            no_telepon,
            tanggal_daftar
        FROM pelanggan
        $whereSql
        ORDER BY id_pelanggan ASC
        LIMIT :batas OFFSET :offset");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':batas', $perHalaman, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $pelanggan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Halaman pelanggan resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data pelanggan belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$urlHalaman = static function ($nomor) use ($kataKunci) {
    return '?' . http_build_query(['q' => $kataKunci, 'halaman' => $nomor]);
};

        $this->view('resepsionis/pelanggan', get_defined_vars());
    }
}
