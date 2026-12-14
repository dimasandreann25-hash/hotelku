<?php
/** Fungsi bantu halaman customer/bayar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function bayarEscape($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function bayarRupiah($angka)
{
    return 'Rp ' . number_format(
        (float) $angka,
        0,
        ',',
        '.'
    );
}
