<?php
/** Fungsi bantu halaman customer/biaya_tambahan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function hk_biaya_status($status)
{
    $s = strtolower(trim((string) $status));

    if ($s === 'lunas') {
        return ['is-success', 'bi-check-circle-fill'];
    }
    if ($s === 'menunggu verifikasi') {
        return ['is-warning', 'bi-clock-fill'];
    }

    return ['is-danger', 'bi-exclamation-circle-fill'];
}
