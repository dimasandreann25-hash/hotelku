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

final class BersihkanKamarController extends BaseKaryawanController
{
    /** Halaman lama: karyawan/bersihkan_kamar.php */
    public function index(): void
    {
        extract($this->boot());

$tokenAksi = kyToken();

/* ================================================================== */
/* USE CASE: Membersihkan Kamar                                        */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['aksi_karyawan'] ?? '', ['mulai_bersih', 'selesai_bersih'], true)) {
    $aksi = (string) $_POST['aksi_karyawan'];
    $idKamar = filter_var($_POST['id_kamar'] ?? null, FILTER_VALIDATE_INT);
    $idRes = filter_var($_POST['id_res'] ?? 0, FILTER_VALIDATE_INT);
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
        $statusSekarang = strtolower(trim((string) $kamar['status_kamar']));
        if ($statusSekarang === 'terisi') {
            throw new RuntimeException('Kamar ' . $kamar['nomor_kamar'] . ' sedang ditempati tamu dan belum dapat dibersihkan.');
        }

        $st = $pdo->prepare("SELECT petugas FROM pembersihan_kamar WHERE id_kamar = :k AND status = 'Dikerjakan' AND selesai_pada IS NULL ORDER BY id_pembersihan DESC LIMIT 1");
        $st->execute([':k' => $idKamar]);
        $aktif = $st->fetch(PDO::FETCH_ASSOC);

        if ($aksi === 'mulai_bersih') {
            if ($aktif) {
                throw new RuntimeException('Kamar ' . $kamar['nomor_kamar'] . ' sudah sedang dibersihkan oleh ' . ($aktif['petugas'] ?: 'petugas lain') . '.');
            }
            $st = $pdo->prepare("INSERT INTO pembersihan_kamar (id_kamar, id_reservasi, status, petugas) VALUES (:k, :r, 'Dikerjakan', :p)");
            $st->bindValue(':k', $idKamar, PDO::PARAM_INT);
            $st->bindValue(':r', $idRes > 0 ? $idRes : null, $idRes > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $st->bindValue(':p', $namaKaryawan, PDO::PARAM_STR);
            $st->execute();

            if ($statusSekarang === 'tersedia') {
                $pdo->prepare("UPDATE kamar SET status_kamar = 'Perawatan' WHERE id_kamar = :k")->execute([':k' => $idKamar]);
            }
            $pdo->commit();
            kyFlash('ok', 'Kamu mulai membersihkan kamar ' . $kamar['nomor_kamar'] . '. Status kamar: Perawatan selama dibersihkan.');
        } else {
            $cek = $_POST['cek'] ?? [];
            $hasilCek = [];
            foreach (KY_CEK_BERSIH as $kunci => $label) {
                if (!is_array($cek) || ($cek[$kunci] ?? '') !== '1') {
                    throw new RuntimeException('Semua poin pembersihan harus dicentang sebelum kamar diselesaikan.');
                }
                $hasilCek[$kunci] = true;
            }

            $statusAkhir = (string) ($_POST['status_akhir'] ?? '');
            if (!in_array($statusAkhir, ['Tersedia', 'Perawatan'], true)) {
                throw new RuntimeException('Pilih status akhir kamar setelah dibersihkan.');
            }
            if ($statusAkhir === 'Tersedia') {
                $st = $pdo->prepare("SELECT COUNT(*) FROM kerusakan_kamar WHERE id_kamar = :k AND status_perbaikan = 'Menunggu Perbaikan'");
                $st->execute([':k' => $idKamar]);
                if ((int) $st->fetchColumn() > 0) {
                    throw new RuntimeException('Kamar ' . $kamar['nomor_kamar'] . ' masih punya kerusakan yang belum diperbaiki, jadi belum bisa dikembalikan ke status Tersedia.');
                }
            }
            $catatan = substr(trim((string) ($_POST['catatan'] ?? '')), 0, 300);

            $st = $pdo->prepare("
                UPDATE pembersihan_kamar
                SET status = 'Selesai', checklist = :c, status_akhir = :s, catatan = :n, selesai_pada = NOW(), petugas = :p
                WHERE id_pembersihan = (SELECT MAX(id_pembersihan) FROM pembersihan_kamar WHERE id_kamar = :k AND status = 'Dikerjakan')
            ");
            $st->execute([':c' => json_encode($hasilCek), ':s' => $statusAkhir, ':n' => $catatan, ':p' => $namaKaryawan, ':k' => $idKamar]);
            if ($st->rowCount() < 1) {
                $st = $pdo->prepare("
                    INSERT INTO pembersihan_kamar (id_kamar, id_reservasi, status, checklist, status_akhir, catatan, petugas, selesai_pada)
                    VALUES (:k, :r, 'Selesai', :c, :s, :n, :p, NOW())
                ");
                $st->bindValue(':k', $idKamar, PDO::PARAM_INT);
                $st->bindValue(':r', $idRes > 0 ? $idRes : null, $idRes > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $st->bindValue(':c', json_encode($hasilCek), PDO::PARAM_STR);
                $st->bindValue(':s', $statusAkhir, PDO::PARAM_STR);
                $st->bindValue(':n', $catatan, PDO::PARAM_STR);
                $st->bindValue(':p', $namaKaryawan, PDO::PARAM_STR);
                $st->execute();
            }

            $pdo->prepare("UPDATE kamar SET status_kamar = :s WHERE id_kamar = :k")->execute([':s' => $statusAkhir, ':k' => $idKamar]);

            $pdo->commit();
            kyFlash('ok', 'Kamar ' . $kamar['nomor_kamar'] . ' selesai dibersihkan. Status kamar diperbarui menjadi ' . $statusAkhir . '.');
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            kyFlash('err', $ex->getMessage());
        } else {
            error_log('Pembersihan kamar gagal: ' . $ex->getMessage());
            kyFlash('err', 'Aksi belum dapat diproses karena kendala sistem. Silakan coba lagi.');
        }
    }

    $this->redirect('karyawan/bersihkan_kamar');
}

/* ================================================================== */
/* DATA HALAMAN                                                        */
/* ================================================================== */
$flash = kyAmbilFlash();
$pesanError = '';
$antrean = [];
$riwayat = [];
$selesaiHariIni = 0;

try {
    $antrean = kyAntreanBersih($pdo);
    $st = $pdo->prepare("
        SELECT pb.id_pembersihan, k.nomor_kamar, pb.status_akhir, pb.petugas, pb.selesai_pada
        FROM pembersihan_kamar pb INNER JOIN kamar k ON k.id_kamar = pb.id_kamar
        WHERE pb.status = 'Selesai' AND CAST(pb.selesai_pada AS DATE) = :h
        ORDER BY pb.selesai_pada DESC LIMIT 10
    ");
    $st->execute([':h' => date('Y-m-d')]);
    $riwayat = $st->fetchAll(PDO::FETCH_ASSOC);
    $st = $pdo->prepare("SELECT COUNT(*) FROM pembersihan_kamar WHERE status = 'Selesai' AND CAST(selesai_pada AS DATE) = :h");
    $st->execute([':h' => date('Y-m-d')]);
    $selesaiHariIni = (int) $st->fetchColumn();
} catch (Throwable $exception) {
    error_log('Halaman bersihkan kamar gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Antrean pembersihan belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$sedang = 0;
$menungguPerbaikan = 0;
foreach ($antrean as $a) {
    if ($a['status_bersih'] === 'Dikerjakan' && empty($a['selesai_pada'])) {
        $sedang++;
    }
    if ((int) $a['kerusakan_terbuka'] > 0) {
        $menungguPerbaikan++;
    }
}

        $this->view('karyawan/bersihkan_kamar', get_defined_vars());
    }
}
