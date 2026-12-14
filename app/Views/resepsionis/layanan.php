<?php $this->layout('resepsionis', ['judul' => 'Layanan Tambahan', 'aktif' => 'layanan', 'crumb' => 'Layanan Tambahan']); ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Catat Layanan Tambahan</h1>
        <p>Catat laundry, makanan, antar-jemput, dan layanan lain yang dipakai tamu. Biayanya otomatis masuk saat check-out.</p>
    </div>
</section>

<section class="rs-stats" aria-label="Ringkasan layanan">
    <article class="rs-stat is-ok rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('people') ?></span><span class="rs-stat-label">Tamu menginap</span></div><strong data-count><?= number_format($stat['menginap'], 0, ',', '.') ?></strong><small>Bisa dicatatkan layanan</small></article>
    <article class="rs-stat rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('service') ?></span><span class="rs-stat-label">Layanan dicatat hari ini</span></div><strong data-count><?= number_format($stat['hari_ini'], 0, ',', '.') ?></strong><small>Senilai <?= e(rupiah($stat['nilai_hari_ini'])) ?></small></article>
    <article class="rs-stat is-warn rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('wallet') ?></span><span class="rs-stat-label">Belum ditagih</span></div><strong><?= e(rupiah($stat['belum_ditagih'])) ?></strong><small>Akan masuk invoice saat check-out</small></article>
</section>

<?= rsTampilFlash($flash) ?>
<?php if ($pesanError !== ''): ?><div class="rs-alert err flat" role="alert" style="margin-top:20px"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

