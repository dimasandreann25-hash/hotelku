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

final class NotifController extends BaseAdminController
{
    /** Halaman lama: admin/notif.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/admin_notif.php';

// Endpoint notifikasi admin (JSON). Hanya membaca data, tidak mengubah apa pun.

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['total' => 0, 'items' => []]);
    exit;
}



$items = [];
$total = 0;

// 1. Pembayaran menunggu verifikasi
try {
    $total_bayar = (int) $pdo->query(
        "SELECT COUNT(*) FROM transaksi
         WHERE LOWER(TRIM(status_pembayaran)) = 'menunggu verifikasi'"
    )->fetchColumn();

    if ($total_bayar > 0) {
        $total += $total_bayar;
        $rows = $pdo->query(
            "SELECT id_reservasi, metode_pembayaran, total_bayar
             FROM transaksi
             WHERE LOWER(TRIM(status_pembayaran)) = 'menunggu verifikasi'
             ORDER BY id_reservasi DESC LIMIT 4"
        )->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $r) {
            $items[] = [
                'type'  => 'bayar',
                'title' => 'Verifikasi pembayaran #' . $r['id_reservasi'],
                'desc'  => rp($r['total_bayar']) . ' via ' . ($r['metode_pembayaran'] ?: '-'),
                'href'  => url('admin/pembayaran') . '',
            ];
        }
    }
} catch (Throwable $e) {
}

// 2. Reservasi menunggu konfirmasi
try {
    $total_res = (int) $pdo->query(
        "SELECT COUNT(*) FROM reservasi
         WHERE status_reservasi = 'Menunggu Konfirmasi'"
    )->fetchColumn();

    if ($total_res > 0) {
        $total += $total_res;
        $rows = $pdo->query(
            "SELECT r.id_reservasi, p.nama_pelanggan, r.tanggal_checkin
             FROM reservasi r
             LEFT JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan
             WHERE r.status_reservasi = 'Menunggu Konfirmasi'
             ORDER BY r.id_reservasi DESC LIMIT 3"
        )->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $r) {
            $items[] = [
                'type'  => 'reservasi',
                'title' => 'Reservasi #' . $r['id_reservasi'] . ' menunggu konfirmasi',
                'desc'  => ($r['nama_pelanggan'] ?: 'Pelanggan') . ' · check-in ' . $r['tanggal_checkin'],
                'href'  => url('admin/reservasi') . '',
            ];
        }
    }
} catch (Throwable $e) {
}

// 2B. Pengajuan ubah jadwal / check-out yang menunggu diproses
try {
    $total_pg = (int) $pdo->query(
        "SELECT COUNT(*) FROM pengajuan_reservasi WHERE status = 'Menunggu'"
    )->fetchColumn();

    if ($total_pg > 0) {
        $total += $total_pg;
        $rows = $pdo->query(
            "SELECT id_reservasi, jenis
             FROM pengajuan_reservasi
             WHERE status = 'Menunggu'
             ORDER BY id_pengajuan DESC LIMIT 3"
        )->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $r) {
            $items[] = [
                'type'  => 'reservasi',
                'title' => ($r['jenis'] === 'ubah_jadwal' ? 'Ubah jadwal' : 'Check-out') . ' reservasi #' . $r['id_reservasi'],
                'desc'  => 'Pengajuan pelanggan menunggu diproses.',
                'href'  => url('admin/pengajuan') . '',
            ];
        }
    }
} catch (Throwable $e) {
}

// 2C. Pembayaran biaya tambahan menunggu verifikasi
try {
    $total_bt = (int) $pdo->query(
        "SELECT COUNT(*) FROM biaya_tambahan WHERE status = 'Menunggu Verifikasi'"
    )->fetchColumn();

    if ($total_bt > 0) {
        $total += $total_bt;
        $rows = $pdo->query(
            "SELECT id_reservasi, jenis, jumlah
             FROM biaya_tambahan
             WHERE status = 'Menunggu Verifikasi'
             ORDER BY id_biaya DESC LIMIT 3"
        )->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $r) {
            $items[] = [
                'type'  => 'bayar',
                'title' => 'Verifikasi biaya tambahan #' . $r['id_reservasi'],
                'desc'  => $r['jenis'] . ' · ' . rp($r['jumlah']),
                'href'  => url('admin/biaya_tambahan') . '',
            ];
        }
    }
} catch (Throwable $e) {
}

// 3. Check-in hari ini
try {
    $st = $pdo->prepare(
        "SELECT COUNT(*) FROM reservasi
         WHERE tanggal_checkin = :hari AND status_reservasi <> 'Selesai'"
    );
    $st->execute([':hari' => date('Y-m-d')]);
    $checkin = (int) $st->fetchColumn();

    if ($checkin > 0) {
        $total += $checkin;
        array_unshift($items, [
            'type'  => 'checkin',
            'title' => $checkin . ' tamu check-in hari ini',
            'desc'  => 'Siapkan kamar dan proses kedatangan tamu.',
            'href'  => url('admin/reservasi') . '',
        ]);
    }
} catch (Throwable $e) {
}

echo json_encode(
    ['total' => $total, 'items' => $items],
    JSON_UNESCAPED_UNICODE
);

    }
}
