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

final class PembayaranController extends BaseCustomerController
{
    /** Halaman lama: customer/pembayaran.php */
    public function index(): void
    {
        extract($this->boot());

// ========================================
// 1. VALIDASI LOGIN
// ========================================

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$namaPelanggan = $_SESSION['nama_pelanggan'] ?? 'Customer';

// ========================================
// 2. HELPER
// ========================================
// ========================================
// 3. AMBIL DATA PEMBAYARAN
// ========================================
$sql = "
    SELECT
        r.id_reservasi,
        r.tanggal_checkin,
        r.tanggal_checkout,
        r.status_reservasi,
        i.id_invoice,
        i.tanggal_invoice,
        i.total_kamar,
        i.total_service,
        i.total_tagihan,
        t.id_transaksi,
        t.tanggal_reservasi,
        t.metode_pembayaran,
        t.total_bayar,
        t.status_pembayaran
    FROM reservasi r
    LEFT JOIN invoice i
        ON i.id_reservasi = r.id_reservasi
    LEFT JOIN transaksi t
        ON t.id_reservasi = r.id_reservasi
    WHERE r.id_pelanggan = :id_pelanggan
    ORDER BY r.id_reservasi DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id_pelanggan' => $idPelanggan]);
$pembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 4. HITUNG RINGKASAN
// ========================================
$totalTagihan = 0;
$totalDibayar = 0;
$menungguVerifikasi = 0;
$belumBayar = 0;

foreach ($pembayaran as $item) {
    $tagihan = (float) ($item['total_tagihan'] ?? 0);
    $bayar = (float) ($item['total_bayar'] ?? 0);
    $status = strtolower(trim($item['status_pembayaran'] ?? ''));

    $totalTagihan += $tagihan;

    if (in_array($status, ['terverifikasi', 'lunas'])) {
        $totalDibayar += $bayar;
    }

    if ($status === 'menunggu verifikasi') {
        $menungguVerifikasi++;
    }

    if (
        empty($item['id_transaksi']) ||
        in_array($status, ['', 'belum bayar', 'belum dibayar'])
    ) {
        $belumBayar++;
    }
}

$hk_ctx = hk_context($pdo, $idPelanggan);
$pesanBayar = hk_pesan_key_take();
if ($pesanBayar === null) {
    $pesanBayar = '';
}

$jumlahBiayaTerbuka = 0;
$totalBiayaTerbuka = 0.0;

try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS jumlah, COALESCE(SUM(b.jumlah), 0) AS total
        FROM biaya_tambahan b
        JOIN reservasi r ON r.id_reservasi = b.id_reservasi
        WHERE r.id_pelanggan = :id_pelanggan
          AND b.status IN ('Belum Dibayar', 'Ditolak')
    ");
    $stmt->execute(['id_pelanggan' => $idPelanggan]);
    $ringkasBiaya = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ringkasBiaya) {
        $jumlahBiayaTerbuka = (int) $ringkasBiaya['jumlah'];
        $totalBiayaTerbuka = (float) $ringkasBiaya['total'];
    }
} catch (PDOException $ex) {
    error_log('Pembayaran (biaya tambahan): ' . $ex->getMessage());
}

        $this->view('customer/pembayaran', get_defined_vars());
    }

    /** Halaman lama: customer/proses_pembayaran.php */
    public function proses(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_proses_pembayaran.php';

// ========================================
// 1. VALIDASI LOGIN DAN REQUEST
// ========================================


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/pembayaran');
}

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$idReservasi = filter_input(INPUT_POST, 'id_reservasi', FILTER_VALIDATE_INT);
$metode = $_POST['metode_pembayaran'] ?? '';



if (!hk_csrf_valid($_POST['csrf_token'] ?? '')) {
    gagalPembayaran('Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.', $idReservasi);
}

if (
    !$idReservasi ||
    $idReservasi < 1 ||
    !\App\Models\MetodePembayaran::sahUntukPelanggan((string) $metode)
) {
    gagalPembayaran('Data pembayaran tidak valid.', $idReservasi);
}

// ========================================
// 2. VALIDASI FILE
// ========================================

if (
    !isset($_FILES['bukti_pembayaran']) ||
    $_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK
) {
    gagalPembayaran('Bukti pembayaran wajib diunggah.', $idReservasi);
}

$file = $_FILES['bukti_pembayaran'];

if ($file['size'] > 2 * 1024 * 1024) {
    gagalPembayaran('Ukuran file maksimal 2 MB.', $idReservasi);
}

$finfo = new \finfo(\FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$tipeDiizinkan = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($tipeDiizinkan[$mime])) {
    gagalPembayaran(
        'Format file harus JPG, PNG, atau WEBP.',
        $idReservasi
    );
}

