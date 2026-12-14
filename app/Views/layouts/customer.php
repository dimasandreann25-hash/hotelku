<?php
/** Layout customer (dari customer/_ui.php); dipilih lewat $this->layout('customer', ...). */
$title = $layoutArgs[0] ?? null;
$active = $layoutArgs[1] ?? null;
$ctx = $layoutArgs[2] ?? null;
    $nav = [
        url('customer/dashboard') . ''  => ['house-heart', 'Beranda'],
        url('customer/cari_kamar') . '' => ['search', 'Cari Kamar'],
        url('customer/reservasi') . ''  => ['calendar2-check', 'Reservasi'],
        url('customer/pembayaran') . '' => ['credit-card-2-front', 'Pembayaran'],
        url('customer/layanan') . ''    => ['bell', 'Layanan'],
        url('customer/favorit') . ''    => ['heart', 'Favorit'],
    ];
    $inisial = strtoupper(substr(trim($ctx['nama']), 0, 1)) ?: 'C';
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2589c8">
    <title><?= e($title) ?> | Hotelku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/hotelku-ui.css') ?>?v=20261117">
    <link rel="stylesheet" href="<?= asset('css/pelanggan-bali.css') ?>?v=20261130">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-payment.css') ?>?v=20261212">
<link rel="stylesheet" href="<?= asset('css/hotelku-responsive.css') ?>?v=20261212">
<script src="<?= asset('js/hotelku-responsive.js') ?>?v=20261212" defer></script>
</head>
<body class="hk">
<a class="hk-skip" href="#hkMain">Lewati navigasi</a>
<nav class="hk-nav" aria-label="Navigasi utama">
    <div class="hk-container hk-nav-inner">
        <a class="hk-brand" href="<?= url('customer/dashboard') ?>" aria-label="Hotelku">
            <span class="hk-brand-mark"><i class="bi bi-buildings-fill"></i></span>
            <span><b>HOTELKU</b><small>SUNSEA PARADISE</small></span>
        </a>
        <ul class="hk-menu" id="hkMenu">
            <?php foreach ($nav as $href => $item): ?>
                <li><a href="<?= e($href) ?>" class="<?= $active === $href ? 'is-active' : '' ?>"<?= $active === $href ? ' aria-current="page"' : '' ?>><i class="bi bi-<?= e($item[0]) ?>"></i><?= e($item[1]) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="hk-nav-right">
            <a class="hk-icon-btn" href="<?= url('customer/notifikasi') ?>" aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                <?php if ($ctx['unread'] > 0): ?><span class="hk-dot"><?= $ctx['unread'] > 9 ? '9+' : (int) $ctx['unread'] ?></span><?php endif; ?>
            </a>
            <div class="dropdown">
                <button class="hk-user dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" type="button">
                    <?php if ($ctx['foto'] !== ''): ?><img class="hk-avatar" src="<?= e($ctx['foto']) ?>" alt=""><?php else: ?><span class="hk-avatar"><?= e($inisial) ?></span><?php endif; ?>
                    <span class="hk-uname"><?= e($ctx['nama']) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end hk-dd">
                    <li><a class="dropdown-item" href="<?= url('customer/profil') ?>"><i class="bi bi-person-circle"></i> Profil Saya</a></li>
                    <li><a class="dropdown-item" href="<?= url('customer/notifikasi') ?>"><i class="bi bi-bell"></i> Notifikasi</a></li>
                    <li><a class="dropdown-item" href="<?= url('customer/biaya_tambahan') ?>"><i class="bi bi-receipt"></i> Biaya Tambahan</a></li>
                    <li><a class="dropdown-item" href="<?= url('customer/favorit') ?>"><i class="bi bi-heart"></i> Favorit</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= url('auth/logout') ?>"><i class="bi bi-box-arrow-left"></i> Keluar</a></li>
                </ul>
            </div>
            <button class="hk-icon-btn hk-toggle" id="hkToggle" type="button" aria-label="Buka menu" aria-controls="hkMenu" aria-expanded="false"><i class="bi bi-list"></i></button>
        </div>
    </div>
</nav>
<main id="hkMain" tabindex="-1">
<?php
?>
<?= $content ?>
<?php
    ?>
</main>
<footer class="hk-footer">
    <div class="hk-container hk-footer-in">
        <span><b>HOTELKU</b> &nbsp;·&nbsp; Stay better, feel happier</span>
        <span>© <?= e(date('Y')) ?> Hotelku. Semua hak dilindungi.</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('js/hotelku-payment.js') ?>?v=20261212" defer></script>
<script>
(function () {
    var toggle = document.getElementById('hkToggle');
    var menu = document.getElementById('hkMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape') { menu.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); }
        });
    }

    /* Tombol hati: tambah / hapus favorit tanpa memuat ulang halaman */
    document.querySelectorAll('[data-fav]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.classList.contains('is-busy')) { return; }
            btn.classList.add('is-busy');
            var body = new URLSearchParams();
            body.append('id_tipe', btn.getAttribute('data-fav'));
            body.append('csrf_token', btn.getAttribute('data-token'));
            fetch('<?= url('customer/favorit/tambah') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' },
                body: body
            }).then(function (r) { return r.json(); }).then(function (res) {
                if (res && res.ok) {
                    btn.classList.toggle('is-on', !!res.favorit);
                    var icon = btn.querySelector('i');
                    if (icon) { icon.className = res.favorit ? 'bi bi-heart-fill' : 'bi bi-heart'; }
                    btn.setAttribute('aria-pressed', res.favorit ? 'true' : 'false');
                    btn.title = res.favorit ? 'Hapus dari favorit' : 'Simpan ke favorit';
                } else {
                    HKModal.error((res && res.pesan) || 'Favorit belum dapat diperbarui.', 'Favorit belum diperbarui');
                }
            }).catch(function () {
                HKModal.error('Favorit belum dapat diperbarui. Coba lagi.', 'Favorit belum diperbarui');
            }).finally(function () { btn.classList.remove('is-busy'); });
        });
    });
})();
</script>
</body>
</html>
<?php
