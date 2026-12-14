<?php
/** Fungsi bantu halaman public/index (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function rupiahRingkas($n) { return 'Rp' . number_format($n, 0, ',', '.'); }

function fotoGaleri($slug, $n) {
    $tertanam = fotoTertanam($slug, $n);
    if ($tertanam) { return $tertanam; }
    $cari = glob(__DIR__ . '/img/kamar/' . $slug . '-' . $n . '.*');
    return $cari ? 'img/kamar/' . basename($cari[0]) : null;
}
