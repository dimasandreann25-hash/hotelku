<?php
namespace App\Models;

use DateTime;
use PDO;
use RuntimeException;

/**
 * Persetujuan / penolakan pengajuan perubahan tanggal reservasi oleh petugas.
 * Logika sama dengan jalur admin: cek bentrok kamar, hitung ulang invoice bila durasi berubah
 * (hanya jika belum ada pembayaran), semuanya dalam satu transaksi dengan penguncian baris.
 */
final class PerubahanJadwal
{
    public static function daftar(PDO $pdo, string $status): array
    {
        $sql = "SELECT pg.id_pengajuan, pg.id_reservasi, pg.jenis, pg.checkin_baru, pg.checkout_baru, pg.status,
                       pg.catatan, pg.catatan_staf, pg.tanggal_pengajuan,
                       r.status_reservasi, r.tanggal_checkin, r.tanggal_checkout,
                       p.nama_pelanggan, tk.nama_tipe
                  FROM pengajuan_reservasi pg
                  JOIN reservasi r ON r.id_reservasi = pg.id_reservasi
                  LEFT JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
                  LEFT JOIN tipe_kamar tk ON tk.id_tipe_kamar = r.id_tipe_kamar
                 WHERE pg.jenis = 'ubah_jadwal'";
        $par = [];
        if (in_array($status, ['Menunggu', 'Disetujui', 'Ditolak', 'Dibatalkan'], true)) {
            $sql .= ' AND pg.status = :s';
            $par[':s'] = $status;
        }
        $sql .= " ORDER BY CASE WHEN pg.status = 'Menunggu' THEN 0 ELSE 1 END, pg.id_pengajuan DESC LIMIT 100";
        $st = $pdo->prepare($sql);
        $st->execute($par);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function hitung(PDO $pdo): array
    {
        $h = ['Menunggu' => 0, 'Disetujui' => 0, 'Ditolak' => 0];
        foreach ($pdo->query("SELECT status, COUNT(*) n FROM pengajuan_reservasi WHERE jenis = 'ubah_jadwal' GROUP BY status") as $r) {
            $h[$r['status']] = (int) $r['n'];
        }
        return $h;
    }

    /** @throws RuntimeException */
    public static function setujui(PDO $pdo, int $idPengajuan, ?int $idStaf, string $catatan): void
    {
        self::jalankan($pdo, $idPengajuan, function (array $pg) use ($pdo, $idPengajuan, $idStaf, $catatan) {
            $status = strtolower(trim((string) $pg['status_reservasi']));
            if (!in_array($status, ['menunggu konfirmasi', 'dikonfirmasi'], true)) {
                throw new RuntimeException('Jadwal hanya dapat diubah sebelum check-in.');
            }
            $ci = DateTime::createFromFormat('Y-m-d', (string) $pg['checkin_baru']);
            $co = DateTime::createFromFormat('Y-m-d', (string) $pg['checkout_baru']);
            if (!$ci || !$co || $co <= $ci) {
                throw new RuntimeException('Tanggal baru pada pengajuan tidak valid.');
            }
            $idR = (int) $pg['id_reservasi'];
            $ciBaru = $ci->format('Y-m-d');
            $coBaru = $co->format('Y-m-d');
            $lamaBaru = (int) $ci->diff($co)->days;
            $lamaLama = (int) (new DateTime((string) $pg['tanggal_checkin']))->diff(new DateTime((string) $pg['tanggal_checkout']))->days;

            $st = $pdo->prepare(
                "SELECT 1 FROM detail_reservasi mine
                   JOIN detail_reservasi lain ON lain.id_kamar = mine.id_kamar AND lain.id_reservasi <> mine.id_reservasi
                   JOIN reservasi rl ON rl.id_reservasi = lain.id_reservasi
                  WHERE mine.id_reservasi = :r
                    AND LOWER(TRIM(rl.status_reservasi)) IN ('menunggu konfirmasi', 'dikonfirmasi', 'check-in')
                    AND rl.tanggal_checkin < :co AND rl.tanggal_checkout > :ci LIMIT 1"
            );
            $st->execute([':r' => $idR, ':co' => $coBaru, ':ci' => $ciBaru]);
            if ($st->fetchColumn()) {
                throw new RuntimeException('Kamar bentrok dengan reservasi lain pada tanggal baru. Tolak pengajuan atau minta pelanggan memilih tanggal lain.');
            }

            if ($lamaBaru !== $lamaLama) {
                $st = $pdo->prepare("SELECT 1 FROM transaksi WHERE id_reservasi = :r AND LOWER(TRIM(status_pembayaran)) <> 'ditolak' LIMIT 1");
                $st->execute([':r' => $idR]);
                if ($st->fetchColumn()) {
                    throw new RuntimeException('Durasi berubah dari ' . $lamaLama . ' ke ' . $lamaBaru . ' malam, tetapi reservasi sudah memiliki pembayaran. Tolak dengan catatan, atau minta pelanggan mengajukan durasi yang sama.');
                }
                $pdo->prepare('UPDATE detail_reservasi SET jumlah_malam = :m WHERE id_reservasi = :r')->execute([':m' => $lamaBaru, ':r' => $idR]);
                $st = $pdo->prepare('SELECT COALESCE(SUM(harga_permalam * jumlah_malam), 0) FROM detail_reservasi WHERE id_reservasi = :r');
                $st->execute([':r' => $idR]);
                $totalKamar = (float) $st->fetchColumn();
                $pdo->prepare('UPDATE invoice SET total_kamar = :a, total_tagihan = :b + COALESCE(total_service, 0) WHERE id_reservasi = :r')
                    ->execute([':a' => $totalKamar, ':b' => $totalKamar, ':r' => $idR]);
                $st = $pdo->prepare('SELECT nama_tipe FROM tipe_kamar WHERE id_tipe_kamar = :t');
                $st->execute([':t' => (int) $pg['id_tipe_kamar']]);
                $namaTipe = $st->fetchColumn() ?: 'Kamar';
                $pdo->prepare("UPDATE detail_invoice SET keterangan = :k, jumlah = :m, subtotal = :s
                                WHERE id_invoice = (SELECT id_invoice FROM invoice WHERE id_reservasi = :r LIMIT 1)
                                  AND keterangan LIKE 'Kamar %'")
                    ->execute([':k' => 'Kamar ' . $namaTipe . ' (' . $lamaBaru . ' malam)', ':m' => $lamaBaru, ':s' => $totalKamar, ':r' => $idR]);
            }

            $pdo->prepare('UPDATE reservasi SET tanggal_checkin = :ci, tanggal_checkout = :co, lama_menginap = :l WHERE id_reservasi = :r')
                ->execute([':ci' => $ciBaru, ':co' => $coBaru, ':l' => $lamaBaru, ':r' => $idR]);
            $pdo->prepare("UPDATE pengajuan_reservasi SET status = 'Disetujui', catatan_staf = :c, diproses_oleh = :s, tanggal_diproses = CURRENT_TIMESTAMP WHERE id_pengajuan = :id")
                ->execute([':c' => $catatan !== '' ? $catatan : null, ':s' => $idStaf, ':id' => $idPengajuan]);
            self::notif($pdo, (int) $pg['id_pelanggan'], 'Perubahan Jadwal Disetujui',
                'Jadwal reservasi #' . $idR . ' diubah menjadi ' . $ci->format('d-m-Y') . ' sampai ' . $co->format('d-m-Y') . '.');
        });
    }

    /** @throws RuntimeException */
    public static function tolak(PDO $pdo, int $idPengajuan, ?int $idStaf, string $alasan): void
    {
        $alasan = trim($alasan);
        $alasan = function_exists('mb_substr') ? mb_substr($alasan, 0, 300) : substr($alasan, 0, 300);
        if ($alasan === '') {
            throw new RuntimeException('Isi alasan penolakan agar pelanggan tahu penyebabnya.');
        }
        self::jalankan($pdo, $idPengajuan, function (array $pg) use ($pdo, $idPengajuan, $idStaf, $alasan) {
            $pdo->prepare("UPDATE pengajuan_reservasi SET status = 'Ditolak', catatan_staf = :c, diproses_oleh = :s, tanggal_diproses = CURRENT_TIMESTAMP WHERE id_pengajuan = :id")
                ->execute([':c' => $alasan, ':s' => $idStaf, ':id' => $idPengajuan]);
            self::notif($pdo, (int) $pg['id_pelanggan'], 'Pengajuan Ditolak',
                'Pengajuan perubahan jadwal untuk reservasi #' . $pg['id_reservasi'] . ' ditolak. Alasan: ' . $alasan);
        });
    }

    private static function jalankan(PDO $pdo, int $idPengajuan, callable $aksi): void
    {
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare(
                "SELECT pg.id_pengajuan, pg.id_reservasi, pg.jenis, pg.checkin_baru, pg.checkout_baru, pg.status AS status_pengajuan,
                        r.id_pelanggan, r.id_tipe_kamar, r.status_reservasi, r.tanggal_checkin, r.tanggal_checkout
                   FROM pengajuan_reservasi pg JOIN reservasi r ON r.id_reservasi = pg.id_reservasi
                  WHERE pg.id_pengajuan = :id FOR UPDATE OF pg, r"
            );
            $st->execute([':id' => $idPengajuan]);
            $pg = $st->fetch(PDO::FETCH_ASSOC);
            if (!$pg) {
                throw new RuntimeException('Pengajuan tidak ditemukan.');
            }
            if ($pg['jenis'] !== 'ubah_jadwal') {
                throw new RuntimeException('Hanya pengajuan perubahan jadwal yang diproses di sini.');
            }
            if ($pg['status_pengajuan'] !== 'Menunggu') {
                throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
            }
            $aksi($pg);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private static function notif(PDO $pdo, int $idPelanggan, string $judul, string $pesan): void
    {
        $pdo->prepare("INSERT INTO notifikasi (id_pelanggan, judul, pesan, kategori, status_dibaca, id_transaksi) VALUES (:p, :j, :m, 'reservasi', FALSE, NULL)")
            ->execute([':p' => $idPelanggan, ':j' => $judul, ':m' => $pesan]);
    }
}
