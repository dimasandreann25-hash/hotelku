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

final class LayananController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/layanan.php */
    public function index(): void
    {
        extract($this->boot());

$tab = $_GET['tab'] ?? 'menunggu';
if (!in_array($tab, ['menunggu', 'dilayani', 'selesai', 'semua'], true)) {
    $tab = 'menunggu';
}
$tokenAksi = kyToken();

/* ================================================================== */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['aksi_karyawan'] ?? '', ['mulai', 'selesai', 'kembali'], true)) {
    $aksi = (string) $_POST['aksi_karyawan'];
    $sumber = (string) ($_POST['sumber'] ?? '');
    $idSumber = filter_var($_POST['id_sumber'] ?? null, FILTER_VALIDATE_INT);

    try {
        if (!in_array($sumber, ['pemakaian', 'detail'], true) || !$idSumber || !kyCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        $pdo->beginTransaction();

        if ($sumber === 'pemakaian') {
            $st = $pdo->prepare("SELECT id_reservasi, nama_service FROM pemakaian_layanan WHERE id_pemakaian = :i AND status_tagihan <> 'Dibatalkan'");
        } else {
            $st = $pdo->prepare("SELECT ds.id_reservasi, COALESCE(ls.nama_service, 'Layanan hotel') AS nama_service FROM detail_service ds LEFT JOIN layanan_service ls ON ls.id_service = ds.id_service WHERE ds.id_detail_service = :i");
        }
        $st->execute([':i' => $idSumber]);
        $sumberData = $st->fetch(PDO::FETCH_ASSOC);
        if (!$sumberData) {
            throw new RuntimeException('Permintaan layanan tidak ditemukan atau sudah dibatalkan.');
        }
        $idRes = (int) $sumberData['id_reservasi'];
        $namaLayanan = (string) $sumberData['nama_service'];

        if ($aksi === 'mulai') {
            $st = $pdo->prepare("
                INSERT INTO pelayanan_layanan (sumber, id_sumber, id_reservasi, status, petugas, mulai_pada)
                VALUES (:s, :i, :r, 'Dilayani', :p, NOW())
                ON CONFLICT (sumber, id_sumber) DO UPDATE
                    SET status = 'Dilayani', petugas = EXCLUDED.petugas, mulai_pada = COALESCE(pelayanan_layanan.mulai_pada, NOW())
                    WHERE pelayanan_layanan.status = 'Menunggu'
            ");
            $st->execute([':s' => $sumber, ':i' => $idSumber, ':r' => $idRes, ':p' => $namaKaryawan]);
            if ($st->rowCount() < 1) {
                throw new RuntimeException('Layanan ini sudah dikerjakan petugas lain atau sudah selesai.');
            }
            $pesan = 'Kamu mulai melayani ' . $namaLayanan . ' (RES-' . $idRes . ').';
        } elseif ($aksi === 'selesai') {
            $catatan = substr(trim((string) ($_POST['catatan'] ?? '')), 0, 200);
            $st = $pdo->prepare("
                INSERT INTO pelayanan_layanan (sumber, id_sumber, id_reservasi, status, catatan, petugas, mulai_pada, selesai_pada)
                VALUES (:s, :i, :r, 'Selesai', :c, :p, NOW(), NOW())
                ON CONFLICT (sumber, id_sumber) DO UPDATE
                    SET status = 'Selesai', catatan = EXCLUDED.catatan, petugas = EXCLUDED.petugas,
                        mulai_pada = COALESCE(pelayanan_layanan.mulai_pada, NOW()), selesai_pada = NOW()
                    WHERE pelayanan_layanan.status <> 'Selesai'
            ");
            $st->execute([':s' => $sumber, ':i' => $idSumber, ':r' => $idRes, ':c' => $catatan, ':p' => $namaKaryawan]);
            if ($st->rowCount() < 1) {
                throw new RuntimeException('Layanan ini sudah ditandai selesai sebelumnya.');
            }
            $pesan = $namaLayanan . ' untuk RES-' . $idRes . ' ditandai selesai. Terima kasih!';
        } else {
            $st = $pdo->prepare("
                UPDATE pelayanan_layanan SET status = 'Menunggu', mulai_pada = NULL
                WHERE sumber = :s AND id_sumber = :i AND status = 'Dilayani'
            ");
            $st->execute([':s' => $sumber, ':i' => $idSumber]);
            if ($st->rowCount() < 1) {
                throw new RuntimeException('Hanya layanan berstatus Dilayani yang dapat dikembalikan ke antrean.');
            }
            $pesan = $namaLayanan . ' dikembalikan ke antrean.';
        }

        $pdo->commit();
        kyFlash($aksi === 'kembali' ? 'warn' : 'ok', $pesan);
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Pelayanan layanan gagal: ' . $ex->getMessage());
            kyFlash('err', 'Aksi belum dapat diproses karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('karyawan/layanan?tab=' . urlencode($tab));
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = kyAmbilFlash();
$pesanError = '';
$semua = [];
try {
    $semua = kyAntreanLayanan($pdo);
} catch (Throwable $exception) {
    error_log('Halaman layanan karyawan gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Antrean layanan belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$hitung = ['Menunggu' => 0, 'Dilayani' => 0, 'Selesai' => 0];
foreach ($semua as $l) {
    if (isset($hitung[$l['status']])) {
        $hitung[$l['status']]++;
    }
}
$petaTab = ['menunggu' => 'Menunggu', 'dilayani' => 'Dilayani', 'selesai' => 'Selesai'];
$daftar = array_values(array_filter($semua, static function ($l) use ($tab, $petaTab) {
    return $tab === 'semua' || $l['status'] === $petaTab[$tab];
}));

        $this->view('karyawan/layanan', get_defined_vars());
    }
}
