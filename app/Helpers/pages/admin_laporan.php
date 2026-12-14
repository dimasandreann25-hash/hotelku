<?php
/** Fungsi bantu halaman admin/laporan (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function labelStatus($status)
{
    $status = strtolower(trim((string) $status));

    if (in_array($status, [
        'terverifikasi',
        'dikonfirmasi',
        'selesai',
        'check-out'
    ], true)) {
        return 'success';
    }

    if (in_array($status, [
        'menunggu verifikasi',
        'menunggu konfirmasi',
        'pending'
    ], true)) {
        return 'warning';
    }

    if (in_array($status, [
        'dibatalkan',
        'ditolak'
    ], true)) {
        return 'danger';
    }

    return 'secondary';
}
