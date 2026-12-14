<?php
namespace App\Models;

use App\Core\Model;

/** Model tabel transaksi (pembayaran reservasi). */
final class Transaksi extends Model
{
    /** Riwayat pembayaran sebuah reservasi, terbaru lebih dulu. */
    public function daftarUntukReservasi(int $idReservasi): array
    {
        return $this->all(
            'SELECT metode_pembayaran, total_bayar, status_pembayaran, tanggal_reservasi
               FROM transaksi
              WHERE id_reservasi = :id
              ORDER BY id_transaksi DESC',
            ['id' => $idReservasi]
        );
    }
}
