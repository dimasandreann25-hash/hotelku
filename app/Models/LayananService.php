<?php
namespace App\Models;

use App\Core\Model;

/** Model tabel layanan_service (layanan tambahan hotel). */
final class LayananService extends Model
{
    public function daftar(string $cari = ''): array
    {
        $sql = 'SELECT id_service, nama_service, harga_service, deskripsi FROM layanan_service';
        $params = [];
        if ($cari !== '') {
            $sql .= ' WHERE nama_service ILIKE :cari1 OR deskripsi ILIKE :cari2';
            $params = ['cari1' => '%' . $cari . '%', 'cari2' => '%' . $cari . '%'];
        }
        return $this->all($sql . ' ORDER BY id_service DESC', $params);
    }

    /** Ringkasan: total, harga tertinggi, rata-rata. */
    public function statistik(): array
    {
        return $this->one(
            'SELECT COUNT(*) AS total_layanan,
                    COALESCE(MAX(harga_service), 0) AS harga_tertinggi,
                    COALESCE(AVG(harga_service), 0) AS rata_rata
               FROM layanan_service'
        ) ?? [];
    }

    public function tambah($nama, $harga, $deskripsi): void
    {
        $this->exec(
            'INSERT INTO layanan_service (nama_service, harga_service, deskripsi) VALUES (:nama, :harga, :deskripsi)',
            ['nama' => $nama, 'harga' => $harga, 'deskripsi' => $deskripsi]
        );
    }

    public function ubah($id, $nama, $harga, $deskripsi): void
    {
        $this->exec(
            'UPDATE layanan_service SET nama_service = :nama, harga_service = :harga, deskripsi = :deskripsi WHERE id_service = :id',
            ['nama' => $nama, 'harga' => $harga, 'deskripsi' => $deskripsi, 'id' => $id]
        );
    }

    public function hapus($id): void
    {
        $this->exec('DELETE FROM layanan_service WHERE id_service = :id', ['id' => $id]);
    }
}
