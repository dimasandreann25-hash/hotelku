<?php
namespace App\Controllers\Admin;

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

final class StatsController extends BaseAdminController
{
    /** Halaman lama: admin/stats.php */
    public function index(): void
    {
        extract($this->boot());

// Endpoint data grafik dashboard (JSON, hanya baca). Query tren disalin dari laporan.php.

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'forbidden']);
    exit;
}

$out = ['tren' => [], 'kamar' => [], 'reservasi' => []];

try {
    $sql = "
        WITH bulan AS (
            SELECT generate_series(
                date_trunc('month', CURRENT_DATE) - INTERVAL '5 months',
                date_trunc('month', CURRENT_DATE),
                INTERVAL '1 month'
            ) AS awal_bulan
        ),
        data_reservasi AS (
            SELECT date_trunc('month', tanggal_checkin) AS bulan, COUNT(*) AS jumlah
            FROM reservasi
            WHERE tanggal_checkin >= date_trunc('month', CURRENT_DATE) - INTERVAL '5 months'
            GROUP BY 1
        ),
        data_pendapatan AS (
            SELECT date_trunc('month', tanggal_reservasi) AS bulan, SUM(total_bayar) AS jumlah
            FROM transaksi
            WHERE tanggal_reservasi >= date_trunc('month', CURRENT_DATE) - INTERVAL '5 months'
              AND LOWER(TRIM(status_pembayaran)) = 'terverifikasi'
            GROUP BY 1
        )
        SELECT
            TO_CHAR(b.awal_bulan, 'Mon YYYY') AS nama_bulan,
            COALESCE(dr.jumlah, 0) AS jumlah_reservasi,
            COALESCE(dp.jumlah, 0) AS pendapatan
        FROM bulan b
        LEFT JOIN data_reservasi dr ON dr.bulan = b.awal_bulan
        LEFT JOIN data_pendapatan dp ON dp.bulan = b.awal_bulan
        ORDER BY b.awal_bulan
    ";
    foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $out['tren'][] = [
            'bulan'     => $r['nama_bulan'],
            'reservasi' => (int) $r['jumlah_reservasi'],
            'pendapatan' => (float) $r['pendapatan'],
        ];
    }
} catch (Throwable $e) {
}

// Komposisi status kamar
try {
    $rows = $pdo->query(
        "SELECT status_kamar AS label, COUNT(*) AS jumlah
         FROM kamar GROUP BY status_kamar ORDER BY status_kamar"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $out['kamar'][] = ['label' => (string) $r['label'], 'jumlah' => (int) $r['jumlah']];
    }
} catch (Throwable $e) {
}

// Komposisi status reservasi
try {
    $rows = $pdo->query(
        "SELECT status_reservasi AS label, COUNT(*) AS jumlah
         FROM reservasi GROUP BY status_reservasi ORDER BY status_reservasi"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $out['reservasi'][] = ['label' => (string) $r['label'], 'jumlah' => (int) $r['jumlah']];
    }
} catch (Throwable $e) {
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);

    }
}
