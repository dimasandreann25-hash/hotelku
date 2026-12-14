<?php
/**
 * Pesan flash sekali pakai (disimpan di sesi) dan elemen pesan untuk public/js/hotelku-modal.js.
 * Dipindahkan dari lib/hk_ui.php tanpa perubahan perilaku.
 */

/** Kunci pesan sekali pakai: dipasang setelah proses berhasil, dibaca di halaman tujuan. */
if (!function_exists('hk_pesan_key_set')) {
    function hk_pesan_key_set($kunci)
    {
        hk_session_ready();
        $_SESSION['hk_pesan_key'] = (string) $kunci;
    }
}

if (!function_exists('hk_pesan_key_take')) {
    function hk_pesan_key_take()
    {
        hk_session_ready();
        if (!isset($_SESSION['hk_pesan_key']) || !is_string($_SESSION['hk_pesan_key'])) {
            return null;
        }
        $kunci = $_SESSION['hk_pesan_key'];
        unset($_SESSION['hk_pesan_key']);
        return $kunci;
    }
}

/** Pesan lengkap sekali pakai. $type: success|error|warning|info */
if (!function_exists('hk_flash_set')) {
    function hk_flash_set($type, $message, $title = '')
    {
        hk_session_ready();
        $peta = ['ok' => 'success', 'bad' => 'error', 'danger' => 'error', 'err' => 'error', 'warn' => 'warning'];
        $tipe = isset($peta[$type]) ? $peta[$type] : (string) $type;
        $_SESSION['hk_flash'] = ['type' => $tipe, 'message' => (string) $message, 'title' => (string) $title];
    }
}

if (!function_exists('hk_flash_take')) {
    function hk_flash_take()
    {
        hk_session_ready();
        if (empty($_SESSION['hk_flash']) || !is_array($_SESSION['hk_flash'])) {
            return null;
        }
        $f = $_SESSION['hk_flash'];
        unset($_SESSION['hk_flash']);
        return $f;
    }
}

/** Elemen pesan dari larik flash ['type', 'message', 'title']. */
if (!function_exists('hk_flash_html')) {
    function hk_flash_html($f)
    {
        $h = function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };
        $tipe = isset($f['type']) ? $f['type'] : 'info';
        $kelas = ($tipe === 'error') ? 'danger' : (($tipe === 'warning') ? 'warning' : (($tipe === 'info') ? 'info' : 'success'));
        return '<div id="hk-flash" hidden data-type="' . $h($tipe) . '" data-title="' . $h(isset($f['title']) ? $f['title'] : '') . '" data-message="' . $h(isset($f['message']) ? $f['message'] : '') . '"></div>'
            . '<noscript><div class="alert alert-' . $kelas . '">' . $h(isset($f['message']) ? $f['message'] : '') . '</div></noscript>';
    }
}

/**
 * Elemen pesan untuk js/hotelku-modal.js. Prioritas: flash sesi; jika tidak ada dan $pesan tidak
 * kosong (hasil permintaan ini), tampilkan $pesan. $jenis: success|danger|warning|info.
 */
if (!function_exists('hk_flash_render')) {
    function hk_flash_render($pesan = '', $jenis = 'success', $judul = '')
    {
        $f = hk_flash_take();
        if ($f === null && (string) $pesan !== '') {
            $tipe = ($jenis === 'danger') ? 'error' : $jenis;
            $f = ['type' => $tipe, 'message' => (string) $pesan, 'title' => (string) $judul];
        }
        return $f === null ? '' : hk_flash_html($f);
    }
}
