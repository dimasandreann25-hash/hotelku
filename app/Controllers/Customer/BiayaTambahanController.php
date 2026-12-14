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

final class BiayaTambahanController extends BaseCustomerController
{
    /** Halaman lama: customer/biaya_tambahan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_biaya_tambahan.php';

/**
 * Biaya Tambahan pelanggan.
 * Use case: Membayar Biaya Tambahan (extend dari Mengajukan Check-out).
 * Biaya dibuat otomatis (keterlambatan check-out) atau diinput resepsionis/admin.
 */


$idPelanggan = (int) $_SESSION['id_pelanggan'];
$hk_ctx = hk_context($pdo, $idPelanggan);
$token = hk_csrf();

$daftar = [];
$error = '';
$totalBelumBayar = 0.0;
$jumlahBelumBayar = 0;
$jumlahMenunggu = 0;
$totalLunas = 0.0;

try {
    $stmt = $pdo->prepare("
        SELECT
            b.id_biaya,
            b.id_reservasi,
            b.jenis,
            b.keterangan,
            b.jumlah,
            b.status,
            b.metode_pembayaran,
            b.catatan_verifikasi,
            b.tanggal_dibuat,
            tk.nama_tipe
        FROM biaya_tambahan b
        JOIN reservasi r
            ON r.id_reservasi = b.id_reservasi
        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar
        WHERE r.id_pelanggan = :id_pelanggan
        ORDER BY
            CASE WHEN b.status IN ('Belum Dibayar', 'Ditolak') THEN 0 ELSE 1 END,
            b.id_biaya DESC
    ");
    $stmt->execute(['id_pelanggan' => $idPelanggan]);
    $daftar = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($daftar as $item) {
        $statusLow = strtolower(trim((string) $item['status']));
        $jumlah = (float) $item['jumlah'];

        if (in_array($statusLow, ['belum dibayar', 'ditolak'], true)) {
            $totalBelumBayar += $jumlah;
            $jumlahBelumBayar++;
        } elseif ($statusLow === 'menunggu verifikasi') {
            $jumlahMenunggu++;
        } elseif ($statusLow === 'lunas') {
            $totalLunas += $jumlah;
        }
    }
} catch (PDOException $ex) {
    error_log('Biaya tambahan gagal dimuat: ' . $ex->getMessage());
    $error = 'Biaya tambahan belum dapat dimuat. Pastikan tabel biaya_tambahan sudah dibuat (database/tambahan_usecase_pelanggan.sql).';
}

        $this->view('customer/biaya_tambahan', get_defined_vars());
    }

