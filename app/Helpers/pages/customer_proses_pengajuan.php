<?php
/** Fungsi bantu halaman customer/proses_pengajuan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function hk_tanggal_valid($t)
{
    $d = DateTime::createFromFormat('!Y-m-d', (string) $t);
    return ($d && $d->format('Y-m-d') === $t) ? $d : false;
}
