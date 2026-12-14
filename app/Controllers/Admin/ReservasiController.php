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

final class ReservasiController extends BaseAdminController
{
    /** Halaman lama: admin/reservasi.php */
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
// STATUS RESERVASI
// ========================================
// Disamakan dengan status yang dipakai web pelanggan.
$statusTersedia = [
    'Menunggu Konfirmasi',
    'Dikonfirmasi',
    'Check-in',
    'Selesai',
    'Dibatalkan',
    'Ditolak'
];

// ========================================
// NOTIFIKASI
// ========================================
$pesan = '';
$jenisPesan = 'success';

$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {
    $notifikasi = [
        'status' => 'Status reservasi berhasil diperbarui.'
    ];

    if (isset($notifikasi[$hkKunci])) {
        $pesan = $notifikasi[$hkKunci];
    }
}

// ========================================
// PROSES PERUBAHAN STATUS
// ========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hk_csrf_valid($_POST['_csrf'] ?? '')) {
    $_POST = [];
    $pesan = 'Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.';
    $jenisPesan = 'danger';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $idReservasi = filter_var(
        $_POST['id_reservasi'] ?? null,
        FILTER_VALIDATE_INT
    );

    $statusBaru = trim($_POST['status_reservasi'] ?? '');

    if (!$idReservasi || !in_array($statusBaru, $statusTersedia, true)) {
        $pesan = 'Data reservasi atau status tidak valid.';
        $jenisPesan = 'danger';
    } else {
        try {
            $cek = $pdo->prepare(
                "SELECT id_reservasi, status_reservasi
                 FROM reservasi
                 WHERE id_reservasi = :id"
            );

            $cek->execute(['id' => $idReservasi]);
            $reservasiLama = $cek->fetch(PDO::FETCH_ASSOC);

            if (!$reservasiLama) {
                $pesan = 'Reservasi tidak ditemukan.';
                $jenisPesan = 'danger';
            } else {
                $statusLama = $reservasiLama['status_reservasi'];

                if ($statusLama === 'Selesai' && $statusBaru !== 'Selesai') {
                    $pesan = 'Reservasi yang sudah selesai tidak dapat diaktifkan kembali dari halaman ini.';
                    $jenisPesan = 'danger';
                } elseif (
                    in_array($statusLama, ['Dibatalkan', 'Ditolak'], true)
                    && $statusBaru !== $statusLama
                ) {
                    $pesan = 'Reservasi yang sudah dibatalkan atau ditolak tidak dapat diaktifkan kembali. Minta pelanggan membuat reservasi baru.';
                    $jenisPesan = 'danger';
                } elseif (
                    $statusLama === 'Menunggu Konfirmasi'
                    && in_array($statusBaru, ['Check-in', 'Selesai'], true)
                ) {
                    $pesan = 'Reservasi harus dikonfirmasi terlebih dahulu sebelum check-in atau ditandai selesai.';
                    $jenisPesan = 'danger';
                } else {
                $lanjutUpdate = true;

                if ($statusBaru === 'Selesai' && $statusLama !== 'Selesai') {
                    $pdo->beginTransaction();
                    hk_buat_biaya_checkout($pdo, $idReservasi);
                    $biayaBelumLunas = hk_biaya_belum_lunas($pdo, $idReservasi);
                    $pdo->commit();

                    if ($biayaBelumLunas > 0) {
                        $pesan = 'Masih ada ' . $biayaBelumLunas . ' biaya tambahan yang belum lunas. Minta pelanggan membayar dan verifikasi di menu Biaya Tambahan, lalu tandai selesai kembali.';
                        $jenisPesan = 'warning';
                        $lanjutUpdate = false;
                    }
                }

                if ($lanjutUpdate) {
                $update = $pdo->prepare(
                    "UPDATE reservasi
                    SET status_reservasi = :status,
                        id_karyawan = COALESCE(:adm, id_karyawan)
                    WHERE id_reservasi = :id"
                );

                $update->execute([
                    'status' => $statusBaru,
                    'adm' => ($_SESSION['id_karyawan'] ?? null),
                    'id' => $idReservasi
                ]);

                // ========================================
                // NOTIFIKASI OTOMATIS RESERVASI DITOLAK
                // ========================================

                if ($statusBaru === 'Ditolak' && $statusLama !== 'Ditolak') {

                    $stmtPelanggan = $pdo->prepare(
                        "SELECT id_pelanggan
                        FROM reservasi
                        WHERE id_reservasi = :id"
                    );

                    $stmtPelanggan->execute([
                        'id' => $idReservasi
                    ]);

                    $idPelanggan = $stmtPelanggan->fetchColumn();

                    if ($idPelanggan !== false) {

                        $stmtNotifikasi = $pdo->prepare(
                            "INSERT INTO notifikasi (
                                id_pelanggan,
                                judul,
                                pesan,
                                kategori,
                                status_dibaca,
                                id_transaksi
                            )
                            VALUES (
                                :id_pelanggan,
                                :judul,
                                :pesan,
                                :kategori,
                                FALSE,
                                NULL
                            )"
                        );

                        $stmtNotifikasi->execute([
                            'id_pelanggan' => $idPelanggan,
                            'judul' => 'Reservasi Ditolak',
                            'pesan' => 'Mohon maaf, reservasi kamu dengan nomor #'
                                . $idReservasi
                                . ' ditolak oleh admin Hotelku. Silakan hubungi pihak hotel untuk informasi lebih lanjut.',
                            'kategori' => 'reservasi'
                        ]);
                    }
                }
                
                // ========================================
                // NOTIFIKASI OTOMATIS RESERVASI DIKONFIRMASI
                // ========================================

                if ($statusBaru === 'Dikonfirmasi' && $statusLama !== 'Dikonfirmasi') {

                    $stmtPelanggan = $pdo->prepare(
                        "SELECT id_pelanggan
                        FROM reservasi
                        WHERE id_reservasi = :id"
                    );

                    $stmtPelanggan->execute([
                        'id' => $idReservasi
                    ]);

                    $idPelanggan = $stmtPelanggan->fetchColumn();

                    // Simpan notifikasi untuk pelanggan
                    if ($idPelanggan !== false) {

                        $stmtNotifikasi = $pdo->prepare(
                            "INSERT INTO notifikasi (
                                id_pelanggan,
                                judul,
                                pesan,
                                kategori,
                                status_dibaca,
                                id_transaksi
                            )
                            VALUES (
                                :id_pelanggan,
                                :judul,
                                :pesan,
                                :kategori,
                                FALSE,
                                NULL
                            )"
                        );

                        $stmtNotifikasi->execute([
                            'id_pelanggan' => $idPelanggan,
                            'judul' => 'Reservasi Dikonfirmasi',
                            'pesan' => 'Kabar baik! Reservasi kamu dengan nomor #'
                                . $idReservasi
                                . ' telah dikonfirmasi oleh admin Hotelku.',
                            'kategori' => 'reservasi'
                        ]);
                    }
                }

                // ========================================
                // NOTIFIKASI CHECK-IN DAN PEMBATALAN
                // ========================================

                if (
                    in_array($statusBaru, ['Check-in', 'Dibatalkan'], true)
                    && $statusLama !== $statusBaru
                ) {
                    $stmtPemilik = $pdo->prepare(
                        "SELECT id_pelanggan FROM reservasi WHERE id_reservasi = :id"
                    );
                    $stmtPemilik->execute(['id' => $idReservasi]);
                    $idPemilik = $stmtPemilik->fetchColumn();

                    if ($idPemilik !== false) {
                        if ($statusBaru === 'Check-in') {
                            hk_notif_pelanggan($pdo, $idPemilik, 'Check-in Berhasil', 'Check-in reservasi kamu dengan nomor #' . $idReservasi . ' sudah dicatat. Selamat menikmati menginap di Hotelku.', 'reservasi');
                        } else {
                            hk_notif_pelanggan($pdo, $idPemilik, 'Reservasi Dibatalkan', 'Reservasi kamu dengan nomor #' . $idReservasi . ' dibatalkan oleh pihak Hotelku.', 'reservasi');
                        }
                    }
                }

                hk_pesan_key_set('status');
                $this->redirect('admin/reservasi');
                }
                }
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $pesan = 'Gagal mengubah status reservasi.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// FILTER DAN PENCARIAN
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
        CAST(r.id_reservasi AS TEXT) ILIKE :cari
        OR p.nama_pelanggan ILIKE :cari
        OR p.email ILIKE :cari
    )";

