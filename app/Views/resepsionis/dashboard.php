<?php $this->layout('resepsionis', ['judul' => 'Dashboard Resepsionis', 'aktif' => 'dashboard', 'crumb' => 'Dashboard']); ?>
<section class="rs-hero has-photo">
    <div class="rs-photo" aria-hidden="true"></div>
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1><?= e($salam) ?>,<br><?= e($namaDepan !== '' ? $namaDepan : 'Resepsionis') ?>!</h1>
        <p>Hari ini ada <b><?= (int) $stat['masuk_hari_ini'] ?></b> tamu yang dijadwalkan check-in dan <b><?= (int) $stat['keluar_hari_ini'] ?></b> jadwal check-out. Semoga harimu menyenangkan.</p>
        <div class="rs-hero-actions">
            <a class="rs-btn rs-btn-light" href="<?= url('resepsionis/reservasi') ?>?status=Dikonfirmasi&amp;tgl=masuk"><?= ikon('login') ?>Proses check-in</a>
            <a class="rs-btn rs-btn-light" href="<?= url('resepsionis/reservasi') ?>?status=Check-in"><?= ikon('logout') ?>Proses check-out</a>
            <a class="rs-btn rs-btn-light" href="<?= url('resepsionis/layanan') ?>"><?= ikon('service') ?>Catat layanan</a>
        </div>
    </div>
    <div class="rs-hero-date" aria-hidden="true"><span>Hari ini</span><strong><?= e(date('d')) ?></strong><small><?= e($bulanSingkat[(int) date('n')]) ?></small></div>
</section>

<?php if ($pesanError !== ''): ?><div class="rs-alert err flat" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

<div class="rs-section-head">
    <div><span class="rs-kicker">Ringkasan</span><h2>Aktivitas Hotel</h2><p>Gambaran cepat pekerjaan front desk hari ini.</p></div>
</div>
<section class="rs-stats" aria-label="Ringkasan aktivitas">
    <article class="rs-stat is-warn rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('wallet') ?></span><span class="rs-stat-label">Menunggu pembayaran</span></div><strong data-count><?= number_format($stat['menunggu'], 0, ',', '.') ?></strong><small>Belum bisa check-in</small></article>
    <article class="rs-stat is-info rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('login') ?></span><span class="rs-stat-label">Siap check-in</span></div><strong data-count><?= number_format($stat['siap'], 0, ',', '.') ?></strong><small><?= (int) $stat['masuk_hari_ini'] ?> dijadwalkan hari ini</small></article>
    <article class="rs-stat is-ok rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('key') ?></span><span class="rs-stat-label">Tamu menginap</span></div><strong data-count><?= number_format($stat['menginap'], 0, ',', '.') ?></strong><small><?= (int) $stat['keluar_hari_ini'] ?> jadwal check-out</small></article>
    <article class="rs-stat rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('room') ?></span><span class="rs-stat-label">Kamar tersedia</span></div><strong data-count><?= number_format($stat['tersedia'], 0, ',', '.') ?></strong><small>Dari <?= (int) $stat['total_kamar'] ?> kamar</small></article>
</section>

