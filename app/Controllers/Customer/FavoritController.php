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

final class FavoritController extends BaseCustomerController
{
    /** Halaman lama: customer/favorit.php */
    public function index(): void
    {
        extract($this->boot());

// ========================================
// 1. VALIDASI LOGIN
// ========================================

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$namaPelanggan = $_SESSION['nama_pelanggan'] ?? 'Customer';

// ========================================
// 2. HAPUS FAVORIT
// ========================================
$pesan = '';
$jenisPesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'hapus') {

    $idFavorit = filter_input(INPUT_POST, 'id_favorit', FILTER_VALIDATE_INT);

    if (!hk_csrf_valid($_POST['csrf_token'] ?? '') || ($_POST['konfirmasi_hapus'] ?? '') !== '2') {
        $idFavorit = false;
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $jenisPesan = 'danger';
    }

    if ($idFavorit) {
        try {
            $stmtHapus = $pdo->prepare("
                DELETE FROM favorit
                WHERE id_favorit = :id_favorit
                  AND id_pelanggan = :id_pelanggan
            ");

            $stmtHapus->execute([
                'id_favorit' => $idFavorit,
                'id_pelanggan' => $idPelanggan
            ]);

            if ($stmtHapus->rowCount() > 0) {
                $pesan = 'Kamar berhasil dihapus dari favorit.';
                $jenisPesan = 'success';
            } else {
                $pesan = 'Favorit tidak ditemukan.';
                $jenisPesan = 'warning';
            }
        } catch (PDOException $ex) {
            $pesan = 'Gagal menghapus favorit. Silakan coba lagi.';
            $jenisPesan = 'danger';
        }
    }

    if ($pesan !== '') {
        hk_flash_set($jenisPesan, $pesan);
    }

    $this->redirect('customer/favorit');
}

$pesan = '';
$jenisPesan = '';

// ========================================
// 3. AMBIL DATA FAVORIT
// ========================================
$favorit = [];
$errorData = '';

try {
    $stmt = $pdo->prepare("
        SELECT
            f.id_favorit,
            f.tanggal_ditambahkan,
            tk.id_tipe_kamar,
            tk.nama_tipe,
            tk.kapasitas,
            tk.harga_permalam,
            tk.deskripsi
        FROM favorit f
        INNER JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = f.id_tipe_kamar
        WHERE f.id_pelanggan = :id_pelanggan
        ORDER BY f.tanggal_ditambahkan DESC
    ");

    $stmt->execute(['id_pelanggan' => $idPelanggan]);
    $favorit = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $errorData = 'Data favorit belum dapat dimuat. Pastikan tabel favorit dan kolom tipe_kamar sudah tersedia.';
}

$hk_ctx = hk_context($pdo, $idPelanggan);
$token_fav = hk_csrf();
$besok = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
$lusa = (new DateTimeImmutable('tomorrow'))->modify('+1 day')->format('Y-m-d');

        $this->view('customer/favorit', get_defined_vars());
    }

    /** Halaman lama: customer/tambah_favorit.php */
    public function tambah(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_tambah_favorit.php';

/**
 * Menambah / menghapus tipe kamar dari favorit (toggle).
 * Hanya POST + token CSRF. Membalas JSON untuk fetch(), atau redirect biasa.
 */

$wantsJson = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch');




if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/favorit');
}

$token = $_POST['csrf_token'] ?? '';
$tokenSesi = hk_csrf_token();
if (!is_string($token) || $token === '' || $tokenSesi === '' || !hash_equals($tokenSesi, $token)) {
    http_response_code(403);
    hk_balas($wantsJson, ['ok' => false, 'pesan' => 'Permintaan tidak valid. Muat ulang halaman.']);
}

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$idTipe = filter_input(INPUT_POST, 'id_tipe', FILTER_VALIDATE_INT);
if (!$idTipe || $idTipe < 1) {
    hk_balas($wantsJson, ['ok' => false, 'pesan' => 'Tipe kamar tidak valid.']);
}

try {
    $st = $pdo->prepare('SELECT 1 FROM tipe_kamar WHERE id_tipe_kamar = :t');
    $st->execute(['t' => $idTipe]);
    if (!$st->fetchColumn()) {
        hk_balas($wantsJson, ['ok' => false, 'pesan' => 'Tipe kamar tidak ditemukan.']);
    }

    $st = $pdo->prepare('SELECT id_favorit FROM favorit WHERE id_pelanggan = :p AND id_tipe_kamar = :t');
    $st->execute(['p' => $idPelanggan, 't' => $idTipe]);
    $ada = $st->fetchColumn();

    if ($ada) {
        $del = $pdo->prepare('DELETE FROM favorit WHERE id_favorit = :f AND id_pelanggan = :p');
        $del->execute(['f' => $ada, 'p' => $idPelanggan]);
        hk_balas($wantsJson, ['ok' => true, 'favorit' => false, 'pesan' => 'Kamar dihapus dari favorit.']);
    }

    $ins = $pdo->prepare('INSERT INTO favorit (id_pelanggan, id_tipe_kamar, tanggal_ditambahkan) VALUES (:p, :t, NOW())');
    $ins->execute(['p' => $idPelanggan, 't' => $idTipe]);
    hk_balas($wantsJson, ['ok' => true, 'favorit' => true, 'pesan' => 'Kamar disimpan ke favorit.']);
} catch (PDOException $ex) {
    error_log('Toggle favorit: ' . $ex->getMessage());
    hk_balas($wantsJson, ['ok' => false, 'pesan' => 'Favorit belum dapat diperbarui. Coba lagi.']);
}

    }
}
