<?php
/** Fungsi bantu halaman admin/pelanggan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function rupiahTanggal($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}
