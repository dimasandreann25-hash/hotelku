<?php
/**
 * Helper global Hotelku (dipakai Controller dan View).
 * Fungsi dibungkus function_exists agar aman dimuat berulang.
 */

use App\Core\Csrf;
use App\Core\Session;
use App\Core\Url;

if (!function_exists('e')) {
    /** Escape HTML (perlindungan XSS). */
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
        if (empty($tanggal)) {
            return '-';
        }
        $ts = strtotime($tanggal);
        return $ts === false ? '-' : date('d-m-Y', $ts);
    }
}

if (!function_exists('url')) {
    /** URL halaman aplikasi, mis. url('admin/kamar') */
    function url($path = '')
    {
        return Url::to($path);
    }
}

if (!function_exists('asset')) {
    /** URL berkas statis di public/, mis. asset('css/style.css') */
    function asset($path)
    {
        return Url::asset($path);
    }
}

/* ---------- Kompatibilitas hk_* (CSRF, pesan flash) ---------- */

if (!function_exists('hk_session_ready')) {
    function hk_session_ready()
    {
        Session::start();
    }
}
if (!function_exists('hk_csrf_token')) {
    function hk_csrf_token()
    {
        return Csrf::token();
    }
}
if (!function_exists('hk_csrf_field')) {
    function hk_csrf_field()
    {
        return Csrf::field();
    }
}
if (!function_exists('hk_csrf_valid')) {
    function hk_csrf_valid($kiriman)
    {
        return Csrf::valid($kiriman);
    }
}

if (!function_exists('redirect_to')) {
    /** Alihkan ke rute aplikasi (untuk fungsi bantu di luar Controller). */
    function redirect_to($path, $status = 302)
    {
        \App\Core\Response::redirect(preg_match('#^(https?://|/)#', $path) ? $path : Url::to($path), $status);
    }
}

if (!function_exists('hk_csrf')) {
    /** Alias lama untuk token CSRF. */
    function hk_csrf()
    {
        return Csrf::token();
    }
}
