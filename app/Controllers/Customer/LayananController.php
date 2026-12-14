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

final class LayananController extends BaseCustomerController
{
    /** Halaman lama: customer/layanan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_layanan.php';

// ========================================
// 1. VALIDASI LOGIN
// ========================================

$namaPelanggan = $_SESSION['nama_pelanggan'] ?? 'Customer';

// ========================================
// 2. AMBIL DAFTAR LAYANAN DARI DATABASE
// ========================================
$layanan = [];
$errorLayanan = '';

try {
    $stmt = $pdo->query("SELECT * FROM layanan_service ORDER BY id_service ASC");
    $layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorLayanan = 'Data layanan belum dapat dimuat. Periksa struktur tabel layanan_service.';
}

$layananUnik = [];
$namaLayananTerlihat = [];
foreach ($layanan as $itemLayanan) {
    $namaData = trim((string) ($itemLayanan['nama_service'] ?? $itemLayanan['nama_layanan'] ?? ''));
    $namaKunci = strtolower(preg_replace('/\\s+/u', ' ', $namaData));
    $kunci = $namaKunci !== '' ? $namaKunci : 'id:' . (string) ($itemLayanan['id_service'] ?? $itemLayanan['id_layanan'] ?? count($layananUnik));
    if (isset($namaLayananTerlihat[$kunci])) {
        continue;
    }
    $namaLayananTerlihat[$kunci] = true;
    $layananUnik[] = $itemLayanan;
}
$layanan = $layananUnik;

// ========================================
// 3. DAFTAR IKON DAN DESKRIPSI
// ========================================
$infoLayanan = [
    'breakfast' => [
        'ikon' => 'bi-cup-hot',
        'deskripsi' => 'Nikmati sarapan untuk memulai hari dengan lebih menyenangkan.',
        'kategori' => 'Makanan & Minuman'
    ],
    'laundry' => [
        'ikon' => 'bi-basket',
        'deskripsi' => 'Layanan pencucian pakaian agar tetap bersih selama menginap.',
        'kategori' => 'Kebutuhan Pribadi'
    ],
    'extra bed' => [
        'ikon' => 'bi-moon-stars',
        'deskripsi' => 'Tambahan tempat tidur untuk kenyamanan selama menginap.',
        'kategori' => 'Fasilitas Kamar'
    ],
    'airport shuttle' => [
        'ikon' => 'bi-car-front',
        'deskripsi' => 'Layanan antar-jemput bandara untuk perjalanan yang lebih praktis.',
        'kategori' => 'Transportasi'
    ],
    'room service' => [
        'ikon' => 'bi-bell',
        'deskripsi' => 'Nikmati layanan tambahan langsung ke kamar.',
        'kategori' => 'Layanan Kamar'
    ]
];



$hk_ctx = hk_context($pdo, (int) $_SESSION['id_pelanggan']);

$reservasiLayanan = [];
$pesananLayanan = [];
try {
    $st = $pdo->prepare("
        SELECT r.id_reservasi, r.tanggal_checkin, r.tanggal_checkout,
               COALESCE(NULLIF(STRING_AGG(DISTINCT tk.nama_tipe, ', '), ''), 'Kamar') AS nama_tipe
        FROM reservasi r
        LEFT JOIN detail_reservasi dr ON dr.id_reservasi = r.id_reservasi
        LEFT JOIN kamar k ON k.id_kamar = dr.id_kamar
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = k.id_tipe_kamar
        WHERE r.id_pelanggan = :p
          AND LOWER(TRIM(COALESCE(r.status_reservasi, ''))) IN ('dikonfirmasi', 'check-in')
          AND r.tanggal_checkout >= CURRENT_DATE
        GROUP BY r.id_reservasi, r.tanggal_checkin, r.tanggal_checkout
        ORDER BY r.tanggal_checkin ASC
    ");
    $st->execute(['p' => (int) $_SESSION['id_pelanggan']]);
    $reservasiLayanan = $st->fetchAll(PDO::FETCH_ASSOC);

    $st = $pdo->prepare("
        SELECT ds.id_detail_service, ds.id_reservasi, ds.jumlah, ds.subtotal, ls.nama_service
        FROM detail_service ds
        JOIN reservasi r ON r.id_reservasi = ds.id_reservasi
        LEFT JOIN layanan_service ls ON ls.id_service = ds.id_service
        WHERE r.id_pelanggan = :p
        ORDER BY ds.id_detail_service DESC
        LIMIT 20
    ");
    $st->execute(['p' => (int) $_SESSION['id_pelanggan']]);
    $pesananLayanan = $st->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Layanan pelanggan: ' . $ex->getMessage());
}
$token_layanan = hk_csrf();

        $this->view('customer/layanan', get_defined_vars());
    }

    /** Halaman lama: customer/proses_layanan.php */
    public function proses(): void
    {
        extract($this->boot());

/**
 * Memesan layanan tambahan (use case: Memesan Layanan Tambahan).
 * Pesanan dicatat di detail_service. Tagihan (invoice) diperbarui oleh staf
 * saat proses check-out, sehingga tidak terhitung dua kali.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/layanan');
}

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$token = $_POST['csrf_token'] ?? '';
$tokenSesi = hk_csrf_token();
if (!is_string($token) || $token === '' || $tokenSesi === '' || !hash_equals($tokenSesi, $token)) {
    hk_flash_set('bad', 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    $this->redirect('customer/layanan');
}

$idReservasi = filter_input(INPUT_POST, 'id_reservasi', FILTER_VALIDATE_INT);
$idService = filter_input(INPUT_POST, 'id_service', FILTER_VALIDATE_INT);
$jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);

try {
    if (!$idReservasi || !$idService || !$jumlah || $jumlah < 1 || $jumlah > 20) {
        throw new RuntimeException('Data pesanan belum lengkap. Pilih reservasi dan jumlah 1 sampai 20.');
    }

    $pdo->beginTransaction();

    $st = $pdo->prepare('SELECT status_reservasi, tanggal_checkout FROM reservasi WHERE id_reservasi = :r AND id_pelanggan = :p FOR UPDATE');
    $st->execute(['r' => $idReservasi, 'p' => $idPelanggan]);
    $reservasi = $st->fetch(PDO::FETCH_ASSOC);
    if (!$reservasi) {
        throw new RuntimeException('Reservasi tidak ditemukan pada akunmu.');
    }
    $status = strtolower(trim((string) $reservasi['status_reservasi']));
    if (!in_array($status, ['dikonfirmasi', 'check-in'], true) || $reservasi['tanggal_checkout'] < date('Y-m-d')) {
        throw new RuntimeException('Layanan hanya dapat dipesan untuk reservasi yang sudah dikonfirmasi dan belum selesai.');
    }

    $st = $pdo->prepare('SELECT nama_service, harga_service FROM layanan_service WHERE id_service = :s');
    $st->execute(['s' => $idService]);
    $layanan = $st->fetch(PDO::FETCH_ASSOC);
    if (!$layanan) {
        throw new RuntimeException('Layanan tidak ditemukan.');
    }
    $subtotal = (float) $layanan['harga_service'] * $jumlah;

    $ins = $pdo->prepare('INSERT INTO detail_service (id_reservasi, id_service, jumlah, subtotal) VALUES (:r, :s, :j, :t)');
    $ins->execute(['r' => $idReservasi, 's' => $idService, 'j' => $jumlah, 't' => $subtotal]);

    $notif = $pdo->prepare('INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, :k, FALSE, NULL)');
    $notif->execute([
        'p' => $idPelanggan,
        'j' => 'Layanan Tambahan Dipesan',
        'm' => $jumlah . 'x ' . $layanan['nama_service'] . ' untuk reservasi #' . $idReservasi . ' sudah kami terima. Biaya akan masuk ke tagihanmu saat check-out.',
        'k' => 'reservasi',
    ]);

    $pdo->commit();
    hk_flash_set('ok', $jumlah . 'x ' . $layanan['nama_service'] . ' berhasil dipesan. Biayanya akan masuk ke tagihanmu saat check-out.');
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    if ($ex instanceof RuntimeException) {
        hk_flash_set('bad', $ex->getMessage());
    } else {
        error_log('Pesan layanan gagal: ' . $ex->getMessage());
        hk_flash_set('bad', 'Pesanan belum berhasil disimpan karena kesalahan sistem. Silakan coba lagi.');
    }
}
$this->redirect('customer/layanan#pesananku');

    }
}
