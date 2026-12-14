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

final class DashboardController extends BaseAdminController
{
    /** Halaman lama: admin/dashboard.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_dashboard.php';

// ========================================
// 1. CEK LOGIN ADMIN
// ========================================


$namaAdmin = $_SESSION['nama'] ?? 'Administrator';


// ========================================
// 2. FUNGSI HELPER
// ========================================








// ========================================
// 3. STATISTIK DASHBOARD
// ========================================

$totalKamar = hitungData(
    $pdo,
    "SELECT COUNT(*) FROM kamar"
);

$totalPelanggan = hitungData(
    $pdo,
    "SELECT COUNT(*) FROM pelanggan"
);

$totalReservasi = hitungData(
    $pdo,
    "SELECT COUNT(*) FROM reservasi"
);

$totalPembayaran = hitungData(
    $pdo,
    "SELECT COUNT(*)
     FROM transaksi
     WHERE LOWER(TRIM(status_pembayaran))
     = 'menunggu verifikasi'"
);


// ========================================
// 4. RESERVASI TERBARU
// ========================================

$resultReservasi = false;

try {

    $queryReservasi = "
        SELECT
            r.id_reservasi,
            p.nama_pelanggan,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.status_reservasi
        FROM reservasi r
        LEFT JOIN pelanggan p
            ON r.id_pelanggan = p.id_pelanggan
        ORDER BY r.id_reservasi DESC
        LIMIT 5
    ";

    $resultReservasi = $pdo
        ->query($queryReservasi)
        ->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $resultReservasi = false;

}


// ========================================
// 5. PEMBAYARAN MENUNGGU VERIFIKASI
// ========================================

$resultPembayaran = false;

try {

    $queryPembayaran = "
        SELECT
            id_reservasi,
            metode_pembayaran,
            total_bayar,
            status_pembayaran
        FROM transaksi
        WHERE LOWER(TRIM(status_pembayaran))
        = 'menunggu verifikasi'
        ORDER BY id_reservasi DESC
        LIMIT 5
    ";

    $resultPembayaran = $pdo
        ->query($queryPembayaran)
        ->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $resultPembayaran = false;

}


// ========================================
// 6. TANGGAL DAN SAPAAN
// ========================================


$tanggalHariIni = date('d F Y');

$jam = (int) date('H');

if ($jam >= 5 && $jam < 11) {
    $sapaan = 'Selamat Pagi';
} elseif ($jam >= 11 && $jam < 15) {
    $sapaan = 'Selamat Siang';
} elseif ($jam >= 15 && $jam < 18) {
    $sapaan = 'Selamat Sore';
} else {
    $sapaan = 'Selamat Malam';
}

        $this->view('admin/dashboard', get_defined_vars());
    }
}
