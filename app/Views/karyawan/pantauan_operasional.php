<?php $this->layout('karyawan', ['judul' => 'Pantauan Kamar', 'aktif' => 'pantauan', 'crumb' => 'Pantauan Kamar']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Pantauan Kamar</h1>
        <p>Lihat kondisi seluruh kamar per lantai secara langsung. Halaman ini hanya untuk memantau.</p>
    </div>
</section>

<section class="ky-stats" aria-label="Ringkasan kamar">
    <article class="ky-stat ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('room') ?></span><span class="ky-stat-label">Total kamar</span></div><strong data-count><?= number_format($statistik['total'], 0, ',', '.') ?></strong><small>Seluruh kamar hotel</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Tersedia</span></div><strong data-count><?= number_format($statistik['tersedia'], 0, ',', '.') ?></strong><small>Siap ditempati</small></article>
    <article class="ky-stat is-info ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('people') ?></span><span class="ky-stat-label">Terisi</span></div><strong data-count><?= number_format($statistik['terisi'], 0, ',', '.') ?></strong><small>Sedang digunakan tamu</small></article>
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('alert') ?></span><span class="ky-stat-label">Perawatan</span></div><strong data-count><?= number_format($statistik['perawatan'], 0, ',', '.') ?></strong><small>Belum dapat dipakai</small></article>
</section>

<?php if (!empty($denah)): ?>
<section class="ky-panel" aria-labelledby="judulDenah">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulDenah">Denah Kamar</h2><p class="ky-panel-desc">Tampilan cepat status kamar per lantai.</p></div>
        <div class="ky-legend" style="display:flex;gap:16px;flex-wrap:wrap"><span><i style="background:#2A9468"></i>Tersedia</span><span><i style="background:#C84E6E"></i>Terisi</span><span><i style="background:#D9B04A"></i>Perawatan</span></div>
    </div>
    <div style="padding:0 24px 26px;display:grid;gap:18px">
        <?php foreach ($denah as $lantai => $daftar): ?>
            <div class="ky-floor"><span class="ky-floor-label">Lantai <?= e($lantai) ?></span>
                <div class="ky-tiles">
                    <?php foreach ($daftar as $d): ?>
                        <span class="ky-tile <?= e(kelasStatusKamar($d['status_kamar'])) ?>" title="<?= e(($d['nama_tipe'] ?? 'Kamar') . ' • ' . trim((string) $d['status_kamar'])) ?>"><?= e($d['nomor_kamar']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="ky-panel" aria-labelledby="listTitle">
    <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="listTitle">Daftar Kamar</h2><p class="ky-panel-desc">Cari nomor kamar, tipe kamar, lantai, atau saring berdasarkan status.</p></div></div>
    <form class="ky-filters" method="GET" action="<?= url('karyawan/pantauan_operasional') ?>">
        <div class="ky-field"><label class="ky-label" for="q">Cari kamar</label><span class="ky-input-wrap"><?= ikon('search') ?><input class="ky-control" id="q" name="q" type="search" value="<?= e($kataKunci) ?>" placeholder="Contoh: 101 atau Deluxe"></span></div>
        <div class="ky-field sm"><label class="ky-label" for="status">Status kamar</label><select class="ky-control" id="status" name="status"><option value="">Semua status</option><?php foreach ($daftarStatus as $pilihanStatus): ?><option value="<?= e($pilihanStatus) ?>" <?= $statusFilter === $pilihanStatus ? 'selected' : '' ?>><?= e($pilihanStatus) ?></option><?php endforeach; ?></select></div>
        <button class="ky-btn ky-btn-primary" type="submit"><?= ikon('search') ?>Terapkan</button>
        <?php if ($kataKunci !== '' || $statusFilter !== ''): ?><a class="ky-btn" href="<?= url('karyawan/pantauan_operasional') ?>">Reset</a><?php endif; ?>
    </form>

    <?php if ($pesanError !== ''): ?><div class="ky-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>
    <?php if ($pesanError === '' && empty($kamar)): ?>
        <div class="ky-empty"><span class="medal"><?= ikon('room') ?></span><h3><?= ($kataKunci !== '' || $statusFilter !== '') ? 'Kamar tidak ditemukan' : 'Belum ada data kamar' ?></h3><p><?= ($kataKunci !== '' || $statusFilter !== '') ? 'Coba ubah kata pencarian atau pilih status yang lain.' : 'Data kamar akan muncul di halaman ini setelah tercatat.' ?></p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="ky-table-wrap"><table class="ky-table"><thead><tr><th>Nomor Kamar</th><th>Tipe Kamar</th><th>Lantai</th><th>Kapasitas</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($kamar as $row): ?>
                <?php $status = trim((string) ($row['status_kamar'] ?? '')); ?>
                <tr>
                    <td><span class="ky-room-chip"><?= ikon('key') ?><?= e($row['nomor_kamar'] ?? '—') ?></span></td>
                    <td><span class="ky-guest"><strong><?= e($row['nama_tipe'] ?? 'Tipe belum tersedia') ?></strong></span></td>
                    <td>Lt. <?= e($row['lantai'] ?? '—') ?></td>
                    <td><?= isset($row['kapasitas']) ? number_format((int) $row['kapasitas'], 0, ',', '.') . ' orang' : '—' ?></td>
                    <td><span class="ky-status <?= e(kelasStatusKamar($status)) ?>"><?= e($status !== '' ? $status : 'Belum ada status') ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table></div>
        <div class="ky-panel-foot"><span>Menampilkan <?= number_format(count($kamar), 0, ',', '.') ?> dari <?= number_format($totalHasil, 0, ',', '.') ?> kamar</span>
            <?php if ($totalHalaman > 1): ?>
                <nav class="ky-pager" aria-label="Halaman kamar">
                    <a class="<?= $halaman <= 1 ? 'disabled' : '' ?>" href="<?= e($urlHalaman(max(1, $halaman - 1))) ?>" aria-label="Halaman sebelumnya"><?= ikon('left') ?></a>
                    <?php for ($nomor = max(1, $halaman - 2); $nomor <= min($totalHalaman, $halaman + 2); $nomor++): ?>
                        <a class="<?= $nomor === $halaman ? 'current' : '' ?>" href="<?= e($urlHalaman($nomor)) ?>" <?= $nomor === $halaman ? 'aria-current="page"' : '' ?>><?= $nomor ?></a>
                    <?php endfor; ?>
                    <a class="<?= $halaman >= $totalHalaman ? 'disabled' : '' ?>" href="<?= e($urlHalaman(min($totalHalaman, $halaman + 1))) ?>" aria-label="Halaman berikutnya"><?= ikon('right') ?></a>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php $this->layoutEnd(['halaman' => 'pantauan']); ?>
