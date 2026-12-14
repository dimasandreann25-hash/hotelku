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

final class PembayaranController extends BaseAdminController
{
    /** Halaman lama: admin/pembayaran.php */
    public function index(): void
    {
        extract($this->boot());

// ========================================
// CEK HAK AKSES ADMIN
// ========================================

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

// ========================================
// FUNGSI BANTU
// ========================================






// ========================================
// STATUS PEMBAYARAN
// ========================================
$statusTersedia = [
    'Menunggu Verifikasi',
    'Terverifikasi',
    'Ditolak'
];

// Token CSRF untuk form tolak pembayaran.
$tokenAdmin = hk_csrf_token();

// ========================================
// NOTIFIKASI
// ========================================
$pesan = '';
$jenisPesan = 'success';

$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {
    $notifikasi = [
        'verifikasi' => 'Pembayaran berhasil diverifikasi.',
        'ditolak' => 'Pembayaran ditolak dan pelanggan sudah diberi tahu.',
        'status' => 'Status pembayaran berhasil diperbarui.'
    ];

    if (isset($notifikasi[$hkKunci])) {
        $pesan = $notifikasi[$hkKunci];
    }
}


/* ========================================
   PROSES VERIFIKASI PEMBAYARAN
======================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hk_csrf_valid($_POST['_csrf'] ?? '')) {
    $_POST = [];
    $pesan = 'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.';
    $jenisPesan = 'danger';
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['verifikasi_pembayaran'])
) {
    $idTransaksi = filter_var(
        $_POST['id_transaksi'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$idTransaksi || $idTransaksi < 1) {
        $pesan = 'ID transaksi tidak valid.';
        $jenisPesan = 'danger';
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT
                    t.id_transaksi,
                    t.id_reservasi,
                    t.status_pembayaran,
                    t.bukti_pembayaran,
                    t.total_bayar,
                    r.id_pelanggan,
                    r.status_reservasi,
                    i.total_tagihan
                FROM transaksi t
                JOIN reservasi r
                    ON r.id_reservasi = t.id_reservasi
                JOIN invoice i
                    ON i.id_reservasi = r.id_reservasi
                WHERE t.id_transaksi = :id
                FOR UPDATE OF t, r
            ");

            $stmt->execute(['id' => $idTransaksi]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                throw new RuntimeException(
                    'Transaksi, reservasi, atau invoice tidak ditemukan.'
                );
            }

            if (
                strtolower(trim($data['status_pembayaran'] ?? ''))
                !== 'menunggu verifikasi'
            ) {
                throw new RuntimeException(
                    'Transaksi tidak berstatus Menunggu Verifikasi.'
                );
            }

            if (empty($data['bukti_pembayaran'])) {
                throw new RuntimeException(
                    'Bukti pembayaran belum tersedia.'
                );
            }

            if (
                round((float) $data['total_bayar'], 2)
                !== round((float) $data['total_tagihan'], 2)
            ) {
                throw new RuntimeException(
                    'Nominal transaksi berbeda dari total tagihan invoice. Periksa dahulu sebelum memverifikasi.'
                );
            }

            // Verifikasi transaksi.
            $stmt = $pdo->prepare("
                UPDATE transaksi
                SET status_pembayaran = 'Terverifikasi',
                    diverifikasi_oleh = :adm,
                    waktu_verifikasi = CURRENT_TIMESTAMP
                WHERE id_transaksi = :id
                  AND status_pembayaran = 'Menunggu Verifikasi'
            ");

            $stmt->execute(['adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idTransaksi]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Status transaksi berubah. Muat ulang halaman.'
                );
            }

            /*
             * Jika reservasi masih menunggu konfirmasi,
             * ubah menjadi Dikonfirmasi.
             *
             * Reservasi yang sudah Check-in atau Selesai
             * tidak diubah kembali.
             */
            $statusReservasi = $data['status_reservasi'];

            if ($statusReservasi === 'Menunggu Konfirmasi') {
                $stmt = $pdo->prepare("
                    UPDATE reservasi
                    SET status_reservasi = 'Dikonfirmasi'
                    WHERE id_reservasi = :id
                      AND status_reservasi = 'Menunggu Konfirmasi'
                ");

                $stmt->execute([
                    'id' => $data['id_reservasi']
                ]);
            }
                    
            
            $stmtNotif = $pdo->prepare("
                INSERT INTO notifikasi (
                    id_pelanggan,
                    id_transaksi,
                    judul,
                    pesan,
                    kategori,
                    status_dibaca,
                    tanggal_notifikasi,
                    tanggal_dibuat
                )
                VALUES (
                    :id_pelanggan,
                    :id_transaksi,
                    :judul,
                    :pesan,
                    :kategori,
                    FALSE,
                    CURRENT_TIMESTAMP,
                    CURRENT_TIMESTAMP
                )
            ");

            $stmtNotif->execute([
                'id_pelanggan' => $data['id_pelanggan'],
                'id_transaksi' => $data['id_transaksi'],
                'judul' => 'Pembayaran Berhasil Diverifikasi',
                'pesan' => 'Pembayaran reservasi #' .
                    $data['id_reservasi'] .
                    ' telah diverifikasi oleh admin.',
                'kategori' => 'pembayaran'
            ]);

            $pdo->commit();

            hk_pesan_key_set('verifikasi');
            $this->redirect('admin/pembayaran');

        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Verifikasi pembayaran gagal: ' . $ex->getMessage()
            );

            $pesan = $ex instanceof RuntimeException
                ? $ex->getMessage()
                : 'Gagal memverifikasi pembayaran.';
            $jenisPesan = 'danger';
        }
    }
}

