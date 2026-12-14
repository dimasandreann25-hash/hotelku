<?php $this->layout('resepsionis', ['judul' => 'Invoice', 'aktif' => 'reservasi', 'crumb' => 'Invoice']); ?>
<?php if (!$detail): ?>
    <section class="rs-panel">
        <div class="rs-empty">
            <span class="medal"><?= ikon('receipt') ?></span>
            <h3><?= $pesanError !== '' ? 'Invoice tidak dapat dimuat' : 'Invoice tidak ditemukan' ?></h3>
            <p><?= e($pesanError !== '' ? $pesanError : 'Periksa nomor reservasi atau kembali ke daftar reservasi.') ?></p>
            <p style="margin-top:16px"><a class="rs-btn rs-btn-primary" href="<?= url('resepsionis/reservasi') ?>"><?= ikon('left') ?>Kembali ke reservasi</a></p>
        </div>
    </section>
<?php else: ?>
    <?php
    $status = trim((string) $detail['status_reservasi']);
    $nomorInvoice = 'INV-' . str_pad((string) $idRes, 5, '0', STR_PAD_LEFT);

    $barisKamar = [];
    $totalKamarHitung = 0.0;
    foreach ($detail['kamar'] as $k) {
        $sub = (float) $k['harga_permalam'] * (int) $k['jumlah_malam'];
        $totalKamarHitung += $sub;
        $barisKamar[] = ['nomor' => $k['nomor_kamar'], 'harga' => (float) $k['harga_permalam'], 'malam' => (int) $k['jumlah_malam'], 'sub' => $sub];
    }
    $totalKamar = $detail['invoice']['total_kamar'] > 0 ? $detail['invoice']['total_kamar'] : $totalKamarHitung;

    $layananTagih = [];
    $totalLayananTambahan = 0.0;
    foreach ($detail['layanan'] as $l) {
        if ($l['status_tagihan'] === 'Dibatalkan') {
            continue;
        }
        $layananTagih[] = $l;
        $totalLayananTambahan += (float) $l['subtotal'];
    }

    $totalTagihan = $detail['invoice']['total_tagihan'];
    $terbayar = $detail['terbayar'];
    $sisa = max(0.0, $totalTagihan - $terbayar);

    $biayaLain = $checkout ? (float) $checkout['biaya_lain'] : 0.0;
    $pajak = $checkout ? (float) $checkout['pajak'] : 0.0;
    $biayaService = $checkout ? (float) $checkout['biaya_service'] : 0.0;
    $statusTagih = $checkout ? (string) $checkout['status_tagih'] : '';
    ?>

    <?php if ($baru): ?>
        <div class="rs-alert ok flat rs-no-print" role="status"><?= ikon('checkc') ?><span>Check-out selesai. Invoice di bawah sudah diperbarui dan siap dicetak untuk tamu.</span></div>
    <?php elseif ($flash): ?>
        <?= rsTampilFlash($flash, 'flat rs-no-print') ?>
    <?php endif; ?>

    <div class="rs-hero rs-no-print" style="min-height:140px">
        <div class="rs-hero-copy">
            <span class="rs-eyebrow">Invoice • Hotelku</span>
            <h1><?= e($nomorInvoice) ?></h1>
            <p>Reservasi RES-<?= (int) $idRes ?> atas nama <?= e($detail['nama_pelanggan'] ?? 'tamu') ?>.</p>
            <div class="rs-hero-actions">
                <button type="button" class="rs-btn rs-btn-light" data-cetak><?= ikon('print') ?>Cetak invoice</button>
                <a class="rs-btn rs-btn-light" href="<?= url('resepsionis/reservasi') ?>"><?= ikon('left') ?>Kembali ke reservasi</a>
            </div>
        </div>
    </div>

    <article class="rs-invoice">
        <header class="rs-inv-head">
            <div>
                <h2><?= e(strtoupper($pengaturan['nama_hotel'])) ?></h2>
                <p><?= e($pengaturan['tagline']) ?><?php if ($pengaturan['alamat'] !== ''): ?><br><?= e($pengaturan['alamat']) ?><?php endif; ?><?php if ($pengaturan['telepon'] !== ''): ?><br>Telp. <?= e($pengaturan['telepon']) ?><?php endif; ?></p>
            </div>
            <div class="no"><span class="rs-eyebrow" style="justify-content:flex-end">Invoice</span><b><?= e($nomorInvoice) ?></b><p>Diterbitkan <?= e(date('d-m-Y H:i')) ?> WIB</p></div>
        </header>
        <div class="rs-inv-body">
            <div class="rs-inv-meta">
                <div><span>Tamu</span><b><?= e($detail['nama_pelanggan'] ?? '—') ?></b><small><?= e($detail['email'] ?? '—') ?> • <?= e($detail['no_telepon'] ?? '—') ?></small></div>
                <div><span>Menginap</span><b><?= e(tgl($detail['tanggal_checkin'])) ?> – <?= e(tgl($detail['tanggal_checkout'])) ?></b><small><?= (int) $detail['lama_menginap'] ?> malam</small></div>
                <div><span>Kamar</span><b><?= e($detail['nama_tipe'] ?? '—') ?> • <?= e($detail['nomor_kamar']) ?></b><small>Status reservasi: <?= e($status) ?></small></div>
            </div>

            <table class="rs-bill">
                <tr class="sep"><td colspan="2">Akomodasi</td></tr>
                <?php if ($barisKamar): ?>
                    <?php foreach ($barisKamar as $bk): ?>
                        <tr><td class="item">Kamar <?= e($bk['nomor']) ?><small><?= e(rupiah($bk['harga'])) ?> × <?= (int) $bk['malam'] ?> malam</small></td><td><?= e(rupiah($bk['sub'])) ?></td></tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="item">Kamar</td><td><?= e(rupiah($totalKamar)) ?></td></tr>
                <?php endif; ?>

                <?php
                $layananAwal = max(0.0, $detail['invoice']['total_service'] - $totalLayananTambahan - $biayaLain - $detail['denda_sudah_ditagih']);
                ?>
                <?php if ($layananAwal > 0): ?>
                    <tr class="sep"><td colspan="2">Layanan saat pemesanan</td></tr>
                    <tr><td class="item">Layanan hotel</td><td><?= e(rupiah($layananAwal)) ?></td></tr>
                <?php endif; ?>

                <?php if ($layananTagih): ?>
                    <tr class="sep"><td colspan="2">Layanan tambahan selama menginap</td></tr>
                    <?php foreach ($layananTagih as $l): ?>
                        <tr><td class="item"><?= e($l['nama_service']) ?><small><?= (int) $l['jumlah'] ?> × <?= e(rupiah($l['harga_satuan'])) ?> • <?= e(tglWaktu($l['dicatat_pada'])) ?><?= $l['status_tagihan'] === 'Belum Ditagih' ? ' • belum ditagih' : '' ?></small></td><td><?= e(rupiah($l['subtotal'])) ?></td></tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($detail['denda']): ?>
                    <tr class="sep"><td colspan="2">Denda kerusakan kamar</td></tr>
                    <?php foreach ($detail['denda'] as $dk): ?>
                        <tr><td class="item"><?= e($dk['item']) ?> (<?= e($dk['jenis']) ?>)<small><?= e($dk['deskripsi']) ?><?= $dk['status_tagihan'] === 'Belum Ditagih' ? ' • belum ditagih' : '' ?></small></td><td><?= e(rupiah($dk['denda'])) ?></td></tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($biayaLain > 0): ?>
                    <tr class="sep"><td colspan="2">Biaya lain</td></tr>
                    <tr><td class="item"><?= e($checkout['ket_biaya_lain'] ?: 'Biaya lain') ?></td><td><?= e(rupiah($biayaLain)) ?></td></tr>
                <?php endif; ?>

                <?php if ($pajak > 0 || $biayaService > 0): ?>
                    <tr class="sep"><td colspan="2">Pajak &amp; biaya</td></tr>
                    <?php if ($pajak > 0): ?><tr><td class="item">Pajak atas biaya tambahan</td><td><?= e(rupiah($pajak)) ?></td></tr><?php endif; ?>
                    <?php if ($biayaService > 0): ?><tr><td class="item">Biaya service atas biaya tambahan</td><td><?= e(rupiah($biayaService)) ?></td></tr><?php endif; ?>
                <?php endif; ?>

                <tr class="sub"><td>Dibayar (terverifikasi)</td><td><?= e(rupiah($terbayar)) ?></td></tr>
                <?php if ($statusTagih === 'Ditunda'): ?>
                    <tr class="sub"><td>Biaya tambahan ditagihkan nanti</td><td><?= e(rupiah($checkout['total_tambahan'])) ?></td></tr>
                <?php endif; ?>
            </table>

            <div class="rs-bill-total"><span>Total tagihan</span><strong><?= e(rupiah($totalTagihan)) ?></strong></div>

            <p style="margin:16px 0 0;text-align:center">
                <?php if ($sisa <= 0): ?>
                    <span class="rs-status st-in">Lunas</span>
                <?php else: ?>
                    <span class="rs-status st-wait">Sisa tagihan <?= e(rupiah($sisa)) ?></span>
                <?php endif; ?>
            </p>
            <div class="rs-inv-note">
                <?php if ($checkout): ?>Check-out diproses oleh <?= e($checkout['petugas'] ?: 'resepsionis') ?> pada <?= e(tglWaktu($checkout['waktu'])) ?>. <?php endif; ?>
                Terima kasih telah menginap di <?= e($pengaturan['nama_hotel']) ?>. Kami menantikan kunjungan Anda kembali.
            </div>
        </div>
    </article>
<?php endif; ?>

<?php $this->layoutEnd(['halaman' => 'invoice']); ?>
