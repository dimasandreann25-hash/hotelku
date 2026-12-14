<?php
/** Layout resepsionis (dari resepsionis/_layout.php); dipilih lewat $this->layout('resepsionis', ...). */
$opsi = $layoutArgs[0] ?? null;
    $judul = $opsi['judul'] ?? 'Resepsionis';
    $aktif = $opsi['aktif'] ?? '';
    $crumb = $opsi['crumb'] ?? $judul;

    $menu = [
        'dashboard' => [url('resepsionis/dashboard') . '', 'Dashboard', 'grid'],
        'reservasi' => [url('resepsionis/reservasi') . '', 'Reservasi', 'calendar'],
        'pengajuan' => [url('resepsionis/pengajuan') . '', 'Perubahan Jadwal', 'calendar'],
        'pembayaran' => [url('resepsionis/pembayaran') . '', 'Verifikasi Pembayaran', 'wallet'],
        'layanan' => [url('resepsionis/layanan') . '', 'Layanan Tambahan', 'service'],
        'kamar' => [url('resepsionis/kamar') . '', 'Data Kamar', 'room'],
        'pelanggan' => [url('resepsionis/pelanggan') . '', 'Pelanggan', 'people'],
        'profil' => [url('resepsionis/profil') . '', 'Profil Saya', 'idcard'],
    ];

    $totalNotif = $notif['kedatangan'] + $notif['keberangkatan'] + $notif['menunggu'];
    $cssVer = @filemtime(PUBLIC_PATH . '/assets/resepsionis/resepsionis.css') ?: time();
    $baliVer = @filemtime(PUBLIC_PATH . '/assets/resepsionis/resepsionis-bali.css') ?: time();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Hotelku Resepsionis</title>
    <script>try{if(localStorage.getItem("hotelku_rs_theme")==="dark")document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
    <link rel="stylesheet" href="<?= asset('assets/resepsionis/resepsionis.css') ?>?v=<?= (int) $cssVer ?>">
    <link rel="stylesheet" href="<?= asset('assets/resepsionis/resepsionis-bali.css') ?>?v=<?= (int) $baliVer ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-responsive.css') ?>?v=20261212">
<script src="<?= asset('js/hotelku-responsive.js') ?>?v=20261212" defer></script>
</head>
<body class="rs-body">
<a class="rs-skip" href="#konten">Lewati navigasi, langsung ke isi</a>
<div class="rs-progress" aria-hidden="true"></div>
<aside class="rs-sidebar" id="rsSidebar">
    <a class="rs-brand" href="<?= url('resepsionis/dashboard') ?>" aria-label="Hotelku, dashboard resepsionis">
        <span class="rs-brand-mark"><img src="<?= asset('assets/brand/frangipani.svg') ?>" alt="" width="34" height="34"></span>
        <span><strong>HOTELKU</strong><small>FRONT DESK</small></span>
    </a>
    <div class="rs-menu-title">MENU UTAMA</div>
    <nav class="rs-nav" aria-label="Navigasi resepsionis">
        <?php foreach ($menu as $kunci => $item): ?>
            <a href="<?= e($item[0]) ?>" class="<?= $aktif === $kunci ? 'active' : '' ?>" <?= $aktif === $kunci ? 'aria-current="page"' : '' ?>><?= ikon($item[2]) ?><span><?= e($item[1]) ?></span></a>
        <?php endforeach; ?>
    </nav>
    <div class="rs-sidebar-bottom">
        <div class="rs-note"><?= ikon('sparkles') ?><p>Keramahan kecil membuat pengalaman menginap jadi istimewa.</p></div>
        <a class="rs-logout" href="<?= url('auth/logout') ?>" data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi resepsionis Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan." data-hk-confirm-text="Ya, Keluar"><?= ikon('logout') ?><span>Keluar</span></a>
    </div>
</aside>
<div class="rs-scrim" id="rsScrim"></div>

<main class="rs-main">
    <header class="rs-topbar">
        <div class="rs-top-left">
            <button type="button" class="rs-menu-toggle" id="rsMenuToggle" aria-label="Buka menu" aria-controls="rsSidebar" aria-expanded="false"><?= ikon('menu') ?></button>
            <div class="rs-breadcrumb"><span>Hotelku</span><?= ikon('arrow') ?><strong><?= e($crumb) ?></strong></div>
        </div>
        <div class="rs-top-right">
            <span class="rs-date"><?= ikon('calendar') ?><span><?= e(hariTanggalIndo()) ?></span><span class="rs-clock" id="rsClock"></span></span>
            <button type="button" class="rs-iconbtn" id="rsThemeBtn" aria-label="Ganti tema terang atau gelap"><?= ikon('moon') ?></button>
            <div class="rs-wrap">
                <button type="button" class="rs-iconbtn" id="rsBellBtn" aria-label="Notifikasi" aria-haspopup="true" aria-expanded="false">
                    <?= ikon('bell') ?><span class="rs-badge <?= $totalNotif > 0 ? 'show' : '' ?>"><?= (int) $totalNotif ?></span>
                </button>
                <div class="rs-dropdown" id="rsBellMenu" role="menu">
                    <div class="rs-dd-head">Perlu perhatian</div>
                    <?php if ($totalNotif === 0): ?>
                        <div class="rs-dd-empty">Semua beres. Tidak ada tugas mendesak.</div>
                    <?php else: ?>
                        <?php if ($notif['kedatangan'] > 0): ?>
                            <a class="rs-dd-item" href="<?= url('resepsionis/reservasi') ?>?status=Dikonfirmasi"><span class="ico"><?= ikon('login') ?></span><span><b><?= (int) $notif['kedatangan'] ?> tamu check-in hari ini</b><small>Siap diverifikasi dan diberi kunci</small></span></a>
                        <?php endif; ?>
                        <?php if ($notif['keberangkatan'] > 0): ?>
                            <a class="rs-dd-item" href="<?= url('resepsionis/reservasi') ?>?status=Check-in"><span class="ico"><?= ikon('logout') ?></span><span><b><?= (int) $notif['keberangkatan'] ?> tamu jadwal check-out</b><small>Periksa biaya tambahan dan tagihan</small></span></a>
                        <?php endif; ?>
                        <?php if ($notif['menunggu'] > 0): ?>
                            <a class="rs-dd-item" href="<?= url('resepsionis/reservasi') ?>?status=Menunggu%20Konfirmasi"><span class="ico"><?= ikon('wallet') ?></span><span><b><?= (int) $notif['menunggu'] ?> reservasi menunggu konfirmasi</b><small>Pantau sebelum tanggal kedatangan</small></span></a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <a class="rs-user" href="<?= url('resepsionis/profil') ?>" title="Profil saya" style="color:inherit;text-decoration:none"><span class="rs-avatar"><?php if ($fotoRs !== ''): ?><img src="<?= url('foto-profil') ?>?v=<?= (int) hk_foto_versi($fotoRs) ?>" alt=""><?php else: ?><?= e(strtoupper(substr($namaResepsionis, 0, 1))) ?><?php endif; ?></span><div><strong><?= e($namaResepsionis) ?></strong><small>Resepsionis Hotelku</small></div></a>
        </div>
    </header>
    <div class="rs-content" id="konten">
<?php
?>
<?= $content ?>
<?php
$konfigJs = $layoutEndArgs[0] ?? [];
    $jsVer = @filemtime(PUBLIC_PATH . '/assets/resepsionis/resepsionis.js') ?: time();
    ?>
        <footer class="rs-footer">© <?= e(date('Y')) ?> Hotelku. Semua hak dilindungi.</footer>
    </div>
</main>
<div class="rs-toast-wrap" id="rsToasts" aria-live="polite"></div>
<script>window.RS = <?= json_encode($konfigJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/resepsionis/resepsionis.js') ?>?v=<?= (int) $jsVer ?>" defer></script>
</body>
</html>
<?php
