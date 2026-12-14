<?php
/** Fungsi bantu halaman karyawan/siapkan_kamar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function kyLabelKedatangan($tanggal)
{
    $hari = date('Y-m-d');
    if ($tanggal < $hari) {
        return ['Terlambat', 'st-busy'];
    }
    if ($tanggal === $hari) {
        return ['Hari ini', 'st-wait'];
    }
    return ['Besok', 'st-ok'];
}
