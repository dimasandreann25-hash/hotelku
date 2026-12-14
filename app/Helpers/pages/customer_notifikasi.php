<?php
/** Fungsi bantu halaman customer/notifikasi (dipindahkan dari berkas lama; query akan dipindah ke Model). */

function hk_notifikasi_dibaca($status)
{
    return $status === true || $status === 't' || $status === 1 || $status === '1';
}

function hk_notifikasi_icon($kategori)
{
    $icons = [
        'reservasi' => 'bi-calendar2-check',
        'pembayaran' => 'bi-credit-card',
        'promo' => 'bi-tag',
        'info' => 'bi-info-circle',
        'umum' => 'bi-bell',
    ];
    return $icons[strtolower((string) $kategori)] ?? 'bi-bell';
}

function hk_notifikasi_tanggal($tanggal)
{
    if (empty($tanggal)) return '-';
    $timestamp = strtotime($tanggal);
    return $timestamp === false ? '-' : date('d-m-Y H:i', $timestamp);
}
