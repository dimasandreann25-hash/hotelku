<?php
namespace App\Models;

use PDO;
use RuntimeException;

/**
 * Verifikasi / penolakan pembayaran manual oleh petugas (resepsionis).
 * Semua pemeriksaan status dan nominal dilakukan di server, di dalam transaksi database,
 * dengan penguncian baris agar tidak terjadi verifikasi ganda.
 */
final class VerifikasiPembayaran
{
    public const PER_HALAMAN = 10;

    /** @return array{0:array,1:int} [baris, total] */
    public static function daftar(PDO $pdo, string $status, string $q, int $halaman): array
    {
        $where = ['1=1'];
        $par = [];
        if (in_array($status, ['Menunggu Verifikasi', 'Terverifikasi', 'Ditolak'], true)) {
            $where[] = 't.status_pembayaran = :st';
            $par[':st'] = $status;
        }
        if ($q !== '') {
            $where[] = "(p.nama_pelanggan ILIKE :q OR CAST(r.id_reservasi AS TEXT) = :idq OR t.metode_pembayaran ILIKE :q)";
            $par[':q'] = '%' . $q . '%';
            $par[':idq'] = preg_replace('/\D/', '', $q) ?: '0';
        }
        $sql = ' FROM transaksi t
                 JOIN reservasi r ON r.id_reservasi = t.id_reservasi
                 JOIN pelanggan p ON p.id_pelanggan = r.id_pelanggan
                 LEFT JOIN invoice i ON i.id_reservasi = r.id_reservasi
                 WHERE ' . implode(' AND ', $where);

        $st = $pdo->prepare('SELECT COUNT(*)' . $sql);
        $st->execute($par);
        $total = (int) $st->fetchColumn();

        $offset = max(0, ($halaman - 1) * self::PER_HALAMAN);
        $st = $pdo->prepare(
            'SELECT t.id_transaksi, r.id_reservasi, p.nama_pelanggan, t.metode_pembayaran, t.total_bayar,
                    t.status_pembayaran, t.bukti_pembayaran, t.waktu_pembayaran, t.catatan_verifikasi,
                    i.total_tagihan, r.status_reservasi' . $sql .
            " ORDER BY (t.status_pembayaran = 'Menunggu Verifikasi') DESC, t.id_transaksi DESC
              LIMIT " . self::PER_HALAMAN . ' OFFSET ' . $offset
        );
        $st->execute($par);
        return [$st->fetchAll(PDO::FETCH_ASSOC), $total];
    }

    public static function hitung(PDO $pdo): array
    {
        $hasil = ['Menunggu Verifikasi' => 0, 'Terverifikasi' => 0, 'Ditolak' => 0];
        foreach ($pdo->query('SELECT status_pembayaran, COUNT(*) AS n FROM transaksi GROUP BY status_pembayaran') as $r) {
            $hasil[$r['status_pembayaran']] = (int) $r['n'];
        }
        return $hasil;
    }

