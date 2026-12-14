<?php
/**
 * HOTELKU — komponen tampilan bersama untuk halaman customer.
 * Dipakai oleh: dashboard.php, cari_kamar.php, favorit.php
 * Tidak mengubah logika database apa pun.
 */


if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($value)
    {
        return 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');
    }
}

/* Token CSRF bersama (lihat lib/hk_ui.php) */


if (!function_exists('hk_flash_show')) {
    function hk_flash_show()
    {
        $flash = hk_flash_take();

        if (is_array($flash) && !empty($flash['message'])) {
            echo hk_flash_html($flash);
        }
    }
}
/* ------------------------------------------------------------------
   FOTO — semua foto STATIS (tidak berganti-ganti / tanpa slideshow).
   Satu tipe kamar selalu memakai foto yang sama.
   Ganti ID di bawah bila ingin foto lain, atau pakai file lokal
   dengan mengisi 'file' => '../img/namafile.jpg'.
   ------------------------------------------------------------------ */
function hk_img($key, $width = 1200)
{
    static $ids = [
        'hero'         => '1566073771259-6a8506099945',
        'standard'     => '1611892440504-42a792e24d32',
        'deluxe'       => '1590490360182-c33d57733427',
        'family'       => '1566665797739-1674de7a421a',
        'suite'        => '1582719478250-c89cae4dc85b',
        'presidential' => '1613977257363-707ba9348227',
        'pool'         => '1540541338287-41700207dee6',
        'beach'        => '1507525428034-b723cf961d3e',
        'spa'          => '1544161515-4ab6ce6db874',
        'snorkel'      => '1544551763-46a013bb70d5',
        'lobby'        => '1564501049412-61c2a3083791',
        'dining'       => '1414235077428-338989a2e8c0',
    ];
    $id = $ids[$key] ?? $ids['standard'];
    return 'https://images.unsplash.com/photo-' . $id
        . '?auto=format&fit=crop&w=' . (int) $width . '&q=80';
}

function hk_room_key($namaTipe)
{
    $n = strtolower((string) $namaTipe);
    if (strpos($n, 'presiden') !== false || strpos($n, 'president') !== false) { return 'presidential'; }
    if (strpos($n, 'suite') !== false)  { return 'suite'; }
    if (strpos($n, 'family') !== false || strpos($n, 'keluarga') !== false) { return 'family'; }
    if (strpos($n, 'deluxe') !== false) { return 'deluxe'; }
    return 'standard';
}

function hk_room_photo($namaTipe, $width = 900)
{
    return hk_img(hk_room_key($namaTipe), $width);
}

function hk_room_chips($namaTipe, $kapasitas)
{
    $chips = [['wifi', 'Wi-Fi gratis'], ['snow', 'AC']];
    $key = hk_room_key($namaTipe);
    if ($key === 'deluxe' || $key === 'suite' || $key === 'presidential') { $chips[] = ['cup-hot', 'Coffee set']; }
    if ($key === 'suite' || $key === 'presidential') { $chips[] = ['gem', 'Premium']; }
    if ($key === 'family' || (int) $kapasitas >= 4) { $chips[] = ['people', 'Cocok keluarga']; }
    return array_slice($chips, 0, 4);
}

function hk_context($pdo, $idPelanggan)
{
    $ctx = ['nama' => 'Customer', 'foto' => '', 'unread' => 0];
    try {
        $st = $pdo->prepare('SELECT nama_pelanggan, foto_profil FROM pelanggan WHERE id_pelanggan = :id');
        $st->execute(['id' => $idPelanggan]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $ctx['nama'] = $row['nama_pelanggan'] ?: 'Customer';
            $foto = trim((string) ($row['foto_profil'] ?? ''));
            if ($foto !== '' && is_file(PUBLIC_PATH . '/' . ltrim($foto, '/'))) {
                $ctx['foto'] = '../' . ltrim($foto, '/');
            }
        }
    } catch (PDOException $ex) {
        error_log('hk_context profil: ' . $ex->getMessage());
    }
    try {
        $st = $pdo->prepare('SELECT COUNT(*) FROM notifikasi WHERE id_pelanggan = :id AND status_dibaca = FALSE');
        $st->execute(['id' => $idPelanggan]);
        $ctx['unread'] = (int) $st->fetchColumn();
    } catch (PDOException $ex) {
        error_log('hk_context notifikasi: ' . $ex->getMessage());
    }
    return $ctx;
}

function hk_favorit_ids($pdo, $idPelanggan)
{
    try {
        $st = $pdo->prepare('SELECT id_tipe_kamar FROM favorit WHERE id_pelanggan = :id');
        $st->execute(['id' => $idPelanggan]);
        return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    } catch (PDOException $ex) {
        return [];
    }
}





function hk_tgl($tanggal)
{
    if (empty($tanggal)) { return '-'; }
    $ts = strtotime((string) $tanggal);
    if ($ts === false) { return '-'; }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function hk_badge_class($status, $jenis = 'reservasi')
{
    $s = strtolower(trim((string) $status));
    if ($jenis === 'bayar') {
        if (in_array($s, ['terverifikasi', 'lunas'], true)) { return 'is-success'; }
        if (in_array($s, ['menunggu verifikasi'], true)) { return 'is-warning'; }
        if (in_array($s, ['ditolak', 'gagal'], true)) { return 'is-danger'; }
        return '';
    }
    if (in_array($s, ['dikonfirmasi', 'check-in', 'selesai'], true)) { return 'is-success'; }
    if (in_array($s, ['menunggu konfirmasi', 'check-out'], true)) { return 'is-warning'; }
    if (in_array($s, ['dibatalkan', 'ditolak'], true)) { return 'is-danger'; }
    return '';
}
