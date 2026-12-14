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

final class PeriksaKamarController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/periksa_kamar.php */
    public function index(): void
    {
        extract($this->boot());

$tab = $_GET['tab'] ?? 'periksa';
if (!in_array($tab, ['periksa', 'kerusakan'], true)) {
    $tab = 'periksa';
}
$tokenAksi = kyToken();

/* ================================================================== */
/*   extend : Mencatat Kerusakan dan Denda                             */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi_karyawan'] ?? '') === 'periksa') {
    $idKamar = filter_var($_POST['id_kamar'] ?? null, FILTER_VALIDATE_INT);
    $idRes = filter_var($_POST['id_reservasi'] ?? 0, FILTER_VALIDATE_INT);
    $idRes = $idRes ? (int) $idRes : 0;

    try {
        if (!$idKamar || !kyCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        $pdo->beginTransaction();

        $st = $pdo->prepare("SELECT nomor_kamar, status_kamar FROM kamar WHERE id_kamar = :k FOR UPDATE");
        $st->execute([':k' => $idKamar]);
        $kamar = $st->fetch(PDO::FETCH_ASSOC);
        if (!$kamar) {
            throw new RuntimeException('Kamar tidak ditemukan.');
        }

        if ($idRes > 0) {
            $st = $pdo->prepare("
                SELECT r.status_reservasi
                FROM reservasi r INNER JOIN detail_reservasi dr ON dr.id_reservasi = r.id_reservasi
                WHERE r.id_reservasi = :r AND dr.id_kamar = :k
                LIMIT 1
            ");
            $st->execute([':r' => $idRes, ':k' => $idKamar]);
            $statusRes = trim((string) $st->fetchColumn());
            if (!in_array($statusRes, ['Check-in', 'Selesai'], true)) {
                throw new RuntimeException('Reservasi terkait tidak valid untuk pemeriksaan kamar ini.');
            }
        }

        $kondisi = $_POST['kondisi'] ?? [];
        $deskripsi = $_POST['desk'] ?? [];
        $denda = $_POST['denda'] ?? [];
        $hasil = [];
        $kerusakan = [];
        foreach (KY_ITEM_PERIKSA as $kunci => $label) {
            $nilai = is_array($kondisi) ? (string) ($kondisi[$kunci] ?? '') : '';
            if (!in_array($nilai, ['Baik', 'Rusak', 'Hilang'], true)) {
                throw new RuntimeException('Pilih kondisi untuk setiap bagian kamar yang diperiksa.');
            }
            $hasil[$kunci] = $nilai;

            // --- extend: Mencatat Kerusakan dan Denda ---
            if ($nilai !== 'Baik') {
                $teks = substr(trim((string) (is_array($deskripsi) ? ($deskripsi[$kunci] ?? '') : '')), 0, 300);
                if (strlen($teks) < 3) {
                    throw new RuntimeException('Jelaskan kerusakan atau kehilangan pada "' . $label . '".');
                }
                $nominal = (float) str_replace(',', '.', (string) (is_array($denda) ? ($denda[$kunci] ?? '0') : '0'));
                if (!is_finite($nominal) || $nominal < 0 || $nominal > 50000000) {
                    throw new RuntimeException('Nominal denda pada "' . $label . '" tidak valid (0 sampai 50.000.000).');
                }
                $kerusakan[] = ['item' => $label, 'jenis' => $nilai, 'deskripsi' => $teks, 'denda' => $nominal];
            }
        }
        $catatan = substr(trim((string) ($_POST['catatan'] ?? '')), 0, 300);
        $adaKerusakan = count($kerusakan) > 0;

        $st = $pdo->prepare("
            INSERT INTO pemeriksaan_kamar (id_kamar, id_reservasi, hasil, ada_kerusakan, catatan, petugas)
            VALUES (:k, :r, :h, :a, :c, :p)
            RETURNING id_pemeriksaan
        ");
        $st->bindValue(':k', $idKamar, PDO::PARAM_INT);
        $st->bindValue(':r', $idRes > 0 ? $idRes : null, $idRes > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $st->bindValue(':h', json_encode($hasil), PDO::PARAM_STR);
        $st->bindValue(':a', $adaKerusakan, PDO::PARAM_BOOL);
        $st->bindValue(':c', $catatan, PDO::PARAM_STR);
        $st->bindValue(':p', $namaKaryawan, PDO::PARAM_STR);
        $st->execute();
        $idPemeriksaan = (int) $st->fetchColumn();

        $totalDenda = 0.0;
        foreach ($kerusakan as $kr) {
            $bisaDitagih = $idRes > 0 && $kr['denda'] > 0;
            $st = $pdo->prepare("
                INSERT INTO kerusakan_kamar (id_pemeriksaan, id_kamar, id_reservasi, item, jenis, deskripsi, denda, status_tagihan, petugas)
                VALUES (:pm, :k, :r, :i, :j, :d, :n, :s, :p)
            ");
            $st->bindValue(':pm', $idPemeriksaan, PDO::PARAM_INT);
            $st->bindValue(':k', $idKamar, PDO::PARAM_INT);
            $st->bindValue(':r', $idRes > 0 ? $idRes : null, $idRes > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $st->bindValue(':i', $kr['item'], PDO::PARAM_STR);
            $st->bindValue(':j', $kr['jenis'], PDO::PARAM_STR);
            $st->bindValue(':d', $kr['deskripsi'], PDO::PARAM_STR);
            $st->bindValue(':n', $kr['denda']);
            $st->bindValue(':s', $bisaDitagih ? 'Belum Ditagih' : 'Tanpa Tagihan', PDO::PARAM_STR);
            $st->bindValue(':p', $namaKaryawan, PDO::PARAM_STR);
            $st->execute();
            if ($bisaDitagih) {
                $totalDenda += $kr['denda'];
            }
        }

        if ($adaKerusakan && strtolower(trim((string) $kamar['status_kamar'])) !== 'terisi') {
            $pdo->prepare("UPDATE kamar SET status_kamar = 'Perawatan' WHERE id_kamar = :k")->execute([':k' => $idKamar]);
        }

        $pdo->commit();

        if (!$adaKerusakan) {
            kyFlash('ok', 'Pemeriksaan kamar ' . $kamar['nomor_kamar'] . ' selesai. Seluruh bagian dalam kondisi baik.');
        } else {
            $pesan = 'Pemeriksaan kamar ' . $kamar['nomor_kamar'] . ' selesai. ' . count($kerusakan) . ' kerusakan/kehilangan tercatat';
            if ($totalDenda > 0) {
                $pesan .= ' dengan denda ' . rupiah($totalDenda) . ' yang akan ditagihkan resepsionis saat check-out RES-' . $idRes;
            }
            $pesan .= '. Kamar ditandai Perawatan sampai diperbaiki.';
            kyFlash('warn', $pesan);
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Pemeriksaan kamar gagal: ' . $ex->getMessage());
            kyFlash('err', 'Pemeriksaan belum dapat disimpan karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('karyawan/periksa_kamar?tab=' . urlencode($tab));
}

// Menandai kerusakan sudah diperbaiki
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi_karyawan'] ?? '') === 'diperbaiki') {
    $idKr = filter_var($_POST['id_kerusakan'] ?? null, FILTER_VALIDATE_INT);
    try {
        if (!$idKr || !kyCekToken($_POST['token_aksi'] ?? '')) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }
        $st = $pdo->prepare("UPDATE kerusakan_kamar SET status_perbaikan = 'Selesai' WHERE id_kerusakan = :i AND status_perbaikan = 'Menunggu Perbaikan'");
        $st->execute([':i' => $idKr]);
        if ($st->rowCount() < 1) {
            throw new RuntimeException('Kerusakan ini sudah ditandai selesai diperbaiki.');
        }
        kyFlash('ok', 'Kerusakan ditandai sudah diperbaiki. Kamar dapat dibersihkan dan dikembalikan ke status Tersedia.');
    } catch (Throwable $ex) {
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Tandai perbaikan gagal: ' . $ex->getMessage());
            kyFlash('err', 'Aksi belum dapat diproses karena kendala sistem.');
        }
    }
    $this->redirect('karyawan/periksa_kamar?tab=kerusakan');
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = kyAmbilFlash();
$pesanError = '';
$daftar = [];
$semuaKamar = [];
$kerusakanList = [];
$ringkas = ['belum' => 0, 'sudah' => 0, 'terbuka' => 0, 'denda' => 0.0];

try {
    $daftar = kyKamarPeriksa($pdo);
    $semuaKamar = kySemuaKamar($pdo);
    foreach ($daftar as $d) {
        if (empty($d['diperiksa_pada'])) {
            $ringkas['belum']++;
        } else {
            $ringkas['sudah']++;
        }
    }
    $ringkas['terbuka'] = (int) $pdo->query("SELECT COUNT(*) FROM kerusakan_kamar WHERE status_perbaikan = 'Menunggu Perbaikan'")->fetchColumn();
    $ringkas['denda'] = (float) $pdo->query("SELECT COALESCE(SUM(denda), 0) FROM kerusakan_kamar WHERE status_tagihan = 'Belum Ditagih'")->fetchColumn();
    $kerusakanList = $pdo->query("
        SELECT kk.id_kerusakan, kk.id_reservasi, kk.item, kk.jenis, kk.deskripsi, kk.denda, kk.status_tagihan, kk.status_perbaikan, kk.petugas, kk.waktu, k.nomor_kamar
        FROM kerusakan_kamar kk INNER JOIN kamar k ON k.id_kamar = kk.id_kamar
        ORDER BY (CASE WHEN kk.status_perbaikan = 'Menunggu Perbaikan' THEN 0 ELSE 1 END), kk.id_kerusakan DESC
        LIMIT 40
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $exception) {
    error_log('Halaman periksa kamar gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data pemeriksaan belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

        $this->view('karyawan/periksa_kamar', get_defined_vars());
    }
}
