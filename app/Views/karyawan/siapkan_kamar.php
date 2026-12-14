<?php $this->layout('karyawan', ['judul' => 'Siapkan Kamar', 'aktif' => 'siapkan', 'crumb' => 'Siapkan Kamar']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Menyiapkan Kamar</h1>
        <p>Pastikan setiap kamar rapi, bersih, dan lengkap sebelum tamu tiba. Centang seluruh poin lalu tandai kamar siap.</p>
    </div>
</section>

<section class="ky-stats" aria-label="Ringkasan persiapan">
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('bed') ?></span><span class="ky-stat-label">Perlu disiapkan</span></div><strong data-count><?= (int) $jumlahBelum ?></strong><small>Tamu tiba hari ini atau besok</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Sudah siap</span></div><strong data-count><?= (int) $jumlahSiap ?></strong><small>Siap menyambut tamu</small></article>
</section>

<section class="ky-panel" aria-labelledby="judulSiap">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulSiap">Kamar untuk Tamu yang Akan Tiba</h2><p class="ky-panel-desc">Reservasi berstatus Dikonfirmasi dengan jadwal check-in hari ini, besok, atau terlambat.</p></div></div>
    <div class="ky-tabs" role="navigation" aria-label="Filter persiapan">
        <a class="<?= $tab === 'belum' ? 'active' : '' ?>" href="?tab=belum">Perlu disiapkan <span class="count"><?= (int) $jumlahBelum ?></span></a>
        <a class="<?= $tab === 'siap' ? 'active' : '' ?>" href="?tab=siap">Sudah siap <span class="count"><?= (int) $jumlahSiap ?></span></a>
        <a class="<?= $tab === 'semua' ? 'active' : '' ?>" href="?tab=semua">Semua <span class="count"><?= (int) count($semua) ?></span></a>
    </div>
    <?= kyTampilFlash($flash) ?>
    <?php if ($pesanError !== ''): ?><div class="ky-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && empty($daftar)): ?>
        <div class="ky-empty"><span class="medal"><?= ikon('bed') ?></span><h3><?= $tab === 'belum' ? 'Semua kamar sudah siap' : 'Belum ada data' ?></h3><p><?= $tab === 'belum' ? 'Tidak ada kamar yang menunggu persiapan saat ini.' : 'Data akan muncul setelah ada tamu yang akan tiba.' ?></p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="ky-roomgrid">
            <?php foreach ($daftar as $r): ?>
                <?php
                $siap = !empty($r['siap_pada']);
                $statusKamar = trim((string) $r['status_kamar']);
                $boleh = in_array(strtolower($statusKamar), ['tersedia'], true);
                list($labelTgl, $kelasTgl) = kyLabelKedatangan((string) $r['tanggal_checkin']);
                ?>
                <article class="ky-room <?= $siap ? 'is-done' : (!$boleh ? 'is-warn' : '') ?>">
                    <div class="head">
                        <span class="no"><?= ikon('key') ?><?= e($r['nomor_kamar']) ?></span>
                        <span class="ky-status <?= e($kelasTgl) ?>"><?= e($labelTgl) ?></span>
                    </div>
                    <div class="meta">
                        <span><b><?= e($r['nama_tipe'] ?? 'Kamar') ?></b> • Lantai <?= e($r['lantai'] ?? '-') ?></span>
                        <small>RES-<?= (int) $r['id_reservasi'] ?> • <?= e($r['nama_pelanggan'] ?? 'Tamu') ?></small>
                        <small>Check-in <?= e(tgl($r['tanggal_checkin'])) ?> • keluar <?= e(tgl($r['tanggal_checkout'])) ?></small>
                    </div>
                    <div class="ky-chipbox"><span class="ky-status <?= e(kelasStatusKamar($statusKamar)) ?>">Kamar: <?= e($statusKamar !== '' ? $statusKamar : '—') ?></span></div>
                    <div class="foot">
                        <?php if ($siap): ?>
                            <span class="ky-status st-in">Siap • <?= e($r['siap_oleh'] ?: '—') ?> • <?= e(tglWaktu($r['siap_pada'])) ?></span>
                        <?php elseif ($boleh): ?>
                            <button type="button" class="ky-btn ky-btn-primary ky-btn-sm" data-modal-open="mdSiapkan"
                                data-id_reservasi="<?= (int) $r['id_reservasi'] ?>" data-id_kamar="<?= (int) $r['id_kamar'] ?>"
                                data-nomor="<?= e($r['nomor_kamar']) ?>" data-tamu="<?= e($r['nama_pelanggan'] ?? 'Tamu') ?>" data-masuk="<?= e(tgl($r['tanggal_checkin'])) ?>"><?= ikon('bed') ?>Siapkan kamar</button>
                        <?php else: ?>
                            <a class="ky-btn ky-btn-sm" href="<?= url('karyawan/bersihkan_kamar') ?>"><?= ikon('broom') ?>Bersihkan dahulu</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- ============ MODAL MENYIAPKAN KAMAR ============ -->
<div class="ky-modal-ov" id="mdSiapkan" role="dialog" aria-modal="true" aria-labelledby="siapJudul">
    <div class="ky-modal">
        <div class="ky-modal-head">
            <small>Menyiapkan Kamar</small>
            <h3 id="siapJudul">Kamar <span data-f="nomor"></span></h3>
            <p>Untuk <span data-f="tamu"></span> • check-in <span data-f="masuk"></span></p>
            <button type="button" class="ky-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>
        <form method="POST" action="<?= url('karyawan/siapkan_kamar') ?>?tab=<?= e($tab) ?>" autocomplete="off" data-hk-confirm data-hk-type="confirm" data-hk-title="Tandai kamar siap?" data-hk-message="Kamar ditandai siap untuk tamu pada reservasi ini." data-hk-confirm-text="Ya, Tandai Siap">
            <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
            <input type="hidden" name="aksi_karyawan" value="siapkan">
            <input type="hidden" name="id_reservasi" value="" data-v="id_reservasi">
            <input type="hidden" name="id_kamar" value="" data-v="id_kamar">
            <div class="ky-modal-body">
                <div class="ky-pane active">
                    <h4>Daftar persiapan</h4>
                    <p>Centang setiap poin setelah kamu pastikan sendiri.</p>
                    <div class="ky-checklist" data-checklist>
                        <?php foreach (KY_CEK_SIAPKAN as $kunci => $label): ?>
                            <label class="ky-check"><input type="checkbox" name="cek[<?= e($kunci) ?>]" value="1" required><span><b><?= e($label) ?></b></span></label>
                        <?php endforeach; ?>
                    </div>
                    <div class="ky-field" style="margin-top:16px">
                        <label class="ky-label" for="siapCatatan">Catatan (opsional)</label>
                        <input class="ky-control" id="siapCatatan" name="catatan" type="text" maxlength="300" placeholder="Misalnya: permintaan extra bed atau bantal tambahan">
                    </div>
                </div>
            </div>
            <div class="ky-modal-foot">
                <button type="button" class="ky-btn" data-tutup>Batal</button>
                <div class="grp">
                    <button type="button" class="ky-btn" data-check-all><?= ikon('check') ?>Centang semua</button>
                    <button type="submit" class="ky-btn ky-btn-ok"><?= ikon('checkc') ?>Tandai Kamar Siap</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $this->layoutEnd(['halaman' => 'siapkan']); ?>
