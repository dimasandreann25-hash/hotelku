<?php
/** Layout karyawan (dari karyawan/_layout.php); dipilih lewat $this->layout('karyawan', ...). */
$opsi = $layoutArgs[0] ?? null;
    $judul = $opsi['judul'] ?? 'Karyawan';
    $aktif = $opsi['aktif'] ?? '';
    $crumb = $opsi['crumb'] ?? $judul;

    $menu = [
        'dashboard' => [url('karyawan/dashboard') . '', 'Dashboard', 'grid', 0],
        'siapkan' => [url('karyawan/siapkan_kamar') . '', 'Siapkan Kamar', 'bed', $tugas['siapkan']],
        'layanan' => [url('karyawan/layanan') . '', 'Layanan Tambahan', 'service', $tugas['layanan']],
        'periksa' => [url('karyawan/periksa_kamar') . '', 'Periksa Kamar', 'clipboard', $tugas['periksa']],
        'bersihkan' => [url('karyawan/bersihkan_kamar') . '', 'Bersihkan Kamar', 'broom', $tugas['bersihkan']],
        'pantauan' => [url('karyawan/pantauan_operasional') . '', 'Pantauan Kamar', 'building', 0],
        'profil' => [url('karyawan/profil') . '', 'Profil Saya', 'user', 0],
    ];
    $totalNotif = $tugas['siapkan'] + $tugas['layanan'] + $tugas['periksa'] + $tugas['bersihkan'];
    $cssVer = @filemtime(PUBLIC_PATH . '/assets/karyawan/karyawan.css') ?: time();
    $baliVer = @filemtime(PUBLIC_PATH . '/assets/karyawan/karyawan-bali.css') ?: time();
    $htmlTema = $profil['tema'] === 'gelap' ? ' data-theme="dark"' : '';
    ?>
<!DOCTYPE html>
<html lang="id"<?= $htmlTema ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Hotelku Karyawan</title>
    <script>try{var t=localStorage.getItem("hotelku_ky_theme");if(t==="dark")document.documentElement.setAttribute("data-theme","dark");else if(t==="light")document.documentElement.removeAttribute("data-theme")}catch(e){}</script>
    <link rel="stylesheet" href="<?= asset('assets/karyawan/karyawan.css') ?>?v=<?= (int) $cssVer ?>">
    <link rel="stylesheet" href="<?= asset('assets/karyawan/karyawan-bali.css') ?>?v=<?= (int) $baliVer ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-responsive.css') ?>?v=20261212">
<script src="<?= asset('js/hotelku-responsive.js') ?>?v=20261212" defer></script>
</head>
<body class="ky-body" data-accent="<?= e($profil['aksen']) ?>" data-motif="<?= e($profil['motif']) ?>">
<a class="ky-skip" href="#konten">Lewati navigasi, langsung ke isi</a>
<div class="ky-progress" aria-hidden="true"></div>
<aside class="ky-sidebar" id="kySidebar">
    <a class="ky-brand" href="<?= url('karyawan/dashboard') ?>" aria-label="Hotelku, dashboard karyawan">
        <span class="ky-brand-mark"><img src="<?= asset('assets/brand/frangipani.svg') ?>" alt="" width="34" height="34"></span>
        <span><strong>HOTELKU</strong><small>RUANG KARYAWAN</small></span>
    </a>
    <div class="ky-menu-title">PEKERJAAN</div>
    <nav class="ky-nav" aria-label="Navigasi karyawan">
        <?php foreach ($menu as $kunci => $item): ?>
            <a href="<?= e($item[0]) ?>" class="<?= $aktif === $kunci ? 'active' : '' ?>" <?= $aktif === $kunci ? 'aria-current="page"' : '' ?>><?= ikon($item[2]) ?><span><?= e($item[1]) ?></span><?php if ($item[3] > 0): ?><em class="ky-nav-count"><?= (int) $item[3] ?></em><?php endif; ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="ky-sidebar-bottom">
        <div class="ky-note"><?= ikon('sparkles') ?><p>Gotong royong membuat setiap tamu merasa seperti di rumah sendiri.</p></div>
        <a class="ky-logout" href="<?= url('auth/logout') ?>" data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi karyawan Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan." data-hk-confirm-text="Ya, Keluar"><?= ikon('logout') ?><span>Keluar</span></a>
    </div>
