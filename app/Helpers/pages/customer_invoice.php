<?php
/** Fungsi bantu halaman customer/invoice (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function invoiceRupiah($angka)
{
    return 'Rp ' . number_format(
        (float) $angka,
        0,
        ',',
        '.'
    );
}

function invoiceTanggal($tanggal)
{
    if (!$tanggal) {
        return '-';
    }

    return date(
        'd-m-Y',
        strtotime($tanggal)
    );
}
