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

final class NotifikasiController extends BaseAdminController
{
    /** Halaman lama: admin/notifikasi.php */
    public function index(): void
    {
        extract($this->boot());

/**
 * Notifikasi admin: tugas yang menunggu tindakan dan riwayat notifikasi yang dikirim ke pelanggan.
 */


$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

$pesan = '';
$jenisPesan = 'danger';
$tugas = [];
$riwayat = [];
$ringkasan = ['total' => 0, 'dibaca' => 0];

$tambahTugas = function ($ikon, $judul, $keterangan, $href) use (&$tugas) {
    $tugas[] = ['ikon' => $ikon, 'judul' => $judul, 'keterangan' => $keterangan, 'href' => $href];
};

try {
    $st = $pdo->prepare(
        "SELECT COUNT(*) FROM reservasi
         WHERE tanggal_checkin = :hari AND status_reservasi IN ('Dikonfirmasi', 'Check-in')"
    );
    $st->execute([':hari' => date('Y-m-d')]);
    $jumlahCheckin = (int) $st->fetchColumn();

    if ($jumlahCheckin > 0) {
        $tambahTugas('bi-box-arrow-in-right', $jumlahCheckin . ' tamu check-in hari ini', 'Siapkan kamar dan proses kedatangan tamu.', url('admin/reservasi') . '');
    }

    $rows = $pdo->query(
        "SELECT id_reservasi, metode_pembayaran, total_bayar
         FROM transaksi
         WHERE LOWER(TRIM(status_pembayaran)) = 'menunggu verifikasi'
         ORDER BY id_reservasi DESC LIMIT 100"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $tambahTugas('bi-credit-card-fill', 'Verifikasi pembayaran #' . $r['id_reservasi'], rupiah($r['total_bayar']) . ' via ' . ($r['metode_pembayaran'] ?: '-'), url('admin/pembayaran') . '');
    }

    $rows = $pdo->query(
        "SELECT r.id_reservasi, p.nama_pelanggan, r.tanggal_checkin
         FROM reservasi r
         LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
         WHERE r.status_reservasi = 'Menunggu Konfirmasi'
         ORDER BY r.id_reservasi DESC LIMIT 100"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $tambahTugas('bi-calendar-check-fill', 'Reservasi #' . $r['id_reservasi'] . ' menunggu konfirmasi', ($r['nama_pelanggan'] ?: 'Pelanggan') . ' · check-in ' . tanggalIndonesia($r['tanggal_checkin']), url('admin/reservasi') . '');
    }

    $rows = $pdo->query(
        "SELECT id_reservasi, jenis
         FROM pengajuan_reservasi
         WHERE status = 'Menunggu'
         ORDER BY id_pengajuan DESC LIMIT 100"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $tambahTugas('bi-arrow-left-right', ($r['jenis'] === 'ubah_jadwal' ? 'Ubah jadwal' : 'Check-out') . ' reservasi #' . $r['id_reservasi'], 'Pengajuan pelanggan menunggu diproses.', url('admin/pengajuan') . '');
    }

    $rows = $pdo->query(
        "SELECT id_reservasi, jenis, jumlah
         FROM biaya_tambahan
         WHERE status = 'Menunggu Verifikasi'
         ORDER BY id_biaya DESC LIMIT 100"
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $tambahTugas('bi-receipt', 'Verifikasi biaya tambahan #' . $r['id_reservasi'], $r['jenis'] . ' · ' . rupiah($r['jumlah']), url('admin/biaya_tambahan') . '');
    }

    $ringkasan = $pdo->query(
        "SELECT COUNT(*) AS total, COUNT(*) FILTER (WHERE status_dibaca) AS dibaca FROM notifikasi"
    )->fetch(PDO::FETCH_ASSOC) ?: $ringkasan;

    $riwayat = $pdo->query(
        "SELECT n.judul, n.pesan, n.kategori, n.status_dibaca, n.tanggal_notifikasi, p.nama_pelanggan
         FROM notifikasi n
         LEFT JOIN pelanggan p ON p.id_pelanggan = n.id_pelanggan
         ORDER BY n.tanggal_notifikasi DESC, n.id_notifikasi DESC
         LIMIT 100"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('[admin/notifikasi] ' . $ex->getMessage());
    $pesan = 'Notifikasi belum dapat dimuat. Periksa koneksi dan struktur database.';
}

        $this->view('admin/notifikasi', get_defined_vars());
    }
}