<div class="rs-grid-2">
    <section class="rs-panel" aria-labelledby="judulKedatangan">
        <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulKedatangan">Kedatangan Hari Ini</h2><p class="rs-panel-desc">Tamu yang siap check-in.</p></div><a class="rs-link" href="<?= url('resepsionis/reservasi') ?>?status=Dikonfirmasi&amp;tgl=masuk">Lihat semua<?= ikon('arrow') ?></a></div>
        <?php if (empty($kedatangan)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('login') ?></span><h3>Belum ada kedatangan</h3><p>Tidak ada reservasi dikonfirmasi untuk check-in hari ini.</p></div>
        <?php else: ?>
            <?php foreach ($kedatangan as $k): ?>
                <a class="rs-task" href="<?= url('resepsionis/reservasi') ?>?q=<?= (int) $k['id_reservasi'] ?>" style="text-decoration:none">
                    <span class="ico"><?= ikon('login') ?></span>
                    <span class="txt"><b><?= e($k['nama_pelanggan'] ?? 'Tamu') ?></b><small>RES-<?= (int) $k['id_reservasi'] ?> • <?= e($k['nama_tipe'] ?? '—') ?> • Kamar <?= e($k['nomor_kamar']) ?></small></span>
                    <span class="rs-status st-ok">Siap</span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section class="rs-panel" aria-labelledby="judulKeberangkatan">
        <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulKeberangkatan">Jadwal Check-out</h2><p class="rs-panel-desc">Tamu menginap yang jadwal keluarnya hari ini atau terlewat.</p></div><a class="rs-link" href="<?= url('resepsionis/reservasi') ?>?status=Check-in">Lihat semua<?= ikon('arrow') ?></a></div>
        <?php if (empty($keberangkatan)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('logout') ?></span><h3>Belum ada jadwal check-out</h3><p>Tidak ada tamu yang perlu check-out saat ini.</p></div>
        <?php else: ?>
            <?php foreach ($keberangkatan as $k): ?>
                <a class="rs-task" href="<?= url('resepsionis/reservasi') ?>?q=<?= (int) $k['id_reservasi'] ?>" style="text-decoration:none">
                    <span class="ico"><?= ikon('logout') ?></span>
                    <span class="txt"><b><?= e($k['nama_pelanggan'] ?? 'Tamu') ?></b><small>RES-<?= (int) $k['id_reservasi'] ?> • Kamar <?= e($k['nomor_kamar']) ?> • keluar <?= e(tgl($k['tanggal_checkout'])) ?></small></span>
                    <span class="rs-status st-in">Menginap</span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<div class="rs-grid-2">
    <section class="rs-panel" aria-labelledby="judulOkupansi">
        <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulOkupansi">Okupansi Kamar</h2><p class="rs-panel-desc">Persentase kamar yang sedang terisi.</p></div><a class="rs-link" href="<?= url('resepsionis/kamar') ?>">Data kamar<?= ikon('arrow') ?></a></div>
        <div class="rs-ring-wrap">
            <div class="rs-ring" style="--p: <?= (int) $okupansi ?>" role="img" aria-label="Okupansi <?= (int) $okupansi ?> persen"><div style="text-align:center"><b><?= (int) $okupansi ?>%</b><small>terisi</small></div></div>
            <div class="rs-legend">
                <span><i style="background:var(--u600)"></i>Terisi: <b><?= (int) $stat['terisi'] ?></b> kamar</span>
                <span><i style="background:var(--u200)"></i>Tersedia: <b><?= (int) $stat['tersedia'] ?></b> kamar</span>
                <span><i style="background:#D9B04A"></i>Perawatan / lainnya: <b><?= (int) $stat['perawatan'] ?></b> kamar</span>
            </div>
        </div>
    </section>

    <section class="rs-panel" aria-labelledby="judulTerbaru">
        <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="judulTerbaru">Reservasi Terbaru</h2><p class="rs-panel-desc">Lima reservasi terakhir yang tercatat.</p></div><a class="rs-link" href="<?= url('resepsionis/reservasi') ?>">Lihat semua<?= ikon('arrow') ?></a></div>
        <?php if (empty($terbaru)): ?>
            <div class="rs-empty"><span class="medal"><?= ikon('calendar') ?></span><h3>Belum ada reservasi</h3><p>Reservasi baru akan tampil di sini.</p></div>
        <?php else: ?>
            <?php foreach ($terbaru as $t): ?>
                <?php $stt = trim((string) $t['status_reservasi']); ?>
                <a class="rs-task" href="<?= url('resepsionis/reservasi') ?>?q=<?= (int) $t['id_reservasi'] ?>" style="text-decoration:none">
                    <span class="ico"><?= ikon('calendar') ?></span>
                    <span class="txt"><b><?= e($t['nama_pelanggan'] ?? 'Tamu') ?></b><small>RES-<?= (int) $t['id_reservasi'] ?> • <?= e($t['nama_tipe'] ?? '—') ?> • <?= e(tgl($t['tanggal_checkin'])) ?></small></span>
                    <span class="rs-status <?= e(kelasStatusReservasi($stt)) ?>"><?= e($stt !== '' ? $stt : '—') ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<?php $this->layoutEnd(['halaman' => 'dashboard']); ?>
