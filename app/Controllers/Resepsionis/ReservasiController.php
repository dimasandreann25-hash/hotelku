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

final class ReservasiController extends BaseResepsionisController
{
    /** Halaman lama: resepsionis/reservasi.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/resepsionis_reservasi.php';

rsPastikanTabel($pdo);

$pengaturan = rsPengaturan($pdo);
$kataKunci = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$filterTgl = trim($_GET['tgl'] ?? '');
if (!in_array($filterTgl, ['masuk', 'keluar'], true)) {
    $filterTgl = '';
}
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$perHalaman = 10;
$tokenAksi = rsToken();

$daftarAlasanTolak = [
    'Identitas tidak sesuai atau tidak valid',
    'Identitas tidak dibawa',
    'Nama pada identitas berbeda dengan pemesan',
    'Kamar belum siap atau bermasalah',
    'Pembayaran bermasalah',
    'Lainnya',
];
$daftarMetodeTagih = ['Tunai', 'Transfer Bank', 'QRIS', 'Kartu Debit/Kredit'];

/** URL kembali setelah aksi (menjaga pencarian dan filter). */


/* ================================================================== */
/* ================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_reservasi'])) {
    $aksi = (string) $_POST['aksi_reservasi'];
    $idAksi = filter_var($_POST['id_reservasi'] ?? null, FILTER_VALIDATE_INT);
    $urlTujuan = rsUrlKembali($_POST);

    try {
        if (
            !in_array($aksi, ['checkin', 'tolak_checkin', 'checkout'], true) ||
            !$idAksi ||
            !rsCekToken($_POST['token_aksi'] ?? '')
        ) {
            throw new RuntimeException('Permintaan tidak valid. Silakan muat ulang halaman.');
        }

        $pdo->beginTransaction();

        // Kunci reservasi
        $st = $pdo->prepare("
            SELECT id_reservasi, id_pelanggan, tanggal_checkin, tanggal_checkout, status_reservasi, lama_menginap
            FROM reservasi
            WHERE id_reservasi = :id
            FOR UPDATE
        ");
        $st->execute([':id' => $idAksi]);
        $dataAksi = $st->fetch(PDO::FETCH_ASSOC);
        if (!$dataAksi) {
            throw new RuntimeException('Reservasi tidak ditemukan.');
        }
        $statusSekarang = trim((string) $dataAksi['status_reservasi']);

        $st = $pdo->prepare("
            SELECT dr.id_kamar, k.nomor_kamar, k.status_kamar
            FROM detail_reservasi dr
            INNER JOIN kamar k ON k.id_kamar = dr.id_kamar
            WHERE dr.id_reservasi = :id
            ORDER BY dr.id_detail_reservasi
            FOR UPDATE OF k
        ");
        $st->execute([':id' => $idAksi]);
        $kamarAksi = $st->fetchAll(PDO::FETCH_ASSOC);
        if (!$kamarAksi) {
            throw new RuntimeException('Kamar untuk reservasi ini belum ditemukan.');
        }
        $daftarNomor = [];
        foreach ($kamarAksi as $ka) {
            $daftarNomor[] = $ka['nomor_kamar'];
        }
        $teksKamar = implode(', ', $daftarNomor);

        /* ------------------------------------------------------------ */
        /* USE CASE: Memproses Check-in                                  */
        /* ------------------------------------------------------------ */
        if ($aksi === 'checkin') {
            if ($statusSekarang !== 'Dikonfirmasi') {
                throw new RuntimeException('Check-in hanya dapat dilakukan untuk reservasi berstatus Dikonfirmasi.');
            }

            $jenisId = (string) ($_POST['jenis_identitas'] ?? '');
            if (!in_array($jenisId, ['KTP', 'SIM', 'Paspor', 'Lainnya'], true)) {
                throw new RuntimeException('Pilih jenis identitas yang diperiksa.');
            }
            $nomorId = trim((string) ($_POST['nomor_identitas'] ?? ''));
            if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9 .\-]{4,29}$/', $nomorId)) {
                throw new RuntimeException('Nomor identitas tidak valid. Gunakan 5 sampai 30 karakter (huruf, angka, spasi, titik, atau strip).');
            }
            if (($_POST['nama_sesuai'] ?? '') !== '1') {
                throw new RuntimeException('Identitas wajib dicocokkan dengan nama pemesan sebelum check-in.');
            }

            $jumlahKunci = filter_var($_POST['jumlah_kunci'] ?? 2, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
            if (!$jumlahKunci) {
                throw new RuntimeException('Jumlah kunci yang diserahkan harus antara 1 sampai 4.');
            }
            if (($_POST['kunci_diserahkan'] ?? '') !== '1') {
                throw new RuntimeException('Konfirmasi penyerahan kunci kamar terlebih dahulu.');
            }
            $catatanCi = substr(trim((string) ($_POST['catatan_checkin'] ?? '')), 0, 300);

            // Pembayaran wajib terverifikasi
            $st = $pdo->prepare("
                SELECT COUNT(*) FROM transaksi
                WHERE id_reservasi = :id AND LOWER(TRIM(status_pembayaran)) = 'terverifikasi'
            ");
            $st->execute([':id' => $idAksi]);
            if ((int) $st->fetchColumn() < 1) {
                throw new RuntimeException('Pembayaran belum terverifikasi. Check-in belum dapat diproses.');
            }

            $hariIni = date('Y-m-d');
            $tanggalCheckout = (string) $dataAksi['tanggal_checkout'];
            if ($tanggalCheckout <= $hariIni) {
                throw new RuntimeException('Tanggal check-out reservasi sudah lewat atau tidak valid. Periksa jadwal reservasi terlebih dahulu.');
            }

            foreach ($kamarAksi as $ka) {
                $statusKamar = strtolower(trim((string) $ka['status_kamar']));
                if (!in_array($statusKamar, ['tersedia'], true)) {
                    throw new RuntimeException('Kamar ' . $ka['nomor_kamar'] . ' tidak tersedia atau sedang digunakan.');
                }

                $st = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM detail_reservasi dr
                    INNER JOIN reservasi r ON r.id_reservasi = dr.id_reservasi
                    WHERE dr.id_kamar = :id_kamar
                      AND r.id_reservasi <> :id_reservasi
                      AND r.status_reservasi IN ('Dikonfirmasi', 'Check-in')
                      AND r.tanggal_checkin < :checkout
                      AND r.tanggal_checkout > :checkin
                ");
                $st->execute([
                    ':id_kamar' => (int) $ka['id_kamar'],
                    ':id_reservasi' => $idAksi,
                    ':checkout' => $tanggalCheckout,
                    ':checkin' => $hariIni,
                ]);
                if ((int) $st->fetchColumn() > 0) {
                    throw new RuntimeException('Kamar ' . $ka['nomor_kamar'] . ' memiliki reservasi lain pada periode tersebut.');
                }
            }

            $pdo->prepare("UPDATE reservasi SET status_reservasi = 'Check-in', id_karyawan = COALESCE(:kid, id_karyawan) WHERE id_reservasi = :id")
                ->execute([':kid' => ($_SESSION['id_karyawan'] ?? null), ':id' => $idAksi]);
            foreach ($kamarAksi as $ka) {
                $pdo->prepare("UPDATE kamar SET status_kamar = 'Terisi' WHERE id_kamar = :k")
                    ->execute([':k' => (int) $ka['id_kamar']]);
            }

            $pdo->prepare("
                INSERT INTO checkin_log (id_reservasi, jenis_identitas, nomor_identitas, nama_sesuai, nomor_kamar, jumlah_kunci, catatan, petugas)
                VALUES (:r, :j, :n, TRUE, :k, :jk, :c, :p)
            ")->execute([
                ':r' => $idAksi, ':j' => $jenisId, ':n' => $nomorId, ':k' => $teksKamar,
                ':jk' => $jumlahKunci, ':c' => $catatanCi, ':p' => $namaResepsionis,
            ]);

            rsKirimNotifikasi(
                $pdo,
                $dataAksi['id_pelanggan'],
                'Check-in Berhasil',
                'Check-in reservasi RES-' . $idAksi . ' berhasil diproses. Kamar ' . $teksKamar . ' siap Anda gunakan. Selamat menginap di Hotelku.'
            );

            $pdo->commit();
            rsFlash('ok', 'Check-in RES-' . $idAksi . ' berhasil. Identitas terverifikasi dan ' . $jumlahKunci . ' kunci kamar ' . $teksKamar . ' sudah diserahkan.');
        }

        /* ------------------------------------------------------------ */
        /* ------------------------------------------------------------ */
        elseif ($aksi === 'tolak_checkin') {
            if ($statusSekarang !== 'Dikonfirmasi') {
                throw new RuntimeException('Penolakan check-in hanya untuk reservasi berstatus Dikonfirmasi.');
            }
            $alasan = (string) ($_POST['alasan_tolak'] ?? '');
            if (!in_array($alasan, $daftarAlasanTolak, true)) {
                throw new RuntimeException('Pilih alasan penolakan check-in.');
            }
            $catatanTolak = substr(trim((string) ($_POST['catatan_tolak'] ?? '')), 0, 300);
            if ($alasan === 'Lainnya' && $catatanTolak === '') {
                throw new RuntimeException('Jelaskan alasan penolakan pada kolom catatan.');
            }

            $pdo->prepare("
                INSERT INTO penolakan_checkin (id_reservasi, alasan, catatan, petugas)
                VALUES (:r, :a, :c, :p)
            ")->execute([':r' => $idAksi, ':a' => $alasan, ':c' => $catatanTolak, ':p' => $namaResepsionis]);

            rsKirimNotifikasi(
                $pdo,
                $dataAksi['id_pelanggan'],
                'Check-in Belum Dapat Diproses',
                'Check-in reservasi RES-' . $idAksi . ' belum dapat diproses: ' . $alasan . '. Silakan hubungi resepsionis Hotelku untuk bantuan.'
            );

            $pdo->commit();
            rsFlash('warn', 'Check-in RES-' . $idAksi . ' ditolak (' . $alasan . '). Alasan dicatat dan tamu sudah diberi tahu. Status reservasi tetap Dikonfirmasi.');
        }

        /* ------------------------------------------------------------ */
        /* USE CASE: Memproses Check-out                                 */
        /* ------------------------------------------------------------ */
        else {
            if ($statusSekarang !== 'Check-in') {
                throw new RuntimeException('Check-out hanya dapat dilakukan untuk reservasi berstatus Check-in.');
            }
            if (($_POST['kamar_diperiksa'] ?? '') !== '1') {
                throw new RuntimeException('Konfirmasi dahulu bahwa kamar dan fasilitas sudah diperiksa.');
            }

            $biayaLain = (float) str_replace(',', '.', (string) ($_POST['biaya_lain'] ?? '0'));
            if ($biayaLain < 0 || $biayaLain > 100000000) {
                throw new RuntimeException('Nominal biaya lain tidak valid.');
            }
            $ketBiayaLain = substr(trim((string) ($_POST['ket_biaya_lain'] ?? '')), 0, 200);
            if ($biayaLain > 0 && $ketBiayaLain === '') {
                throw new RuntimeException('Isi keterangan untuk biaya lain (misalnya denda keterlambatan atau kerusakan).');
            }

            $st = $pdo->prepare("
                SELECT id_pemakaian, (harga_satuan * jumlah) AS subtotal
                FROM pemakaian_layanan
                WHERE id_reservasi = :id AND status_tagihan = 'Belum Ditagih'
                FOR UPDATE
            ");
            $st->execute([':id' => $idAksi]);
            $layananBelum = 0.0;
            foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $lb) {
                $layananBelum += (float) $lb['subtotal'];
            }

            // Kunci denda kerusakan dari karyawan agar tidak ditagih dua kali
            if (rsTabelAda($pdo, 'kerusakan_kamar')) {
                $pdo->prepare("
                    SELECT id_kerusakan FROM kerusakan_kamar
                    WHERE id_reservasi = :id AND status_tagihan = 'Belum Ditagih'
                    FOR UPDATE
                ")->execute([':id' => $idAksi]);
            }

            $detail = rsDetailReservasi($pdo, $idAksi);
            if (!$detail) {
                throw new RuntimeException('Reservasi tidak ditemukan.');
            }
            $totalAwal = $detail['invoice']['total_tagihan'];

            $hit = rsHitungTagihan($totalAwal, $layananBelum, $biayaLain, $pengaturan['pajak_persen'], $pengaturan['biaya_service_persen'], $detail['denda_belum_ditagih']);

            $metodeTagih = '';
            $statusTagih = 'Tidak Ada';
            if ($hit['total_tambahan'] > 0) {
                $metodeTagih = (string) ($_POST['metode_tagih'] ?? '');
                if (!in_array($metodeTagih, $daftarMetodeTagih, true)) {
                    throw new RuntimeException('Pilih metode pembayaran untuk biaya tambahan.');
                }
                $pilihanTagih = (string) ($_POST['status_tagih'] ?? '');
                if (!in_array($pilihanTagih, ['Lunas', 'Ditunda'], true)) {
                    throw new RuntimeException('Pilih apakah biaya tambahan dibayar lunas sekarang atau ditunda.');
                }
                $statusTagih = $pilihanTagih;
            }

            $catatanSistem = '';
            if ($hit['total_tambahan'] > 0) {
                $tambahService = $hit['layanan'] + $hit['biaya_lain'] + $hit['denda'];
                if ($detail['invoice']['baris'] === 1) {
                    $pdo->prepare("
                        UPDATE invoice
                        SET total_service = COALESCE(total_service, 0) + :svc,
                            total_tagihan = COALESCE(total_tagihan, 0) + :tot
                        WHERE id_reservasi = :id
                    ")->execute([':svc' => $tambahService, ':tot' => $hit['total_tambahan'], ':id' => $idAksi]);
                } elseif ($detail['invoice']['baris'] === 0) {
                    $pdo->prepare("
                        INSERT INTO invoice (id_reservasi, total_kamar, total_service, total_tagihan)
                        VALUES (:id, 0, :svc, :tot)
                    ")->execute([':id' => $idAksi, ':svc' => $tambahService, ':tot' => $hit['total_tambahan']]);
                } else {
                    throw new RuntimeException('Reservasi ini memiliki lebih dari satu invoice. Perbarui invoice melalui administrator.');
                }
            }

            $pdo->prepare("
                UPDATE pemakaian_layanan SET status_tagihan = 'Ditagih'
                WHERE id_reservasi = :id AND status_tagihan = 'Belum Ditagih'
            ")->execute([':id' => $idAksi]);
            if (rsTabelAda($pdo, 'kerusakan_kamar')) {
                $pdo->prepare("
                    UPDATE kerusakan_kamar SET status_tagihan = 'Ditagih'
                    WHERE id_reservasi = :id AND status_tagihan = 'Belum Ditagih'
                ")->execute([':id' => $idAksi]);
            }

            if ($statusTagih === 'Lunas') {
                $pdo->exec('SAVEPOINT rs_transaksi_tambahan');
                try {
                    $pdo->prepare("
                        INSERT INTO transaksi (id_reservasi, metode_pembayaran, total_bayar, status_pembayaran)
                        VALUES (:id, :m, :t, 'Terverifikasi')
                    ")->execute([':id' => $idAksi, ':m' => $metodeTagih, ':t' => $hit['total_tambahan']]);
                } catch (PDOException $ex) {
                    $pdo->exec('ROLLBACK TO SAVEPOINT rs_transaksi_tambahan');
                    error_log('Pelunasan biaya tambahan tidak masuk tabel transaksi: ' . $ex->getMessage());
                    $catatanSistem = ' Catatan: pelunasan tersimpan di riwayat check-out, tetapi belum masuk tabel transaksi.';
                }
            }

            $pdo->prepare("
                INSERT INTO checkout_log (id_reservasi, total_awal, layanan_tambahan, biaya_lain, ket_biaya_lain, pajak, biaya_service,
                                          denda_kerusakan, total_tambahan, total_akhir, metode_tagih, status_tagih, petugas)
                VALUES (:r, :ta, :lt, :bl, :kb, :pj, :bs, :dk, :tt, :tk, :mt, :st, :p)
            ")->execute([
                ':r' => $idAksi, ':ta' => $hit['total_awal'], ':lt' => $hit['layanan'], ':bl' => $hit['biaya_lain'], ':dk' => $hit['denda'],
                ':kb' => $ketBiayaLain, ':pj' => $hit['pajak'], ':bs' => $hit['service'], ':tt' => $hit['total_tambahan'],
                ':tk' => $hit['total_akhir'], ':mt' => $metodeTagih, ':st' => $statusTagih, ':p' => $namaResepsionis,
            ]);

            $pdo->prepare("UPDATE reservasi SET status_reservasi = 'Selesai', id_karyawan = COALESCE(:kid, id_karyawan) WHERE id_reservasi = :id")
                ->execute([':kid' => ($_SESSION['id_karyawan'] ?? null), ':id' => $idAksi]);
            foreach ($kamarAksi as $ka) {
                $statusKamar = strtolower(trim((string) $ka['status_kamar']));
                if (!in_array($statusKamar, ['perawatan'], true)) {
                    $pdo->prepare("UPDATE kamar SET status_kamar = 'Tersedia' WHERE id_kamar = :k")
                        ->execute([':k' => (int) $ka['id_kamar']]);
                }
            }

            $pesanTamu = 'Check-out reservasi RES-' . $idAksi . ' telah selesai. Total tagihan akhir ' . rupiah($hit['total_akhir']) . '.';
            if ($hit['total_tambahan'] > 0) {
                $pesanTamu .= ' Biaya tambahan ' . rupiah($hit['total_tambahan']) . ' (' . ($statusTagih === 'Lunas' ? 'sudah dibayar' : 'belum dibayar') . ').';
            }
            $pesanTamu .= ' Terima kasih telah menginap di Hotelku.';
            rsKirimNotifikasi($pdo, $dataAksi['id_pelanggan'], 'Check-out Berhasil', $pesanTamu);

            $pdo->commit();

            rsFlash('ok', 'Check-out RES-' . $idAksi . ' selesai. Invoice diperbarui, total tagihan akhir ' . rupiah($hit['total_akhir']) . '.' . $catatanSistem);
            $urlTujuan = url('resepsionis/invoice') . '?id=' . $idAksi . '&baru=1';
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof RuntimeException) {
            rsFlash('err', $ex->getMessage());
        } else {
            error_log('Aksi reservasi resepsionis gagal: ' . $ex->getMessage());
            rsFlash('err', 'Proses gagal karena kendala sistem. Silakan coba lagi atau hubungi administrator.');
        }
    }

    $this->redirect('' . $urlTujuan);
}

/* ================================================================== */
/* DATA HALAMAN: Melihat Reservasi                                     */
/* ================================================================== */
$flash = rsAmbilFlash();
$reservasi = [];
$hitungStatus = [];
$totalHasil = 0;
$totalHalaman = 1;
$pesanError = '';
$ringkas = ['siap' => 0, 'menginap' => 0, 'keluar' => 0];
$dataJs = [];

try {
    foreach ($pdo->query("SELECT TRIM(status_reservasi) AS s, COUNT(*) AS n FROM reservasi WHERE status_reservasi IS NOT NULL GROUP BY TRIM(status_reservasi)")->fetchAll(PDO::FETCH_ASSOC) as $b) {
        $hitungStatus[$b['s']] = (int) $b['n'];
    }
    $ringkas['siap'] = $hitungStatus['Dikonfirmasi'] ?? 0;
    $ringkas['menginap'] = $hitungStatus['Check-in'] ?? 0;
    $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Check-in' AND tanggal_checkout <= :h");
    $st->execute([':h' => date('Y-m-d')]);
    $ringkas['keluar'] = (int) $st->fetchColumn();

    $where = [];
    $params = [];
    if ($kataKunci !== '') {
        $where[] = "(CAST(r.id_reservasi AS TEXT) ILIKE :c1 OR p.nama_pelanggan ILIKE :c2 OR p.email ILIKE :c3 OR tk.nama_tipe ILIKE :c4)";
        $term = '%' . $kataKunci . '%';
        $params[':c1'] = $term;
        $params[':c2'] = $term;
        $params[':c3'] = $term;
        $params[':c4'] = $term;
    }
    if ($statusFilter !== '') {
        $where[] = 'TRIM(r.status_reservasi) = :status';
        $params[':status'] = $statusFilter;
    }
    if ($filterTgl === 'masuk') {
        $where[] = 'r.tanggal_checkin = :tgl_hari';
        $params[':tgl_hari'] = date('Y-m-d');
    } elseif ($filterTgl === 'keluar') {
        $where[] = 'r.tanggal_checkout <= :tgl_hari';
        $params[':tgl_hari'] = date('Y-m-d');
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $fromSql = "
        FROM reservasi r
        LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
        LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
        $whereSql
    ";

    $st = $pdo->prepare("SELECT COUNT(*) $fromSql");
    $st->execute($params);
    $totalHasil = (int) $st->fetchColumn();
    $totalHalaman = max(1, (int) ceil($totalHasil / $perHalaman));
    $halaman = min($halaman, $totalHalaman);
    $offset = ($halaman - 1) * $perHalaman;

    $st = $pdo->prepare("
        SELECT r.id_reservasi, r.id_pelanggan, p.nama_pelanggan, p.email, tk.nama_tipe,
               r.tanggal_checkin, r.tanggal_checkout, r.lama_menginap, r.status_reservasi
        $fromSql
        ORDER BY r.id_reservasi DESC
        LIMIT :batas OFFSET :offset
    ");
    foreach ($params as $kunci => $nilai) {
        $st->bindValue($kunci, $nilai, PDO::PARAM_STR);
    }
    $st->bindValue(':batas', $perHalaman, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();
    $reservasi = $st->fetchAll(PDO::FETCH_ASSOC);

    foreach ($reservasi as $baris) {
        $idR = (int) $baris['id_reservasi'];
        try {
            $d = rsDetailReservasi($pdo, $idR);
            if (!$d) {
                continue;
            }
            $riwayatCi = null;
            $penolakan = [];
            try {
                $s2 = $pdo->prepare("SELECT jenis_identitas, nomor_identitas, jumlah_kunci, petugas, waktu FROM checkin_log WHERE id_reservasi = :id ORDER BY id_checkin DESC LIMIT 1");
                $s2->execute([':id' => $idR]);
                $ci = $s2->fetch(PDO::FETCH_ASSOC);
                if ($ci) {
                    $no = (string) $ci['nomor_identitas'];
                    $riwayatCi = [
                        'jenis' => $ci['jenis_identitas'],
                        'nomor' => str_repeat('•', max(0, strlen($no) - 4)) . substr($no, -4),
                        'kunci' => (int) $ci['jumlah_kunci'],
                        'petugas' => $ci['petugas'],
                        'waktu' => tglWaktu($ci['waktu']),
                    ];
                }
                $s3 = $pdo->prepare("SELECT alasan, petugas, waktu FROM penolakan_checkin WHERE id_reservasi = :id ORDER BY id_penolakan DESC LIMIT 3");
                $s3->execute([':id' => $idR]);
                foreach ($s3->fetchAll(PDO::FETCH_ASSOC) as $pt) {
                    $penolakan[] = ['alasan' => $pt['alasan'], 'petugas' => $pt['petugas'], 'waktu' => tglWaktu($pt['waktu'])];
                }
            } catch (Throwable $ex2) {
                error_log('Riwayat check-in gagal dimuat: ' . $ex2->getMessage());
            }

            $layananJs = [];
            foreach ($d['layanan'] as $l) {
                if ($l['status_tagihan'] === 'Dibatalkan') {
                    continue;
                }
                $layananJs[] = [
                    'nama' => $l['nama_service'],
                    'jumlah' => (int) $l['jumlah'],
                    'harga' => (float) $l['harga_satuan'],
                    'subtotal' => (float) $l['subtotal'],
                    'status' => $l['status_tagihan'],
                ];
            }

            $dataJs[$idR] = [
                'id' => $idR,
                'kode' => 'RES-' . $idR,
                'nama' => $d['nama_pelanggan'] ?? '—',
                'email' => $d['email'] ?? '—',
                'telepon' => $d['no_telepon'] ?? '—',
                'tipe' => $d['nama_tipe'] ?? '—',
                'kamar' => $d['nomor_kamar'],
                'masuk' => tgl($d['tanggal_checkin']),
                'keluar' => tgl($d['tanggal_checkout']),
                'malam' => (int) $d['lama_menginap'],
                'status' => trim((string) $d['status_reservasi']),
                'bayarOk' => $d['pembayaran_terverifikasi'],
                'terbayar' => $d['terbayar'],
                'metode' => $d['metode_bayar'],
                'invoice' => $d['invoice'],
                'layanan' => $layananJs,
                'layananBelum' => $d['layanan_belum_ditagih'],
                'dendaBelum' => $d['denda_belum_ditagih'],
                'denda' => array_map(static function ($dk) {
                    return ['item' => $dk['item'] . ' (' . $dk['jenis'] . ')', 'subtotal' => (float) $dk['denda'], 'status' => $dk['status_tagihan']];
                }, $d['denda']),
                'terlambat' => rsTerlambatCheckout($d['tanggal_checkout'], $pengaturan['jam_checkout']),
                'checkin' => $riwayatCi,
                'penolakan' => $penolakan,
            ];
        } catch (Throwable $ex3) {
            error_log('Detail reservasi ' . $idR . ' gagal dimuat: ' . $ex3->getMessage());
        }
    }
} catch (Throwable $exception) {
    error_log('Halaman reservasi resepsionis gagal dimuat: ' . $exception->getMessage());
    $pesanError = 'Data reservasi belum dapat dimuat. Silakan muat ulang halaman atau hubungi administrator.';
}

$tabUrut = ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Check-in', 'Selesai'];
foreach (array_keys($hitungStatus) as $sLain) {
    if (!in_array($sLain, $tabUrut, true) && $sLain !== '') {
        $tabUrut[] = $sLain;
    }
}
$totalSemua = array_sum($hitungStatus);

        $this->view('resepsionis/reservasi', get_defined_vars());
    }
}
