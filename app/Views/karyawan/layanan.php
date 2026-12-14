<?php $this->layout('karyawan', ['judul' => 'Layanan Tambahan', 'aktif' => 'layanan', 'crumb' => 'Layanan Tambahan']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Melayani Layanan Tambahan</h1>
        <p>Antrean permintaan tamu yang sedang menginap: makanan, laundry, antar-jemput, dan layanan lainnya. Mulai layani, lalu tandai selesai.</p>
    </div>
</section>

<section class="ky-stats" aria-label="Ringkasan layanan">
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('clock') ?></span><span class="ky-stat-label">Menunggu</span></div><strong data-count><?= (int) $hitung['Menunggu'] ?></strong><small>Belum ada yang melayani</small></article>
    <article class="ky-stat is-info ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('service') ?></span><span class="ky-stat-label">Sedang dilayani</span></div><strong data-count><?= (int) $hitung['Dilayani'] ?></strong><small>Sedang dikerjakan</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Selesai hari ini</span></div><strong data-count><?= (int) $hitung['Selesai'] ?></strong><small>Layanan tuntas</small></article>
</section>

<section class="ky-panel" aria-labelledby="judulAntre">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulAntre">Antrean Layanan</h2><p class="ky-panel-desc">Gabungan permintaan dari pemesanan dan pencatatan resepsionis.</p></div></div>
    <div class="ky-tabs" role="navigation" aria-label="Filter layanan">
        <a class="<?= $tab === 'menunggu' ? 'active' : '' ?>" href="?tab=menunggu">Menunggu <span class="count"><?= (int) $hitung['Menunggu'] ?></span></a>
        <a class="<?= $tab === 'dilayani' ? 'active' : '' ?>" href="?tab=dilayani">Dilayani <span class="count"><?= (int) $hitung['Dilayani'] ?></span></a>
        <a class="<?= $tab === 'selesai' ? 'active' : '' ?>" href="?tab=selesai">Selesai <span class="count"><?= (int) $hitung['Selesai'] ?></span></a>
        <a class="<?= $tab === 'semua' ? 'active' : '' ?>" href="?tab=semua">Semua <span class="count"><?= (int) count($semua) ?></span></a>
    </div>
    <?= kyTampilFlash($flash) ?>
    <?php if ($pesanError !== ''): ?><div class="ky-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && empty($daftar)): ?>
        <div class="ky-empty"><span class="medal"><?= ikon('service') ?></span><h3>Tidak ada layanan</h3><p>Belum ada permintaan layanan pada kategori ini.</p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="ky-table-wrap">
            <table class="ky-table">
                <thead><tr><th>Layanan</th><th>Tamu &amp; Kamar</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($daftar as $l): ?>
                    <?php
                    $kelas = $l['status'] === 'Dilayani' ? 'st-prog' : ($l['status'] === 'Selesai' ? 'st-in' : 'st-wait');
                    $formDasar = '<input type="hidden" name="token_aksi" value="' . e($tokenAksi) . '"><input type="hidden" name="sumber" value="' . e($l['sumber']) . '"><input type="hidden" name="id_sumber" value="' . (int) $l['id_sumber'] . '">';
                    ?>
                    <tr>
                        <td><span class="ky-guest"><strong><?= e($l['nama_service']) ?></strong><small><?= $l['sumber'] === 'pemakaian' ? 'Dicatat resepsionis' : 'Dipesan saat reservasi' ?><?= !empty($l['catatan_tamu']) ? ' • ' . e($l['catatan_tamu']) : '' ?></small></span></td>
                        <td><span class="ky-guest"><strong><?= e($l['nama_pelanggan'] ?? 'Tamu') ?></strong><small>RES-<?= (int) $l['id_reservasi'] ?> • Kamar <?= e($l['nomor_kamar']) ?></small></span></td>
                        <td><?= (int) $l['jumlah'] ?></td>
                        <td><span class="ky-status <?= e($kelas) ?>"><?= e($l['status']) ?></span><?php if (!empty($l['petugas']) && $l['status'] !== 'Menunggu'): ?><div class="ky-hint" style="margin-top:4px">oleh <?= e($l['petugas']) ?></div><?php endif; ?></td>
                        <td>
                            <div class="ky-actions">
                                <?php if ($l['status'] === 'Menunggu'): ?>
                                    <form method="POST" action="<?= url('karyawan/layanan') ?>?tab=<?= e($tab) ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Mulai melayani?" data-hk-message="Layanan ini akan ditandai Dilayani atas nama Anda." data-hk-confirm-text="Ya, Mulai"><?= $formDasar ?><input type="hidden" name="aksi_karyawan" value="mulai"><button type="submit" class="ky-btn ky-btn-sm ky-btn-primary"><?= ikon('service') ?>Mulai layani</button></form>
                                <?php elseif ($l['status'] === 'Dilayani'): ?>
                                    <button type="button" class="ky-btn ky-btn-sm ky-btn-ok" data-modal-open="mdSelesai" data-sumber="<?= e($l['sumber']) ?>" data-id_sumber="<?= (int) $l['id_sumber'] ?>" data-layanan="<?= e($l['nama_service']) ?>" data-tamu="<?= e(($l['nama_pelanggan'] ?? 'Tamu') . ' • Kamar ' . $l['nomor_kamar']) ?>"><?= ikon('check') ?>Selesai</button>
                                    <form method="POST" action="<?= url('karyawan/layanan') ?>?tab=<?= e($tab) ?>" data-hk-confirm data-hk-type="warning" data-hk-title="Kembalikan ke antrean?" data-hk-message="Layanan kembali berstatus Menunggu agar dapat diambil petugas lain." data-hk-confirm-text="Ya, Kembalikan"><?= $formDasar ?><input type="hidden" name="aksi_karyawan" value="kembali"><button type="submit" class="ky-btn ky-btn-sm">Kembalikan</button></form>
                                <?php else: ?>
                                    <span class="ky-hint"><?= e(tglWaktu($l['selesai_pada'])) ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<!-- ============ MODAL SELESAI ============ -->
<div class="ky-modal-ov" id="mdSelesai" role="dialog" aria-modal="true" aria-labelledby="selJudul">
    <div class="ky-modal" style="max-width:560px">
        <div class="ky-modal-head">
            <small>Melayani Layanan Tambahan</small>
            <h3 id="selJudul"><span data-f="layanan"></span></h3>
            <p><span data-f="tamu"></span></p>
            <button type="button" class="ky-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>
        <form method="POST" action="<?= url('karyawan/layanan') ?>?tab=<?= e($tab) ?>" autocomplete="off" data-hk-confirm data-hk-type="confirm" data-hk-title="Selesaikan layanan?" data-hk-message="Layanan ditandai selesai dan catatan pekerjaan Anda disimpan." data-hk-confirm-text="Ya, Selesai">
            <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
            <input type="hidden" name="aksi_karyawan" value="selesai">
            <input type="hidden" name="sumber" value="" data-v="sumber">
            <input type="hidden" name="id_sumber" value="" data-v="id_sumber">
            <div class="ky-modal-body">
                <div class="ky-field">
                    <label class="ky-label" for="selCatatan">Catatan penyelesaian (opsional)</label>
                    <textarea class="ky-control" id="selCatatan" name="catatan" maxlength="200" placeholder="Misalnya: diantar ke kamar pukul 19.30, diterima tamu langsung"></textarea>
                </div>
            </div>
            <div class="ky-modal-foot">
                <button type="button" class="ky-btn" data-tutup>Batal</button>
                <button type="submit" class="ky-btn ky-btn-ok"><?= ikon('checkc') ?>Tandai Selesai</button>
            </div>
        </form>
    </div>
</div>

<?php $this->layoutEnd(['halaman' => 'layanan']); ?>
