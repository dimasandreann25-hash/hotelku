<?php $this->layout('karyawan', ['judul' => 'Dashboard Karyawan', 'aktif' => 'dashboard', 'crumb' => 'Dashboard']); ?>
<section class="ky-hero" style="min-height:260px">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1><?= e($salam) ?>,<br><?= e($panggilan !== '' ? $panggilan : 'Rekan') ?>!</h1>
        <p><?= $totalTugas > 0 ? 'Ada <b>' . (int) $totalTugas . '</b> tugas yang menunggumu hari ini. Mari kerjakan satu per satu dengan tenang dan teliti.' : 'Semua tugas sudah beres. Terima kasih atas kerja kerasmu hari ini.' ?></p>
        <div class="ky-hero-actions">
            <a class="ky-btn ky-btn-light" href="<?= url('karyawan/bersihkan_kamar') ?>"><?= ikon('broom') ?>Bersihkan kamar</a>
            <a class="ky-btn ky-btn-light" href="<?= url('karyawan/layanan') ?>"><?= ikon('service') ?>Layani tamu</a>
            <a class="ky-btn ky-btn-light" href="<?= url('karyawan/profil') ?>"><?= ikon('user') ?>Profil saya</a>
        </div>
    </div>
</section>

<?php if ($pesanError !== ''): ?><div class="ky-alert err flat" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>
<?= kyTampilFlash($flash, 'flat') ?>

<div class="ky-section-head">
    <div><span class="ky-kicker">Tugas hari ini</span><h2>Pekerjaan Menunggu</h2><p>Pilih pekerjaan untuk langsung memulai.</p></div>
</div>
<section class="ky-tasks" aria-label="Tugas karyawan">
    <a class="ky-taskcard ky-reveal" href="<?= url('karyawan/siapkan_kamar') ?>"><div class="top"><span class="ky-stat-ico"><?= ikon('bed') ?></span><span class="num" data-count><?= (int) $tugas['siapkan'] ?></span></div><h3>Menyiapkan Kamar</h3><p>Siapkan kamar sebelum tamu tiba: linen, amenities, dan fasilitas.</p><span class="go">Mulai menyiapkan<?= ikon('arrow') ?></span></a>
    <a class="ky-taskcard ky-reveal" href="<?= url('karyawan/layanan') ?>"><div class="top"><span class="ky-stat-ico"><?= ikon('service') ?></span><span class="num" data-count><?= (int) $tugas['layanan'] ?></span></div><h3>Melayani Layanan Tambahan</h3><p>Antar makanan, laundry, dan permintaan lain dari tamu yang menginap.</p><span class="go">Lihat antrean<?= ikon('arrow') ?></span></a>
    <a class="ky-taskcard ky-reveal" href="<?= url('karyawan/periksa_kamar') ?>"><div class="top"><span class="ky-stat-ico"><?= ikon('clipboard') ?></span><span class="num" data-count><?= (int) $tugas['periksa'] ?></span></div><h3>Memeriksa Kondisi Kamar</h3><p>Periksa kamar yang akan atau baru ditinggalkan, catat kerusakan dan denda.</p><span class="go">Mulai memeriksa<?= ikon('arrow') ?></span></a>
    <a class="ky-taskcard ky-reveal" href="<?= url('karyawan/bersihkan_kamar') ?>"><div class="top"><span class="ky-stat-ico"><?= ikon('broom') ?></span><span class="num" data-count><?= (int) $tugas['bersihkan'] ?></span></div><h3>Membersihkan Kamar</h3><p>Bersihkan kamar dan perbarui statusnya agar siap dipakai kembali.</p><span class="go">Buka antrean<?= ikon('arrow') ?></span></a>
</section>

<div class="ky-section-head">
    <div><span class="ky-kicker">Ringkasan</span><h2>Kondisi Kamar</h2><p>Gambaran cepat seluruh kamar hotel.</p></div>
</div>
<section class="ky-stats" aria-label="Ringkasan kamar">
    <article class="ky-stat ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('room') ?></span><span class="ky-stat-label">Total kamar</span></div><strong data-count><?= number_format($stat['total'], 0, ',', '.') ?></strong><small>Seluruh kamar hotel</small></article>
    <article class="ky-stat is-ok ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('checkc') ?></span><span class="ky-stat-label">Tersedia</span></div><strong data-count><?= number_format($stat['tersedia'], 0, ',', '.') ?></strong><small>Siap ditempati</small></article>
    <article class="ky-stat is-info ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('people') ?></span><span class="ky-stat-label">Terisi</span></div><strong data-count><?= number_format($stat['terisi'], 0, ',', '.') ?></strong><small>Sedang digunakan tamu</small></article>
    <article class="ky-stat is-warn ky-reveal"><div class="ky-stat-top"><span class="ky-stat-ico"><?= ikon('wrench') ?></span><span class="ky-stat-label">Perawatan</span></div><strong data-count><?= number_format($stat['perawatan'], 0, ',', '.') ?></strong><small><?= (int) $tugas['kerusakan'] ?> kerusakan menunggu perbaikan</small></article>
</section>

<div class="ky-grid-2">
    <section class="ky-panel" aria-labelledby="judulAktivitas">
        <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulAktivitas">Aktivitas Terakhirmu</h2><p class="ky-panel-desc">Pekerjaan yang sudah kamu catat.</p></div></div>
        <?php if (empty($aktivitas)): ?>
            <div class="ky-empty"><span class="medal"><?= ikon('history') ?></span><h3>Belum ada aktivitas</h3><p>Pekerjaan yang kamu selesaikan akan tampil di sini.</p></div>
        <?php else: ?>
            <ul class="ky-timeline">
                <?php foreach ($aktivitas as $a): ?>
                    <li><span class="dot"><?= ikon($ikonAktivitas[$a['jenis']] ?? 'sparkles') ?></span><span><b><?= e($a['judul']) ?></b><small><?= e($a['ket']) ?> • <?= e(tglWaktu($a['waktu'])) ?></small></span></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="ky-panel" aria-labelledby="judulOkupansi">
        <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="judulOkupansi">Okupansi Kamar</h2><p class="ky-panel-desc">Persentase kamar yang sedang terisi.</p></div><a class="ky-link" href="<?= url('karyawan/pantauan_operasional') ?>">Pantauan kamar<?= ikon('arrow') ?></a></div>
        <div class="ky-ring-wrap">
            <div class="ky-ring" style="--p: <?= (int) $okupansi ?>" role="img" aria-label="Okupansi <?= (int) $okupansi ?> persen"><div style="text-align:center"><b><?= (int) $okupansi ?>%</b><small>terisi</small></div></div>
            <div class="ky-legend">
                <span><i style="background:var(--u600)"></i>Terisi: <b><?= (int) $stat['terisi'] ?></b> kamar</span>
                <span><i style="background:var(--u200)"></i>Tersedia: <b><?= (int) $stat['tersedia'] ?></b> kamar</span>
                <span><i style="background:#D9B04A"></i>Perawatan: <b><?= (int) $stat['perawatan'] ?></b> kamar</span>
            </div>
        </div>
        <div style="padding:0 24px 24px"><blockquote class="ky-wisdom"><?= e($petuah[0]) ?><small><?= e($petuah[1]) ?></small></blockquote></div>
    </section>
</div>

<?php $this->layoutEnd(['halaman' => 'dashboard']); ?>
