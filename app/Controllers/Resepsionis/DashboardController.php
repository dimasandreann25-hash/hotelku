<?php
namespace App\Controllers\Resepsionis;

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

final class DashboardController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/dashboard.php */
    public function index(): void
    {
        extract($this->boot());

rsPastikanTabel($pdo);

$pesanError = '';
$stat = ['menunggu' => 0, 'siap' => 0, 'menginap' => 0, 'tersedia' => 0, 'masuk_hari_ini' => 0, 'keluar_hari_ini' => 0, 'terisi' => 0, 'total_kamar' => 0, 'perawatan' => 0];
$kedatangan = [];
$keberangkatan = [];
$terbaru = [];

try {
    $hariIni = date('Y-m-d');

    foreach ($pdo->query("SELECT TRIM(status_reservasi) AS s, COUNT(*) AS n FROM reservasi GROUP BY TRIM(status_reservasi)")->fetchAll(PDO::FETCH_ASSOC) as $b) {
        if ($b['s'] === 'Menunggu Konfirmasi') {
            $stat['menunggu'] = (int) $b['n'];
        } elseif ($b['s'] === 'Dikonfirmasi') {
            $stat['siap'] = (int) $b['n'];
        } elseif ($b['s'] === 'Check-in') {
            $stat['menginap'] = (int) $b['n'];
        }
    }

    foreach ($pdo->query("SELECT LOWER(TRIM(status_kamar)) AS s, COUNT(*) AS n FROM kamar GROUP BY LOWER(TRIM(status_kamar))")->fetchAll(PDO::FETCH_ASSOC) as $b) {
        $stat['total_kamar'] += (int) $b['n'];
        if ($b['s'] === 'tersedia') {
            $stat['tersedia'] = (int) $b['n'];
        } elseif ($b['s'] === 'terisi') {
            $stat['terisi'] = (int) $b['n'];
        } else {
            $stat['perawatan'] += (int) $b['n'];
        }
    }

    $st = $pdo->prepare("
        SELECT r.id_reservasi, p.nama_pelanggan, tk.nama_tipe, r.tanggal_checkin, r.tanggal_checkout,
               COALESCE((SELECT STRING_AGG(k.nomor_kamar, ', ') FROM detail_reservasi dr INNER JOIN kamar k ON k.id_kamar = dr.id_kamar WHERE dr.id_reservasi = r.id_reservasi), '-') AS nomor_kamar
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
        WHERE r.status_reservasi = 'Dikonfirmasi' AND r.tanggal_checkin = :h
        ORDER BY r.id_reservasi ASC
        LIMIT 6
    ");
    $st->execute([':h' => $hariIni]);
    $kedatangan = $st->fetchAll(PDO::FETCH_ASSOC);

    $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Dikonfirmasi' AND tanggal_checkin = :h");
    $st->execute([':h' => $hariIni]);
    $stat['masuk_hari_ini'] = (int) $st->fetchColumn();

    $st = $pdo->prepare("
        SELECT r.id_reservasi, p.nama_pelanggan, tk.nama_tipe, r.tanggal_checkin, r.tanggal_checkout,
               COALESCE((SELECT STRING_AGG(k.nomor_kamar, ', ') FROM detail_reservasi dr INNER JOIN kamar k ON k.id_kamar = dr.id_kamar WHERE dr.id_reservasi = r.id_reservasi), '-') AS nomor_kamar
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
        WHERE r.status_reservasi = 'Check-in' AND r.tanggal_checkout <= :h
        ORDER BY r.tanggal_checkout ASC, r.id_reservasi ASC
        LIMIT 6
    ");
    $st->execute([':h' => $hariIni]);
    $keberangkatan = $st->fetchAll(PDO::FETCH_ASSOC);

    $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Check-in' AND tanggal_checkout <= :h");
    $st->execute([':h' => $hariIni]);
    $stat['keluar_hari_ini'] = (int) $st->fetchColumn();

    $terbaru = $pdo->query("
        SELECT r.id_reservasi, p.nama_pelanggan, tk.nama_tipe, r.tanggal_checkin, r.tanggal_checkout, r.status_reservasi
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
        ORDER BY r.id_reservasi DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $exception) {
    error_log('Dashboard resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Sebagian data dashboard belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$okupansi = $stat['total_kamar'] > 0 ? (int) round($stat['terisi'] / $stat['total_kamar'] * 100) : 0;
$jam = (int) date('G');
$salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
$namaDepan = trim(explode(' ', trim($namaResepsionis))[0]);
$bulanSingkat = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

        $this->view('resepsionis/dashboard', get_defined_vars());
    }
}