</aside>
<div class="ky-scrim" id="kyScrim"></div>

<main class="ky-main">
    <header class="ky-topbar">
        <div class="ky-top-left">
            <button type="button" class="ky-menu-toggle" id="kyMenuToggle" aria-label="Buka menu" aria-controls="kySidebar" aria-expanded="false"><?= ikon('menu') ?></button>
            <div class="ky-breadcrumb"><span>Hotelku</span><?= ikon('arrow') ?><strong><?= e($crumb) ?></strong></div>
        </div>
        <div class="ky-top-right">
            <span class="ky-date"><?= ikon('calendar') ?><span><?= e(hariTanggalIndo()) ?></span><span class="ky-clock" id="kyClock"></span></span>
            <button type="button" class="ky-iconbtn" id="kyThemeBtn" aria-label="Ganti tema terang atau gelap"><?= ikon('moon') ?></button>
            <div class="ky-wrap">
                <button type="button" class="ky-iconbtn" id="kyBellBtn" aria-label="Tugas menunggu" aria-haspopup="true" aria-expanded="false">
                    <?= ikon('bell') ?><span class="ky-badge <?= $totalNotif > 0 ? 'show' : '' ?>"><?= (int) $totalNotif ?></span>
                </button>
                <div class="ky-dropdown" id="kyBellMenu" role="menu">
                    <div class="ky-dd-head">Tugas menunggu</div>
                    <?php if ($totalNotif === 0): ?>
                        <div class="ky-dd-empty">Semua tugas sudah beres. Terima kasih!</div>
                    <?php else: ?>
                        <?php if ($tugas['siapkan'] > 0): ?><a class="ky-dd-item" href="<?= url('karyawan/siapkan_kamar') ?>"><span class="ico"><?= ikon('bed') ?></span><span><b><?= (int) $tugas['siapkan'] ?> kamar perlu disiapkan</b><small>Tamu akan segera tiba</small></span></a><?php endif; ?>
                        <?php if ($tugas['layanan'] > 0): ?><a class="ky-dd-item" href="<?= url('karyawan/layanan') ?>"><span class="ico"><?= ikon('service') ?></span><span><b><?= (int) $tugas['layanan'] ?> layanan menunggu</b><small>Permintaan tamu yang menginap</small></span></a><?php endif; ?>
                        <?php if ($tugas['periksa'] > 0): ?><a class="ky-dd-item" href="<?= url('karyawan/periksa_kamar') ?>"><span class="ico"><?= ikon('clipboard') ?></span><span><b><?= (int) $tugas['periksa'] ?> kamar perlu diperiksa</b><small>Jadwal check-out atau baru ditinggalkan</small></span></a><?php endif; ?>
                        <?php if ($tugas['bersihkan'] > 0): ?><a class="ky-dd-item" href="<?= url('karyawan/bersihkan_kamar') ?>"><span class="ico"><?= ikon('broom') ?></span><span><b><?= (int) $tugas['bersihkan'] ?> kamar perlu dibersihkan</b><small>Antrean pembersihan</small></span></a><?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <a class="ky-user" href="<?= url('karyawan/profil') ?>" title="Buka profil saya"><?= kyAvatarHtml($profil) ?><div><strong><?= e($profil['nama_panggilan'] !== '' ? $profil['nama_panggilan'] : $namaKaryawan) ?></strong><small><?= e($jabatan) ?></small></div></a>
        </div>
    </header>
    <div class="ky-content" id="konten">
<?php
?>
<?= $content ?>
<?php
$konfigJs = $layoutEndArgs[0] ?? [];
    $jsVer = @filemtime(PUBLIC_PATH . '/assets/karyawan/karyawan.js') ?: time();
    ?>
        <footer class="ky-footer">© <?= e(date('Y')) ?> Hotelku. Semua hak dilindungi.</footer>
    </div>
</main>
<div class="ky-toast-wrap" id="kyToasts" aria-live="polite"></div>
<script>window.KY = <?= json_encode($konfigJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/karyawan/karyawan.js') ?>?v=<?= (int) $jsVer ?>" defer></script>
</body>
</html>
<?php
