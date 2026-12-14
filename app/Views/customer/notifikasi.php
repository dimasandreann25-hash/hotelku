<?php $this->layout('customer', 'Notifikasi', url('customer/notifikasi') . '', $hk_ctx); ?>
<?php  hk_flash_show(); ?>

<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('lobby', 1800)) ?>" alt="Lobi Hotelku" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-bell-fill"></i> Informasi terbaru Hotelku</span>
        <h1>Kabar penting <em>untukmu.</em></h1>
        <p>Pembaruan reservasi, pembayaran, dan informasi lainnya tersimpan di sini.</p>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" style="padding-top:0;margin-top:-62px;position:relative;z-index:5" aria-label="Ringkasan notifikasi">
        <div class="hk-stats">
            <article class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-bell"></i></div><strong><?= (int) $totalNotifikasi ?></strong><span>Total notifikasi</span></article>
            <article class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-envelope"></i></div><strong><?= (int) $totalBelumDibaca ?></strong><span>Belum dibaca</span></article>
        </div>
    </section>

    <section class="hk-section" aria-labelledby="judulNotifikasi">
        <?php if ($errorData !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><?= e($errorData) ?></div></div>
        <?php endif; ?>

        <div class="hk-sec-head">
            <div><span class="hk-kicker">Pusat informasi</span><h2 id="judulNotifikasi">Semua notifikasi</h2><p>Informasi terbaru mengenai akun dan masa menginapmu.</p></div>
            <?php if ($totalNotifikasi > 0): ?>
                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($totalBelumDibaca > 0): ?>
                        <form method="post" data-hk-loading data-hk-loading-text="Memperbarui notifikasi…"><input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>"><input type="hidden" name="aksi" value="baca_semua"><button type="submit" class="hk-btn hk-btn-ocean hk-btn-sm"><i class="bi bi-check2-all"></i> Tandai semua dibaca</button></form>
                    <?php endif; ?>
                    <form method="post" data-hk-delete data-hk-entity="Semua notifikasi" data-hk-name="<?= (int) count($notifikasi) ?> notifikasi" data-hk-impact="Semua notifikasimu dihapus permanen dan tidak dapat dikembalikan."><input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>"><input type="hidden" name="aksi" value="hapus_semua"><button type="submit" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-trash"></i> Hapus semua</button></form>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($errorData === '' && empty($notifikasi)): ?>
            <div class="hk-empty"><i class="bi bi-bell-slash"></i><h3>Belum ada notifikasi</h3><p>Notifikasi terbaru akan muncul di sini.</p></div>
        <?php elseif (!empty($notifikasi)): ?>
            <div class="hk-list">
                <?php foreach ($notifikasi as $item): ?>
                    <?php $sudahDibaca = hk_notifikasi_dibaca($item['status_dibaca'] ?? false); $kategori = $item['kategori'] ?? 'umum'; ?>
                    <article class="hk-pay" style="<?= !$sudahDibaca ? 'border-left:4px solid var(--hk-ocean-2);' : '' ?>">
                        <div class="hk-pay-main" style="grid-template-columns:auto minmax(0,1fr) auto;">
                            <div class="hk-svc-ico" style="width:48px;height:48px;border-radius:15px;font-size:1.2rem;flex:none"><i class="bi <?= e(hk_notifikasi_icon($kategori)) ?>"></i></div>
                            <div class="hk-pay-id">
                                <small><?= e($kategori) ?><?= !$sudahDibaca ? ' · Baru' : '' ?></small>
                                <b><?= e($item['judul'] ?? 'Notifikasi') ?></b>
                                <span style="white-space:normal"><?= nl2br(e($item['pesan'] ?? '')) ?></span>
                                <span class="mt-1"><i class="bi bi-clock"></i> <?= e(hk_notifikasi_tanggal($item['tanggal_notifikasi'] ?? null)) ?></span>
                            </div>
                            <div class="hk-pay-actions">
                                <?php if (!$sudahDibaca): ?>
                                    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>"><input type="hidden" name="aksi" value="baca"><input type="hidden" name="id_notifikasi" value="<?= (int) $item['id_notifikasi'] ?>"><button type="submit" class="hk-btn hk-btn-ocean hk-btn-sm"><i class="bi bi-check2"></i> Tandai dibaca</button></form>
                                <?php endif; ?>
                                <form method="post" data-hk-delete data-hk-entity="Notifikasi" data-hk-name="<?= e($item['judul'] ?? '') ?>" data-hk-impact="Notifikasi ini dihapus permanen dan tidak dapat dikembalikan."><input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_notifikasi" value="<?= (int) $item['id_notifikasi'] ?>"><button type="submit" class="hk-btn hk-btn-line hk-btn-sm" aria-label="Hapus notifikasi"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>


<?php $this->layoutEnd(); ?>
