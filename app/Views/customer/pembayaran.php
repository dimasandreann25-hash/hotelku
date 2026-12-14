<?php $this->layout('customer', 'Pembayaran', url('customer/pembayaran') . '', $hk_ctx); ?>
<?php  hk_flash_show(); ?>

<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('beach', 1800)) ?>" alt="Pantai tropis" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-shield-check"></i> Pembayaran aman &amp; nyaman</span>
        <h1>Pembayaran &amp; <em>Tagihan</em></h1>
        <p>Pantau tagihan, metode, dan status pembayaran semua reservasimu dalam satu tempat.</p>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" style="padding-top:0;margin-top:-62px;position:relative;z-index:5" aria-label="Ringkasan pembayaran">
        <div class="hk-stats">
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-receipt-cutoff"></i></div><strong class="is-money"><?= e(rupiah($totalTagihan)) ?></strong><span>Total tagihan</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-wallet2"></i></div><strong class="is-money"><?= e(rupiah($totalDibayar)) ?></strong><span>Pembayaran terverifikasi</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-hourglass-split"></i></div><strong><?= (int) $menungguVerifikasi ?></strong><span>Menunggu verifikasi</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-exclamation-circle"></i></div><strong><?= (int) $belumBayar ?></strong><span>Reservasi belum bayar</span></div>
        </div>
    </section>

    <?php
    $pesanBayarPeta = [
        'terkirim' => ['success', 'Bukti pembayaran terkirim', 'Pembayaranmu sedang menunggu verifikasi admin.'],
        'menunggu' => ['warning', 'Menunggu verifikasi', 'Pembayaranmu sedang menunggu verifikasi admin.'],
        'lunas' => ['success', 'Pembayaran terverifikasi', 'Pembayaranmu sudah terverifikasi.'],
    ];

    if (isset($pesanBayarPeta[$pesanBayar])) {
        echo hk_flash_html([
            'type' => $pesanBayarPeta[$pesanBayar][0],
            'title' => $pesanBayarPeta[$pesanBayar][1],
            'message' => $pesanBayarPeta[$pesanBayar][2],
        ]);
    }
    ?>

    <?php if ($jumlahBiayaTerbuka > 0): ?>
        <div class="hk-alert is-warn" role="status"><i class="bi bi-receipt"></i><div><strong>Ada biaya tambahan yang belum dibayar</strong><?= (int) $jumlahBiayaTerbuka ?> biaya senilai <?= e(rupiah($totalBiayaTerbuka)) ?>. <a href="<?= url('customer/biaya_tambahan') ?>" class="fw-bold">Lihat dan bayar</a></div></div>
    <?php endif; ?>

    <section class="hk-section" aria-label="Riwayat pembayaran">
        <div class="hk-sec-head">
            <div><span class="hk-kicker">Riwayat &amp; rincian</span><h2>Riwayat Pembayaran</h2><p>Daftar tagihan berdasarkan reservasi yang kamu buat.</p></div>
            <?php if (!empty($pembayaran)): ?><a href="<?= url('customer/biaya_tambahan') ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-receipt"></i> Biaya tambahan</a><label class="hk-search-mini"><i class="bi bi-search"></i><input type="search" id="paymentSearch" placeholder="Cari ID atau metode pembayaran..." aria-label="Cari pembayaran"></label><?php endif; ?>
        </div>

        <?php if (empty($pembayaran)): ?>
            <div class="hk-empty"><i class="bi bi-wallet2"></i><h3>Belum ada tagihan</h3><p>Setelah membuat reservasi, informasi tagihan akan muncul di sini.</p><a href="<?= url('customer/cari_kamar') ?>" class="hk-btn hk-btn-ocean"><i class="bi bi-search"></i> Cari kamar</a></div>
        <?php else: ?>
        <div class="hk-list" id="paymentList">
            <?php foreach ($pembayaran as $item):
                $statusAsli = trim($item['status_pembayaran'] ?? '');
                $sLow = strtolower($statusAsli);
                if ($statusAsli === '') { $statusTampil = 'Belum Bayar'; $kelas = 'is-danger'; $ikon = 'bi-exclamation-circle-fill'; }
                elseif (in_array($sLow, ['terverifikasi', 'lunas'], true)) { $statusTampil = $statusAsli; $kelas = 'is-success'; $ikon = 'bi-check-circle-fill'; }
                elseif ($sLow === 'menunggu verifikasi') { $statusTampil = $statusAsli; $kelas = 'is-warning'; $ikon = 'bi-clock-fill'; }
                elseif (in_array($sLow, ['belum bayar', 'belum dibayar'], true)) { $statusTampil = $statusAsli; $kelas = 'is-danger'; $ikon = 'bi-exclamation-circle-fill'; }
                else { $statusTampil = $statusAsli; $kelas = ''; $ikon = 'bi-info-circle-fill'; }
                $tanggalTagihan = $item['tanggal_invoice'] ?? $item['tanggal_reservasi'] ?? null;
                $teksCari = strtolower('RES-' . $item['id_reservasi'] . ' ' . ($item['metode_pembayaran'] ?? '') . ' ' . $statusTampil);
                $detailId = 'detail' . (int) $item['id_reservasi'];
            ?>
            <article class="hk-pay" data-search="<?= e($teksCari) ?>">
                <div class="hk-pay-main">
                    <div class="hk-pay-id"><small>Reservasi</small><b>RES-<?= (int) $item['id_reservasi'] ?></b><span><?= !empty($item['id_invoice']) ? 'INV-' . (int) $item['id_invoice'] . ' · ' . e(hk_tgl($tanggalTagihan)) : 'Invoice belum tersedia' ?></span></div>
                    <div><small>Metode</small><b><?= e($item['metode_pembayaran'] ?: 'Belum dipilih') ?></b></div>
                    <div><small>Total tagihan</small><span class="hk-pay-amount"><?= e(rupiah($item['total_tagihan'] ?? $item['total_bayar'] ?? 0)) ?></span><div class="mt-1"><span class="hk-badge <?= e($kelas) ?>"><i class="bi <?= e($ikon) ?>"></i> <?= e($statusTampil) ?></span></div></div>
                    <div class="hk-pay-actions">
                        <?php if (!empty($item['id_invoice'])): ?>
                            <?php if (!in_array($sLow, ['terverifikasi', 'lunas', 'menunggu verifikasi'], true)): ?>
                                <a href="<?= url('customer/bayar') ?>?id=<?= (int) $item['id_reservasi'] ?>" class="hk-btn hk-btn-gold hk-btn-sm"><i class="bi bi-credit-card"></i> Bayar sekarang</a>
                            <?php endif; ?>
                            <a href="<?= url('customer/invoice') ?>?id=<?= (int) $item['id_reservasi'] ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-file-earmark-text"></i> Invoice</a>
                            <a href="<?= url('customer/invoice/unduh') ?>?id=<?= (int) $item['id_reservasi'] ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-download"></i> Unduh PDF</a>
                        <?php endif; ?>
                        <button class="hk-link-btn" type="button" data-bs-toggle="collapse" data-bs-target="#<?= e($detailId) ?>" aria-expanded="false" aria-controls="<?= e($detailId) ?>"><i class="bi bi-receipt"></i> Rincian</button>
                    </div>
                </div>
                <div class="collapse" id="<?= e($detailId) ?>">
                    <div class="hk-pay-detail">
                        <h4><i class="bi bi-file-earmark-text"></i> Rincian RES-<?= (int) $item['id_reservasi'] ?></h4>
                        <div class="hk-pay-grid">
                            <div><span>Biaya kamar</span><b><?= e(rupiah($item['total_kamar'] ?? 0)) ?></b></div>
                            <div><span>Biaya layanan</span><b><?= e(rupiah($item['total_service'] ?? 0)) ?></b></div>
                            <div><span>Total tagihan</span><b><?= e(rupiah($item['total_tagihan'] ?? 0)) ?></b></div>
                            <div><span>Jumlah transaksi</span><b><?= e(rupiah($item['total_bayar'] ?? 0)) ?></b></div>
                            <div><span>Check-in</span><b><?= e(hk_tgl($item['tanggal_checkin'] ?? '')) ?></b></div>
                            <div><span>Check-out</span><b><?= e(hk_tgl($item['tanggal_checkout'] ?? '')) ?></b></div>
                        </div>
                        <?php if (empty($item['id_transaksi'])): ?><div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Belum ada transaksi pembayaran yang tercatat untuk reservasi ini.</span></div><?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div id="paymentNoResults" class="hk-empty d-none"><i class="bi bi-search"></i><h3>Tidak ada hasil</h3><p>Coba gunakan kata kunci pencarian yang berbeda.</p></div>
        <?php endif; ?>
    </section>

    <section class="hk-section" aria-label="Informasi pembayaran">
        <div class="hk-sec-head"><div><span class="hk-kicker">Panduan</span><h2>Informasi Pembayaran</h2><p>Agar pembayaranmu tercatat dengan benar.</p></div></div>
        <div class="hk-steps">
            <div class="hk-step"><i class="bi bi-bank"></i><div><b>Bank BCA, BRI &amp; DANA</b><p>Pilih metode saat membayar untuk melihat nomor tujuan dan tombol salin.</p></div></div>
            <div class="hk-step"><i class="bi bi-qr-code"></i><div><b>QRIS</b><p>Pindai kode QRIS resmi hotel; gambarnya bisa diperbesar.</p></div></div>
            <div class="hk-step"><i class="bi bi-shield-check"></i><div><b>Verifikasi</b><p>Status diperbarui setelah pembayaran diverifikasi admin.</p></div></div>
        </div>
    </section>
</div>

<script>
(function () {
    var input = document.getElementById('paymentSearch'), list = document.getElementById('paymentList'), none = document.getElementById('paymentNoResults');
    if (!input || !list) { return; }
    input.addEventListener('input', function () {
        var kw = this.value.toLowerCase().trim(), shown = 0;
        Array.prototype.forEach.call(list.children, function (row) {
            var ok = (row.dataset.search || '').indexOf(kw) !== -1;
            row.classList.toggle('d-none', !ok);
            if (ok) { shown++; }
        });
        if (none) { none.classList.toggle('d-none', shown > 0); }
    });
})();
</script>

<?php $this->layoutEnd(); ?>