<div class="rs-split">
    <section class="rs-panel" aria-labelledby="judulForm">
        <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulForm">Catat Layanan Baru</h2><p class="rs-panel-desc">Pilih tamu, layanan, dan jumlahnya.</p></div></div>
        <?php if (empty($tamu)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('people') ?></span><h3>Belum ada tamu menginap</h3><p>Layanan hanya dapat dicatat untuk reservasi berstatus Check-in.</p></div>
        <?php elseif (empty($katalog)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('service') ?></span><h3>Katalog layanan kosong</h3><p>Minta admin menambahkan layanan pada menu Layanan Hotel.</p></div>
        <?php else: ?>
            <form method="POST" action="<?= url('resepsionis/layanan') ?>" id="formLayanan" style="padding:0 24px 26px" autocomplete="off" data-hk-confirm data-hk-type="confirm" data-hk-title="Catat layanan tambahan?" data-hk-message="Layanan akan dicatat dan ditagihkan pada reservasi tamu yang dipilih." data-hk-confirm-text="Ya, Catat">
                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                <input type="hidden" name="aksi_layanan" value="tambah">
                <div class="rs-field" style="margin-bottom:18px">
                    <label class="rs-label" for="selTamu">Tamu / reservasi</label>
                    <select class="rs-control" id="selTamu" name="id_reservasi" required>
                        <option value="">Pilih tamu yang sedang menginap</option>
                        <?php foreach ($tamu as $t): ?>
                            <option value="<?= (int) $t['id_reservasi'] ?>" <?= $idPilih === (int) $t['id_reservasi'] ? 'selected' : '' ?>>RES-<?= (int) $t['id_reservasi'] ?> • <?= e($t['nama_pelanggan'] ?? 'Tamu') ?> • Kamar <?= e($t['nomor_kamar']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span class="rs-label">Layanan</span>
                <div class="rs-svc-grid" style="margin:8px 0 18px">
                    <?php foreach ($katalog as $svc): ?>
                        <label class="rs-svc">
                            <input type="radio" name="id_service" value="<?= (int) $svc['id_service'] ?>" data-harga="<?= e((float) $svc['harga_service']) ?>" data-nama="<?= e($svc['nama_service']) ?>" required>
                            <span><b><?= e($svc['nama_service']) ?></b><small><?= e($svc['deskripsi'] ?: 'Layanan hotel') ?></small><em><?= e(rupiah($svc['harga_service'])) ?></em></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="rs-form-grid">
                    <div class="rs-field">
                        <label class="rs-label" for="svcJumlah">Jumlah</label>
                        <div class="rs-stepper"><button type="button" data-step="-1" aria-label="Kurangi">−</button><input class="rs-control" id="svcJumlah" name="jumlah" type="number" min="1" max="50" value="1" inputmode="numeric"><button type="button" data-step="1" aria-label="Tambah">+</button></div>
                    </div>
                    <div class="rs-field">
                        <label class="rs-label" for="svcCatatan">Catatan (opsional)</label>
                        <input class="rs-control" id="svcCatatan" name="catatan" type="text" maxlength="200" placeholder="Misalnya: kirim ke kamar 14.00">
                    </div>
                </div>
                <div class="rs-bill-total" style="margin-top:20px"><span>Perkiraan biaya</span><strong id="svcTotal">Rp 0</strong></div>
                <button type="submit" class="rs-btn rs-btn-primary" style="width:100%;margin-top:16px;min-height:48px"><?= ikon('plus') ?>Catat Layanan</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="rs-panel" aria-labelledby="judulRiwayat">
        <div class="rs-panel-head">
            <div><h2 class="rs-panel-title" id="judulRiwayat"><?= $idPilih > 0 ? 'Layanan RES-' . (int) $idPilih : 'Pencatatan Terbaru' ?></h2><p class="rs-panel-desc"><?= $idPilih > 0 ? 'Seluruh layanan tambahan pada reservasi ini.' : '20 pencatatan terakhir dari semua tamu.' ?></p></div>
            <?php if ($idPilih > 0): ?><a class="rs-link" href="<?= url('resepsionis/layanan') ?>">Lihat semua</a><?php endif; ?>
        </div>
        <?php if (empty($riwayat)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('receipt') ?></span><h3>Belum ada pencatatan</h3><p>Layanan yang dicatat akan tampil di sini.</p></div>
        <?php else: ?>
            <div class="rs-table-wrap">
                <table class="rs-table" style="min-width:560px">
                    <thead><tr><th>Waktu</th><th>Layanan</th><th>Jml</th><th class="num">Subtotal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($riwayat as $l): ?>
                        <?php
                        $stl = $l['status_tagihan'];
                        $kelas = $stl === 'Belum Ditagih' ? 'st-wait' : ($stl === 'Ditagih' ? 'st-in' : 'st-other');
                        ?>
                        <tr>
                            <td><span class="rs-date-range"><span><?= e(tglWaktu($l['dicatat_pada'])) ?></span><small>RES-<?= (int) $l['id_reservasi'] ?> • <?= e($l['dicatat_oleh'] ?: '—') ?></small></span></td>
                            <td><span class="rs-guest"><strong><?= e($l['nama_service']) ?></strong><small><?= e($l['catatan'] !== '' && $l['catatan'] !== null ? $l['catatan'] : rupiah($l['harga_satuan']) . ' / unit') ?></small></span></td>
                            <td><?= (int) $l['jumlah'] ?></td>
                            <td class="num"><strong><?= e(rupiah($l['subtotal'])) ?></strong></td>
                            <td><span class="rs-status <?= e($kelas) ?>"><?= e($stl) ?></span></td>
                            <td>
                                <?php if ($stl === 'Belum Ditagih'): ?>
                                    <form method="POST" action="<?= url('resepsionis/layanan') ?>" data-hk-confirm data-hk-type="warning" data-hk-title="Batalkan pencatatan layanan?" data-hk-message="Pencatatan <?= e($l['nama_service']) ?> akan dibatalkan dan tidak akan ditagihkan." data-hk-confirm-text="Ya, Batalkan">
                                        <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                                        <input type="hidden" name="aksi_layanan" value="batal">
                                        <input type="hidden" name="id_reservasi" value="<?= (int) $l['id_reservasi'] ?>">
                                        <input type="hidden" name="id_pemakaian" value="<?= (int) $l['id_pemakaian'] ?>">
                                        <button type="submit" class="rs-btn rs-btn-sm rs-btn-danger" aria-label="Batalkan"><?= ikon('trash') ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php $this->layoutEnd(['halaman' => 'layanan']); ?>
