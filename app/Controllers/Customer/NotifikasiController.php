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

final class NotifikasiController extends BaseCustomerController
{
    /** Halaman lama: customer/notifikasi.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_notifikasi.php';

$id_pelanggan = (int) $_SESSION['id_pelanggan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenPOST = $_POST['csrf_token'] ?? '';
    $tokenSesi = hk_csrf_token();
    if (!is_string($tokenPOST) || !is_string($tokenSesi) || $tokenPOST === '' || !hash_equals($tokenSesi, $tokenPOST)) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $aksi = $_POST['aksi'] ?? '';
    $id_notifikasi = (int) ($_POST['id_notifikasi'] ?? 0);
    try {
        if ($aksi === 'baca' && $id_notifikasi > 0) {
            $stmt = $pdo->prepare('UPDATE notifikasi SET status_dibaca = TRUE WHERE id_notifikasi = :id AND id_pelanggan = :pelanggan');
            $stmt->execute(['id' => $id_notifikasi, 'pelanggan' => $id_pelanggan]);
        } elseif ($aksi === 'baca_semua') {
            $stmt = $pdo->prepare('UPDATE notifikasi SET status_dibaca = TRUE WHERE id_pelanggan = :pelanggan');
            $stmt->execute(['pelanggan' => $id_pelanggan]);
            hk_flash_set('success', 'Semua notifikasi ditandai sudah dibaca.', 'Notifikasi diperbarui');
        } elseif ($aksi === 'hapus' && $id_notifikasi > 0) {
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }
            $stmt = $pdo->prepare('DELETE FROM notifikasi WHERE id_notifikasi = :id AND id_pelanggan = :pelanggan');
            $stmt->execute(['id' => $id_notifikasi, 'pelanggan' => $id_pelanggan]);
            if ($stmt->rowCount() > 0) {
                hk_flash_set('success', 'Notifikasi berhasil dihapus.', 'Notifikasi dihapus');
            }
        } elseif ($aksi === 'hapus_semua') {
            if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
            }
            $stmt = $pdo->prepare('DELETE FROM notifikasi WHERE id_pelanggan = :pelanggan');
            $stmt->execute(['pelanggan' => $id_pelanggan]);
            hk_flash_set('success', 'Semua notifikasi berhasil dihapus.', 'Notifikasi dihapus');
        }
    } catch (RuntimeException $e) {
        hk_flash_set('error', $e->getMessage(), 'Tindakan dibatalkan');
    } catch (PDOException $e) {
        error_log('Aksi notifikasi pelanggan: ' . $e->getMessage());
        hk_flash_set('error', 'Aksi notifikasi belum dapat diproses. Silakan coba lagi.', 'Terjadi kesalahan');
    }

    $this->redirect('customer/notifikasi');
}

$notifikasi = [];
$errorData = '';
try {
    $stmt = $pdo->prepare('SELECT id_notifikasi, judul, pesan, kategori, status_dibaca, tanggal_notifikasi FROM notifikasi WHERE id_pelanggan = :pelanggan ORDER BY tanggal_notifikasi DESC');
    $stmt->execute(['pelanggan' => $id_pelanggan]);
    $notifikasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Ambil notifikasi pelanggan: ' . $e->getMessage());
    $errorData = 'Notifikasi belum dapat dimuat. Silakan periksa koneksi database dan struktur tabel notifikasi.';
}







$totalNotifikasi = count($notifikasi);
$totalBelumDibaca = 0;
foreach ($notifikasi as $item) {
    if (!hk_notifikasi_dibaca($item['status_dibaca'] ?? false)) $totalBelumDibaca++;
}
$hk_ctx = hk_context($pdo, $id_pelanggan);

        $this->view('customer/notifikasi', get_defined_vars());
    }

    /** Halaman lama: customer/baca_notifikasi.php */
    public function baca(): void
    {
        extract($this->boot());

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/dashboard');
}

// Validasi token CSRF.
$token = $_POST['csrf_token'] ?? '';
$tokenSesi = hk_csrf_token();

if (
    !is_string($token) ||
    !is_string($tokenSesi) ||
    $token === '' ||
    $tokenSesi === '' ||
    !hash_equals($tokenSesi, $token)
) {
    http_response_code(403);
    exit('Permintaan tidak valid. Silakan kembali ke dashboard.');
}

// Validasi ID notifikasi.
$idNotifikasi = filter_var(
    $_POST['id_notifikasi'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$idNotifikasi || $idNotifikasi < 1) {
    $this->redirect('customer/dashboard');
}

$idPelanggan = $_SESSION['id_pelanggan'];

try {
    $stmt = $pdo->prepare("
        UPDATE notifikasi
        SET
            status_dibaca = TRUE,
            tanggal_dibaca = CURRENT_TIMESTAMP
        WHERE id_notifikasi = :id_notifikasi
          AND id_pelanggan = :id_pelanggan
          AND status_dibaca = FALSE
    ");

    $stmt->execute([
        'id_notifikasi' => $idNotifikasi,
        'id_pelanggan' => $idPelanggan
    ]);

    hk_flash_set('success', 'Notifikasi ditandai sudah dibaca.', 'Notifikasi diperbarui');
    $this->redirect('customer/dashboard');

} catch (PDOException $ex) {
    error_log(
        'Gagal menandai notifikasi dibaca: ' . $ex->getMessage()
    );

    http_response_code(500);
    exit('Notifikasi gagal diperbarui. Silakan coba lagi.');
}

    }
}