/* ========================================
   PROSES TOLAK PEMBAYARAN (DENGAN CATATAN)
======================================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['tolak_pembayaran'])
) {
    $idTransaksi = filter_var(
        $_POST['id_transaksi'] ?? null,
        FILTER_VALIDATE_INT
    );

    $catatanTolak = trim((string) ($_POST['catatan_verifikasi'] ?? ''));
    $catatanTolak = function_exists('mb_substr')
        ? mb_substr($catatanTolak, 0, 300)
        : substr($catatanTolak, 0, 300);

    $tokenTolak = $_POST['csrf_token'] ?? '';

    if (
        !is_string($tokenTolak)
        || $tokenTolak === ''
        || !hk_csrf_valid($tokenTolak)
    ) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $jenisPesan = 'danger';
    } elseif (!$idTransaksi) {
        $pesan = 'Data transaksi tidak valid.';
        $jenisPesan = 'danger';
    } elseif ($catatanTolak === '') {
        $pesan = 'Isi alasan penolakan agar pelanggan tahu penyebabnya.';
        $jenisPesan = 'danger';
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT
                    t.id_transaksi,
                    t.id_reservasi,
                    t.status_pembayaran,
                    r.id_pelanggan
                FROM transaksi t
                JOIN reservasi r
                    ON r.id_reservasi = t.id_reservasi
                WHERE t.id_transaksi = :id
                FOR UPDATE OF t
            ");
            $stmt->execute(['id' => $idTransaksi]);
            $dataTolak = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dataTolak) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }

            if (
                strtolower(trim((string) $dataTolak['status_pembayaran']))
                !== 'menunggu verifikasi'
            ) {
                throw new RuntimeException(
                    'Hanya pembayaran berstatus Menunggu Verifikasi yang dapat ditolak.'
                );
            }

            $stmt = $pdo->prepare("
                UPDATE transaksi
                SET status_pembayaran = 'Ditolak',
                    catatan_verifikasi = :catatan,
                    diverifikasi_oleh = :adm,
                    waktu_verifikasi = CURRENT_TIMESTAMP
                WHERE id_transaksi = :id
            ");
            $stmt->execute([
                'catatan' => $catatanTolak,
                'adm' => ($_SESSION['id_karyawan'] ?? null),
                'id' => $idTransaksi
            ]);

            $stmtNotifTolak = $pdo->prepare("
                INSERT INTO notifikasi (
                    id_pelanggan,
                    id_transaksi,
                    judul,
                    pesan,
                    kategori,
                    status_dibaca,
                    tanggal_notifikasi,
                    tanggal_dibuat
                )
                VALUES (
                    :id_pelanggan,
                    :id_transaksi,
                    :judul,
                    :pesan,
                    :kategori,
                    FALSE,
                    CURRENT_TIMESTAMP,
                    CURRENT_TIMESTAMP
                )
            ");

            $stmtNotifTolak->execute([
                'id_pelanggan' => $dataTolak['id_pelanggan'],
                'id_transaksi' => $dataTolak['id_transaksi'],
                'judul' => 'Pembayaran Ditolak',
                'pesan' => 'Pembayaran reservasi #' .
                    $dataTolak['id_reservasi'] .
                    ' ditolak. Alasan: ' . $catatanTolak .
                    '. Silakan kirim ulang bukti pembayaran.',
                'kategori' => 'pembayaran'
            ]);

            $pdo->commit();

            hk_pesan_key_set('ditolak');
            $this->redirect('admin/pembayaran');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Tolak pembayaran gagal: ' . $ex->getMessage());

            $pesan = $ex instanceof RuntimeException
                ? $ex->getMessage()
                : 'Gagal menolak pembayaran.';
            $jenisPesan = 'danger';
        }
    }
}

$biayaMenungguVerifikasi = 0;

try {
    $biayaMenungguVerifikasi = (int) $pdo->query(
        "SELECT COUNT(*) FROM biaya_tambahan WHERE status = 'Menunggu Verifikasi'"
    )->fetchColumn();
} catch (PDOException $ex) {
    error_log('Pembayaran (biaya tambahan): ' . $ex->getMessage());
}

// ========================================
// PROSES PERUBAHAN STATUS PEMBAYARAN
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $idTransaksi = filter_var(
        $_POST['id_transaksi'] ?? null,
        FILTER_VALIDATE_INT
    );

    $statusBaru = trim($_POST['status_pembayaran'] ?? '');

    if (!$idTransaksi || !in_array($statusBaru, $statusTersedia, true)) {
        $pesan = 'Data transaksi atau status tidak valid.';
        $jenisPesan = 'danger';
    } elseif ($statusBaru === 'Terverifikasi') {
        $pesan = 'Gunakan tombol Verifikasi setelah memastikan pembayaran telah diterima.';
        $jenisPesan = 'warning';
    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE transaksi
                 SET status_pembayaran = :status
                 WHERE id_transaksi = :id
                   AND status_pembayaran <> 'Terverifikasi'"
            );

            $stmt->execute([
                'status' => $statusBaru,
                'id' => $idTransaksi
            ]);

            hk_pesan_key_set('status');
            $this->redirect('admin/pembayaran');
        } catch (PDOException $ex) {
            $pesan = 'Gagal mengubah status pembayaran.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// PENCARIAN DAN FILTER
// ========================================
$cari = trim($_GET['cari'] ?? '');
$filterStatus = trim($_GET['status'] ?? '');

if (!in_array($filterStatus, $statusTersedia, true)) {
    $filterStatus = '';
}

$kondisi = [];
$parameter = [];


if ($cari !== '') {
    $kondisi[] = "(
        CAST(t.id_transaksi AS TEXT) ILIKE :cari_transaksi
        OR CAST(t.id_reservasi AS TEXT) ILIKE :cari_reservasi
        OR p.nama_pelanggan ILIKE :cari_nama
        OR p.email ILIKE :cari_email
    )";

    $kataCari = "%{$cari}%";

    $parameter['cari_transaksi'] = $kataCari;
    $parameter['cari_reservasi'] = $kataCari;
    $parameter['cari_nama'] = $kataCari;
    $parameter['cari_email'] = $kataCari;
}


$where = '';

if (!empty($kondisi)) {
    $where = 'WHERE ' . implode(' AND ', $kondisi);
}

// ========================================
// STATISTIK PEMBAYARAN
// ========================================
try {
    $statistikQuery = $pdo->query(
        "SELECT
            COUNT(*) AS total_transaksi,

            COUNT(*) FILTER (
                WHERE status_pembayaran = 'Menunggu Verifikasi'
            ) AS menunggu_verifikasi,

            COUNT(*) FILTER (
                WHERE status_pembayaran = 'Terverifikasi'
            ) AS terverifikasi,

            COALESCE(SUM(total_bayar), 0) AS total_nominal,

            COALESCE(
                SUM(total_bayar) FILTER (
                    WHERE status_pembayaran = 'Terverifikasi'
                ),
                0
            ) AS nominal_terverifikasi

         FROM transaksi"
    );

    $statistik = $statistikQuery->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    $statistik = [
        'total_transaksi' => 0,
        'menunggu_verifikasi' => 0,
        'terverifikasi' => 0,
        'total_nominal' => 0,
        'nominal_terverifikasi' => 0
    ];

    $pesan = 'Gagal mengambil statistik pembayaran.';
    $jenisPesan = 'danger';
}

// ========================================
// PAGINATION
// ========================================
$halaman = filter_var(
    $_GET['halaman'] ?? 1,
    FILTER_VALIDATE_INT
);

$halaman = max(1, $halaman ?: 1);

$batas = 10;
$offset = ($halaman - 1) * $batas;

// ========================================
// AMBIL DATA TRANSAKSI
// ========================================
try {
    $sqlJumlah = "
        SELECT COUNT(*)
        FROM transaksi t
        LEFT JOIN reservasi r
            ON r.id_reservasi = t.id_reservasi
        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan
        $where
    ";

    $stmtJumlah = $pdo->prepare($sqlJumlah);
    $stmtJumlah->execute($parameter);

    $totalHasil = (int) $stmtJumlah->fetchColumn();

    $totalHalaman = max(
        1,
        (int) ceil($totalHasil / $batas)
    );

    if ($halaman > $totalHalaman) {
        $halaman = $totalHalaman;
        $offset = ($halaman - 1) * $batas;
    }

    $sqlTransaksi = "
        SELECT
            t.id_transaksi,
            t.id_reservasi,
            t.tanggal_reservasi,
            t.metode_pembayaran,
            t.total_bayar,
            t.status_pembayaran,
            r.id_pelanggan,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,

            p.nama_pelanggan,
            p.email,
            p.no_telepon,

            tk.nama_tipe

        FROM transaksi t

        LEFT JOIN reservasi r
            ON r.id_reservasi = t.id_reservasi

        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan

        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar

        $where

        ORDER BY t.id_transaksi DESC
        LIMIT :batas OFFSET :offset
    ";

    $stmtTransaksi = $pdo->prepare($sqlTransaksi);

    foreach ($parameter as $key => $value) {
        $stmtTransaksi->bindValue(
            ':' . $key,
            $value,
            PDO::PARAM_STR
        );
    }

    $stmtTransaksi->bindValue(
        ':batas',
        $batas,
        PDO::PARAM_INT
    );

    $stmtTransaksi->bindValue(
        ':offset',
        $offset,
        PDO::PARAM_INT
    );

    $stmtTransaksi->execute();

    $daftarTransaksi = $stmtTransaksi->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    $daftarTransaksi = [];
    $totalHasil = 0;
    $totalHalaman = 1;

    $pesan = 'Gagal mengambil data transaksi. Periksa struktur tabel database.';
    $jenisPesan = 'danger';
}

// ========================================
// DETAIL TRANSAKSI
// ========================================
$detail = null;

if (isset($_GET['detail'])) {
    $idDetail = filter_var(
        $_GET['detail'],
        FILTER_VALIDATE_INT
    );

    if ($idDetail) {
        try {
            $stmtDetail = $pdo->prepare("
                SELECT
                    t.*,
                    r.id_pelanggan,
                    r.tanggal_checkin,
                    r.tanggal_checkout,
                    r.lama_menginap,
                    r.status_reservasi,
                    p.nama_pelanggan,
                    p.email,
                    p.no_telepon,
                    p.alamat,
                    tk.nama_tipe,
                    i.total_tagihan,
                    i.total_kamar,
                    i.total_service
                FROM transaksi t
                LEFT JOIN reservasi r
                    ON r.id_reservasi = t.id_reservasi
                LEFT JOIN pelanggan p
                    ON p.id_pelanggan = r.id_pelanggan
                LEFT JOIN tipe_kamar tk
                    ON tk.id_tipe_kamar = r.id_tipe_kamar
                LEFT JOIN invoice i
                    ON i.id_reservasi = r.id_reservasi
                WHERE t.id_transaksi = :id
            ");

            $stmtDetail->execute(['id' => $idDetail]);
            $detail = $stmtDetail->fetch(PDO::FETCH_ASSOC);


                    } catch (PDOException $ex) {
                        $pesan = 'Gagal mengambil detail transaksi.';
                        $jenisPesan = 'danger';
                    }
                }
            }

        $this->view('admin/pembayaran', get_defined_vars());
    }
}
