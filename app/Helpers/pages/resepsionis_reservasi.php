<?php
/** Fungsi bantu halaman resepsionis/reservasi (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function rsUrlKembali(array $sumber)
{
    $q = [];
    foreach (['q', 'status', 'tgl'] as $kunci) {
        $nilai = trim((string) ($sumber['kembali_' . $kunci] ?? ''));
        if ($nilai !== '') {
            $q[$kunci] = $nilai;
        }
    }
    $hal = (int) ($sumber['kembali_halaman'] ?? 1);
    if ($hal > 1) {
        $q['halaman'] = $hal;
    }
    return 'resepsionis/reservasi' . ($q ? '?' . http_build_query($q) : '');
}

function rsUrlReservasi(array $ubah)
{
    global $kataKunci, $statusFilter, $filterTgl;
    $q = ['q' => $kataKunci, 'status' => $statusFilter, 'tgl' => $filterTgl];
    foreach ($ubah as $k => $v) {
        $q[$k] = $v;
    }
    $q = array_filter($q, static function ($nilai) {
        return $nilai !== '' && $nilai !== null && $nilai !== 0;
    });
    return 'resepsionis/reservasi' . ($q ? '?' . http_build_query($q) : '');
}
