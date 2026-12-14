<?php
namespace App\Controllers\Karyawan;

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

final class PantauanOperasionalController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/pantauan_operasional.php */
    public function index(): void
    {
        extract($this->boot());

$kataKunci = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$perHalaman = 10;
$offset = ($halaman - 1) * $perHalaman;
$kamar = [];
$denah = [];
$daftarStatus = [];
$totalHasil = 0;
$totalHalaman = 1;
$statistik = ['total' => 0, 'tersedia' => 0, 'terisi' => 0, 'perawatan' => 0];
$pesanError = '';

try {
    $stat = $pdo->query("
        SELECT
            COUNT(*) AS total,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'tersedia') AS tersedia,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'terisi') AS terisi,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'perawatan') AS perawatan
        FROM kamar
    ")->fetch(PDO::FETCH_ASSOC);
    if ($stat) {
        foreach ($statistik as $key => $value) {
            $statistik[$key] = (int) ($stat[$key] ?? 0);
        }
    }

    $daftarStatus = $pdo->query("
        SELECT DISTINCT TRIM(status_kamar) AS status_kamar
        FROM kamar
        WHERE status_kamar IS NOT NULL AND TRIM(status_kamar) <> ''
        ORDER BY TRIM(status_kamar) ASC
    ")->fetchAll(PDO::FETCH_COLUMN);

    // Denah kamar per lantai
    $semua = $pdo->query("
        SELECT k.nomor_kamar, k.lantai, k.status_kamar, tk.nama_tipe
        FROM kamar k
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
        ORDER BY k.lantai ASC, k.nomor_kamar ASC
        LIMIT 400
    ")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($semua as $s) {
        $denah[(string) ($s['lantai'] ?? '-')][] = $s;
    }

    $where = [];
    $params = [];
    if ($kataKunci !== '') {
        $where[] = "(
            k.nomor_kamar ILIKE :nomor
            OR CAST(k.lantai AS TEXT) ILIKE :lantai
            OR tk.nama_tipe ILIKE :tipe
        )";
        $cari = '%' . $kataKunci . '%';
        $params[':nomor'] = $cari;
        $params[':lantai'] = $cari;
        $params[':tipe'] = $cari;
    }
    if ($statusFilter !== '') {
        $where[] = 'TRIM(k.status_kamar) = :status';
        $params[':status'] = $statusFilter;
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $fromSql = "FROM kamar k LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar $whereSql";

    $countStmt = $pdo->prepare("SELECT COUNT(*) $fromSql");
    $countStmt->execute($params);
    $totalHasil = (int) $countStmt->fetchColumn();
    $totalHalaman = max(1, (int) ceil($totalHasil / $perHalaman));
    $halaman = min($halaman, $totalHalaman);
    $offset = ($halaman - 1) * $perHalaman;

    $stmt = $pdo->prepare("SELECT
            k.id_kamar,
            k.nomor_kamar,
            k.lantai,
            k.status_kamar,
            tk.nama_tipe,
            tk.kapasitas
        $fromSql
        ORDER BY k.id_kamar ASC
        LIMIT :batas OFFSET :offset");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':batas', $perHalaman, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $kamar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Halaman kamar resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data kamar belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$queryHalaman = ['q' => $kataKunci, 'status' => $statusFilter];
$urlHalaman = static function ($nomor) use ($queryHalaman) {
    return '?' . http_build_query($queryHalaman + ['halaman' => $nomor]);
};

        $this->view('karyawan/pantauan_operasional', get_defined_vars());
    }

    /** Halaman lama: karyawan/kesiapan_fasilitas.php */
    public function kesiapan(): void
    {
        extract($this->boot());

// Halaman lama digabung ke Pantauan Kamar. Alihkan agar tautan lama tetap berfungsi.
$this->redirect('karyawan/pantauan_operasional', 301);

    }
}
