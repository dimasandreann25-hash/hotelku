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

final class PengajuanController extends BaseAdminController
{
    /** Halaman lama: admin/pengajuan.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_pengajuan.php';

/**
 * Pengajuan pelanggan: ubah jadwal dan check-out.
 * Use case Admin: Mengelola Reservasi.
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
    'setuju' => ['Pengajuan disetujui dan data reservasi sudah diperbarui.', 'success'],
    'tolak' => ['Pengajuan ditolak dan pelanggan sudah diberi tahu.', 'success'],
    'biaya' => ['Biaya tambahan sudah dibuat. Check-out baru bisa disetujui setelah semua biaya lunas dan diverifikasi.', 'warning'],
];

if (($hkKunci = hk_pesan_key_take()) !== null && isset($pesanBawaan[$hkKunci])) {
    [$pesan, $jenisPesan] = $pesanBawaan[$hkKunci];
}

$statusPengajuan = ['Menunggu', 'Disetujui', 'Ditolak'];

// ========================================
// PROSES SETUJUI / TOLAK
// ========================================
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['aksi'])
    && in_array($_POST['aksi'], ['setujui', 'tolak'], true)
) {
    $aksi = $_POST['aksi'];
    $idPengajuan = filter_var($_POST['id_pengajuan'] ?? null, FILTER_VALIDATE_INT);
    $catatanStaf = trim((string) ($_POST['catatan_staf'] ?? ''));
    $catatanStaf = function_exists('mb_substr') ? mb_substr($catatanStaf, 0, 300) : substr($catatanStaf, 0, 300);

    if (!admin_csrf_valid($_POST['csrf_token'] ?? '')) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $jenisPesan = 'danger';
    } elseif (!$idPengajuan) {
        $pesan = 'Data pengajuan tidak valid.';
        $jenisPesan = 'danger';
    } elseif ($aksi === 'tolak' && $catatanStaf === '') {
        $pesan = 'Isi alasan penolakan agar pelanggan tahu penyebabnya.';
        $jenisPesan = 'danger';
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT
                    pg.id_pengajuan,
                    pg.id_reservasi,
                    pg.jenis,
                    pg.checkin_baru,
                    pg.checkout_baru,
                    pg.status AS status_pengajuan,
                    r.id_pelanggan,
                    r.id_tipe_kamar,
                    r.status_reservasi,
                    r.tanggal_checkin,
                    r.tanggal_checkout
                FROM pengajuan_reservasi pg
                JOIN reservasi r
                    ON r.id_reservasi = pg.id_reservasi
                WHERE pg.id_pengajuan = :id
                FOR UPDATE OF pg, r
            ");
            $stmt->execute(['id' => $idPengajuan]);
            $pg = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pg) {
                throw new RuntimeException('Pengajuan tidak ditemukan.');
            }

            if ($pg['status_pengajuan'] !== 'Menunggu') {
                throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
            }

            $idReservasi = (int) $pg['id_reservasi'];
            $idPelanggan = (int) $pg['id_pelanggan'];
            $statusReservasi = strtolower(trim((string) $pg['status_reservasi']));
            $labelJenis = $pg['jenis'] === 'ubah_jadwal' ? 'perubahan jadwal' : 'check-out';
            $arahRedirect = 'setuju';

            if ($aksi === 'tolak') {
                $upd = $pdo->prepare("UPDATE pengajuan_reservasi SET status = 'Ditolak', catatan_staf = :c, diproses_oleh = :adm, tanggal_diproses = CURRENT_TIMESTAMP WHERE id_pengajuan = :id");
                $upd->execute(['c' => $catatanStaf, 'adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idPengajuan]);

                hk_notif_pelanggan(
                    $pdo,
                    $idPelanggan,
                    'Pengajuan Ditolak',
                    'Pengajuan ' . $labelJenis . ' untuk reservasi #' . $idReservasi . ' ditolak. Alasan: ' . $catatanStaf,
                    'reservasi'
                );

                $arahRedirect = 'tolak';
            } elseif ($pg['jenis'] === 'ubah_jadwal') {
                // ------------------------------------
                // SETUJUI UBAH JADWAL
                // ------------------------------------
                if (!in_array($statusReservasi, ['menunggu konfirmasi', 'dikonfirmasi'], true)) {
                    throw new RuntimeException('Jadwal hanya dapat diubah sebelum check-in.');
                }

                $ci = DateTime::createFromFormat('Y-m-d', (string) $pg['checkin_baru']);
                $co = DateTime::createFromFormat('Y-m-d', (string) $pg['checkout_baru']);

                if (!$ci || !$co || $co <= $ci) {
                    throw new RuntimeException('Tanggal baru pada pengajuan tidak valid.');
                }

                $ciBaru = $ci->format('Y-m-d');
                $coBaru = $co->format('Y-m-d');
                $lamaBaru = (int) $ci->diff($co)->days;
                $lamaLama = (int) (new DateTime((string) $pg['tanggal_checkin']))
                    ->diff(new DateTime((string) $pg['tanggal_checkout']))->days;

                $stmt = $pdo->prepare("
                    SELECT 1
                    FROM detail_reservasi mine
                    JOIN detail_reservasi lain
                        ON lain.id_kamar = mine.id_kamar
                       AND lain.id_reservasi <> mine.id_reservasi
                    JOIN reservasi rl
                        ON rl.id_reservasi = lain.id_reservasi
                    WHERE mine.id_reservasi = :r
                      AND LOWER(TRIM(rl.status_reservasi)) IN ('menunggu konfirmasi', 'dikonfirmasi', 'check-in')
                      AND rl.tanggal_checkin < :co
                      AND rl.tanggal_checkout > :ci
                    LIMIT 1
                ");
                $stmt->execute(['r' => $idReservasi, 'co' => $coBaru, 'ci' => $ciBaru]);

                if ($stmt->fetchColumn()) {
                    throw new RuntimeException('Kamar bentrok dengan reservasi lain pada tanggal baru. Tolak pengajuan atau minta pelanggan memilih tanggal lain.');
                }

                if ($lamaBaru !== $lamaLama) {
                    $stmt = $pdo->prepare("SELECT 1 FROM transaksi WHERE id_reservasi = :r AND LOWER(TRIM(status_pembayaran)) <> 'ditolak' LIMIT 1");
                    $stmt->execute(['r' => $idReservasi]);

                    if ($stmt->fetchColumn()) {
                        throw new RuntimeException('Durasi menginap berubah dari ' . $lamaLama . ' ke ' . $lamaBaru . ' malam, tetapi reservasi sudah memiliki pembayaran. Tolak pengajuan dengan catatan, atau minta pelanggan mengajukan durasi yang sama.');
                    }

                    $pdo->prepare('UPDATE detail_reservasi SET jumlah_malam = :m WHERE id_reservasi = :r')
                        ->execute(['m' => $lamaBaru, 'r' => $idReservasi]);

                    $stmt = $pdo->prepare('SELECT COALESCE(SUM(harga_permalam * jumlah_malam), 0) FROM detail_reservasi WHERE id_reservasi = :r');
                    $stmt->execute(['r' => $idReservasi]);
                    $totalKamar = (float) $stmt->fetchColumn();

                    $pdo->prepare('UPDATE invoice SET total_kamar = :tk, total_tagihan = :tk2 + COALESCE(total_service, 0) WHERE id_reservasi = :r')
                        ->execute(['tk' => $totalKamar, 'tk2' => $totalKamar, 'r' => $idReservasi]);

                    $stmt = $pdo->prepare('SELECT nama_tipe, harga_permalam FROM tipe_kamar WHERE id_tipe_kamar = :t');
                    $stmt->execute(['t' => (int) $pg['id_tipe_kamar']]);
                    $tipe = $stmt->fetch(PDO::FETCH_ASSOC);
                    $namaTipe = $tipe['nama_tipe'] ?? 'Kamar';

                    $pdo->prepare("
                        UPDATE detail_invoice
                        SET keterangan = :k, jumlah = :m, subtotal = :s
                        WHERE id_invoice = (SELECT id_invoice FROM invoice WHERE id_reservasi = :r LIMIT 1)
                          AND keterangan LIKE 'Kamar %'
                    ")->execute([
                        'k' => 'Kamar ' . $namaTipe . ' (' . $lamaBaru . ' malam)',
                        'm' => $lamaBaru,
                        's' => $totalKamar,
                        'r' => $idReservasi,
                    ]);
                }

                $pdo->prepare('UPDATE reservasi SET tanggal_checkin = :ci, tanggal_checkout = :co, lama_menginap = :l WHERE id_reservasi = :r')
                    ->execute(['ci' => $ciBaru, 'co' => $coBaru, 'l' => $lamaBaru, 'r' => $idReservasi]);

                $pdo->prepare("UPDATE pengajuan_reservasi SET status = 'Disetujui', catatan_staf = :c, diproses_oleh = :adm, tanggal_diproses = CURRENT_TIMESTAMP WHERE id_pengajuan = :id")
                    ->execute(['c' => $catatanStaf !== '' ? $catatanStaf : null, 'adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idPengajuan]);

                hk_notif_pelanggan(
                    $pdo,
                    $idPelanggan,
                    'Perubahan Jadwal Disetujui',
                    'Jadwal reservasi #' . $idReservasi . ' diubah menjadi ' . $ci->format('d-m-Y') . ' sampai ' . $co->format('d-m-Y') . '.',
                    'reservasi'
                );
            } else {
                // ------------------------------------
                // SETUJUI CHECK-OUT
                // ------------------------------------
                if ($statusReservasi !== 'check-in') {
                    throw new RuntimeException('Check-out hanya dapat disetujui untuk reservasi berstatus Check-in.');
                }

                hk_buat_biaya_checkout($pdo, $idReservasi);

                if (hk_biaya_belum_lunas($pdo, $idReservasi) > 0) {
                    $pdo->commit();
                    hk_pesan_key_set('biaya');
                    $this->redirect('admin/pengajuan');
                }

                $pdo->prepare("UPDATE reservasi SET status_reservasi = 'Selesai' WHERE id_reservasi = :r")
                    ->execute(['r' => $idReservasi]);

                $pdo->prepare("UPDATE pengajuan_reservasi SET status = 'Disetujui', catatan_staf = :c, diproses_oleh = :adm, tanggal_diproses = CURRENT_TIMESTAMP WHERE id_pengajuan = :id")
                    ->execute(['c' => $catatanStaf !== '' ? $catatanStaf : null, 'adm' => ($_SESSION['id_karyawan'] ?? null), 'id' => $idPengajuan]);

                hk_notif_pelanggan(
                    $pdo,
                    $idPelanggan,
                    'Check-out Selesai',
                    'Check-out reservasi #' . $idReservasi . ' sudah diproses. Terima kasih telah menginap di Hotelku.',
                    'reservasi'
                );
            }

            $pdo->commit();
            hk_pesan_key_set($arahRedirect);
            $this->redirect('admin/pengajuan');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Proses pengajuan gagal: ' . $ex->getMessage());

            $pesan = $ex instanceof RuntimeException
                ? $ex->getMessage()
                : 'Pengajuan gagal diproses. Pastikan tabel pengajuan_reservasi dan biaya_tambahan sudah dibuat.';
            $jenisPesan = 'danger';
        }
    }
}

// ========================================
// FILTER DAN DATA
// ========================================
$filterStatus = trim((string) ($_GET['status'] ?? 'Menunggu'));

if ($filterStatus !== '' && !in_array($filterStatus, $statusPengajuan, true)) {
    $filterStatus = 'Menunggu';
}

$statistik = ['Menunggu' => 0, 'Disetujui' => 0, 'Ditolak' => 0];
$daftar = [];

try {
    $stmt = $pdo->query('SELECT status, COUNT(*) AS jumlah FROM pengajuan_reservasi GROUP BY status');

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $baris) {
        if (isset($statistik[$baris['status']])) {
            $statistik[$baris['status']] = (int) $baris['jumlah'];
        }
    }

    $sql = "
        SELECT
            pg.id_pengajuan,
            pg.id_reservasi,
            pg.jenis,
            pg.checkin_baru,
            pg.checkout_baru,
            pg.status,
            pg.catatan,
            pg.catatan_staf,
            pg.tanggal_pengajuan,
            r.status_reservasi,
            r.tanggal_checkin,
            r.tanggal_checkout,
            p.nama_pelanggan,
            tk.nama_tipe
        FROM pengajuan_reservasi pg
        JOIN reservasi r
            ON r.id_reservasi = pg.id_reservasi
        LEFT JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar
    ";

    $parameter = [];

    if ($filterStatus !== '') {
        $sql .= ' WHERE pg.status = :status';
        $parameter['status'] = $filterStatus;
    }

    $sql .= " ORDER BY CASE WHEN pg.status = 'Menunggu' THEN 0 ELSE 1 END, pg.id_pengajuan DESC LIMIT 100";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    $daftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Daftar pengajuan gagal: ' . $ex->getMessage());
    $pesan = 'Daftar pengajuan belum dapat dimuat. Pastikan tabel pengajuan_reservasi sudah dibuat.';
    $jenisPesan = 'danger';
}

        $this->view('admin/pengajuan', get_defined_vars());
    }
}
