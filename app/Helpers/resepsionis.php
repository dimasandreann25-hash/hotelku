<?php
/**
 * Layout & fungsi bersama untuk seluruh halaman resepsionis.
 * Dipakai oleh: dashboard.php, reservasi.php, layanan.php, invoice.php, kamar.php, pelanggan.php
 */



/* ------------------------------------------------------------------ */
/* Helper umum                                                         */
/* ------------------------------------------------------------------ */
if (!function_exists('e')) {
    function e($nilai)
    {
        return htmlspecialchars((string) ($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('tgl')) {
    function tgl($nilai)
    {
        if (empty($nilai)) {
            return '—';
        }
        $waktu = strtotime((string) $nilai);
        return $waktu ? date('d-m-Y', $waktu) : '—';
    }
}

if (!function_exists('tglWaktu')) {
    function tglWaktu($nilai)
    {
        if (empty($nilai)) {
            return '—';
        }
        $waktu = strtotime((string) $nilai);
        return $waktu ? date('d-m-Y H:i', $waktu) : '—';
    }
}

if (!function_exists('hariTanggalIndo')) {
    function hariTanggalIndo($stamp = null)
    {
        $stamp = $stamp ?: time();
        $hari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $bulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        return $hari[date('l', $stamp)] . ', ' . date('d', $stamp) . ' ' . $bulan[(int) date('n', $stamp)] . ' ' . date('Y', $stamp);
    }
}

if (!function_exists('ikon')) {
    function ikon($nama)
    {
        $paths = [
            'building' => '<path d="M3 21h18M5 21V5l7-3 7 3v16M9 9h1m4 0h1M9 13h1m4 0h1M10 21v-4h4v4"/>',
            'grid' => '<rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><rect x="13" y="13" width="8" height="8" rx="1.5"/>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
            'room' => '<path d="M3 20V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14M3 15h18M6 10h4a2 2 0 0 1 2 2v3H4v-3a2 2 0 0 1 2-2Z"/>',
            'people' => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 5v1h-3"/>',
            'bell' => '<path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>',
            'service' => '<path d="M3 18h18M5 18a7 7 0 0 1 14 0M12 8V5m-2 0h4"/>',
            'logout' => '<path d="M10 17l5-5-5-5M15 12H3M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>',
            'login' => '<path d="M14 7l-5 5 5 5M9 12h12M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7"/>',
            'search' => '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/>',
            'filter' => '<path d="M4 6h16M7 12h10m-7 6h4"/>',
            'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
            'left' => '<path d="m15 18-6-6 6-6"/>',
            'right' => '<path d="m9 18 6-6-6-6"/>',
            'up' => '<path d="m6 15 6-6 6 6"/>',
            'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'key' => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9m-3 3 3 3m-6 0 2 2"/>',
            'idcard' => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5.5 16c.5-1.5 1.7-2 3-2s2.5.5 3 2M14 10h4m-4 3h4"/>',
            'check' => '<path d="m5 12 4.5 4.5L19 7"/>',
            'checkc' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>',
            'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'print' => '<path d="M7 9V3h10v6M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><rect x="7" y="14" width="10" height="7" rx="1"/>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'alert' => '<path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4m0 3h.01"/>',
            'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>',
            'trash' => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
            'wallet' => '<path d="M3 7a2 2 0 0 1 2-2h13v4"/><path d="M3 7v11a2 2 0 0 0 2 2h14V9H5a2 2 0 0 1-2-2Z"/><circle cx="16" cy="14.5" r="1"/>',
            'moon' => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5M17.5 17.5 19 19M5 19l1.5-1.5M17.5 6.5 19 5"/>',
            'sparkles' => '<path d="m10 2 1.4 5.6L17 9l-5.6 1.4L10 16l-1.4-5.6L3 9l5.6-1.4L10 2ZM19 14l.8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14Z"/>',
        ];
        $path = $paths[$nama] ?? $paths['sparkles'];
        return '<svg class="rs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}

if (!function_exists('kelasStatusReservasi')) {
    function kelasStatusReservasi($status)
    {
        $s = strtolower(trim((string) $status));
        if (strpos($s, 'menunggu') !== false || strpos($s, 'pending') !== false) {
            return 'st-wait';
        }
        if (strpos($s, 'konfirmasi') !== false) {
            return 'st-ok';
        }
        if ($s === 'check-in') {
            return 'st-in';
        }
        if (strpos($s, 'selesai') !== false) {
            return 'st-done';
        }
        return 'st-other';
    }
}

/* ------------------------------------------------------------------ */
/* Keamanan: token CSRF & flash message                                */
/* ------------------------------------------------------------------ */
function rsToken()
{
    return hk_csrf_token();
}

function rsCekToken($dikirim)
{
    return hk_csrf_valid($dikirim);
}

function rsFlash($tipe, $pesan)
{
    $peta = ['ok' => 'success', 'err' => 'error', 'warn' => 'warning'];
    hk_flash_set(isset($peta[$tipe]) ? $peta[$tipe] : 'info', $pesan);
}

function rsAmbilFlash()
{
    return hk_flash_take();
}

function rsTampilFlash($flash, $kelasTambahan = '')
{
    return $flash ? hk_flash_html($flash) : '';
}

/* ------------------------------------------------------------------ */
/* ------------------------------------------------------------------ */
function rsAmbilNotifikasi($pdo)
{
    $hasil = ['kedatangan' => 0, 'keberangkatan' => 0, 'menunggu' => 0];
    try {
        $hariIni = date('Y-m-d');
        $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Dikonfirmasi' AND tanggal_checkin = :h");
        $st->execute([':h' => $hariIni]);
        $hasil['kedatangan'] = (int) $st->fetchColumn();

        $st = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Check-in' AND tanggal_checkout <= :h");
        $st->execute([':h' => $hariIni]);
        $hasil['keberangkatan'] = (int) $st->fetchColumn();

        $hasil['menunggu'] = (int) $pdo->query("SELECT COUNT(*) FROM reservasi WHERE status_reservasi = 'Menunggu Konfirmasi'")->fetchColumn();
    } catch (Throwable $ex) {
        error_log('Notifikasi resepsionis gagal: ' . $ex->getMessage());
    }
    return $hasil;
}

/* ------------------------------------------------------------------ */
/* Kerangka halaman                                                    */
/* ------------------------------------------------------------------ */
