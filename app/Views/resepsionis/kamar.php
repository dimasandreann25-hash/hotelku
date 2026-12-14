<?php $this->layout('resepsionis', ['judul' => 'Data Kamar', 'aktif' => 'kamar', 'crumb' => 'Data Kamar']); ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Data Kamar</h1>
        <p>Pantau tipe, lantai, dan status ketersediaan kamar hotel secara langsung.</p>
    </div>
</section>

<section class="rs-stats" aria-label="Ringkasan kamar">
    <article class="rs-stat rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('room') ?></span><span class="rs-stat-label">Total kamar</span></div><strong data-count><?= number_format($statistik['total'], 0, ',', '.') ?></strong><small>Seluruh kamar hotel</small></article>
    <article class="rs-stat is-ok rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('checkc') ?></span><span class="rs-stat-label">Tersedia</span></div><strong data-count><?= number_format($statistik['tersedia'], 0, ',', '.') ?></strong><small>Siap ditempati</small></article>
    <article class="rs-stat is-info rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('people') ?></span><span class="rs-stat-label">Terisi</span></div><strong data-count><?= number_format($statistik['terisi'], 0, ',', '.') ?></strong><small>Sedang digunakan tamu</small></article>
    <article class="rs-stat is-warn rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('alert') ?></span><span class="rs-stat-label">Perawatan</span></div><strong data-count><?= number_format($statistik['perawatan'], 0, ',', '.') ?></strong><small>Belum dapat dipakai</small></article>
</section>

<?php if (!empty($denah)): ?>
<section class="rs-panel" aria-labelledby="judulDenah">
    <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulDenah">Denah Kamar</h2><p class="rs-panel-desc">Tampilan cepat status kamar per lantai.</p></div>
        <div class="rs-legend" style="display:flex;gap:16px;flex-wrap:wrap"><span><i style="background:#2A9468"></i>Tersedia</span><span><i style="background:#C84E6E"></i>Terisi</span><span><i style="background:#D9B04A"></i>Perawatan</span></div>
    </div>
    <div style="padding:0 24px 26px;display:grid;gap:18px">
        <?php foreach ($denah as $lantai => $daftar): ?>
            <div class="rs-floor"><span class="rs-floor-label">Lantai <?= e($lantai) ?></span>
                <div class="rs-tiles">
                    <?php foreach ($daftar as $d): ?>
                        <span class="rs-tile <?= e(kelasStatusKamar($d['status_kamar'])) ?>" title="<?= e(($d['nama_tipe'] ?? 'Kamar') . ' • ' . trim((string) $d['status_kamar'])) ?>"><?= e($d['nomor_kamar']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="rs-panel" aria-labelledby="listTitle">
    <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="listTitle">Daftar Kamar</h2><p class="rs-panel-desc">Cari nomor kamar, tipe kamar, lantai, atau saring berdasarkan status.</p></div></div>
    <form class="rs-filters" method="GET" action="<?= url('resepsionis/kamar') ?>">
        <div class="rs-field"><label class="rs-label" for="q">Cari kamar</label><span class="rs-input-wrap"><?= ikon('search') ?><input class="rs-control" id="q" name="q" type="search" value="<?= e($kataKunci) ?>" placeholder="Contoh: 101 atau Deluxe"></span></div>
        <div class="rs-field sm"><label class="rs-label" for="status">Status kamar</label><select class="rs-control" id="status" name="status"><option value="">Semua status</option><?php foreach ($daftarStatus as $pilihanStatus): ?><option value="<?= e($pilihanStatus) ?>" <?= $statusFilter === $pilihanStatus ? 'selected' : '' ?>><?= e($pilihanStatus) ?></option><?php endforeach; ?></select></div>
        <button class="rs-btn rs-btn-primary" type="submit"><?= ikon('search') ?>Terapkan</button>
        <?php if ($kataKunci !== '' || $statusFilter !== ''): ?><a class="rs-btn" href="<?= url('resepsionis/kamar') ?>">Reset</a><?php endif; ?>
    </form>

    <?php if ($pesanError !== ''): ?><div class="rs-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>
    <?php if ($pesanError === '' && empty($kamar)): ?>
        <div class="rs-empty"><span class="medal"><?= ikon('room') ?></span><h3><?= ($kataKunci !== '' || $statusFilter !== '') ? 'Kamar tidak ditemukan' : 'Belum ada data kamar' ?></h3><p><?= ($kataKunci !== '' || $statusFilter !== '') ? 'Coba ubah kata pencarian atau pilih status yang lain.' : 'Data kamar akan muncul di halaman ini setelah tercatat.' ?></p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="rs-table-wrap"><table class="rs-table"><thead><tr><th>Nomor Kamar</th><th>Tipe Kamar</th><th>Lantai</th><th>Kapasitas</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($kamar as $row): ?>
                <?php $status = trim((string) ($row['status_kamar'] ?? '')); ?>
                <tr>
                    <td><span class="rs-room-chip"><?= ikon('key') ?><?= e($row['nomor_kamar'] ?? '—') ?></span></td>
                    <td><span class="rs-guest"><strong><?= e($row['nama_tipe'] ?? 'Tipe belum tersedia') ?></strong></span></td>
                    <td>Lt. <?= e($row['lantai'] ?? '—') ?></td>
                    <td><?= isset($row['kapasitas']) ? number_format((int) $row['kapasitas'], 0, ',', '.') . ' orang' : '—' ?></td>
                    <td><span class="rs-status <?= e(kelasStatusKamar($status)) ?>"><?= e($status !== '' ? $status : 'Belum ada status') ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table></div>
        <div class="rs-panel-foot"><span>Menampilkan <?= number_format(count($kamar), 0, ',', '.') ?> dari <?= number_format($totalHasil, 0, ',', '.') ?> kamar</span>
            <?php if ($totalHalaman > 1): ?>
                <nav class="rs-pager" aria-label="Halaman kamar">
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

<?php $this->layoutEnd(['halaman' => 'kamar']); ?>
