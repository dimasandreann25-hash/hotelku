<?php
/** Fungsi bantu halaman customer/reservasi (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function statusReservasi($status)
{
    $status = strtolower(trim((string) $status));

    if ($status === 'menunggu konfirmasi') {
        return [
            'label' => 'Menunggu Konfirmasi',
            'class' => 'status-menunggu',
            'icon'  => 'bi-clock-history'
        ];
    }

    if ($status === 'dikonfirmasi') {
        return [
            'label' => 'Dikonfirmasi',
            'class' => 'status-dikonfirmasi',
            'icon'  => 'bi-check-circle'
        ];
    }

    if ($status === 'check-in') {
        return [
            'label' => 'Check-in',
            'class' => 'status-checkin',
            'icon'  => 'bi-door-open'
        ];
    }

    if ($status === 'selesai') {
        return [
            'label' => 'Selesai',
            'class' => 'status-selesai',
            'icon'  => 'bi-check-circle-fill'
        ];
    }

    if ($status === 'dibatalkan') {
        return [
            'label' => 'Dibatalkan',
            'class' => 'status-dibatalkan',
            'icon'  => 'bi-x-circle'
        ];
    }

    return [
        'label' => ucfirst($status ?: 'Tidak diketahui'),
        'class' => 'status-default',
        'icon'  => 'bi-info-circle'
    ];
}
