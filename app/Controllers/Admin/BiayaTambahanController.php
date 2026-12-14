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

final class BiayaTambahanController extends BaseAdminController
{
    /** Halaman lama: admin/biaya_tambahan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_biaya_tambahan.php';

/**
 * Biaya tambahan: input biaya, verifikasi pembayaran, dan tolak dengan catatan.
 * Use case Admin: Memverifikasi Pembayaran (untuk biaya tambahan saat check-out).
 */

// ========================================
// CEK HAK AKSES ADMIN
// ========================================

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

$token = admin_csrf();
$pesan = '';
$jenisPesan = 'success';

$pesanBawaan = [
    'lunas' => 'Pembayaran biaya tambahan diverifikasi dan ditandai lunas.',
    'tolak' => 'Pembayaran ditolak dan pelanggan sudah diberi tahu.',
    'tambah' => 'Biaya tambahan berhasil dibuat dan pelanggan sudah diberi tahu.',
    'hapus' => 'Biaya tambahan dihapus.',
];

if (($hkKunci = hk_pesan_key_take()) !== null && isset($pesanBawaan[$hkKunci])) {
    $pesan = $pesanBawaan[$hkKunci];
}

$jenisBiaya = ['Kerusakan Fasilitas', 'Layanan Tambahan', 'Minibar', 'Keterlambatan Check-out', 'Lainnya'];
$statusBiaya = ['Belum Dibayar', 'Menunggu Verifikasi', 'Lunas', 'Ditolak'];



// ========================================
// PROSES AKSI
// ========================================
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && in_array($_POST['aksi'] ?? '', ['verifikasi', 'tolak', 'tunai', 'tambah', 'hapus'], true)
) {
    $aksi = $_POST['aksi'];
    $idBiaya = filter_var($_POST['id_biaya'] ?? null, FILTER_VALIDATE_INT);

    if (!admin_csrf_valid($_POST['csrf_token'] ?? '')) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $jenisPesan = 'danger';
    } else {
        try {
            $pdo->beginTransaction();

            if ($aksi === 'tambah') {
                // ------------------------------------
                // INPUT BIAYA BARU
                // ------------------------------------
                $idReservasi = filter_var($_POST['id_reservasi'] ?? null, FILTER_VALIDATE_INT);
                $jenis = (string) ($_POST['jenis'] ?? '');
                $keterangan = potongTeks($_POST['keterangan'] ?? '', 300);
                $jumlah = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_FLOAT);

                if (!$idReservasi || !in_array($jenis, $jenisBiaya, true) || $jumlah === false || $jumlah <= 0) {
                    throw new RuntimeException('Isi nomor reservasi, jenis, dan jumlah biaya dengan benar.');
                }

                if ($jumlah > 100000000) {
                    throw new RuntimeException('Jumlah biaya terlalu besar.');
                }

                $stmt = $pdo->prepare('SELECT id_pelanggan FROM reservasi WHERE id_reservasi = :r');
                $stmt->execute(['r' => $idReservasi]);
                $idPelanggan = $stmt->fetchColumn();

                if ($idPelanggan === false) {
                    throw new RuntimeException('Reservasi #' . $idReservasi . ' tidak ditemukan.');
                }

                if (in_array($jenis, ['Keterlambatan Check-out', 'Layanan Tambahan'], true)) {
                    $stmt = $pdo->prepare('SELECT 1 FROM biaya_tambahan WHERE id_reservasi = :r AND jenis = :j LIMIT 1');
                    $stmt->execute(['r' => $idReservasi, 'j' => $jenis]);

                    if ($stmt->fetchColumn()) {
                        throw new RuntimeException('Biaya "' . $jenis . '" sudah tercatat untuk reservasi ini.');
                    }
                }

                $stmt = $pdo->prepare("INSERT INTO biaya_tambahan (id_reservasi, jenis, keterangan, jumlah, dibuat_oleh) VALUES (:r, :j, :k, :n, 'resepsionis')");
                $stmt->execute([
                    'r' => $idReservasi,
                    'j' => $jenis,
                    'k' => $keterangan !== '' ? $keterangan : null,
                    'n' => round($jumlah, 2),
                ]);

                hk_notif_pelanggan(
                    $pdo,
                    $idPelanggan,
                    'Biaya Tambahan Baru',
                    'Ada biaya tambahan ' . $jenis . ' untuk reservasi #' . $idReservasi . ' sebesar Rp '
                        . number_format($jumlah, 0, ',', '.') . '. Silakan selesaikan pembayarannya.',
                    'pembayaran'
                );

                $pdo->commit();
                hk_pesan_key_set('tambah');
                $this->redirect('admin/biaya_tambahan');
            }

            if (!$idBiaya) {
                throw new RuntimeException('Data biaya tambahan tidak valid.');
            }

            $stmt = $pdo->prepare("
                SELECT b.id_biaya, b.id_reservasi, b.jenis, b.jumlah, b.status, r.id_pelanggan
                FROM biaya_tambahan b
                JOIN reservasi r ON r.id_reservasi = b.id_reservasi
                WHERE b.id_biaya = :id
                FOR UPDATE OF b
            ");
            $stmt->execute(['id' => $idBiaya]);
            $biaya = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$biaya) {
                throw new RuntimeException('Biaya tambahan tidak ditemukan.');
            }

            $idPelanggan = (int) $biaya['id_pelanggan'];
            $statusLama = $biaya['status'];
            $ringkas = $biaya['jenis'] . ' reservasi #' . $biaya['id_reservasi'];

            if ($aksi === 'verifikasi') {
                if ($statusLama !== 'Menunggu Verifikasi') {
                    throw new RuntimeException('Hanya biaya berstatus Menunggu Verifikasi yang dapat diverifikasi.');
                }

                $pdo->prepare("UPDATE biaya_tambahan SET status = 'Lunas', catatan_verifikasi = NULL, diverifikasi_oleh = :adm, waktu_verifikasi = CURRENT_TIMESTAMP WHERE id_biaya = :id")
                    ->execute(['adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idBiaya]);

                hk_notif_pelanggan($pdo, $idPelanggan, 'Pembayaran Biaya Tambahan Diverifikasi', 'Pembayaran ' . $ringkas . ' sudah diverifikasi dan dinyatakan lunas.', 'pembayaran');
                $arah = 'lunas';
            } elseif ($aksi === 'tolak') {
                $catatan = potongTeks($_POST['catatan_verifikasi'] ?? '', 300);

                if ($catatan === '') {
                    throw new RuntimeException('Isi alasan penolakan agar pelanggan tahu penyebabnya.');
                }

                if ($statusLama !== 'Menunggu Verifikasi') {
                    throw new RuntimeException('Hanya biaya berstatus Menunggu Verifikasi yang dapat ditolak.');
                }

                $pdo->prepare("UPDATE biaya_tambahan SET status = 'Ditolak', catatan_verifikasi = :c, diverifikasi_oleh = :adm, waktu_verifikasi = CURRENT_TIMESTAMP WHERE id_biaya = :id")
                    ->execute(['c' => $catatan, 'adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idBiaya]);

                hk_notif_pelanggan($pdo, $idPelanggan, 'Pembayaran Biaya Tambahan Ditolak', 'Pembayaran ' . $ringkas . ' ditolak. Alasan: ' . $catatan . '. Silakan kirim ulang bukti pembayaran.', 'pembayaran');
                $arah = 'tolak';
            } elseif ($aksi === 'tunai') {
                if ($statusLama === 'Lunas') {
                    throw new RuntimeException('Biaya ini sudah lunas.');
                }

                $pdo->prepare("UPDATE biaya_tambahan SET status = 'Lunas', metode_pembayaran = 'Tunai', waktu_pembayaran = CURRENT_TIMESTAMP, catatan_verifikasi = NULL, diverifikasi_oleh = :adm, waktu_verifikasi = CURRENT_TIMESTAMP WHERE id_biaya = :id")
                    ->execute(['adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idBiaya]);

                hk_notif_pelanggan($pdo, $idPelanggan, 'Pembayaran Biaya Tambahan Diterima', 'Pembayaran tunai ' . $ringkas . ' sudah diterima dan dinyatakan lunas.', 'pembayaran');
                $arah = 'lunas';
            } else {
                if (($_POST['konfirmasi_hapus'] ?? '') !== '2') {
                    throw new RuntimeException('Penghapusan harus melalui dua langkah konfirmasi. Silakan ulangi dari tombol hapus.');
                }

                if ($statusLama !== 'Belum Dibayar') {
                    throw new RuntimeException('Hanya biaya yang belum dibayar yang dapat dihapus.');
                }

                $pdo->prepare('DELETE FROM biaya_tambahan WHERE id_biaya = :id')->execute(['id' => $idBiaya]);
                $arah = 'hapus';
            }

            $pdo->commit();
            hk_pesan_key_set($arah);
            $this->redirect('admin/biaya_tambahan');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Biaya tambahan admin gagal: ' . $ex->getMessage());

            $pesan = $ex instanceof RuntimeException
                ? $ex->getMessage()
                : 'Proses gagal. Pastikan tabel biaya_tambahan sudah dibuat (database/tambahan_usecase_pelanggan.sql).';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// FILTER, STATISTIK, DAN DAFTAR
// ========================================
$filterStatus = trim((string) ($_GET['status'] ?? ''));

if ($filterStatus !== '' && !in_array($filterStatus, $statusBiaya, true)) {
    $filterStatus = '';
}

$statistik = [
    'Belum Dibayar' => ['jumlah' => 0, 'total' => 0.0],
    'Menunggu Verifikasi' => ['jumlah' => 0, 'total' => 0.0],
    'Lunas' => ['jumlah' => 0, 'total' => 0.0],
    'Ditolak' => ['jumlah' => 0, 'total' => 0.0],
];
$daftar = [];

try {
    $stmt = $pdo->query('SELECT status, COUNT(*) AS jumlah, COALESCE(SUM(jumlah), 0) AS total FROM biaya_tambahan GROUP BY status');

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $baris) {
        if (isset($statistik[$baris['status']])) {
            $statistik[$baris['status']] = [
                'jumlah' => (int) $baris['jumlah'],
                'total' => (float) $baris['total'],
            ];
        }
    }

    $sql = "
        SELECT
            b.id_biaya,
            b.id_reservasi,
            b.jenis,
            b.keterangan,
            b.jumlah,
            b.status,
            b.metode_pembayaran,
            b.bukti_pembayaran,
            b.catatan_verifikasi,
            b.dibuat_oleh,
            b.tanggal_dibuat,
            p.nama_pelanggan
        FROM biaya_tambahan b
        JOIN reservasi r ON r.id_reservasi = b.id_reservasi
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
    ";

    $parameter = [];

    if ($filterStatus !== '') {
        $sql .= ' WHERE b.status = :status';
        $parameter['status'] = $filterStatus;
    }

    $sql .= " ORDER BY CASE b.status WHEN 'Menunggu Verifikasi' THEN 0 WHEN 'Belum Dibayar' THEN 1 WHEN 'Ditolak' THEN 2 ELSE 3 END, b.id_biaya DESC LIMIT 100";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    $daftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Daftar biaya tambahan gagal: ' . $ex->getMessage());
    $pesan = 'Biaya tambahan belum dapat dimuat. Pastikan tabel biaya_tambahan sudah dibuat (database/tambahan_usecase_pelanggan.sql).';
    $jenisPesan = 'danger';
}



/** Nama file bukti yang valid dan benar-benar ada di folder bukti, atau null. */

        $this->view('admin/biaya_tambahan', get_defined_vars());
    }
}
