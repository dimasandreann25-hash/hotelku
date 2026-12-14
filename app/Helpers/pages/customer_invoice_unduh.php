<?php
/** Fungsi bantu halaman customer/invoice_unduh (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function pdfRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function pdfTanggal($tanggal)
{
    if (!$tanggal) {
        return '-';
    }

    $waktu = strtotime((string) $tanggal);

    return $waktu === false ? '-' : date('d-m-Y', $waktu);
}
