<?php
namespace App\Controllers\Customer;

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

final class BayarController extends BaseCustomerController
{
    /** Halaman lama: customer/bayar.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_bayar.php';

// ========================================
// 1. VALIDASI LOGIN
// ========================================


$idPelanggan = (int) $_SESSION['id_pelanggan'];
$idReservasi = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idReservasi || $idReservasi < 1) {
    http_response_code(400);
    exit('ID reservasi tidak valid.');
}

// ========================================
// 2. AMBIL INVOICE MILIK PELANGGAN
// ========================================

$sql = "
    SELECT
        r.id_reservasi,
        r.tanggal_checkin,
        r.tanggal_checkout,
        r.status_reservasi,
        r.lama_menginap,
        tk.nama_tipe,
        i.id_invoice,
        i.total_kamar,
        i.total_service,
        i.total_tagihan
    FROM reservasi r
    JOIN tipe_kamar tk
        ON tk.id_tipe_kamar = r.id_tipe_kamar
    JOIN invoice i
        ON i.id_reservasi = r.id_reservasi
    WHERE r.id_reservasi = :id_reservasi
      AND r.id_pelanggan = :id_pelanggan
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id_reservasi' => $idReservasi,
    ':id_pelanggan' => $idPelanggan
]);

$reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservasi) {
    http_response_code(404);
    exit('Invoice tidak ditemukan atau bukan milik akun kamu.');
}

// ========================================
// 3. PERIKSA TRANSAKSI TERAKHIR
// ========================================

$stmtTransaksi = $pdo->prepare("
    SELECT
        id_transaksi,
        metode_pembayaran,
        total_bayar,
        status_pembayaran,
        bukti_pembayaran
    FROM transaksi
    WHERE id_reservasi = :id_reservasi
    ORDER BY id_transaksi DESC
    LIMIT 1
");

$stmtTransaksi->execute([
    ':id_reservasi' => $idReservasi
]);

$transaksi = $stmtTransaksi->fetch(PDO::FETCH_ASSOC);

$statusPembayaran = strtolower(
    trim($transaksi['status_pembayaran'] ?? '')
);

if (in_array($statusPembayaran, ['terverifikasi', 'lunas'], true)) {
    hk_pesan_key_set('lunas');
    $this->redirect('customer/pembayaran');
}

if ($statusPembayaran === 'menunggu verifikasi') {
    hk_pesan_key_set('menunggu');
    $this->redirect('customer/pembayaran');
}

// ========================================
// 4. HELPER
// ========================================





$namaMetode = $transaksi['metode_pembayaran'] ?? '';
$hk_ctx = hk_context($pdo, $idPelanggan);

        $this->view('customer/bayar', get_defined_vars());
    }
}
