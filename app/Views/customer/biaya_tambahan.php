<?php $this->layout('customer', 'Biaya Tambahan', url('customer/pembayaran') . '', $hk_ctx); ?>
<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('beach', 1800)) ?>" alt="Pantai tropis" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-receipt"></i> Saat check-out</span>
        <h1>Biaya <em>Tambahan</em></h1>
        <p>Biaya di luar tagihan reservasi, seperti keterlambatan check-out atau kerusakan fasilitas.</p>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" style="padding-top:0;margin-top:-62px;position:relative;z-index:5" aria-label="Ringkasan biaya tambahan">
        <div class="hk-stats">
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-exclamation-circle"></i></div><strong class="is-money"><?= e(rupiah($totalBelumBayar)) ?></strong><span>Perlu dibayar</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-list-check"></i></div><strong><?= (int) $jumlahBelumBayar ?></strong><span>Biaya belum dibayar</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-hourglass-split"></i></div><strong><?= (int) $jumlahMenunggu ?></strong><span>Menunggu verifikasi</span></div>
            <div class="hk-stat"><div class="hk-stat-ico"><i class="bi bi-wallet2"></i></div><strong class="is-money"><?= e(rupiah($totalLunas)) ?></strong><span>Sudah lunas</span></div>
        </div>
    </section>

    <?php hk_flash_show(); ?>

    <section class="hk-section" aria-label="Daftar biaya tambahan">
        <div class="hk-sec-head">
            <div><span class="hk-kicker">Rincian</span><h2>Daftar biaya tambahan</h2><p>Bayar biaya yang masih terbuka, lalu unggah bukti pembayarannya.</p></div>
            <a href="<?= url('customer/pembayaran') ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke pembayaran</a>
        </div>

        <?php if ($error !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><?= e($error) ?></div></div>
        <?php elseif (empty($daftar)): ?>
            <div class="hk-empty"><i class="bi bi-receipt"></i><h3>Tidak ada biaya tambahan</h3><p>Biaya tambahan hanya muncul bila ada keterlambatan check-out atau biaya lain dari hotel.</p><a href="<?= url('customer/reservasi') ?>" class="hk-btn hk-btn-ocean"><i class="bi bi-calendar2-check"></i> Lihat reservasi</a></div>
        <?php else: ?>
            <div class="hk-list">
                <?php foreach ($daftar as $item):
                    [$kelas, $ikon] = hk_biaya_status($item['status']);
                    $statusLow = strtolower(trim((string) $item['status']));
                    $bisaBayar = in_array($statusLow, ['belum dibayar', 'ditolak'], true);
                    $idBiaya = (int) $item['id_biaya'];
                    $panelId = 'bayarBiaya' . $idBiaya;
                ?>
                <article class="hk-pay">
                    <div class="hk-pay-main">
                        <div class="hk-pay-id"><small>Reservasi</small><b>RES-<?= (int) $item['id_reservasi'] ?></b><span><?= e($item['nama_tipe'] ?? '') ?> · <?= e(hk_tgl($item['tanggal_dibuat'])) ?></span></div>
                        <div><small><?= e($item['jenis']) ?></small><b><?= e($item['keterangan'] ?: '-') ?></b></div>
                        <div><small>Jumlah</small><span class="hk-pay-amount"><?= e(rupiah($item['jumlah'])) ?></span><div class="mt-1"><span class="hk-badge <?= e($kelas) ?>"><i class="bi <?= e($ikon) ?>"></i> <?= e($item['status']) ?></span></div></div>
                        <div class="hk-pay-actions">
                            <?php if ($bisaBayar): ?>
                                <button type="button" class="hk-btn hk-btn-gold hk-btn-sm" data-bs-toggle="collapse" data-bs-target="#<?= e($panelId) ?>" aria-expanded="false" aria-controls="<?= e($panelId) ?>"><i class="bi bi-credit-card"></i> Bayar sekarang</button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($statusLow === 'ditolak' && !empty($item['catatan_verifikasi'])): ?>
                        <div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Pembayaran sebelumnya ditolak: <?= e($item['catatan_verifikasi']) ?>. Kirim ulang bukti pembayaran yang benar.</span></div>
                    <?php endif; ?>

                    <?php if ($bisaBayar): ?>
                    <div class="collapse" id="<?= e($panelId) ?>">
                        <div class="hk-pay-detail">
                            <h4><i class="bi bi-credit-card"></i> Pembayaran <?= e(rupiah($item['jumlah'])) ?></h4>
                            <form method="post" action="<?= url('customer/biaya_tambahan/proses') ?>" enctype="multipart/form-data" data-hk-confirm data-hk-type="confirm" data-hk-title="Kirim bukti pembayaran?" data-hk-message="Bukti dikirim ke admin untuk diverifikasi. Pastikan fotonya jelas." data-hk-confirm-text="Ya, Kirim">
                                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                <input type="hidden" name="id_biaya" value="<?= $idBiaya ?>">
                                <div class="row g-3">
                                    <div class="col-md-4 hk-field">
                                        <label for="metode<?= $idBiaya ?>"><i class="bi bi-wallet2"></i> Metode pembayaran</label>
                                        <select class="form-select" id="metode<?= $idBiaya ?>" name="metode_pembayaran" required>
                                            <option value="">Pilih metode</option>
                                            <?php foreach (\App\Models\MetodePembayaran::semua() as $mp): ?>
                                            <option value="<?= e($mp['kode']) ?>"><?= e($mp['nama']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-5 hk-field">
                                        <label for="bukti<?= $idBiaya ?>"><i class="bi bi-image"></i> Bukti pembayaran</label>
                                        <input type="file" class="form-control" id="bukti<?= $idBiaya ?>" name="bukti_pembayaran" accept="image/jpeg,image/png,image/webp" required>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="hk-btn hk-btn-ocean w-100"><i class="bi bi-send"></i> Kirim bukti</button>
                                    </div>
                                </div>
                                <div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Lihat tujuan pembayaran lewat tombol <a href="#" data-bs-toggle="modal" data-bs-target="#modalMetodeBayar">Info rekening, DANA &amp; QRIS</a>. Bukti berformat JPG, PNG, atau WEBP, maksimal 2 MB.</span></div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>


<?php if (!empty($adaBayar ?? true)): ?>
<div class="modal fade" id="modalMetodeBayar" tabindex="-1" aria-labelledby="modalMetodeBayarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMetodeBayarLabel">Tujuan Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?php $this->partial('partials/metode_pembayaran', ['mode' => 'info', 'prefix' => 'bt']); ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $this->layoutEnd(); ?>
