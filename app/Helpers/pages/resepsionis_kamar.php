<?php
/** Fungsi bantu halaman resepsionis/kamar (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function kelasStatusKamar($status)
{
    $s = strtolower(trim((string) $status));
    if ($s === 'tersedia') {
        return 'st-free';
    }
    if ($s === 'terisi') {
        return 'st-busy';
    }
    if ($s === 'perawatan') {
        return 'st-wait';
    }
    return 'st-other';
}
