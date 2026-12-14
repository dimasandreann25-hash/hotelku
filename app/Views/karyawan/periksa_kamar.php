<?php $this->layout('karyawan', ['judul' => 'Periksa Kamar', 'aktif' => 'periksa', 'crumb' => 'Periksa Kamar']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Memeriksa Kondisi Kamar</h1>
        <p>Periksa setiap bagian kamar. Jika ada yang rusak atau hilang, catat kerusakannya beserta denda untuk ditagihkan saat check-out.</p>
        <div class="ky-hero-actions"><button type="button" class="ky-btn ky-btn-light" data-modal-open="mdPeriksa" data-manual="1"><?= ikon('plus') ?>Periksa kamar lain</button></div>
    </div>
</section>

<section class="ky-stats" aria-label="Ringkasan pemeriksaan">
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('clipboard') ?></span><span class="ky-stat-label">Perlu diperiksa</span></div><strong data-count><?= (int) $ringkas['belum'] ?></strong><small>Check-out hari ini atau baru ditinggal</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Sudah diperiksa</span></div><strong data-count><?= (int) $ringkas['sudah'] ?></strong><small>Pemeriksaan tercatat</small></article>
    <article class="ky-stat ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('wrench') ?></span><span class="ky-stat-label">Menunggu perbaikan</span></div><strong data-count><?= (int) $ringkas['terbuka'] ?></strong><small>Kerusakan belum selesai</small></article>
    <article class="ky-stat is-info ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('wallet') ?></span><span class="ky-stat-label">Denda belum ditagih</span></div><strong><?= e(rupiah($ringkas['denda'])) ?></strong><small>Ditagihkan resepsionis</small></article>
</section>

<section class="ky-panel" aria-labelledby="judulPeriksa">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulPeriksa"><?= $tab === 'periksa' ? 'Kamar yang Perlu Diperiksa' : 'Kerusakan Tercatat' ?></h2><p class="ky-panel-desc"><?= $tab === 'periksa' ? 'Kamar tamu yang jadwal check-out-nya tiba atau baru saja keluar.' : 'Riwayat kerusakan dan denda yang sudah dicatat.' ?></p></div></div>
    <div class="ky-tabs" role="navigation" aria-label="Filter pemeriksaan">
        <a class="<?= $tab === 'periksa' ? 'active' : '' ?>" href="?tab=periksa">Perlu diperiksa <span class="count"><?= (int) count($daftar) ?></span></a>
        <a class="<?= $tab === 'kerusakan' ? 'active' : '' ?>" href="?tab=kerusakan">Kerusakan &amp; denda <span class="count"><?= (int) count($kerusakanList) ?></span></a>
    </div>
    <?= kyTampilFlash($flash) ?>
    <?php if ($pesanError !== ''): ?><div class="ky-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && $tab === 'periksa'): ?>
        <?php if (empty($daftar)): ?>
            <div class="ky-empty"><span class="medal"><?= ikon('clipboard') ?></span><h3>Tidak ada kamar menunggu</h3><p>Belum ada kamar yang perlu diperiksa. Kamu tetap bisa memeriksa kamar lain secara manual.</p></div>
        <?php else: ?>
            <div class="ky-roomgrid">
                <?php foreach ($daftar as $d): ?>
                    <?php $sudah = !empty($d['diperiksa_pada']); ?>
                    <article class="ky-room <?= $sudah ? ((int) $d['jumlah_kerusakan'] > 0 ? 'is-warn' : 'is-done') : '' ?>">
                        <div class="head"><span class="no"><?= ikon('key') ?><?= e($d['nomor_kamar']) ?></span><span class="ky-status <?= $d['status_reservasi'] === 'Check-in' ? 'st-in' : 'st-done' ?>"><?= $d['status_reservasi'] === 'Check-in' ? 'Menginap' : 'Sudah keluar' ?></span></div>
                        <div class="meta">
                            <span><b><?= e($d['nama_tipe'] ?? 'Kamar') ?></b> • Lantai <?= e($d['lantai'] ?? '-') ?></span>
                            <small>RES-<?= (int) $d['id_reservasi'] ?> • <?= e($d['nama_pelanggan'] ?? 'Tamu') ?></small>
                            <small>Check-out <?= e(tgl($d['tanggal_checkout'])) ?></small>
                        </div>
                        <div class="foot">
                            <?php if ($sudah): ?>
                                <span class="ky-status <?= (int) $d['jumlah_kerusakan'] > 0 ? 'st-wait' : 'st-in' ?>"><?= (int) $d['jumlah_kerusakan'] > 0 ? (int) $d['jumlah_kerusakan'] . ' kerusakan dicatat' : 'Kondisi baik' ?> • <?= e(tglWaktu($d['diperiksa_pada'])) ?></span>
                            <?php else: ?>
                                <button type="button" class="ky-btn ky-btn-primary ky-btn-sm" data-modal-open="mdPeriksa" data-id_kamar="<?= (int) $d['id_kamar'] ?>" data-id_reservasi="<?= (int) $d['id_reservasi'] ?>" data-nomor="<?= e($d['nomor_kamar']) ?>" data-tamu="<?= e('RES-' . $d['id_reservasi'] . ' • ' . ($d['nama_pelanggan'] ?? 'Tamu')) ?>"><?= ikon('clipboard') ?>Periksa kamar</button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php elseif ($pesanError === ''): ?>
        <?php if (empty($kerusakanList)): ?>
            <div class="ky-empty"><span class="medal"><?= ikon('wrench') ?></span><h3>Belum ada kerusakan tercatat</h3><p>Kerusakan yang kamu catat saat memeriksa kamar akan tampil di sini.</p></div>
        <?php else: ?>
            <div class="ky-table-wrap">
                <table class="ky-table">
                    <thead><tr><th>Kamar</th><th>Kerusakan</th><th class="num">Denda</th><th>Tagihan</th><th>Perbaikan</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($kerusakanList as $k): ?>
                        <tr>
                            <td><span class="ky-room-chip"><?= ikon('key') ?><?= e($k['nomor_kamar']) ?></span></td>
                            <td><span class="ky-guest"><strong><?= e($k['item']) ?> • <?= e($k['jenis']) ?></strong><small><?= e($k['deskripsi']) ?> • <?= e($k['petugas'] ?: '—') ?>, <?= e(tglWaktu($k['waktu'])) ?></small></span></td>
                            <td class="num"><strong><?= e(rupiah($k['denda'])) ?></strong><?= $k['id_reservasi'] ? '<div class="ky-hint">RES-' . (int) $k['id_reservasi'] . '</div>' : '' ?></td>
                            <td><span class="ky-status <?= $k['status_tagihan'] === 'Belum Ditagih' ? 'st-wait' : ($k['status_tagihan'] === 'Ditagih' ? 'st-in' : 'st-other') ?>"><?= e($k['status_tagihan']) ?></span></td>
                            <td><span class="ky-status <?= $k['status_perbaikan'] === 'Selesai' ? 'st-in' : 'st-busy' ?>"><?= e($k['status_perbaikan']) ?></span></td>
                            <td>
                                <?php if ($k['status_perbaikan'] === 'Menunggu Perbaikan'): ?>
                                    <form method="POST" action="<?= url('karyawan/periksa_kamar') ?>?tab=kerusakan" data-hk-confirm data-hk-type="confirm" data-hk-title="Tandai sudah diperbaiki?" data-hk-message="Kerusakan dinyatakan selesai diperbaiki. Kamar dapat dibersihkan dan dikembalikan ke status Tersedia." data-hk-confirm-text="Ya, Sudah Diperbaiki">
                                        <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                                        <input type="hidden" name="aksi_karyawan" value="diperbaiki">
                                        <input type="hidden" name="id_kerusakan" value="<?= (int) $k['id_kerusakan'] ?>">
                                        <button type="submit" class="ky-btn ky-btn-sm"><?= ikon('wrench') ?>Sudah diperbaiki</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<!-- ============ MODAL PEMERIKSAAN ============ -->
<div class="ky-modal-ov" id="mdPeriksa" role="dialog" aria-modal="true" aria-labelledby="pkJudul">
    <div class="ky-modal wide">
        <div class="ky-modal-head">
            <small>Memeriksa Kondisi Kamar</small>
            <h3 id="pkJudul">Kamar <span data-f="nomor">—</span></h3>
            <p data-f="tamu">Pemeriksaan manual</p>
            <button type="button" class="ky-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>
        <form method="POST" action="<?= url('karyawan/periksa_kamar') ?>?tab=<?= e($tab) ?>" id="formPeriksa" autocomplete="off" data-hk-confirm data-hk-type="confirm" data-hk-title="Simpan hasil pemeriksaan?" data-hk-message="Hasil pemeriksaan dicatat sebagai laporan. Pastikan semua isian sudah benar." data-hk-confirm-text="Ya, Simpan">
            <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
            <input type="hidden" name="aksi_karyawan" value="periksa">
            <input type="hidden" name="id_kamar" value="" data-v="id_kamar">
            <input type="hidden" name="id_reservasi" value="" data-v="id_reservasi">
            <div class="ky-modal-body">
                <div class="ky-field" data-manual-only style="display:none;margin-bottom:16px">
                    <label class="ky-label" for="pkPilihKamar">Pilih kamar yang diperiksa</label>
                    <select class="ky-control" id="pkPilihKamar">
                        <?php foreach ($semuaKamar as $sk): ?>
                            <option value="<?= (int) $sk['id_kamar'] ?>">Kamar <?= e($sk['nomor_kamar']) ?> • <?= e($sk['nama_tipe'] ?? 'Kamar') ?> • Lt. <?= e($sk['lantai'] ?? '-') ?> (<?= e(trim((string) $sk['status_kamar'])) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ky-pane active">
                    <h4>Kondisi setiap bagian</h4>
                    <p>Pilih Baik, Rusak, atau Hilang. Bagian yang bermasalah akan meminta keterangan dan denda.</p>
                    <div class="ky-inspect">
                        <?php foreach (KY_ITEM_PERIKSA as $kunci => $label): ?>
                            <div class="ky-inspect-item" data-item>
                                <div class="row">
                                    <b><?= e($label) ?></b>
                                    <div class="seg-mini">
                                        <label><input type="radio" name="kondisi[<?= e($kunci) ?>]" value="Baik" checked><span>Baik</span></label>
                                        <label><input type="radio" name="kondisi[<?= e($kunci) ?>]" value="Rusak"><span>Rusak</span></label>
                                        <label><input type="radio" name="kondisi[<?= e($kunci) ?>]" value="Hilang"><span>Hilang</span></label>
                                    </div>
                                </div>
                                <div class="ky-damage">
                                    <div class="ky-damage-title"><?= ikon('wrench') ?>Mencatat kerusakan dan denda</div>
                                    <div class="ky-form-grid">
                                        <div class="ky-field full"><label class="ky-label">Keterangan kerusakan / kehilangan</label><input class="ky-control" type="text" name="desk[<?= e($kunci) ?>]" maxlength="300" placeholder="Jelaskan kondisi yang ditemukan"></div>
                                        <div class="ky-field"><label class="ky-label">Denda (Rp)</label><input class="ky-control" type="number" name="denda[<?= e($kunci) ?>]" min="0" max="50000000" step="1000" value="0" inputmode="numeric"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="ky-field" style="margin-top:16px">
                        <label class="ky-label" for="pkCatatan">Catatan umum (opsional)</label>
                        <input class="ky-control" id="pkCatatan" name="catatan" type="text" maxlength="300" placeholder="Misalnya: ada barang tertinggal milik tamu">
                    </div>
                    <div class="ky-alert warn flat" id="pkPeringatan" style="display:none;margin-top:16px"><?= ikon('alert') ?><span>Ada bagian bermasalah. Kamar akan ditandai Perawatan dan denda yang dicatat akan ditagihkan ke tamu saat check-out.</span></div>
                </div>
            </div>
            <div class="ky-modal-foot">
                <button type="button" class="ky-btn" data-tutup>Batal</button>
                <button type="submit" class="ky-btn ky-btn-primary"><?= ikon('check') ?>Simpan Pemeriksaan</button>
            </div>
        </form>
    </div>
</div>

<?php $this->layoutEnd(['halaman' => 'periksa']); ?>
