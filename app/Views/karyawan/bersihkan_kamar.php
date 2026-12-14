<?php $this->layout('karyawan', ['judul' => 'Bersihkan Kamar', 'aktif' => 'bersihkan', 'crumb' => 'Bersihkan Kamar']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Membersihkan Kamar</h1>
        <p>Mulai bersihkan kamar, centang seluruh poin pembersihan, lalu perbarui status kamar agar siap dipakai tamu berikutnya.</p>
    </div>
</section>

<section class="ky-stats" aria-label="Ringkasan pembersihan">
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('broom') ?></span><span class="ky-stat-label">Perlu dibersihkan</span></div><strong data-count><?= (int) count($antrean) ?></strong><small>Dalam antrean</small></article>
    <article class="ky-stat is-info ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('clock') ?></span><span class="ky-stat-label">Sedang dibersihkan</span></div><strong data-count><?= (int) $sedang ?></strong><small>Sedang dikerjakan</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Selesai hari ini</span></div><strong data-count><?= (int) $selesaiHariIni ?></strong><small>Kamar sudah bersih</small></article>
    <article class="ky-stat ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('wrench') ?></span><span class="ky-stat-label">Menunggu perbaikan</span></div><strong data-count><?= (int) $menungguPerbaikan ?></strong><small>Belum bisa Tersedia</small></article>
</section>

<section class="ky-panel" aria-labelledby="judulBersih">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulBersih">Antrean Pembersihan</h2><p class="ky-panel-desc">Kamar berstatus Perawatan dan kamar yang baru ditinggalkan tamu.</p></div></div>
    <?= kyTampilFlash($flash) ?>
    <?php if ($pesanError !== ''): ?><div class="ky-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && empty($antrean)): ?>
        <div class="ky-empty"><span class="medal"><?= ikon('broom') ?></span><h3>Semua kamar sudah bersih</h3><p>Tidak ada kamar dalam antrean pembersihan saat ini.</p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="ky-roomgrid">
            <?php foreach ($antrean as $a): ?>
                <?php
                $sedangDibersihkan = $a['status_bersih'] === 'Dikerjakan' && empty($a['selesai_pada']);
                $rusak = (int) $a['kerusakan_terbuka'];
                ?>
                <article class="ky-room <?= $sedangDibersihkan ? '' : ($rusak > 0 ? 'is-warn' : '') ?>">
                    <div class="head">
                        <span class="no"><?= ikon('key') ?><?= e($a['nomor_kamar']) ?></span>
                        <span class="ky-status <?= $sedangDibersihkan ? 'st-prog' : 'st-wait' ?>"><?= $sedangDibersihkan ? 'Sedang dibersihkan' : 'Perlu dibersihkan' ?></span>
                    </div>
                    <div class="meta">
                        <span><b><?= e($a['nama_tipe'] ?? 'Kamar') ?></b> • Lantai <?= e($a['lantai'] ?? '-') ?></span>
                        <small>Status kamar: <?= e(trim((string) $a['status_kamar'])) ?><?= !empty($a['tgl_keluar']) ? ' • tamu keluar ' . e(tgl($a['tgl_keluar'])) : '' ?></small>
                        <?php if ($sedangDibersihkan): ?><small>Dikerjakan <?= e($a['petugas'] ?: '—') ?> sejak <?= e(tglWaktu($a['mulai_pada'])) ?></small><?php endif; ?>
                    </div>
                    <?php if ($rusak > 0): ?><div class="ky-chipbox"><span class="ky-status st-busy"><?= $rusak ?> kerusakan menunggu perbaikan</span></div><?php endif; ?>
                    <div class="foot">
                        <?php if (!$sedangDibersihkan): ?>
                            <form method="POST" action="<?= url('karyawan/bersihkan_kamar') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Mulai membersihkan kamar?" data-hk-message="Status kamar menjadi Perawatan selama dibersihkan." data-hk-confirm-text="Ya, Mulai">
                                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                                <input type="hidden" name="aksi_karyawan" value="mulai_bersih">
                                <input type="hidden" name="id_kamar" value="<?= (int) $a['id_kamar'] ?>">
                                <input type="hidden" name="id_res" value="<?= (int) ($a['id_res'] ?? 0) ?>">
                                <button type="submit" class="ky-btn ky-btn-primary ky-btn-sm"><?= ikon('broom') ?>Mulai membersihkan</button>
                            </form>
                        <?php endif; ?>
                        <button type="button" class="ky-btn ky-btn-sm <?= $sedangDibersihkan ? 'ky-btn-ok' : '' ?>" data-modal-open="mdBersih" data-id_kamar="<?= (int) $a['id_kamar'] ?>" data-id_res="<?= (int) ($a['id_res'] ?? 0) ?>" data-nomor="<?= e($a['nomor_kamar']) ?>" data-rusak="<?= $rusak ?>"><?= ikon('check') ?>Selesaikan</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (!empty($riwayat)): ?>
<section class="ky-panel" aria-labelledby="judulRiwayat">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulRiwayat">Selesai Hari Ini</h2><p class="ky-panel-desc">Kamar yang sudah dibersihkan dan statusnya diperbarui.</p></div></div>
    <div class="ky-table-wrap"><table class="ky-table"><thead><tr><th>Kamar</th><th>Status akhir</th><th>Petugas</th><th>Selesai</th></tr></thead><tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr><td><span class="ky-room-chip"><?= ikon('key') ?><?= e($r['nomor_kamar']) ?></span></td><td><span class="ky-status <?= e(kelasStatusKamar($r['status_akhir'])) ?>"><?= e($r['status_akhir'] ?: '—') ?></span></td><td><?= e($r['petugas'] ?: '—') ?></td><td><?= e(tglWaktu($r['selesai_pada'])) ?></td></tr>
        <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php endif; ?>

<!-- ============ MODAL SELESAI MEMBERSIHKAN ============ -->
<div class="ky-modal-ov" id="mdBersih" role="dialog" aria-modal="true" aria-labelledby="bsJudul">
    <div class="ky-modal">
        <div class="ky-modal-head">
            <small>Membersihkan Kamar</small>
            <h3 id="bsJudul">Kamar <span data-f="nomor"></span></h3>
            <p>Centang poin pembersihan, lalu perbarui status kamar.</p>
            <button type="button" class="ky-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>
        <form method="POST" action="<?= url('karyawan/bersihkan_kamar') ?>" autocomplete="off" data-hk-confirm data-hk-type="confirm" data-hk-title="Selesaikan pembersihan?" data-hk-message="Hasil pembersihan dicatat dan status kamar diperbarui. Pastikan kamar sudah benar-benar siap." data-hk-confirm-text="Ya, Selesai">
            <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
            <input type="hidden" name="aksi_karyawan" value="selesai_bersih">
            <input type="hidden" name="id_kamar" value="" data-v="id_kamar">
            <input type="hidden" name="id_res" value="" data-v="id_res">
            <div class="ky-modal-body">
                <div class="ky-pane active">
                    <h4>Poin pembersihan</h4>
                    <p>Semua poin wajib dicentang.</p>
                    <div class="ky-checklist" data-checklist>
                        <?php foreach (KY_CEK_BERSIH as $kunci => $label): ?>
                            <label class="ky-check"><input type="checkbox" name="cek[<?= e($kunci) ?>]" value="1" required><span><b><?= e($label) ?></b></span></label>
                        <?php endforeach; ?>
                    </div>

                    <h4 style="margin-top:22px">Memperbarui status kamar</h4>
                    <p>Tentukan status akhir kamar setelah dibersihkan.</p>
                    <div class="ky-seg" data-status-akhir>
                        <label><input type="radio" name="status_akhir" value="Tersedia" checked><span><?= ikon('checkc') ?>Tersedia (siap dipakai)</span></label>
                        <label><input type="radio" name="status_akhir" value="Perawatan"><span><?= ikon('wrench') ?>Tetap Perawatan</span></label>
                    </div>
                    <div class="ky-alert warn flat" data-rusak-info style="display:none;margin-top:12px"><?= ikon('alert') ?><span>Kamar ini masih punya kerusakan yang belum diperbaiki, jadi hanya bisa tetap Perawatan.</span></div>

                    <div class="ky-field" style="margin-top:16px">
                        <label class="ky-label" for="bsCatatan">Catatan (opsional)</label>
                        <input class="ky-control" id="bsCatatan" name="catatan" type="text" maxlength="300" placeholder="Misalnya: noda di karpet sudah dibersihkan">
                    </div>
                </div>
            </div>
            <div class="ky-modal-foot">
                <button type="button" class="ky-btn" data-tutup>Batal</button>
                <div class="grp">
                    <button type="button" class="ky-btn" data-check-all><?= ikon('check') ?>Centang semua</button>
                    <button type="submit" class="ky-btn ky-btn-ok"><?= ikon('checkc') ?>Selesai &amp; Perbarui Status</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $this->layoutEnd(['halaman' => 'bersihkan']); ?>
