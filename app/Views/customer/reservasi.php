<?php $this->layout('customer', 'Reservasi Saya', url('customer/reservasi') . '', $hk_ctx); ?>
<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('lobby', 1800)) ?>" alt="Lobi hotel" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-calendar2-check"></i> Perjalananmu di Hotelku</span>
        <h1>Reservasi <em>Saya</em></h1>
        <p>Semua pemesananmu tersimpan rapi di sini: tanggal menginap, tagihan, dan statusnya.</p>
        <div class="hk-hero-cta"><a class="hk-btn hk-btn-gold" href="<?= url('customer/cari_kamar') ?>"><i class="bi bi-plus-lg"></i> Buat reservasi baru</a></div>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" style="padding-top:0;margin-top:-62px;position:relative;z-index:5" aria-label="Ringkasan status reservasi">
        <div class="hk-stats">
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>"><div class="hk-stat-ico"><i class="bi bi-journal-check"></i></div><strong><?= (int) $total_reservasi ?></strong><span>Total reservasi</span></a>
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>?status=menunggu+konfirmasi"><div class="hk-stat-ico"><i class="bi bi-clock-history"></i></div><strong><?= (int) $menunggu_konfirmasi ?></strong><span>Menunggu konfirmasi</span></a>
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>?status=dikonfirmasi"><div class="hk-stat-ico"><i class="bi bi-check-circle"></i></div><strong><?= (int) $dikonfirmasi ?></strong><span>Dikonfirmasi</span></a>
            <a class="hk-stat" href="<?= url('customer/reservasi') ?>?status=selesai"><div class="hk-stat-ico"><i class="bi bi-flag"></i></div><strong><?= (int) $reservasi_selesai ?></strong><span>Reservasi selesai</span></a>
        </div>
    </section>

    <section class="hk-section" aria-labelledby="judulDaftar">
        <?php
        if (function_exists('hk_flash_show')) {
            hk_flash_show();
        }
        ?>
        <div class="hk-sec-head"><div><span class="hk-kicker">Daftar pemesanan</span><h2 id="judulDaftar">Riwayat reservasi</h2><p>Cari berdasarkan nomor reservasi atau tipe kamar, lalu saring menurut status.</p></div></div>

        <form method="GET" action="<?= url('customer/reservasi') ?>" class="hk-filter" role="search">
            <div class="hk-field"><label for="q"><i class="bi bi-search"></i> Cari reservasi</label><input type="search" id="q" name="q" class="form-control" placeholder="Nomor reservasi atau tipe kamar" value="<?= e($kata_kunci) ?>"></div>
            <div class="hk-field"><label for="status"><i class="bi bi-funnel"></i> Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="menunggu konfirmasi" <?= $filter_status === 'menunggu konfirmasi' ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                    <option value="dikonfirmasi" <?= $filter_status === 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                    <option value="check-in" <?= $filter_status === 'check-in' ? 'selected' : '' ?>>Check-in</option>
                    <option value="selesai" <?= $filter_status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="dibatalkan" <?= $filter_status === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                </select></div>
            <button type="submit" class="hk-btn hk-btn-ocean"><i class="bi bi-search"></i> Cari</button>
            <?php if ($kata_kunci !== '' || $filter_status !== ''): ?><a href="<?= url('customer/reservasi') ?>" class="hk-btn hk-btn-line"><i class="bi bi-arrow-counterclockwise"></i> Reset</a><?php else: ?><span></span><?php endif; ?>
        </form>

        <div class="hk-list" aria-live="polite">
        <?php if ($error !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><strong>Data reservasi belum dapat dimuat</strong><?= e($error) ?></div></div>
        <?php elseif (count($reservasi) > 0): ?>
            <?php foreach ($reservasi as $item): $status = statusReservasi($item['status_reservasi']); ?>
            <article class="hk-book">
                <div class="hk-book-img">
                    <img src="<?= e(hk_room_photo($item['nama_tipe'], 600)) ?>" alt="<?= e($item['nama_tipe']) ?>" loading="lazy" onerror="this.style.display='none'">
                    <span class="hk-badge <?= e(hk_badge_class($item['status_reservasi'])) ?>"><i class="bi <?= e($status['icon']) ?>"></i> <?= e($status['label']) ?></span>
                </div>
                <div class="hk-book-body">
                    <div class="hk-book-top"><div><small>TIPE KAMAR</small><h3><?= e($item['nama_tipe']) ?></h3></div><span class="hk-book-id">RSV-<?= e($item['id_reservasi']) ?></span></div>
                    <div class="hk-book-grid">
                        <div><span><i class="bi bi-box-arrow-in-right"></i> Check-in</span><b><?= e(hk_tgl($item['tanggal_checkin'])) ?></b></div>
                        <div><span><i class="bi bi-box-arrow-right"></i> Check-out</span><b><?= e(hk_tgl($item['tanggal_checkout'])) ?></b></div>
                        <div><span><i class="bi bi-moon-stars"></i> Lama menginap</span><b><?= (int) $item['lama_menginap'] ?> malam</b></div>
                    </div>
                    <?php
                        $stLow = strtolower(trim((string) $item['status_reservasi']));
                        $idr = (int) $item['id_reservasi'];
                        $daftarPg = $pengajuanPerReservasi[$idr] ?? [];
                        $adaJadwalMenunggu = false; $adaCoMenunggu = false;
                        foreach ($daftarPg as $pg) {
                            if ($pg['status'] === 'Menunggu') { if ($pg['jenis'] === 'ubah_jadwal') { $adaJadwalMenunggu = true; } else { $adaCoMenunggu = true; } }
                        }
                        $bolehJadwal = $pengajuanSiap && !$adaJadwalMenunggu && in_array($stLow, ['menunggu konfirmasi', 'dikonfirmasi'], true);
                        $bolehCo = $pengajuanSiap && !$adaCoMenunggu && $stLow === 'check-in';
                    ?>
                    <?php foreach (array_slice($daftarPg, 0, 2) as $pg): ?>
                        <div class="hk-alert <?= $pg['status'] === 'Disetujui' ? 'is-ok' : ($pg['status'] === 'Ditolak' ? 'is-bad' : 'is-info') ?>" style="margin:0;padding:10px 14px;font-size:.86rem">
                            <i class="bi <?= $pg['jenis'] === 'ubah_jadwal' ? 'bi-calendar2-range' : 'bi-box-arrow-right' ?>"></i>
                            <div><strong style="display:inline"><?= $pg['jenis'] === 'ubah_jadwal' ? 'Ubah jadwal' : 'Check-out' ?>: <?= e($pg['status']) ?></strong>
                            <?php if ($pg['jenis'] === 'ubah_jadwal'): ?> · <?= e(hk_tgl($pg['checkin_baru'])) ?> → <?= e(hk_tgl($pg['checkout_baru'])) ?><?php endif; ?>
                            <?php if (!empty($pg['catatan_staf'])): ?><br><small><?= e($pg['catatan_staf']) ?></small><?php endif; ?></div>
                        </div>
                    <?php endforeach; ?>
                    <div class="hk-book-foot">
                        <div class="hk-price"><?= e(rupiah($item['total_tagihan'])) ?><small>Total tagihan</small></div>
                        <div class="hk-book-actions">
                            <?php if ($bolehJadwal): ?><button type="button" class="hk-btn hk-btn-gold hk-btn-sm" data-bs-toggle="modal" data-bs-target="#jadwal<?= $idr ?>"><i class="bi bi-calendar2-range"></i> Ubah jadwal</button><?php endif; ?>
                            <?php if ($bolehCo): ?><button type="button" class="hk-btn hk-btn-gold hk-btn-sm" data-bs-toggle="modal" data-bs-target="#co<?= $idr ?>"><i class="bi bi-box-arrow-right"></i> Ajukan check-out</button><?php endif; ?>
                            <?php if (in_array($stLow, ['menunggu konfirmasi', 'dikonfirmasi'], true) && strtotime((string) $item['tanggal_checkin']) > strtotime(date('Y-m-d'))): ?>
                            <form method="post" action="<?= url('customer/reservasi/batal') ?>" class="d-inline" data-hk-confirm data-hk-type="danger" data-hk-title="Batalkan reservasi?" data-hk-message="Reservasi RSV-<?= $idr ?> akan dibatalkan dan tidak dapat diaktifkan kembali. Bila pembayaran sudah terverifikasi, hubungi resepsionis." data-hk-confirm-text="Ya, Batalkan">
                                <input type="hidden" name="csrf_token" value="<?= e($token_pengajuan) ?>"><input type="hidden" name="id_reservasi" value="<?= $idr ?>">
                                <button type="submit" class="hk-btn hk-btn-line hk-btn-sm" style="color:#c0392b"><i class="bi bi-x-circle"></i> Batalkan</button>
                            </form>
                            <?php endif; ?>
                            <a href="<?= url('customer/pembayaran') ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-credit-card"></i> Pembayaran</a>
                            <a href="<?= url('customer/invoice') ?>?id=<?= (int) $item['id_reservasi'] ?>" class="hk-btn hk-btn-ocean hk-btn-sm"><i class="bi bi-receipt"></i> Lihat invoice</a>
                            <a href="<?= url('customer/invoice/unduh') ?>?id=<?= (int) $item['id_reservasi'] ?>" class="hk-btn hk-btn-line hk-btn-sm"><i class="bi bi-download"></i> Unduh PDF</a>
                        </div>
                    </div>
                </div>
            </article>

            <?php if ($bolehJadwal): ?>
            <div class="modal fade" id="jadwal<?= $idr ?>" tabindex="-1" aria-labelledby="jadwalT<?= $idr ?>" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content hk-modal">
                <form method="post" action="<?= url('customer/pengajuan/proses') ?>" class="hk-jadwal" data-hk-confirm data-hk-type="confirm" data-hk-title="Ajukan perubahan jadwal?" data-hk-message="Pengajuan dikirim ke pihak hotel. Ketersediaan kamar dicek dulu sebelum disetujui." data-hk-confirm-text="Ya, Ajukan">
                    <input type="hidden" name="csrf_token" value="<?= e($token_pengajuan) ?>"><input type="hidden" name="id_reservasi" value="<?= $idr ?>"><input type="hidden" name="jenis" value="ubah_jadwal">
                    <div class="modal-header"><div><span class="hk-kicker">RSV-<?= $idr ?></span><h2 id="jadwalT<?= $idr ?>">Ubah jadwal menginap</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                    <div class="modal-body">
                        <p class="text-muted mb-3">Jadwal saat ini: <b><?= e(hk_tgl($item['tanggal_checkin'])) ?> → <?= e(hk_tgl($item['tanggal_checkout'])) ?></b>. Kami cek dulu ketersediaan kamarmu pada tanggal baru.</p>
                        <div class="row g-3">
                            <div class="col-6 hk-field"><label><i class="bi bi-calendar-event"></i> Check-in baru</label><input type="date" class="form-control hk-ci" name="checkin_baru" min="<?= e(date('Y-m-d')) ?>" required></div>
                            <div class="col-6 hk-field"><label><i class="bi bi-calendar-check"></i> Check-out baru</label><input type="date" class="form-control hk-co" name="checkout_baru" min="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>" required></div>
                            <div class="col-12 hk-field"><label><i class="bi bi-chat-text"></i> Catatan (opsional)</label><textarea class="form-control" name="catatan" rows="2" maxlength="500" placeholder="Alasan perubahan jadwal"></textarea></div>
                        </div>
                        <div class="hk-note"><i class="bi bi-info-circle-fill"></i><span>Perubahan berlaku setelah disetujui hotel. Selama menunggu, jadwal lamamu tetap berlaku.</span></div>
                    </div>
                    <div class="modal-footer border-0 pt-0"><button type="button" class="hk-btn hk-btn-line" data-bs-dismiss="modal">Batal</button><button type="submit" class="hk-btn hk-btn-ocean"><i class="bi bi-send"></i> Kirim pengajuan</button></div>
                </form>
            </div></div></div>
            <?php endif; ?>

            <?php if ($bolehCo): ?>
            <div class="modal fade" id="co<?= $idr ?>" tabindex="-1" aria-labelledby="coT<?= $idr ?>" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content hk-modal">
                <form method="post" action="<?= url('customer/pengajuan/proses') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Ajukan check-out?" data-hk-message="Resepsionis akan memeriksa kamar dan biaya tambahan, lalu menyelesaikan check-out-mu." data-hk-confirm-text="Ya, Ajukan">
                    <input type="hidden" name="csrf_token" value="<?= e($token_pengajuan) ?>"><input type="hidden" name="id_reservasi" value="<?= $idr ?>"><input type="hidden" name="jenis" value="check_out">
                    <div class="modal-header"><div><span class="hk-kicker">RSV-<?= $idr ?></span><h2 id="coT<?= $idr ?>">Ajukan check-out</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                    <div class="modal-body">
                        <p class="text-muted">Resepsionis akan memeriksa kamar dan biaya tambahan, lalu menyelesaikan check-out-mu.</p>
                        <div class="hk-field"><label><i class="bi bi-chat-text"></i> Catatan (opsional)</label><textarea class="form-control" name="catatan" rows="2" maxlength="500" placeholder="Misalnya: perkiraan jam keluar"></textarea></div>
                    </div>
                    <div class="modal-footer border-0 pt-0"><button type="button" class="hk-btn hk-btn-line" data-bs-dismiss="modal">Batal</button><button type="submit" class="hk-btn hk-btn-ocean"><i class="bi bi-send"></i> Kirim pengajuan</button></div>
                </form>
            </div></div></div>
            <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="hk-empty"><i class="bi bi-calendar2-x"></i>
            <?php if ($kata_kunci !== '' || $filter_status !== ''): ?><h3>Reservasi tidak ditemukan</h3><p>Tidak ada reservasi yang cocok dengan pencarian atau filter. Coba ubah pilihanmu.</p><a href="<?= url('customer/reservasi') ?>" class="hk-btn hk-btn-line"><i class="bi bi-arrow-counterclockwise"></i> Reset pencarian</a>
            <?php else: ?><h3>Belum ada reservasi</h3><p>Setelah memilih kamar dan tanggal menginap, reservasimu akan tampil di sini.</p><a href="<?= url('customer/cari_kamar') ?>" class="hk-btn hk-btn-ocean"><i class="bi bi-search"></i> Cari kamar</a><?php endif; ?>
            </div>
        <?php endif; ?>
        </div>
        <p class="text-center text-muted small mt-4 mb-0"><i class="bi bi-shield-check"></i> Halaman ini hanya menampilkan reservasi pada akunmu.</p>
    </section>
</div>
<script>
(function () {
    document.querySelectorAll('.hk-jadwal').forEach(function (f) {
        var a = f.querySelector('.hk-ci'), b = f.querySelector('.hk-co');
        if (!a || !b) { return; }
        a.addEventListener('change', function () {
            if (!a.value) { return; }
            var d = new Date(a.value + 'T00:00:00'); d.setDate(d.getDate() + 1);
            var m = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            b.min = m; if (!b.value || b.value < m) { b.value = m; }
        });
    });
})();
</script>

<?php $this->layoutEnd(); ?>
