<?php
namespace App\Controllers\Karyawan;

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

final class DashboardController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/dashboard.php */
    public function index(): void
    {
        extract($this->boot());

$flash = kyAmbilFlash();
$pesanError = '';
$stat = ['total' => 0, 'tersedia' => 0, 'terisi' => 0, 'perawatan' => 0];
$aktivitas = [];
$tugas = ['siapkan' => 0, 'layanan' => 0, 'periksa' => 0, 'bersihkan' => 0, 'kerusakan' => 0];

try {
    $tugas = kyHitungTugas($pdo);
    $s = $pdo->query("SELECT
            COUNT(*) AS total,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'tersedia') AS tersedia,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'terisi') AS terisi,
            COUNT(*) FILTER (WHERE LOWER(TRIM(status_kamar)) = 'perawatan') AS perawatan
        FROM kamar")->fetch(PDO::FETCH_ASSOC);
    if ($s) {
        foreach ($stat as $kunci => $nilai) {
            $stat[$kunci] = (int) ($s[$kunci] ?? 0);
        }
    }
    $aktivitas = kyAktivitasSaya($pdo, $namaKaryawan, 6);
} catch (Throwable $exception) {
    error_log('Dashboard karyawan gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Sebagian data belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$okupansi = $stat['total'] > 0 ? (int) round($stat['terisi'] / $stat['total'] * 100) : 0;
$jam = (int) date('G');
$salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
$panggilan = $profil['nama_panggilan'] !== '' ? $profil['nama_panggilan'] : trim(explode(' ', trim($namaKaryawan))[0]);
$totalTugas = $tugas['siapkan'] + $tugas['layanan'] + $tugas['periksa'] + $tugas['bersihkan'];
$petuah = kyPetuah();
$ikonAktivitas = ['siapkan' => 'bed', 'layanan' => 'service', 'periksa' => 'clipboard', 'bersih' => 'broom'];

        $this->view('karyawan/dashboard', get_defined_vars());
    }
}
