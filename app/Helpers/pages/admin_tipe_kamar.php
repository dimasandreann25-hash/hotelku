<?php
/** Fungsi bantu halaman admin/tipe_kamar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function rupiahRingkas($angka)
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}
