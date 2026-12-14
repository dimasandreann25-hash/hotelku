<?php
/** Fungsi bantu halaman customer/detail_reservasi (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function tanggalValid($tanggal)
{
    $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

    return $date && $date->format('Y-m-d') === $tanggal;
}

function nilaiTamu($kunci, array $old, array $prefill)
{
    if (array_key_exists($kunci, $old) && is_string($old[$kunci])) {
        return $old[$kunci];
    }

    return $prefill[$kunci] ?? '';
}
