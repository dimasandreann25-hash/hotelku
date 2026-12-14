<?php $this->layout('customer', 'Beranda', url('customer/dashboard') . '', $hk_ctx); ?>
<?php  hk_flash_show(); ?>

<section class="hk-hero">
    <img class="hk-hero-img" src="<?= e(hk_img('hero', 1800)) ?>" alt="Resort tepi pantai dengan kolam renang" fetchpriority="high" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-sun"></i> Selamat datang di SunSea Paradise</span>
        <h1>Halo, <?= e($nama_depan) ?>. Liburan impianmu <em>menantimu</em>.</h1>
        <p>Pilih tanggal, temukan kamar yang pas, dan pesan dalam hitungan menit. Pantai, kolam, dan ketenangan sudah menunggu.</p>
        <div class="hk-hero-cta">
            <a class="hk-btn hk-btn-gold" href="<?= url('customer/cari_kamar') ?>"><i class="bi bi-search"></i> Jelajahi kamar</a>
            <a class="hk-btn hk-btn-glass" href="<?= url('customer/reservasi') ?>"><i class="bi bi-calendar2-check"></i> Reservasi saya</a>
        </div>
    </div>
</section>

<div class="hk-container">
    <form class="hk-search hk-float" method="get" action="<?= url('customer/cari_kamar') ?>" aria-label="Cari kamar tersedia">
        <div class="hk-field"><label for="d-in"><i class="bi bi-calendar-event"></i> Check-in</label>
            <input class="form-control" type="date" id="d-in" name="checkin" min="<?= e(date('Y-m-d')) ?>" value="<?= e($tanggal_checkin !== '' ? $tanggal_checkin : $besok) ?>" required></div>
        <div class="hk-field"><label for="d-out"><i class="bi bi-calendar-check"></i> Check-out</label>
            <input class="form-control" type="date" id="d-out" name="checkout" min="<?= e($lusa) ?>" value="<?= e($tanggal_checkout !== '' ? $tanggal_checkout : $lusa) ?>" required></div>
        <div class="hk-field"><label for="d-tamu"><i class="bi bi-people"></i> Tamu</label>
            <select class="form-select" id="d-tamu" name="tamu"><?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>"><?= $i ?> orang</option><?php endfor; ?></select></div>
        <button class="hk-btn hk-btn-ocean" type="submit" name="cari" value="1"><i class="bi bi-search"></i> Cari kamar</button>
        <div class="hk-nights" id="d-nights" hidden><i class="bi bi-moon-stars"></i> <span>Lama menginap: <b id="d-nights-n">1</b> malam</span></div>
    </form>

    <?php if ($pesan_profil !== ''): ?><div class="hk-alert is-ok" role="status"><i class="bi bi-check-circle-fill"></i><div><?= e($pesan_profil) ?></div></div><?php endif; ?>
    <?php if ($error_profil !== ''): ?><div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-circle-fill"></i><div><?= e($error_profil) ?></div></div><?php endif; ?>

    <?php foreach ($notifikasi_pembayaran as $notif): ?>
        <?php $waktuNotif = $notif['tanggal_notifikasi'] ?? $notif['tanggal_dibuat'] ?? null; ?>
        <div class="hk-alert is-ok" role="status">
            <i class="bi bi-bell-fill"></i>
            <div class="flex-grow-1">
                <strong><?= e($notif['judul']) ?></strong>
                <?= e($notif['pesan']) ?>
                <?php if ($waktuNotif): ?><small class="d-block opacity-75 mt-1"><i class="bi bi-clock"></i> <?= e(date('d/m/Y H:i', strtotime($waktuNotif))) ?></small><?php endif; ?>
                <div class="hk-alert-actions">
                    <a href="<?= url('customer/pembayaran') ?>" class="hk-btn hk-btn-line hk-btn-sm">Lihat pembayaran</a>
                    <form method="post" action="<?= url('customer/notifikasi/baca') ?>" class="m-0" data-hk-loading data-hk-loading-text="Menandai notifikasi…">
                        <input type="hidden" name="id_notifikasi" value="<?= (int) $notif['id_notifikasi'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>">
                        <button type="submit" class="hk-btn hk-btn-ocean hk-btn-sm"><i class="bi bi-check2"></i> Tandai dibaca</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if ($total_notifikasi_belum_dibaca > count($notifikasi_pembayaran)): ?>
        <p class="mt-2 mb-0"><a class="hk-link" href="<?= url('customer/notifikasi') ?>">Lihat semua notifikasi (<?= (int) $total_notifikasi_belum_dibaca ?>) <i class="bi bi-arrow-right"></i></a></p>
    <?php endif; ?>

    <?php if ($menginap_berikutnya !== null): ?>
    <section class="hk-section" aria-label="Menginap berikutnya">
        <div class="hk-next">
            <div class="hk-next-img"><img src="<?= e(hk_room_photo($menginap_berikutnya['nama_tipe'] ?? '', 900)) ?>" alt="" loading="lazy" onerror="this.style.display='none'"></div>
            <div class="hk-next-body">
                <span class="hk-count"><i class="bi bi-airplane"></i> <?= e($info_hitung) ?></span>
                <h3><?= e($menginap_berikutnya['nama_tipe'] ?? 'Kamar Hotelku') ?></h3>
                <div class="hk-next-dates">
                    <div><small>Check-in</small><b><?= e(hk_tgl($menginap_berikutnya['tanggal_checkin'])) ?></b></div>
                    <div><small>Check-out</small><b><?= e(hk_tgl($menginap_berikutnya['tanggal_checkout'])) ?></b></div>
                    <div><small>Lama</small><b><?= (int) ($malam_next ?? 1) ?> malam</b></div>
                    <div><small>Reservasi</small><b>#<?= e($menginap_berikutnya['id_reservasi']) ?></b></div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="hk-badge <?= e(hk_badge_class($menginap_berikutnya['status_reservasi'])) ?>"><?= e($menginap_berikutnya['status_reservasi']) ?></span>
                    <span class="hk-badge <?= e(hk_badge_class($menginap_berikutnya['status_pembayaran'] ?? '', 'bayar')) ?>"><i class="bi bi-credit-card"></i> <?= e($menginap_berikutnya['status_pembayaran'] ?? 'Belum ada pembayaran') ?></span>
                </div>
                <div><a class="hk-btn hk-btn-gold hk-btn-sm" href="<?= url('customer/reservasi') ?>">Lihat detail <i class="bi bi-arrow-right"></i></a></div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="hk-section" aria-label="Ringkasan aktivitas">
        <div class="hk-sec-head"><div><span class="hk-kicker">Ringkasan</span><h2>Perjalananmu di Hotelku</h2></div></div>
        <div class="hk-stats">
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>"><div class="hk-stat-ico"><i class="bi bi-journal-check"></i></div><strong><?= (int) $total_reservasi ?></strong><span>Total reservasi</span></a>
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>"><div class="hk-stat-ico"><i class="bi bi-house-check"></i></div><strong><?= (int) $reservasi_aktif ?></strong><span>Reservasi aktif</span></a>
            <a class="hk-stat" href="<?= url('customer/pembayaran') ?>"><div class="hk-stat-ico"><i class="bi bi-hourglass-split"></i></div><strong><?= (int) $menunggu_pembayaran ?></strong><span>Menunggu verifikasi</span></a>
            <a class="hk-stat" href="<?= url('customer/pembayaran') ?>"><div class="hk-stat-ico"><i class="bi bi-wallet2"></i></div><strong class="is-money"><?= e(rupiah($total_pembayaran)) ?></strong><span>Total pembayaran lunas</span></a>
        </div>
    </section>

    <?php if (!empty($katalog)): ?>
    <section class="hk-section" aria-label="Pilihan kamar">
        <div class="hk-sec-head">
            <div><span class="hk-kicker">Pilihan untukmu</span><h2>Kamar favorit para tamu</h2><p>Tiga tipe kamar pilihan kami, dari yang paling terjangkau hingga paling istimewa.</p></div>
            <a class="hk-link" href="<?= url('customer/cari_kamar') ?>">Lihat semua kamar <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="hk-rooms">
            <?php foreach ($katalog as $k): $sudah = in_array((int) $k['id_tipe_kamar'], $favorit_ids, true); ?>
            <article class="hk-room">
                <div class="hk-room-photo">
                    <img src="<?= e(hk_room_photo($k['nama_tipe'])) ?>" alt="<?= e($k['nama_tipe']) ?>" loading="lazy" onerror="this.style.display='none'">
                    <button type="button" class="hk-heart <?= $sudah ? 'is-on' : '' ?>" data-fav="<?= (int) $k['id_tipe_kamar'] ?>" data-token="<?= e(hk_csrf()) ?>" aria-pressed="<?= $sudah ? 'true' : 'false' ?>" title="<?= $sudah ? 'Hapus dari favorit' : 'Simpan ke favorit' ?>"><i class="bi bi-heart<?= $sudah ? '-fill' : '' ?>"></i></button>
                    <span class="hk-tag"><i class="bi bi-people"></i> Hingga <?= (int) $k['kapasitas'] ?> tamu</span>
                </div>
                <div class="hk-room-body">
                    <div class="hk-room-title"><h3><?= e($k['nama_tipe']) ?></h3></div>
                    <p><?= e($k['deskripsi'] ?: 'Kamar nyaman dengan fasilitas pilihan untuk pengalaman menginap yang menyenangkan.') ?></p>
                    <div class="hk-chips"><?php foreach (hk_room_chips($k['nama_tipe'], $k['kapasitas']) as $c): ?><span><i class="bi bi-<?= e($c[0]) ?>"></i> <?= e($c[1]) ?></span><?php endforeach; ?></div>
                    <div class="hk-room-foot">
                        <div class="hk-price"><?= e(rupiah($k['harga_permalam'])) ?><small>per malam</small></div>
                        <a class="hk-btn hk-btn-ocean hk-btn-sm" href="<?= url('customer/cari_kamar') ?>?cari=1&amp;checkin=<?= e($besok) ?>&amp;checkout=<?= e($lusa) ?>&amp;tamu=1&amp;tipe=<?= (int) $k['id_tipe_kamar'] ?>">Cek ketersediaan</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="hk-section" aria-label="Reservasi terbaru">
        <div class="hk-sec-head"><div><span class="hk-kicker">Update terbaru</span><h2>Reservasi terbaru</h2></div><a class="hk-link" href="<?= url('customer/reservasi') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
        <?php if (empty($daftar_reservasi)): ?>
            <div class="hk-empty"><i class="bi bi-calendar-heart"></i><h3>Belum ada reservasi</h3><p>Rencanakan perjalananmu dan temukan kamar yang cocok. Reservasi pertamamu hanya beberapa klik lagi.</p><a class="hk-btn hk-btn-ocean" href="<?= url('customer/cari_kamar') ?>">Cari kamar sekarang <i class="bi bi-arrow-right"></i></a></div>
        <?php else: ?>
            <div class="hk-list">
            <?php foreach ($daftar_reservasi as $r):
                $stByr = strtolower(trim((string) ($r['status_pembayaran'] ?? '')));
                $stRes = strtolower(trim((string) ($r['status_reservasi'] ?? '')));
                $batal = in_array($stRes, ['dibatalkan', 'ditolak'], true);
                $lunas = in_array($stByr, ['terverifikasi', 'lunas'], true);
                $perluBayar = !$batal && $stByr === '';
            ?>
                <article class="hk-res">
                    <div class="hk-res-img"><img src="<?= e(hk_room_photo($r['nama_tipe'] ?? '', 300)) ?>" alt="" loading="lazy" onerror="this.style.display='none'"></div>
                    <div>
                        <h4><?= e($r['nama_tipe'] ?? '-') ?> <span class="text-muted fw-normal">· #<?= e($r['id_reservasi']) ?></span></h4>
                        <div class="hk-meta"><span><i class="bi bi-calendar-event"></i> <?= e(hk_tgl($r['tanggal_checkin'] ?? '')) ?> → <?= e(hk_tgl($r['tanggal_checkout'] ?? '')) ?></span></div>
                        <div class="d-flex gap-2 flex-wrap mt-2">
                            <span class="hk-badge <?= e(hk_badge_class($r['status_reservasi'] ?? '')) ?>"><?= e($r['status_reservasi'] ?? '-') ?></span>
                            <span class="hk-badge <?= e(hk_badge_class($r['status_pembayaran'] ?? '', 'bayar')) ?>"><i class="bi bi-credit-card"></i> <?= e($r['status_pembayaran'] ?? 'Belum ada pembayaran') ?></span>
                        </div>
                    </div>
                    <div class="hk-res-side">
                        <?php if ($perluBayar): ?><a class="hk-btn hk-btn-gold hk-btn-sm" href="<?= url('customer/bayar') ?>?id=<?= (int) $r['id_reservasi'] ?>"><i class="bi bi-credit-card"></i> Bayar sekarang</a>
                        <?php elseif ($lunas): ?><a class="hk-btn hk-btn-line hk-btn-sm" href="<?= url('customer/invoice') ?>?id=<?= (int) $r['id_reservasi'] ?>"><i class="bi bi-receipt"></i> Invoice</a>
                        <?php else: ?><a class="hk-btn hk-btn-line hk-btn-sm" href="<?= url('customer/reservasi') ?>">Detail</a><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="hk-section" aria-label="Fasilitas hotel">
        <div class="hk-sec-head"><div><span class="hk-kicker">Fasilitas</span><h2>Nikmati lebih dari sekadar kamar</h2><p>Sunsea Paradise, Pantai Indah, Bali.</p></div></div>
        <div class="hk-fac">
            <div class="hk-fac-item"><img src="<?= e(hk_img('pool', 700)) ?>" alt="Infinity pool" loading="lazy" onerror="this.style.display='none'"><div><i class="bi bi-water"></i><b>Infinity Pool</b><small>Berenang dengan pemandangan laut</small></div></div>
            <div class="hk-fac-item"><img src="<?= e(hk_img('beach', 700)) ?>" alt="Pantai" loading="lazy" onerror="this.style.display='none'"><div><i class="bi bi-umbrella"></i><b>Akses Pantai</b><small>Pasir lembut tepat di depan hotel</small></div></div>
            <div class="hk-fac-item"><img src="<?= e(hk_img('snorkel', 700)) ?>" alt="Snorkeling" loading="lazy" onerror="this.style.display='none'"><div><i class="bi bi-flower3"></i><b>Coral Reef Snorkeling</b><small>Jelajahi keindahan bawah laut</small></div></div>
            <div class="hk-fac-item"><img src="<?= e(hk_img('spa', 700)) ?>" alt="Spa" loading="lazy" onerror="this.style.display='none'"><div><i class="bi bi-flower1"></i><b>Spa &amp; Wellness</b><small>Pulihkan tubuh dan pikiran</small></div></div>
        </div>
    </section>

    <section class="hk-cta" aria-label="Bantuan">
        <img src="<?= e(hk_img('lobby', 1400)) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
        <div><h3>Butuh sesuatu selama menginap?</h3><p>Pesan handuk tambahan, sarapan ke kamar, atau layanan lainnya dengan beberapa ketukan.</p></div>
        <a class="hk-btn hk-btn-gold" href="<?= url('customer/layanan') ?>"><i class="bi bi-bell"></i> Buka layanan</a>
    </section>
</div>

<script>
(function () {
    var a = document.getElementById('d-in'), b = document.getElementById('d-out');
    var box = document.getElementById('d-nights'), n = document.getElementById('d-nights-n');
    if (!a || !b) { return; }
    function pad(x) { return String(x).padStart(2, '0'); }
    function sync() {
        if (!a.value) { return; }
        var d = new Date(a.value + 'T00:00:00'); d.setDate(d.getDate() + 1);
        var min = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
        b.min = min;
        if (!b.value || b.value < min) { b.value = min; }
        var diff = Math.round((new Date(b.value + 'T00:00:00') - new Date(a.value + 'T00:00:00')) / 86400000);
        if (box && n && diff > 0) { n.textContent = diff; box.hidden = false; }
    }
    a.addEventListener('change', sync); b.addEventListener('change', sync); sync();
})();
</script>

<?php $this->layoutEnd(); ?>
