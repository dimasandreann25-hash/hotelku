<?php $this->layout('resepsionis', ['judul' => 'Pelanggan', 'aktif' => 'pelanggan', 'crumb' => 'Pelanggan']); ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Data Pelanggan</h1>
        <p>Temukan kontak tamu dengan cepat dan lihat riwayat reservasinya untuk pelayanan yang lebih personal.</p>
    </div>
</section>

<section class="rs-stats" aria-label="Ringkasan pelanggan">
    <article class="rs-stat rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('people') ?></span><span class="rs-stat-label">Total pelanggan</span></div><strong data-count><?= number_format($totalPelanggan, 0, ',', '.') ?></strong><small>Seluruh pelanggan terdaftar</small></article>
    <article class="rs-stat is-ok rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('sparkles') ?></span><span class="rs-stat-label">Bergabung bulan ini</span></div><strong data-count><?= number_format($pelangganBulanIni, 0, ',', '.') ?></strong><small>Pelanggan baru</small></article>
</section>

<section class="rs-panel" aria-labelledby="listTitle">
    <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="listTitle">Daftar Pelanggan</h2><p class="rs-panel-desc">Cari berdasarkan nama, email, atau nomor telepon.</p></div></div>
    <form class="rs-filters" method="GET" action="<?= url('resepsionis/pelanggan') ?>">
        <div class="rs-field"><label class="rs-label" for="q">Cari pelanggan</label><span class="rs-input-wrap"><?= ikon('search') ?><input class="rs-control" id="q" name="q" type="search" value="<?= e($kataKunci) ?>" placeholder="Nama, email, atau telepon"></span></div>
        <button class="rs-btn rs-btn-primary" type="submit"><?= ikon('search') ?>Cari</button>
        <?php if ($kataKunci !== ''): ?><a class="rs-btn" href="<?= url('resepsionis/pelanggan') ?>">Reset</a><?php endif; ?>
    </form>

    <?php if ($pesanError !== ''): ?><div class="rs-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>
    <?php if ($pesanError === '' && empty($pelanggan)): ?>
        <div class="rs-empty"><span class="medal"><?= ikon('people') ?></span><h3><?= $kataKunci !== '' ? 'Pelanggan tidak ditemukan' : 'Belum ada pelanggan' ?></h3><p><?= $kataKunci !== '' ? 'Coba gunakan kata kunci yang lain.' : 'Data pelanggan akan muncul di halaman ini setelah terdaftar.' ?></p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="rs-table-wrap"><table class="rs-table"><thead><tr><th>ID</th><th>Nama Pelanggan</th><th>Kontak</th><th>Tanggal Bergabung</th><th>Aksi</th></tr></thead><tbody>
            <?php foreach ($pelanggan as $row): ?>
                <?php $nama = trim((string) ($row['nama_pelanggan'] ?? '')); $inisial = strtoupper(substr($nama !== '' ? $nama : 'P', 0, 1)); ?>
                <tr>
                    <td><span class="rs-code">#<?= (int) $row['id_pelanggan'] ?></span></td>
                    <td><span style="display:flex;align-items:center;gap:12px"><span class="rs-avatar" style="width:38px;height:38px"><?= e($inisial) ?></span><span class="rs-guest"><strong><?= e($nama !== '' ? $nama : 'Nama belum tersedia') ?></strong></span></span></td>
                    <td><span class="rs-guest">
                        <?php if (!empty($row['email'])): ?><a class="rs-link" style="font-size:12.5px" href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a><?php else: ?><small>—</small><?php endif; ?>
                        <?php if (!empty($row['no_telepon'])): ?><a class="rs-link" style="font-size:12px;color:var(--muted)" href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $row['no_telepon'])) ?>"><?= e($row['no_telepon']) ?></a><?php endif; ?>
                    </span></td>
                    <td><?= e(tgl($row['tanggal_daftar'] ?? '')) ?></td>
                    <td><a class="rs-btn rs-btn-sm" href="<?= url('resepsionis/reservasi') ?>?q=<?= urlencode($nama) ?>"><?= ikon('calendar') ?>Reservasi</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table></div>
        <div class="rs-panel-foot"><span>Menampilkan <?= number_format(count($pelanggan), 0, ',', '.') ?> dari <?= number_format($totalHasil, 0, ',', '.') ?> pelanggan</span>
            <?php if ($totalHalaman > 1): ?>
                <nav class="rs-pager" aria-label="Halaman pelanggan">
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

<?php $this->layoutEnd(['halaman' => 'pelanggan']); ?>