if (@getimagesize($file['tmp_name']) === false) {
    gagalPembayaran('File yang diunggah bukan gambar yang valid.', $idReservasi);
}

// ========================================
// 3. PERIKSA KEPEMILIKAN DAN TAGIHAN
// ========================================

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT
            r.id_reservasi,
            r.status_reservasi,
            i.id_invoice,
            i.total_tagihan
        FROM reservasi r
        JOIN invoice i
            ON i.id_reservasi = r.id_reservasi
        WHERE r.id_reservasi = :id_reservasi
          AND r.id_pelanggan = :id_pelanggan
        FOR UPDATE OF r
    ");

    $stmt->execute([
        ':id_reservasi' => $idReservasi,
        ':id_pelanggan' => $idPelanggan
    ]);

    $reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservasi) {
        $pdo->rollBack();
        gagalPembayaran(
            'Reservasi atau invoice tidak ditemukan.',
            $idReservasi
        );
    }

    $totalTagihan = (float) $reservasi['total_tagihan'];

    if ($totalTagihan <= 0) {
        $pdo->rollBack();
        gagalPembayaran(
            'Total tagihan tidak valid.',
            $idReservasi
        );
    }

    $stmt = $pdo->prepare("
        SELECT id_transaksi, status_pembayaran
        FROM transaksi
        WHERE id_reservasi = :id_reservasi
        ORDER BY id_transaksi DESC
        LIMIT 1
        FOR UPDATE
    ");

    $stmt->execute([
        ':id_reservasi' => $idReservasi
    ]);

    $transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

    $statusLama = strtolower(
        trim($transaksi['status_pembayaran'] ?? '')
    );

    if (in_array($statusLama, ['terverifikasi', 'lunas'], true)) {
        $pdo->rollBack();
        gagalPembayaran(
            'Pembayaran reservasi ini sudah terverifikasi.',
            $idReservasi
        );
    }

    if ($statusLama === 'menunggu verifikasi') {
        $pdo->rollBack();
        gagalPembayaran(
            'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.',
            $idReservasi
        );
    }

    // ========================================
    // 4. SIAPKAN FOLDER UPLOAD
    // ========================================

    $folderUpload = PUBLIC_PATH . '/uploads/bukti_pembayaran';

    if (
        !is_dir($folderUpload) &&
        !mkdir($folderUpload, 0750, true) &&
        !is_dir($folderUpload)
    ) {
        throw new RuntimeException(
            'Folder bukti pembayaran tidak dapat dibuat.'
        );
    }

    $namaFile = bin2hex(random_bytes(16))
        . '.'
        . $tipeDiizinkan[$mime];

    $lokasiFile = $folderUpload . '/' . $namaFile;

    $pathDatabase = 'uploads/bukti_pembayaran/' . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $lokasiFile)) {
        throw new RuntimeException(
            'File bukti pembayaran gagal disimpan.'
        );
    }

    // ========================================
    // 5. SIMPAN TRANSAKSI
    // ========================================

    if ($transaksi) {
        $stmt = $pdo->prepare("
            UPDATE transaksi
            SET
                tanggal_reservasi = CURRENT_DATE,
                metode_pembayaran = :metode,
                total_bayar = :total,
                status_pembayaran = 'Menunggu Verifikasi',
                bukti_pembayaran = :bukti,
                waktu_pembayaran = CURRENT_TIMESTAMP,
                catatan_verifikasi = NULL
            WHERE id_transaksi = :id_transaksi
        ");

        $stmt->execute([
            ':metode' => $metode,
            ':total' => $totalTagihan,
            ':bukti' => $pathDatabase,
            ':id_transaksi' => $transaksi['id_transaksi']
        ]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO transaksi (
                id_reservasi,
                tanggal_reservasi,
                metode_pembayaran,
                total_bayar,
                status_pembayaran,
                bukti_pembayaran,
                waktu_pembayaran,
                catatan_verifikasi
            )
            VALUES (
                :id_reservasi,
                CURRENT_DATE,
                :metode,
                :total,
                'Menunggu Verifikasi',
                :bukti,
                CURRENT_TIMESTAMP,
                NULL
            )
        ");

        $stmt->execute([
            ':id_reservasi' => $idReservasi,
            ':metode' => $metode,
            ':total' => $totalTagihan,
            ':bukti' => $pathDatabase
        ]);
    }

    $pdo->commit();

    hk_pesan_key_set('terkirim');
    $this->redirect('customer/pembayaran');

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (isset($lokasiFile) && is_file($lokasiFile)) {
        unlink($lokasiFile);
    }

    error_log('Proses pembayaran gagal: ' . $e->getMessage());

    gagalPembayaran(
        'Pembayaran gagal diproses. Periksa konfigurasi server atau coba kembali.',
        $idReservasi
    );
}

    }
}
