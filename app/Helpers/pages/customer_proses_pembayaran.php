<?php
/** Fungsi bantu halaman customer/proses_pembayaran (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function gagalPembayaran($pesan, $idReservasi = null)
{
    hk_flash_set('error', $pesan, 'Pembayaran belum berhasil');

    if ($idReservasi && $idReservasi > 0) {
        redirect_to('customer/bayar?id=' . $idReservasi);
    } else {
        redirect_to('customer/pembayaran');
    }

    exit;
}