    /** @throws RuntimeException pesan aman untuk ditampilkan ke petugas */
    public static function verifikasi(PDO $pdo, int $idTransaksi, ?int $idPetugas): void
    {
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare(
                'SELECT t.id_transaksi, t.id_reservasi, t.status_pembayaran, t.bukti_pembayaran, t.total_bayar,
                        r.id_pelanggan, r.status_reservasi, i.total_tagihan
                   FROM transaksi t
                   JOIN reservasi r ON r.id_reservasi = t.id_reservasi
                   JOIN invoice i ON i.id_reservasi = r.id_reservasi
                  WHERE t.id_transaksi = :id
                    FOR UPDATE OF t, r'
            );
            $st->execute([':id' => $idTransaksi]);
            $d = $st->fetch(PDO::FETCH_ASSOC);

            if (!$d) {
                throw new RuntimeException('Transaksi, reservasi, atau invoice tidak ditemukan.');
            }
            if (strtolower(trim((string) $d['status_pembayaran'])) !== 'menunggu verifikasi') {
                throw new RuntimeException('Transaksi tidak berstatus Menunggu Verifikasi. Muat ulang halaman.');
            }
            if (empty($d['bukti_pembayaran'])) {
                throw new RuntimeException('Bukti pembayaran belum tersedia.');
            }
            if (round((float) $d['total_bayar'], 2) !== round((float) $d['total_tagihan'], 2)) {
                throw new RuntimeException('Nominal transaksi berbeda dari total tagihan invoice. Periksa dahulu sebelum memverifikasi.');
            }

            $up = $pdo->prepare(
                "UPDATE transaksi SET status_pembayaran = 'Terverifikasi', diverifikasi_oleh = :p,
                        waktu_verifikasi = CURRENT_TIMESTAMP, catatan_verifikasi = NULL
                  WHERE id_transaksi = :id AND status_pembayaran = 'Menunggu Verifikasi'"
            );
            $up->execute([':p' => $idPetugas, ':id' => $idTransaksi]);
            if ($up->rowCount() !== 1) {
                throw new RuntimeException('Status transaksi berubah. Muat ulang halaman.');
            }

            if ($d['status_reservasi'] === 'Menunggu Konfirmasi') {
                $pdo->prepare("UPDATE reservasi SET status_reservasi = 'Dikonfirmasi'
                                WHERE id_reservasi = :id AND status_reservasi = 'Menunggu Konfirmasi'")
                    ->execute([':id' => $d['id_reservasi']]);
            }

            self::notifikasi($pdo, (int) $d['id_pelanggan'], (int) $d['id_transaksi'],
                'Pembayaran Berhasil Diverifikasi',
                'Pembayaran reservasi #' . $d['id_reservasi'] . ' telah diverifikasi oleh petugas hotel.');
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /** @throws RuntimeException */
    public static function tolak(PDO $pdo, int $idTransaksi, ?int $idPetugas, string $alasan): void
    {
        $alasan = trim($alasan);
        $alasan = function_exists('mb_substr') ? mb_substr($alasan, 0, 300) : substr($alasan, 0, 300);
        if ($alasan === '') {
            throw new RuntimeException('Isi alasan penolakan agar pelanggan tahu penyebabnya.');
        }
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare(
                'SELECT t.id_transaksi, t.id_reservasi, t.status_pembayaran, r.id_pelanggan
                   FROM transaksi t JOIN reservasi r ON r.id_reservasi = t.id_reservasi
                  WHERE t.id_transaksi = :id FOR UPDATE OF t'
            );
            $st->execute([':id' => $idTransaksi]);
            $d = $st->fetch(PDO::FETCH_ASSOC);
            if (!$d) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }
            if (strtolower(trim((string) $d['status_pembayaran'])) !== 'menunggu verifikasi') {
                throw new RuntimeException('Hanya pembayaran berstatus Menunggu Verifikasi yang dapat ditolak.');
            }
            $pdo->prepare("UPDATE transaksi SET status_pembayaran = 'Ditolak', catatan_verifikasi = :c,
                                  diverifikasi_oleh = :p, waktu_verifikasi = CURRENT_TIMESTAMP
                            WHERE id_transaksi = :id")
                ->execute([':c' => $alasan, ':p' => $idPetugas, ':id' => $idTransaksi]);

            self::notifikasi($pdo, (int) $d['id_pelanggan'], (int) $d['id_transaksi'], 'Pembayaran Ditolak',
                'Pembayaran reservasi #' . $d['id_reservasi'] . ' ditolak. Alasan: ' . $alasan . '. Silakan kirim ulang bukti pembayaran.');
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private static function notifikasi(PDO $pdo, int $idPelanggan, int $idTransaksi, string $judul, string $pesan): void
    {
        $pdo->prepare(
            "INSERT INTO notifikasi (id_pelanggan, id_transaksi, judul, pesan, kategori, status_dibaca, tanggal_notifikasi, tanggal_dibuat)
             VALUES (:p, :t, :j, :m, 'pembayaran', FALSE, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)"
        )->execute([':p' => $idPelanggan, ':t' => $idTransaksi, ':j' => $judul, ':m' => $pesan]);
    }
}