    $parameter['cari'] = "%{$cari}%";
}

if ($filterStatus !== '') {
    $kondisi[] = "r.status_reservasi = :status";
    $parameter['status'] = $filterStatus;
}

$where = '';

if (!empty($kondisi)) {
    $where = 'WHERE ' . implode(' AND ', $kondisi);
}

// ========================================
// STATISTIK RESERVASI
// ========================================
try {
    $totalReservasi = (int) $pdo->query(
        "SELECT COUNT(*) FROM reservasi"
    )->fetchColumn();

    $statistikQuery = $pdo->query(
        "SELECT
            COUNT(*) FILTER (
                WHERE status_reservasi = 'Menunggu Konfirmasi'
            ) AS menunggu_pembayaran,

            COUNT(*) FILTER (
                WHERE status_reservasi = 'Dikonfirmasi'
            ) AS dikonfirmasi,

            COUNT(*) FILTER (
                WHERE status_reservasi = 'Selesai'
            ) AS selesai

         FROM reservasi"
    );

    $statistik = $statistikQuery->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    $totalReservasi = 0;

    $statistik = [
        'menunggu_pembayaran' => 0,
        'dikonfirmasi' => 0,
        'selesai' => 0
    ];

    $pesan = 'Gagal mengambil statistik reservasi.';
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
// AMBIL DAFTAR RESERVASI
// ========================================
try {
    $sqlJumlah = "
        SELECT COUNT(*)
        FROM reservasi r
        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar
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

    $sqlReservasi = "
        SELECT
            r.id_reservasi,
            r.id_pelanggan,
            r.id_karyawan,
            r.id_tipe_kamar,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,

            p.nama_pelanggan,
            p.email,
            p.no_telepon,

            tk.nama_tipe,
            tk.harga_permalam AS harga_tipe_kamar,

            COALESCE(dr.jumlah_kamar, 0) AS jumlah_kamar,
            COALESCE(dr.total_kamar, 0) AS total_kamar,
            COALESCE(tr.total_bayar, 0) AS total_bayar,
            tr.metode_pembayaran,
            tr.status_pembayaran

        FROM reservasi r

        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan

        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar

        LEFT JOIN (
            SELECT
                id_reservasi,
                COUNT(DISTINCT id_kamar) AS jumlah_kamar,
                SUM(harga_permalam * jumlah_malam) AS total_kamar
            FROM detail_reservasi
            GROUP BY id_reservasi
        ) dr
            ON dr.id_reservasi = r.id_reservasi

        LEFT JOIN (
            SELECT
                id_reservasi,
                SUM(total_bayar) AS total_bayar,
                MAX(metode_pembayaran) AS metode_pembayaran,
                MAX(status_pembayaran) AS status_pembayaran
            FROM transaksi
            GROUP BY id_reservasi
        ) tr
            ON tr.id_reservasi = r.id_reservasi

        $where

        ORDER BY r.id_reservasi DESC
        LIMIT :batas OFFSET :offset
    ";

    $stmtReservasi = $pdo->prepare($sqlReservasi);

    foreach ($parameter as $key => $value) {
        $stmtReservasi->bindValue(
            ':' . $key,
            $value,
            PDO::PARAM_STR
        );
    }

    $stmtReservasi->bindValue(
        ':batas',
        $batas,
        PDO::PARAM_INT
    );

    $stmtReservasi->bindValue(
        ':offset',
        $offset,
        PDO::PARAM_INT
    );

    $stmtReservasi->execute();

    $daftarReservasi = $stmtReservasi->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    $daftarReservasi = [];
    $totalHasil = 0;
    $totalHalaman = 1;

    $pesan = 'Gagal mengambil daftar reservasi. Periksa struktur tabel database.';
    $jenisPesan = 'danger';
}

// ========================================
// DETAIL RESERVASI
// ========================================
$detail = null;
$detailKamar = [];
$detailTamu = [];
$detailBiaya = [];

if (isset($_GET['detail'])) {
    $idDetail = filter_var(
        $_GET['detail'],
        FILTER_VALIDATE_INT
    );

    if ($idDetail) {
        try {
            $stmtDetail = $pdo->prepare(
                "SELECT
                    r.*,
                    p.nama_pelanggan,
                    p.email,
                    p.no_telepon,
                    p.alamat,
                    tk.nama_tipe,
                    tk.harga_permalam AS harga_tipe_kamar,
                    karyawan.nama AS nama_karyawan
                 FROM reservasi r
                 LEFT JOIN pelanggan p
                    ON p.id_pelanggan = r.id_pelanggan
                 LEFT JOIN tipe_kamar tk
                    ON tk.id_tipe_kamar = r.id_tipe_kamar
                 LEFT JOIN karyawan
                    ON karyawan.id_karyawan = r.id_karyawan
                 WHERE r.id_reservasi = :id"
            );

            $stmtDetail->execute(['id' => $idDetail]);
            $detail = $stmtDetail->fetch(PDO::FETCH_ASSOC);

            if ($detail) {
                $stmtKamar = $pdo->prepare(
                    "SELECT
                        dr.id_detail_reservasi,
                        dr.harga_permalam,
                        dr.jumlah_malam,
                        k.id_kamar,
                        k.nomor_kamar,
                        k.status_kamar
                     FROM detail_reservasi dr
                     LEFT JOIN kamar k
                        ON k.id_kamar = dr.id_kamar
                     WHERE dr.id_reservasi = :id
                     ORDER BY dr.id_detail_reservasi"
                );

                $stmtKamar->execute(['id' => $idDetail]);
                $detailKamar = $stmtKamar->fetchAll(PDO::FETCH_ASSOC);

                try {
                    $stmtTamu = $pdo->prepare(
                        "SELECT nama_tamu, jenis_identitas, no_identitas, no_telepon, email, permintaan_khusus, tamu_utama
                         FROM tamu_reservasi
                         WHERE id_reservasi = :id
                         ORDER BY tamu_utama DESC, id_tamu ASC"
                    );
                    $stmtTamu->execute(['id' => $idDetail]);
                    $detailTamu = $stmtTamu->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $exTamu) {
                    error_log('Detail reservasi (tamu): ' . $exTamu->getMessage());
                }

                // Biaya tambahan reservasi ini.
                try {
                    $stmtBiaya = $pdo->prepare(
                        "SELECT jenis, keterangan, jumlah, status
                         FROM biaya_tambahan
                         WHERE id_reservasi = :id
                         ORDER BY id_biaya ASC"
                    );
                    $stmtBiaya->execute(['id' => $idDetail]);
                    $detailBiaya = $stmtBiaya->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $exBiaya) {
                    error_log('Detail reservasi (biaya): ' . $exBiaya->getMessage());
                }
            }

        } catch (PDOException $ex) {
            $pesan = 'Gagal mengambil detail reservasi.';
            $jenisPesan = 'danger';
        }
    }
}

        $daftarPembayaran = $detail ? (new \App\Models\Transaksi())->daftarUntukReservasi((int) $detail['id_reservasi']) : [];
        $this->view('admin/reservasi', get_defined_vars());
    }
}
