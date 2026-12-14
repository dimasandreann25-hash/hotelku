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

final class DetailReservasiController extends BaseCustomerController
{
    /** Halaman lama: customer/detail_reservasi.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_detail_reservasi.php';

$id_tipe = filter_input(INPUT_GET, 'tipe', FILTER_VALIDATE_INT);
$checkin = $_GET['checkin'] ?? '';
$checkout = $_GET['checkout'] ?? '';
$tamu = filter_input(INPUT_GET, 'tamu', FILTER_VALIDATE_INT) ?: 1;



if (
    !$id_tipe ||
    !tanggalValid($checkin) ||
    !tanggalValid($checkout) ||
    $checkin < date('Y-m-d') ||
    $checkout <= $checkin
) {
    exit('Data kamar atau tanggal menginap tidak valid.');
}

try {
    $stmt = $pdo->prepare("
        SELECT
            id_tipe_kamar,
            nama_tipe,
            kapasitas,
            harga_permalam,
            deskripsi
        FROM tipe_kamar
        WHERE id_tipe_kamar = :id_tipe
    ");

    $stmt->execute(['id_tipe' => $id_tipe]);
    $tipe = $stmt->fetch();

    if (!$tipe) {
        exit('Tipe kamar tidak ditemukan.');
    }

    if ($tamu < 1 || $tamu > (int) $tipe['kapasitas']) {
        exit('Jumlah tamu melebihi kapasitas tipe kamar.');
    }

    $tanggalMasuk = new DateTime($checkin);
    $tanggalKeluar = new DateTime($checkout);
    $malam = (int) $tanggalMasuk->diff($tanggalKeluar)->days;

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM kamar k
        WHERE k.id_tipe_kamar = :id_tipe
          AND LOWER(TRIM(COALESCE(k.status_kamar, ''))) = 'tersedia'
          AND NOT EXISTS (
              SELECT 1
              FROM detail_reservasi dr
              JOIN reservasi r
                ON r.id_reservasi = dr.id_reservasi
              WHERE dr.id_kamar = k.id_kamar
                AND LOWER(TRIM(COALESCE(r.status_reservasi, '')))
                    IN ('menunggu konfirmasi', 'dikonfirmasi', 'check-in')
                AND r.tanggal_checkin < CAST(:checkout AS DATE)
                AND r.tanggal_checkout > CAST(:checkin AS DATE)
          )
    ");

    $stmt->execute([
        'id_tipe' => $id_tipe,
        'checkout' => $checkout,
        'checkin' => $checkin
    ]);

    $kamarTersedia = (int) $stmt->fetchColumn();

    $total = (float) $tipe['harga_permalam'] * $malam;
} catch (PDOException $exception) {
    error_log('Detail reservasi: ' . $exception->getMessage());
    exit('Terjadi kesalahan saat memuat detail kamar.');
}

$nama = $_SESSION['nama_pelanggan'] ?? $_SESSION['nama'] ?? 'Pelanggan';

// ========================================
// ========================================
$prefill = [
    'nama_tamu' => $nama,
    'no_telepon' => '',
    'email_tamu' => '',
];

try {
    $stmt = $pdo->prepare('SELECT nama_pelanggan, email, no_telepon FROM pelanggan WHERE id_pelanggan = :id');
    $stmt->execute(['id' => (int) $_SESSION['id_pelanggan']]);
    $profil = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profil) {
        $prefill['nama_tamu'] = (string) ($profil['nama_pelanggan'] ?? $nama);
        $prefill['no_telepon'] = (string) ($profil['no_telepon'] ?? '');
        $prefill['email_tamu'] = (string) ($profil['email'] ?? '');
    }
} catch (PDOException $exception) {
    error_log('Detail reservasi (profil): ' . $exception->getMessage());
}

$errorTamu = (string) ($_SESSION['error_tamu'] ?? '');
$oldTamu = is_array($_SESSION['old_tamu'] ?? null) ? $_SESSION['old_tamu'] : [];
unset($_SESSION['error_tamu'], $_SESSION['old_tamu']);



$oldTambahan = (isset($oldTamu['tamu_tambahan']) && is_array($oldTamu['tamu_tambahan']))
    ? array_values($oldTamu['tamu_tambahan'])
    : [];
$jenisIdentitasTerpilih = is_string($oldTamu['jenis_identitas'] ?? null)
    ? $oldTamu['jenis_identitas']
    : 'KTP';
$hk_ctx = hk_context($pdo, (int) $_SESSION['id_pelanggan']);

        $this->view('customer/detail_reservasi', get_defined_vars());
    }
}