    /** Halaman lama: customer/proses_biaya_tambahan.php */
    public function proses(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_proses_biaya_tambahan.php';

/**
 * Memproses pembayaran biaya tambahan (use case: Membayar Biaya Tambahan).
 * Pelanggan mengunggah bukti; status berubah menjadi "Menunggu Verifikasi"
 * lalu diverifikasi admin/resepsionis.
 */

// ========================================
// 1. VALIDASI LOGIN, METODE, DAN CSRF
// ========================================


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/biaya_tambahan');
}



$idPelanggan = (int) $_SESSION['id_pelanggan'];

$token = $_POST['csrf_token'] ?? '';
$tokenSesi = hk_csrf_token();

if (
    !is_string($token) ||
    $token === '' ||
    $tokenSesi === '' ||
    !hash_equals($tokenSesi, $token)
) {
    gagalBiaya('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
}

$idBiaya = filter_input(INPUT_POST, 'id_biaya', FILTER_VALIDATE_INT);
$metode = $_POST['metode_pembayaran'] ?? '';

if (
    !$idBiaya ||
    $idBiaya < 1 ||
    !\App\Models\MetodePembayaran::sahUntukPelanggan((string) $metode)
) {
    gagalBiaya('Data pembayaran tidak valid.');
}

// ========================================
// 2. VALIDASI FILE BUKTI
// ========================================

if (
    !isset($_FILES['bukti_pembayaran']) ||
    $_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK
) {
    gagalBiaya('Bukti pembayaran wajib diunggah.');
}

$file = $_FILES['bukti_pembayaran'];

if ($file['size'] > 2 * 1024 * 1024) {
    gagalBiaya('Ukuran file maksimal 2 MB.');
}

$finfo = new \finfo(\FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$tipeDiizinkan = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

if (!isset($tipeDiizinkan[$mime])) {
    gagalBiaya('Format file harus JPG, PNG, atau WEBP.');
}

if (@getimagesize($file['tmp_name']) === false) {
    gagalBiaya('File yang diunggah bukan gambar yang valid.');
}

// ========================================
// 3. PERIKSA KEPEMILIKAN DAN STATUS BIAYA
// ========================================

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT b.id_biaya, b.id_reservasi, b.jenis, b.jumlah, b.status
        FROM biaya_tambahan b
        JOIN reservasi r
            ON r.id_reservasi = b.id_reservasi
        WHERE b.id_biaya = :id_biaya
          AND r.id_pelanggan = :id_pelanggan
        FOR UPDATE OF b
    ");
    $stmt->execute([
        ':id_biaya' => $idBiaya,
        ':id_pelanggan' => $idPelanggan,
    ]);
    $biaya = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$biaya) {
        $pdo->rollBack();
        gagalBiaya('Biaya tambahan tidak ditemukan pada akunmu.');
    }

    $statusLama = strtolower(trim((string) $biaya['status']));

    if ($statusLama === 'lunas') {
        $pdo->rollBack();
        gagalBiaya('Biaya tambahan ini sudah lunas.');
    }

    if ($statusLama === 'menunggu verifikasi') {
        $pdo->rollBack();
        gagalBiaya('Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi.');
    }

    // ========================================
    // 4. SIMPAN FILE BUKTI
    // ========================================

    $folderUpload = PUBLIC_PATH . '/uploads/bukti_biaya_tambahan';

    if (
        !is_dir($folderUpload) &&
        !mkdir($folderUpload, 0750, true) &&
        !is_dir($folderUpload)
    ) {
        throw new RuntimeException('Folder bukti pembayaran tidak dapat dibuat.');
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeDiizinkan[$mime];
    $lokasiFile = $folderUpload . '/' . $namaFile;
    $pathDatabase = 'uploads/bukti_biaya_tambahan/' . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $lokasiFile)) {
        throw new RuntimeException('File bukti pembayaran gagal disimpan.');
    }

    // ========================================
    // 5. UPDATE STATUS DAN NOTIFIKASI
    // ========================================

    $stmt = $pdo->prepare("
        UPDATE biaya_tambahan
        SET
            metode_pembayaran = :metode,
            bukti_pembayaran = :bukti,
            status = 'Menunggu Verifikasi',
            waktu_pembayaran = CURRENT_TIMESTAMP,
            catatan_verifikasi = NULL
        WHERE id_biaya = :id_biaya
    ");
    $stmt->execute([
        ':metode' => $metode,
        ':bukti' => $pathDatabase,
        ':id_biaya' => $idBiaya,
    ]);

    $notif = $pdo->prepare('INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, :k, FALSE, NULL)');
    $notif->execute([
        'p' => $idPelanggan,
        'j' => 'Bukti Pembayaran Biaya Tambahan Diterima',
        'm' => 'Bukti pembayaran ' . $biaya['jenis'] . ' untuk reservasi #' . $biaya['id_reservasi'] . ' sudah kami terima dan menunggu verifikasi.',
        'k' => 'pembayaran',
    ]);

    $pdo->commit();

    hk_flash_set('ok', 'Bukti pembayaran biaya tambahan terkirim. Mohon tunggu verifikasi dari hotel.');
    $this->redirect('customer/biaya_tambahan');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (isset($lokasiFile) && is_file($lokasiFile)) {
        unlink($lokasiFile);
    }

    error_log('Pembayaran biaya tambahan gagal: ' . $e->getMessage());

    gagalBiaya('Pembayaran gagal diproses. Periksa konfigurasi server atau coba kembali.');
}

    }
}
