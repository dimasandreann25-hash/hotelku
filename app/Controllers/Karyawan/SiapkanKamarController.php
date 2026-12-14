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

final class SiapkanKamarController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/siapkan_kamar.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/karyawan_siapkan_kamar.php';

$tab = $_GET['tab'] ?? 'belum';
if (!in_array($tab, ['belum', 'siap', 'semua'], true)) {
    $tab = 'belum';
}
$tokenAksi = kyToken();

/* ================================================================== */
/* USE CASE: Menyiapkan Kamar                                          */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi_karyawan'] ?? '') === 'siapkan') {
    $idRes = filter_var($_POST['id_reservasi'] ?? null, FILTER_VALIDATE_INT);
    $idKamar = filter_var($_POST['id_kamar'] ?? null, FILTER_VALIDATE_INT);

    try {
        if (!$idRes || !$idKamar || !kyCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        $pdo->beginTransaction();

        $st = $pdo->prepare("SELECT status_reservasi FROM reservasi WHERE id_reservasi = :id FOR UPDATE");
        $st->execute([':id' => $idRes]);
        if (trim((string) $st->fetchColumn()) !== 'Dikonfirmasi') {
            throw new RuntimeException('Kamar hanya dapat disiapkan untuk reservasi berstatus Dikonfirmasi.');
        }

        $st = $pdo->prepare("
            SELECT k.nomor_kamar, k.status_kamar
            FROM detail_reservasi dr INNER JOIN kamar k ON k.id_kamar = dr.id_kamar
            WHERE dr.id_reservasi = :r AND dr.id_kamar = :k
            FOR UPDATE OF k
        ");
        $st->execute([':r' => $idRes, ':k' => $idKamar]);
        $kamar = $st->fetch(PDO::FETCH_ASSOC);
        if (!$kamar) {
            throw new RuntimeException('Kamar tersebut bukan bagian dari reservasi ini.');
        }
        $statusKamar = strtolower(trim((string) $kamar['status_kamar']));
        if (!in_array($statusKamar, ['tersedia'], true)) {
            throw new RuntimeException('Kamar ' . $kamar['nomor_kamar'] . ' belum bisa disiapkan karena statusnya ' . trim((string) $kamar['status_kamar']) . '. Bersihkan atau perbaiki dahulu.');
        }

        $st = $pdo->prepare("SELECT COUNT(*) FROM persiapan_kamar WHERE id_reservasi = :r AND id_kamar = :k");
        $st->execute([':r' => $idRes, ':k' => $idKamar]);
        if ((int) $st->fetchColumn() > 0) {
            throw new RuntimeException('Kamar ' . $kamar['nomor_kamar'] . ' sudah ditandai siap untuk reservasi ini.');
        }

        $cek = $_POST['cek'] ?? [];
        $hasilCek = [];
        foreach (KY_CEK_SIAPKAN as $kunci => $label) {
            if (!is_array($cek) || ($cek[$kunci] ?? '') !== '1') {
                throw new RuntimeException('Semua poin persiapan harus dicentang sebelum kamar ditandai siap.');
            }
            $hasilCek[$kunci] = true;
        }
        $catatan = substr(trim((string) ($_POST['catatan'] ?? '')), 0, 300);

        $pdo->prepare("
            INSERT INTO persiapan_kamar (id_reservasi, id_kamar, checklist, catatan, petugas)
            VALUES (:r, :k, :c, :n, :p)
        ")->execute([':r' => $idRes, ':k' => $idKamar, ':c' => json_encode($hasilCek), ':n' => $catatan, ':p' => $namaKaryawan]);

        $pdo->commit();
        kyFlash('ok', 'Kamar ' . $kamar['nomor_kamar'] . ' ditandai siap untuk tamu reservasi RES-' . $idRes . '. Terima kasih!');
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Persiapan kamar gagal: ' . $ex->getMessage());
            kyFlash('err', 'Kamar belum dapat ditandai siap karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('karyawan/siapkan_kamar?tab=' . urlencode($tab));
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = kyAmbilFlash();
$pesanError = '';
$semua = [];
try {
    $semua = kyDaftarPersiapan($pdo);
} catch (Throwable $exception) {
    error_log('Halaman siapkan kamar gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data persiapan kamar belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$jumlahBelum = 0;
$jumlahSiap = 0;
foreach ($semua as $r) {
    if (empty($r['siap_pada'])) {
        $jumlahBelum++;
    } else {
        $jumlahSiap++;
    }
}
$daftar = array_values(array_filter($semua, static function ($r) use ($tab) {
    if ($tab === 'belum') {
        return empty($r['siap_pada']);
    }
    if ($tab === 'siap') {
        return !empty($r['siap_pada']);
    }
    return true;
}));

        $this->view('karyawan/siapkan_kamar', get_defined_vars());
    }
}
