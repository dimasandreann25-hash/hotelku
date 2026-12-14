<?php $this->layout('customer', 'Layanan Hotel', url('customer/layanan') . '', $hk_ctx); ?>
<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('spa', 1800)) ?>" alt="Suasana spa yang tenang" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-stars"></i> Kenyamanan dalam setiap detail</span>
        <h1>Sentuhan <em>ekstra</em> untuk menginapmu.</h1>
        <p>Temukan layanan pilihan Hotelku yang membuat waktu istirahat terasa lebih mudah, nyaman, dan berkesan.</p>
        <div class="hk-hero-cta"><a class="hk-btn hk-btn-gold" href="#daftarLayanan">Jelajahi layanan <i class="bi bi-arrow-down"></i></a></div>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" id="daftarLayanan" style="padding-top:54px">
        <?php
        if (function_exists('hk_flash_show')) {
            hk_flash_show();
        }
        ?>
        <div class="hk-sec-head">
            <div><span class="hk-kicker">Pilihan untukmu</span><h2>Jelajahi Layanan</h2><p>Layanan tambahan yang tersedia selama kamu menginap.</p></div>
            <span class="hk-pill"><i class="bi bi-stars"></i> <?= count($layanan) ?> layanan tersedia</span>
        </div>

        <?php if ($errorLayanan !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><?= e($errorLayanan) ?></div></div>
        <?php elseif (empty($layanan)): ?>
            <div class="hk-empty"><i class="bi bi-bell-slash"></i><h3>Belum ada layanan</h3><p>Daftar layanan belum tersedia saat ini. Silakan kembali lagi nanti.</p></div>
        <?php else: ?>
            <div class="hk-svc-grid">
            <?php foreach ($layanan as $index => $item):
                $info = getInfoLayanan($item['nama_service'] ?? $item['nama_layanan'] ?? '', $infoLayanan);
                $nama = $item['nama_service'] ?? $item['nama_layanan'] ?? 'Layanan Hotel';
                $harga = $item['harga_service'] ?? $item['harga'] ?? 0;
                $idLayanan = (int) ($item['id_service'] ?? $item['id_layanan'] ?? 0);
                $modalId = 'infoLayanan' . $idLayanan . '-' . $index;
            ?>
                <article class="hk-svc">
                    <div class="hk-svc-ico"><i class="bi <?= e($info['ikon']) ?>"></i></div>
                    <span class="hk-svc-cat"><?= e($info['kategori']) ?></span>
                    <h3><?= e($nama) ?></h3>
                    <p><?= e($info['deskripsi']) ?></p>
                    <div class="hk-svc-foot">
                        <div class="hk-price" style="font-size:1.25rem"><?= e(rupiah($harga)) ?><small>/ layanan</small></div>
                        <button type="button" class="hk-btn <?= !empty($reservasiLayanan) ? 'hk-btn-gold' : 'hk-btn-line' ?> hk-btn-sm" data-bs-toggle="modal" data-bs-target="#<?= e($modalId) ?>"><?= !empty($reservasiLayanan) ? 'Pesan' : 'Informasi' ?> <i class="bi bi-arrow-up-right"></i></button>
                    </div>
                </article>

                <div class="modal fade" id="<?= e($modalId) ?>" tabindex="-1" aria-labelledby="<?= e($modalId) ?>Title" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered"><div class="modal-content hk-modal">
                        <div class="modal-header"><div><span class="hk-kicker">Detail layanan</span><h2 id="<?= e($modalId) ?>Title"><?= e($nama) ?></h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                        <div class="modal-body">
                            <div class="hk-svc-ico mb-3"><i class="bi <?= e($info['ikon']) ?>"></i></div>
                            <span class="hk-svc-cat"><?= e($info['kategori']) ?></span>
                            <p class="mt-2"><?= e($info['deskripsi']) ?></p>
                            <div class="hk-price"><?= e(rupiah($harga)) ?><small>Harga layanan</small></div>
                            <?php if (!empty($reservasiLayanan) && $idLayanan > 0): ?>
                            <form method="post" action="<?= url('customer/layanan/proses') ?>" class="mt-3 hk-order" data-harga="<?= (float) $harga ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Pesan layanan ini?" data-hk-message="Layanan ditambahkan ke tagihan reservasimu setelah dipesan." data-hk-confirm-text="Ya, Pesan">
                                <input type="hidden" name="csrf_token" value="<?= e($token_layanan) ?>">
                                <input type="hidden" name="id_service" value="<?= $idLayanan ?>">
                                <div class="hk-field mb-3"><label for="rs<?= e($modalId) ?>"><i class="bi bi-calendar2-check"></i> Untuk reservasi</label>
                                    <select class="form-select" id="rs<?= e($modalId) ?>" name="id_reservasi" required>
                                        <?php foreach ($reservasiLayanan as $rl): ?><option value="<?= (int) $rl['id_reservasi'] ?>">RSV-<?= (int) $rl['id_reservasi'] ?> · <?= e($rl['nama_tipe']) ?> · <?= e(hk_tgl($rl['tanggal_checkin'])) ?> - <?= e(hk_tgl($rl['tanggal_checkout'])) ?></option><?php endforeach; ?>
                                    </select></div>
                                <div class="hk-field mb-3"><label for="jm<?= e($modalId) ?>"><i class="bi bi-123"></i> Jumlah</label>
                                    <input type="number" class="form-control hk-qty" id="jm<?= e($modalId) ?>" name="jumlah" min="1" max="20" value="1" required></div>
                                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                    <div class="hk-price" style="font-size:1.2rem"><span class="hk-sub"><?= e(rupiah($harga)) ?></span><small>Perkiraan biaya</small></div>
                                    <button type="submit" class="hk-btn hk-btn-gold"><i class="bi bi-bag-check"></i> Pesan sekarang</button>
                                </div>
                                <div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Biaya layanan akan masuk ke tagihanmu saat check-out.</span></div>
                            </form>
                            <?php else: ?>
                            <div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Layanan dapat dipesan setelah reservasi kamarmu dikonfirmasi. Belum punya reservasi? <a href="<?= url('customer/cari_kamar') ?>" class="fw-bold">Cari kamar</a>.</span></div>
                            <?php endif; ?>
                        </div>
                    </div></div>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if (!empty($pesananLayanan)): ?>
    <section class="hk-section" id="pesananku" aria-label="Pesanan layananmu">
        <div class="hk-sec-head"><div><span class="hk-kicker">Riwayat</span><h2>Pesanan layananmu</h2><p>Biaya akan dijumlahkan ke tagihan saat check-out.</p></div></div>
        <div class="hk-list">
            <?php foreach ($pesananLayanan as $po): ?>
            <article class="hk-pay"><div class="hk-pay-main" style="grid-template-columns:1.5fr 1fr 1fr">
                <div class="hk-pay-id"><small>Layanan</small><b><?= e($po['nama_service'] ?? 'Layanan Hotel') ?></b><span>Reservasi RSV-<?= (int) $po['id_reservasi'] ?></span></div>
                <div><small>Jumlah</small><b><?= (int) $po['jumlah'] ?>x</b></div>
                <div><small>Subtotal</small><span class="hk-pay-amount"><?= e(rupiah($po['subtotal'])) ?></span></div>
            </div></article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="hk-section" aria-label="Informasi pemesanan">
        <div class="hk-steps">
            <div class="hk-step"><i class="bi bi-info-lg"></i><div><b>Informasi pemesanan</b><p>Harga mengikuti data layanan hotel. Pemesanan dicatat melalui sistem agar masuk ke tagihan reservasimu.</p></div></div>
            <div class="hk-step"><i class="bi bi-receipt"></i><div><b>Masuk ke invoice</b><p>Layanan yang dipesan akan muncul sebagai rincian pada invoice reservasimu.</p></div></div>
        </div>
    </section>
</div>
<script>
(function () {
    document.querySelectorAll('.hk-order').forEach(function (f) {
        var h = parseFloat(f.dataset.harga) || 0, q = f.querySelector('.hk-qty'), t = f.querySelector('.hk-sub');
        function upd() {
            var n = Math.max(1, Math.min(20, parseInt(q.value, 10) || 1));
            t.textContent = 'Rp ' + Math.round(h * n).toLocaleString('id-ID');
        }
        if (q && t) { q.addEventListener('input', upd); upd(); }
    });
})();
</script>

<?php $this->layoutEnd(); ?>
