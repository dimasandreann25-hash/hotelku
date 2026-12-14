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

final class LayananController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/layanan.php */
    public function index(): void
    {
        extract($this->boot());

rsPastikanTabel($pdo);

$tokenAksi = rsToken();
$idPilih = (int) ($_GET['res'] ?? 0);

/* ================================================================== */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_layanan'])) {
    $aksi = (string) $_POST['aksi_layanan'];
    $idRes = filter_var($_POST['id_reservasi'] ?? null, FILTER_VALIDATE_INT);
    $tujuan = url('resepsionis/layanan') . '' . ($idRes ? '?res=' . (int) $idRes : '');

    try {
        if (!in_array($aksi, ['tambah', 'batal'], true) || !$idRes || !rsCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        $pdo->beginTransaction();

        $st = $pdo->prepare("SELECT status_reservasi FROM reservasi WHERE id_reservasi = :id FOR UPDATE");
        $st->execute([':id' => $idRes]);
        $statusRes = $st->fetchColumn();
        if ($statusRes === false) {
            throw new RuntimeException('Reservasi tidak ditemukan.');
        }

        if ($aksi === 'tambah') {
            if (trim((string) $statusRes) !== 'Check-in') {
                throw new RuntimeException('Layanan tambahan hanya dapat dicatat untuk tamu yang sedang menginap (status Check-in).');
            }
            $idService = filter_var($_POST['id_service'] ?? null, FILTER_VALIDATE_INT);
            $jumlah = filter_var($_POST['jumlah'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
            if (!$idService) {
                throw new RuntimeException('Pilih layanan yang digunakan tamu.');
            }
            if (!$jumlah) {
                throw new RuntimeException('Jumlah layanan harus antara 1 sampai 50.');
            }
            $catatan = substr(trim((string) ($_POST['catatan'] ?? '')), 0, 200);

            $st = $pdo->prepare("SELECT id_service, nama_service, harga_service FROM layanan_service WHERE id_service = :id");
            $st->execute([':id' => $idService]);
            $svc = $st->fetch(PDO::FETCH_ASSOC);
            if (!$svc) {
                throw new RuntimeException('Layanan tidak ditemukan di katalog hotel.');
            }

            $pdo->prepare("
                INSERT INTO pemakaian_layanan (id_reservasi, id_service, nama_service, harga_satuan, jumlah, catatan, dicatat_oleh)
                VALUES (:r, :s, :n, :h, :j, :c, :p)
            ")->execute([
                ':r' => $idRes, ':s' => $svc['id_service'], ':n' => $svc['nama_service'],
                ':h' => $svc['harga_service'], ':j' => $jumlah, ':c' => $catatan, ':p' => $namaResepsionis,
            ]);

            $pdo->commit();
            rsFlash('ok', $svc['nama_service'] . ' x' . $jumlah . ' (' . rupiah((float) $svc['harga_service'] * $jumlah) . ') dicatat untuk RES-' . $idRes . '. Biaya akan ditagihkan saat check-out.');
        } else {
            $idPemakaian = filter_var($_POST['id_pemakaian'] ?? null, FILTER_VALIDATE_INT);
            if (!$idPemakaian) {
                throw new RuntimeException('Catatan layanan tidak valid.');
            }
            $st = $pdo->prepare("
                UPDATE pemakaian_layanan SET status_tagihan = 'Dibatalkan'
                WHERE id_pemakaian = :p AND id_reservasi = :r AND status_tagihan = 'Belum Ditagih'
            ");
            $st->execute([':p' => $idPemakaian, ':r' => $idRes]);
            if ($st->rowCount() < 1) {
                throw new RuntimeException('Catatan ini tidak dapat dibatalkan karena sudah ditagih atau sudah dibatalkan.');
            }
            $pdo->commit();
            rsFlash('warn', 'Catatan layanan dibatalkan dan tidak akan ditagihkan.');
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            rsFlash('err', $ex->getMessage());
        } else {
            error_log('Pencatatan layanan gagal: ' . $ex->getMessage());
            rsFlash('err', 'Layanan belum dapat dicatat karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('' . $tujuan);
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = rsAmbilFlash();
$pesanError = '';
$tamu = [];
$katalog = [];
$riwayat = [];
$stat = ['menginap' => 0, 'hari_ini' => 0, 'nilai_hari_ini' => 0.0, 'belum_ditagih' => 0.0];

try {
    $katalog = rsKatalogLayanan($pdo);

    $tamu = $pdo->query("
        SELECT r.id_reservasi, p.nama_pelanggan, r.tanggal_checkout,
               COALESCE(STRING_AGG(DISTINCT k.nomor_kamar, ', '), '-') AS nomor_kamar
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN detail_reservasi dr ON dr.id_reservasi = r.id_reservasi
        LEFT JOIN kamar k ON k.id_kamar = dr.id_kamar
        WHERE r.status_reservasi = 'Check-in'
        GROUP BY r.id_reservasi, p.nama_pelanggan, r.tanggal_checkout
        ORDER BY r.id_reservasi DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    $stat['menginap'] = count($tamu);

    $hariIni = date('Y-m-d');
    $st = $pdo->prepare("
        SELECT COUNT(*) AS n, COALESCE(SUM(harga_satuan * jumlah), 0) AS nilai
        FROM pemakaian_layanan
        WHERE status_tagihan <> 'Dibatalkan' AND CAST(dicatat_pada AS DATE) = :h
    ");
    $st->execute([':h' => $hariIni]);
    $r = $st->fetch(PDO::FETCH_ASSOC);
    $stat['hari_ini'] = (int) ($r['n'] ?? 0);
    $stat['nilai_hari_ini'] = (float) ($r['nilai'] ?? 0);

    $stat['belum_ditagih'] = (float) $pdo->query("
        SELECT COALESCE(SUM(harga_satuan * jumlah), 0) FROM pemakaian_layanan WHERE status_tagihan = 'Belum Ditagih'
    ")->fetchColumn();

    if ($idPilih > 0) {
        $st = $pdo->prepare("
            SELECT pl.id_pemakaian, pl.id_reservasi, pl.nama_service, pl.harga_satuan, pl.jumlah,
                   (pl.harga_satuan * pl.jumlah) AS subtotal, pl.catatan, pl.status_tagihan, pl.dicatat_oleh, pl.dicatat_pada
            FROM pemakaian_layanan pl
            WHERE pl.id_reservasi = :id
            ORDER BY pl.dicatat_pada DESC, pl.id_pemakaian DESC
            LIMIT 50
        ");
        $st->execute([':id' => $idPilih]);
    } else {
        $st = $pdo->query("
            SELECT pl.id_pemakaian, pl.id_reservasi, pl.nama_service, pl.harga_satuan, pl.jumlah,
                   (pl.harga_satuan * pl.jumlah) AS subtotal, pl.catatan, pl.status_tagihan, pl.dicatat_oleh, pl.dicatat_pada
            FROM pemakaian_layanan pl
            ORDER BY pl.dicatat_pada DESC, pl.id_pemakaian DESC
            LIMIT 20
        ");
    }
    $riwayat = $st->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $exception) {
    error_log('Halaman layanan resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data layanan belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

        $this->view('resepsionis/layanan', get_defined_vars());
    }
}
