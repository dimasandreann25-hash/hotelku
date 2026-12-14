<?php
/** Fungsi bantu halaman admin/notif (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function rp($n) {
    return 'Rp ' . number_format((float) $n, 0, ',', '.');
}
