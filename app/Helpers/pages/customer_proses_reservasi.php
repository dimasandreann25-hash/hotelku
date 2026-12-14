<?php
/** Fungsi bantu halaman customer/proses_reservasi (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function kembaliReservasi($pesan)
{
    hk_flash_set('error', $pesan, 'Reservasi belum dapat dibuat');

    $tujuan = 'customer/cari_kamar';
    $asal = parse_url($_SERVER['HTTP_REFERER'] ?? '');

    if (
        $asal
        && basename($asal['path'] ?? '') === 'customer/detail_reservasi'
        && ($asal['host'] ?? '') === preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '')
    ) {
        $tujuan = 'customer/detail_reservasi' . (isset($asal['query']) ? '?' . $asal['query'] : '');
    }

    redirect_to('' . $tujuan);
}
