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

final class PengajuanController extends BaseCustomerController
{
    /** Halaman lama: customer/proses_pengajuan.php */
    public function proses(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_proses_pengajuan.php';

/**
 * Pengajuan pelanggan: Perubahan Jadwal dan Check-out.
 * Disimpan di tabel pengajuan_reservasi (lihat database/tambahan.sql)
 * dan diproses oleh resepsionis/admin.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/reservasi');
}

$idPelanggan = (int) $_SESSION['id_pelanggan'];
$token = $_POST['csrf_token'] ?? '';
$tokenSesi = hk_csrf_token();
if (!is_string($token) || $token === '' || $tokenSesi === '' || !hash_equals($tokenSesi, $token)) {
    hk_flash_set('bad', 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    $this->redirect('customer/reservasi');
}

$idReservasi = filter_input(INPUT_POST, 'id_reservasi', FILTER_VALIDATE_INT);
$jenis = $_POST['jenis'] ?? '';
$catatan = trim((string) ($_POST['catatan'] ?? ''));
if (function_exists('mb_substr')) { $catatan = mb_substr($catatan, 0, 500); } else { $catatan = substr($catatan, 0, 500); }

// Denda keterlambatan check-out: persentase dari harga kamar per malam, untuk tiap hari terlambat.
// Ubah angka ini bila kebijakan hotel berbeda (0.5 = 50%).
if (!defined('HK_DENDA_TERLAMBAT_PERSEN')) { define('HK_DENDA_TERLAMBAT_PERSEN', 0.5); }

// Halaman tujuan setelah pengajuan; berubah ke halaman biaya tambahan bila ada biaya yang harus dibayar.
$tujuan = url('customer/reservasi') . '';
$adaBiayaTambahan = false;



try {
    if (!$idReservasi || !in_array($jenis, ['ubah_jadwal', 'check_out'], true)) {
        throw new RuntimeException('Data pengajuan tidak valid.');
    }

    $pdo->beginTransaction();

    $st = $pdo->prepare('SELECT status_reservasi, tanggal_checkin, tanggal_checkout FROM reservasi WHERE id_reservasi = :r AND id_pelanggan = :p FOR UPDATE');
    $st->execute(['r' => $idReservasi, 'p' => $idPelanggan]);
    $res = $st->fetch(PDO::FETCH_ASSOC);
    if (!$res) {
        throw new RuntimeException('Reservasi tidak ditemukan pada akunmu.');
    }
    $status = strtolower(trim((string) $res['status_reservasi']));

    $st = $pdo->prepare("SELECT 1 FROM pengajuan_reservasi WHERE id_reservasi = :r AND jenis = :j AND status = 'Menunggu' LIMIT 1");
    $st->execute(['r' => $idReservasi, 'j' => $jenis]);
    if ($st->fetchColumn()) {
        throw new RuntimeException('Pengajuan serupa masih menunggu diproses. Mohon tunggu konfirmasi dari hotel.');
    }

    $ciBaru = null;
    $coBaru = null;

    if ($jenis === 'ubah_jadwal') {
        if (!in_array($status, ['menunggu konfirmasi', 'dikonfirmasi'], true)) {
            throw new RuntimeException('Jadwal hanya dapat diubah sebelum check-in.');
        }
        $ci = hk_tanggal_valid(trim((string) ($_POST['checkin_baru'] ?? '')));
        $co = hk_tanggal_valid(trim((string) ($_POST['checkout_baru'] ?? '')));
        $hariIni = new DateTime('today');
        if (!$ci || !$co) { throw new RuntimeException('Tanggal baru tidak valid.'); }
        if ($ci < $hariIni) { throw new RuntimeException('Tanggal check-in baru tidak boleh sebelum hari ini.'); }
        if ($co <= $ci) { throw new RuntimeException('Tanggal check-out harus setelah check-in.'); }
        if ((int) $ci->diff($co)->days > 30) { throw new RuntimeException('Lama menginap maksimal 30 malam.'); }
        $ciBaru = $ci->format('Y-m-d');
        $coBaru = $co->format('Y-m-d');

        $st = $pdo->prepare("
            SELECT 1
            FROM detail_reservasi dr
            JOIN reservasi r2 ON r2.id_reservasi = dr.id_reservasi
            WHERE dr.id_kamar IN (SELECT id_kamar FROM detail_reservasi WHERE id_reservasi = :r)
              AND r2.id_reservasi <> :r2
              AND LOWER(TRIM(COALESCE(r2.status_reservasi, ''))) IN ('menunggu konfirmasi', 'dikonfirmasi', 'check-in')
              AND r2.tanggal_checkin < CAST(:co AS DATE)
              AND r2.tanggal_checkout > CAST(:ci AS DATE)
            LIMIT 1
        ");
        $st->execute(['r' => $idReservasi, 'r2' => $idReservasi, 'co' => $coBaru, 'ci' => $ciBaru]);
        if ($st->fetchColumn()) {
            throw new RuntimeException('Kamarmu sudah terisi pada tanggal tersebut. Coba pilih tanggal lain.');
        }
    } else {
        if ($status !== 'check-in') {
            throw new RuntimeException('Check-out hanya dapat diajukan saat kamu sedang menginap (status Check-in).');
        }
    }

    $ins = $pdo->prepare('INSERT INTO pengajuan_reservasi (id_reservasi, id_pelanggan, jenis, checkin_baru, checkout_baru, catatan) VALUES (:r, :p, :j, :ci, :co, :c)');
    $ins->execute(['r' => $idReservasi, 'p' => $idPelanggan, 'j' => $jenis, 'ci' => $ciBaru, 'co' => $coBaru, 'c' => $catatan !== '' ? $catatan : null]);

    $judul = $jenis === 'ubah_jadwal' ? 'Pengajuan Perubahan Jadwal Diterima' : 'Pengajuan Check-out Diterima';
    $pesan = $jenis === 'ubah_jadwal'
        ? 'Pengajuan perubahan jadwal untuk reservasi #' . $idReservasi . ' sudah kami terima dan menunggu persetujuan.'
        : 'Pengajuan check-out untuk reservasi #' . $idReservasi . ' sudah kami terima. Resepsionis akan memprosesnya.';
    $notif = $pdo->prepare('INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, :k, FALSE, NULL)');
    $notif->execute(['p' => $idPelanggan, 'j' => $judul, 'm' => $pesan, 'k' => 'reservasi']);

    // ========================================
    // ========================================
    if ($jenis === 'check_out') {
        $hariIniCo = new DateTime('today');
        $rencanaCo = new DateTime((string) $res['tanggal_checkout']);

        if ($hariIniCo > $rencanaCo) {
            $hariTerlambat = (int) $rencanaCo->diff($hariIniCo)->days;

            $st = $pdo->prepare('SELECT COALESCE(SUM(harga_permalam), 0) FROM detail_reservasi WHERE id_reservasi = :r');
            $st->execute(['r' => $idReservasi]);
            $hargaPerMalam = (float) $st->fetchColumn();

            $denda = round($hargaPerMalam * HK_DENDA_TERLAMBAT_PERSEN * $hariTerlambat, 2);

            $st = $pdo->prepare("SELECT 1 FROM biaya_tambahan WHERE id_reservasi = :r AND jenis = 'Keterlambatan Check-out' LIMIT 1");
            $st->execute(['r' => $idReservasi]);

            if ($denda > 0 && !$st->fetchColumn()) {
                $insBiaya = $pdo->prepare("INSERT INTO biaya_tambahan (id_reservasi, jenis, keterangan, jumlah, dibuat_oleh) VALUES (:r, 'Keterlambatan Check-out', :k, :j, 'sistem')");
                $insBiaya->execute([
                    'r' => $idReservasi,
                    'k' => 'Check-out terlambat ' . $hariTerlambat . ' hari dari jadwal ' . $rencanaCo->format('d-m-Y'),
                    'j' => $denda,
                ]);

                $notif->execute([
                    'p' => $idPelanggan,
                    'j' => 'Biaya Tambahan Check-out',
                    'm' => 'Ada biaya tambahan keterlambatan check-out untuk reservasi #' . $idReservasi . ' sebesar Rp ' . number_format($denda, 0, ',', '.') . '. Silakan selesaikan pembayarannya.',
                    'k' => 'pembayaran',
                ]);
            }
        }

        $st = $pdo->prepare("SELECT COUNT(*) FROM biaya_tambahan WHERE id_reservasi = :r AND status IN ('Belum Dibayar', 'Ditolak')");
        $st->execute(['r' => $idReservasi]);
        $adaBiayaTambahan = ((int) $st->fetchColumn()) > 0;
    }

    $pdo->commit();

    if ($adaBiayaTambahan) {
        $tujuan = url('customer/biaya_tambahan') . '';
        hk_flash_set('warning', 'Pengajuan check-out terkirim. Ada biaya tambahan yang perlu dibayar sebelum check-out selesai.');
    } else {
        hk_flash_set('ok', $jenis === 'ubah_jadwal'
            ? 'Pengajuan perubahan jadwal terkirim. Mohon tunggu persetujuan dari hotel.'
            : 'Pengajuan check-out terkirim. Resepsionis akan segera memprosesnya.');
    }
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    if ($ex instanceof RuntimeException) {
        hk_flash_set('bad', $ex->getMessage());
    } else {
        error_log('Pengajuan reservasi gagal: ' . $ex->getMessage());
        hk_flash_set('bad', 'Pengajuan belum berhasil karena kesalahan sistem. Pastikan tabel pengajuan_reservasi dan biaya_tambahan sudah dibuat (database/tambahan.sql dan database/tambahan_usecase_pelanggan.sql).');
    }
}
$this->redirect('' . $tujuan);

    }
}
