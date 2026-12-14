<?php
namespace App\Models;

use App\Core\Model;

/** Model tabel tipe_kamar. */
final class TipeKamar extends Model
{
    /** Daftar tipe beserta jumlah kamar, reservasi, dan favorit; opsional pencarian nama/deskripsi. */
    public function daftar(string $pencarian = ''): array
    {
        $sql = 'SELECT t.id_tipe_kamar, t.nama_tipe, t.kapasitas, t.harga_permalam, t.deskripsi,
                       COUNT(k.id_kamar) AS jumlah_kamar,
                       (SELECT COUNT(*) FROM reservasi r WHERE r.id_tipe_kamar = t.id_tipe_kamar) AS jumlah_reservasi,
                       (SELECT COUNT(*) FROM favorit f WHERE f.id_tipe_kamar = t.id_tipe_kamar) AS jumlah_favorit
                  FROM tipe_kamar t
                  LEFT JOIN kamar k ON t.id_tipe_kamar = k.id_tipe_kamar';
        $params = [];
        if ($pencarian !== '') {
            $sql .= ' WHERE t.nama_tipe ILIKE :cari OR t.deskripsi ILIKE :cari';
            $params['cari'] = '%' . $pencarian . '%';
        }
        $sql .= ' GROUP BY t.id_tipe_kamar, t.nama_tipe, t.kapasitas, t.harga_permalam, t.deskripsi
                  ORDER BY t.id_tipe_kamar DESC';
        return $this->all($sql, $params);
    }

    public function cari(int $id): ?array
    {
        return $this->one('SELECT * FROM tipe_kamar WHERE id_tipe_kamar = :id', ['id' => $id]);
    }

    public function ada(int $id): bool
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM tipe_kamar WHERE id_tipe_kamar = :id', ['id' => $id]) > 0;
    }

    /** Nama tipe, atau false bila tidak ada. */
    public function namaById(int $id)
    {
        return $this->scalar('SELECT nama_tipe FROM tipe_kamar WHERE id_tipe_kamar = :id', ['id' => $id]);
    }

    /** True bila nama sudah dipakai (abaikan tipe $kecualiId saat mengubah). */
    public function namaSudahAda(string $nama, ?int $kecualiId = null): bool
    {
        if ($kecualiId === null) {
            return (int) $this->scalar('SELECT COUNT(*) FROM tipe_kamar WHERE LOWER(nama_tipe) = LOWER(:nama)', ['nama' => $nama]) > 0;
        }
        return (int) $this->scalar(
            'SELECT COUNT(*) FROM tipe_kamar WHERE LOWER(nama_tipe) = LOWER(:nama) AND id_tipe_kamar <> :id',
            ['nama' => $nama, 'id' => $kecualiId]
        ) > 0;
    }

    public function tambah(string $nama, int $kapasitas, $harga, ?string $deskripsi): void
    {
        $this->exec(
            'INSERT INTO tipe_kamar (nama_tipe, kapasitas, harga_permalam, deskripsi) VALUES (:nama, :kapasitas, :harga, :deskripsi)',
            ['nama' => $nama, 'kapasitas' => $kapasitas, 'harga' => $harga, 'deskripsi' => $deskripsi]
        );
    }

    /** @return int jumlah baris yang berubah */
    public function ubah(int $id, string $nama, int $kapasitas, $harga, ?string $deskripsi): int
    {
        return $this->exec(
            'UPDATE tipe_kamar SET nama_tipe = :nama, kapasitas = :kapasitas, harga_permalam = :harga, deskripsi = :deskripsi
              WHERE id_tipe_kamar = :id',
            ['nama' => $nama, 'kapasitas' => $kapasitas, 'harga' => $harga, 'deskripsi' => $deskripsi, 'id' => $id]
        );
    }

    public function jumlahKamar(int $id): int
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM kamar WHERE id_tipe_kamar = :id', ['id' => $id]);
    }

    public function jumlahReservasi(int $id): int
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM reservasi WHERE id_tipe_kamar = :id', ['id' => $id]);
    }

    public function jumlahFavorit(int $id): int
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM favorit WHERE id_tipe_kamar = :id', ['id' => $id]);
    }

    /** @return int jumlah baris yang terhapus */
    public function hapus(int $id): int
    {
        return $this->exec('DELETE FROM tipe_kamar WHERE id_tipe_kamar = :id', ['id' => $id]);
    }
}
