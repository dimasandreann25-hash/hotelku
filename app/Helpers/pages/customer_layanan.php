<?php
/** Fungsi bantu halaman customer/layanan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function getInfoLayanan($nama, $infoLayanan)
{
    $key = strtolower(trim((string) $nama));
    $key = preg_replace('/\\s+/u', ' ', $key);

    if (str_contains($key, 'laundry') || str_contains($key, 'cuci')) {
        $key = 'laundry';
    } elseif (str_contains($key, 'extra bed') || str_contains($key, 'bed tambahan')) {
        $key = 'extra bed';
    } elseif (str_contains($key, 'breakfast') || str_contains($key, 'sarapan')) {
        $key = 'breakfast';
    } elseif (str_contains($key, 'airport shuttle') || str_contains($key, 'antar jemput bandara')) {
        $key = 'airport shuttle';
    } elseif (str_contains($key, 'room service') || str_contains($key, 'layanan kamar')) {
        $key = 'room service';
    }

    return $infoLayanan[$key] ?? [
        'ikon' => 'bi-stars',
        'deskripsi' => 'Layanan tambahan untuk membuat pengalaman menginap lebih nyaman.',
        'kategori' => 'Layanan Hotel'
    ];
}
