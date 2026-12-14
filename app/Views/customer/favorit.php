<?php $this->layout('customer', 'Favorit Saya', url('customer/favorit') . '', $hk_ctx); ?>
<?php  hk_flash_show(); ?>

<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('suite', 1800)) ?>" alt="Kamar suite yang elegan" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-heart-fill"></i> Kamar pilihanmu</span>
        <h1>Simpan yang kamu suka, <em>pesan</em> kapan saja.</h1>
        <p>Semua tipe kamar yang kamu tandai tersimpan rapi di sini, siap dipesan saat waktunya berlibur.</p>
    </div>
</section>

<div class="hk-container">

    <section class="hk-section hk-pad-b">
        <?php if ($errorData !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-circle-fill"></i><div><?= e($errorData) ?></div></div>
        <?php else: ?>
            <div class="hk-sec-head">
                <div><span class="hk-kicker">Koleksi pribadi</span><h2>Kamar Favorit</h2><p><?= count($favorit) ?> tipe kamar tersimpan</p></div>
                <?php if (!empty($favorit)): ?><label class="hk-search-mini"><i class="bi bi-search"></i><input type="search" id="favoriteSearch" placeholder="Cari kamar favorit..." aria-label="Cari kamar favorit"></label><?php endif; ?>
            </div>

            <?php if (empty($favorit)): ?>
                <div class="hk-empty"><i class="bi bi-heart"></i><h3>Belum ada kamar favorit</h3><p>Tekan ikon hati pada kamar yang kamu suka, dan kamar itu akan muncul di sini.</p><a href="<?= url('customer/cari_kamar') ?>" class="hk-btn hk-btn-ocean"><i class="bi bi-search"></i> Jelajahi kamar</a></div>
            <?php else: ?>
                <div class="hk-rooms" id="favoriteGrid">
                    <?php foreach ($favorit as $item): ?>
                    <article class="hk-room" data-search="<?= e(strtolower(($item['nama_tipe'] ?? '') . ' ' . ($item['deskripsi'] ?? ''))) ?>">
                        <div class="hk-room-photo">
                            <img src="<?= e(hk_room_photo($item['nama_tipe'])) ?>" alt="<?= e($item['nama_tipe']) ?>" loading="lazy" onerror="this.style.display='none'">
                            <form method="POST" style="margin:0" data-hk-delete data-hk-entity="Kamar favorit" data-hk-name="<?= e($item['nama_tipe']) ?>" data-hk-details="<?= e(json_encode([['Kapasitas', (int) $item['kapasitas'] . ' tamu']], JSON_UNESCAPED_UNICODE)) ?>" data-hk-impact="Kamar hanya dihapus dari daftar favoritmu. Kamu bisa menyimpannya lagi kapan saja.">
                                <input type="hidden" name="csrf_token" value="<?= e(hk_csrf()) ?>">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id_favorit" value="<?= (int) $item['id_favorit'] ?>">
                                <button type="submit" class="hk-heart is-on" title="Hapus dari favorit" aria-label="Hapus <?= e($item['nama_tipe']) ?> dari favorit"><i class="bi bi-heart-fill"></i></button>
                            </form>
                            <span class="hk-tag"><i class="bi bi-people"></i> Hingga <?= (int) $item['kapasitas'] ?> tamu</span>
                        </div>
                        <div class="hk-room-body">
                            <div class="hk-room-title"><h3><?= e($item['nama_tipe']) ?></h3></div>
                            <p><?= e($item['deskripsi'] ?: 'Kamar nyaman untuk pengalaman menginap yang menyenangkan.') ?></p>
                            <div class="hk-chips"><?php foreach (hk_room_chips($item['nama_tipe'], $item['kapasitas']) as $c): ?><span><i class="bi bi-<?= e($c[0]) ?>"></i> <?= e($c[1]) ?></span><?php endforeach; ?></div>
                            <div class="hk-room-foot">
                                <div class="hk-price"><?= e(rupiah($item['harga_permalam'])) ?><small>per malam · disimpan <?= e(hk_tgl($item['tanggal_ditambahkan'] ?? '')) ?></small></div>
                                <a class="hk-btn hk-btn-gold hk-btn-sm" href="<?= url('customer/cari_kamar') ?>?cari=1&amp;checkin=<?= e($besok) ?>&amp;checkout=<?= e($lusa) ?>&amp;tamu=1&amp;tipe=<?= (int) $item['id_tipe_kamar'] ?>">Cek ketersediaan</a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <div id="favoriteNoResults" class="hk-empty d-none"><i class="bi bi-search"></i><h3>Kamar tidak ditemukan</h3><p>Coba kata kunci yang berbeda.</p></div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<script>
(function () {
    var input = document.getElementById('favoriteSearch'), grid = document.getElementById('favoriteGrid'), none = document.getElementById('favoriteNoResults');
    if (!input || !grid) { return; }
    input.addEventListener('input', function () {
        var kw = this.value.toLowerCase().trim(), shown = 0;
        Array.prototype.forEach.call(grid.children, function (card) {
            var ok = (card.dataset.search || '').indexOf(kw) !== -1;
            card.classList.toggle('d-none', !ok);
            if (ok) { shown++; }
        });
        if (none) { none.classList.toggle('d-none', shown > 0); }
    });
})();
</script>

<?php $this->layoutEnd(); ?>
