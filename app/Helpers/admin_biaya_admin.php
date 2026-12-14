<?php
/**
 * Fungsi bersama admin untuk biaya tambahan saat check-out.
 * Dipakai oleh reservasi.php (status Selesai) dan pengajuan.php (setujui check-out).
 */

// Denda keterlambatan: persentase harga kamar per malam untuk tiap hari terlambat.
// Samakan dengan HK_DENDA_TERLAMBAT_PERSEN di customer/proses_pengajuan.php.
if (!defined('HK_DENDA_TERLAMBAT_PERSEN')) {
    define('HK_DENDA_TERLAMBAT_PERSEN', 0.5);
}

/**
 * Membuat biaya tambahan check-out (sekali saja per jenis):
 *  - Layanan Tambahan        : total pesanan layanan (detail_service) reservasi ini
 *  - Keterlambatan Check-out : bila hari ini melewati tanggal check-out rencana
 * Harus dipanggil di dalam transaksi database milik pemanggil.
 */
function hk_buat_biaya_checkout(PDO $pdo, $idReservasi)
{
    $idReservasi = (int) $idReservasi;

    $stmt = $pdo->prepare('SELECT id_pelanggan, tanggal_checkout FROM reservasi WHERE id_reservasi = :r');
    $stmt->execute(['r' => $idReservasi]);
    $reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservasi) {
        throw new RuntimeException('Reservasi tidak ditemukan.');
    }

    $idPelanggan = (int) $reservasi['id_pelanggan'];

    $cek = $pdo->prepare('SELECT 1 FROM biaya_tambahan WHERE id_reservasi = :r AND jenis = :j LIMIT 1');
    $ins = $pdo->prepare("INSERT INTO biaya_tambahan (id_reservasi, jenis, keterangan, jumlah, dibuat_oleh) VALUES (:r, :j, :k, :n, 'sistem')");
    $notif = $pdo->prepare('INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, :k, FALSE, NULL)');

    // 1) Layanan tambahan yang dipesan selama menginap
    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(ds.subtotal), 0) AS total,
            STRING_AGG(COALESCE(ls.nama_service, 'Layanan') || ' x' || ds.jumlah, ', ' ORDER BY ds.id_detail_service) AS ringkas
        FROM detail_service ds
        LEFT JOIN layanan_service ls ON ls.id_service = ds.id_service
        WHERE ds.id_reservasi = :r
    ");
    $stmt->execute(['r' => $idReservasi]);
    $layanan = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalLayanan = round((float) ($layanan['total'] ?? 0), 2);

    $cek->execute(['r' => $idReservasi, 'j' => 'Layanan Tambahan']);
    if ($totalLayanan > 0 && !$cek->fetchColumn()) {
        $ringkas = (string) ($layanan['ringkas'] ?? '');
        $keterangan = function_exists('mb_substr') ? mb_substr($ringkas, 0, 300) : substr($ringkas, 0, 300);

        $ins->execute([
            'r' => $idReservasi,
            'j' => 'Layanan Tambahan',
            'k' => $keterangan,
            'n' => $totalLayanan,
        ]);

        $notif->execute([
            'p' => $idPelanggan,
            'j' => 'Biaya Layanan Tambahan',
            'm' => 'Biaya layanan tambahan reservasi #' . $idReservasi . ' sebesar Rp '
                . number_format($totalLayanan, 0, ',', '.') . ' perlu dibayar sebelum check-out selesai.',
            'k' => 'pembayaran',
        ]);
    }

    // 2) Denda keterlambatan check-out
    $hariIni = new DateTime('today');
    $rencana = new DateTime((string) $reservasi['tanggal_checkout']);

    if ($hariIni > $rencana) {
        $hariTerlambat = (int) $rencana->diff($hariIni)->days;

        $stmt = $pdo->prepare('SELECT COALESCE(SUM(harga_permalam), 0) FROM detail_reservasi WHERE id_reservasi = :r');
        $stmt->execute(['r' => $idReservasi]);
        $hargaPerMalam = (float) $stmt->fetchColumn();

        $denda = round($hargaPerMalam * HK_DENDA_TERLAMBAT_PERSEN * $hariTerlambat, 2);

        $cek->execute(['r' => $idReservasi, 'j' => 'Keterlambatan Check-out']);
        if ($denda > 0 && !$cek->fetchColumn()) {
            $ins->execute([
                'r' => $idReservasi,
                'j' => 'Keterlambatan Check-out',
                'k' => 'Check-out terlambat ' . $hariTerlambat . ' hari dari jadwal ' . $rencana->format('d-m-Y'),
                'n' => $denda,
            ]);

            $notif->execute([
                'p' => $idPelanggan,
                'j' => 'Biaya Tambahan Check-out',
                'm' => 'Ada biaya keterlambatan check-out untuk reservasi #' . $idReservasi . ' sebesar Rp '
                    . number_format($denda, 0, ',', '.') . '. Silakan selesaikan pembayarannya.',
                'k' => 'pembayaran',
            ]);
        }
    }
}

/** Jumlah biaya tambahan reservasi yang belum berstatus Lunas. */
function hk_biaya_belum_lunas(PDO $pdo, $idReservasi)
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM biaya_tambahan WHERE id_reservasi = :r AND status <> 'Lunas'");
    $stmt->execute(['r' => (int) $idReservasi]);

    return (int) $stmt->fetchColumn();
}

/** Kirim notifikasi sederhana ke pelanggan. */
function hk_notif_pelanggan(PDO $pdo, $idPelanggan, $judul, $pesan, $kategori = 'reservasi')
{
    $stmt = $pdo->prepare('INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, :k, FALSE, NULL)');
    $stmt->execute([
        'p' => (int) $idPelanggan,
        'j' => $judul,
        'm' => $pesan,
        'k' => $kategori,
    ]);
}
