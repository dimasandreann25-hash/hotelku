<?php
/**
 * Layout bersama halaman admin yang baru (pengajuan.php dan biaya_tambahan.php).
 * Tampilan dan CSS sama dengan halaman admin lain.
 */

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
    }
}

if (!function_exists('tanggalIndonesia')) {
    function tanggalIndonesia($tanggal)
    {
        if (!$tanggal) {
            return '-';
        }

        return date('d-m-Y', strtotime($tanggal));
    }
}


/** Token CSRF sederhana untuk form admin yang baru. */
function admin_csrf()
{
    return hk_csrf_token();
}

function admin_csrf_valid($token)
{
    return hk_csrf_valid($token);
}

/** Bagian atas halaman: head, sidebar, dan topbar. */


/** Bagian bawah halaman: footer dan script. $skripTambahan berisi tag <script> khusus halaman. */
