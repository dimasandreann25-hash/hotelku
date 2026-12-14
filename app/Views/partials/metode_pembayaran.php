<?php
/**
 * Kartu metode pembayaran bersama.
 * $mode: 'pilih' (radio, dipakai di form bayar) atau 'info' (hanya informasi, mis. di modal).
 * $prefix: awalan id agar tidak bentrok bila partial dipakai dua kali.
 */
use App\Models\MetodePembayaran;

$mode   = $mode ?? 'info';
$prefix = $prefix ?? 'pm';
$daftar = MetodePembayaran::semua();
$qris   = MetodePembayaran::urlQris();
?>
<div class="pm" data-pm-mode="<?= e($mode) ?>">
<?php if ($mode === 'pilih'): ?>
    <div class="pm-grid" role="radiogroup" aria-label="Metode pembayaran">
    <?php foreach ($daftar as $i => $m): ?>
        <label class="pm-choice" style="--pm-c: <?= e($m['warna']) ?>">
            <input type="radio" name="metode_pembayaran" value="<?= e($m['kode']) ?>" required data-pm-radio>
            <span class="pm-choice-box">
                <span class="pm-mark"><?= e($m['singkat']) ?></span>
                <span class="pm-choice-text"><b><?= e($m['nama']) ?></b><small><?= $m['jenis'] === 'bank' ? 'Transfer rekening' : ($m['jenis'] === 'ewallet' ? 'Dompet digital' : 'Scan kode QR') ?></small></span>
                <i class="bi bi-check-circle-fill pm-tick" aria-hidden="true"></i>
            </span>
        </label>
    <?php endforeach; ?>
    </div>
<?php endif; ?>

    <div class="pm-details<?= $mode === 'info' ? ' pm-details-all' : '' ?>">
    <?php if ($mode === 'pilih'): ?>
        <div class="pm-empty" data-pm-empty><i class="bi bi-hand-index-thumb"></i> Pilih metode pembayaran untuk melihat tujuan pembayaran.</div>
    <?php endif; ?>
    <?php foreach ($daftar as $m): ?>
        <section class="pm-detail" data-pm-detail="<?= e($m['kode']) ?>" style="--pm-c: <?= e($m['warna']) ?>"<?= $mode === 'pilih' ? ' hidden' : '' ?>>
            <header class="pm-detail-head">
                <span class="pm-mark"><?= e($m['singkat']) ?></span>
                <div><b><?= e($m['nama']) ?></b><small><?= e($m['catatan']) ?></small></div>
            </header>

        <?php if ($m['jenis'] !== 'qris'): ?>
            <div class="pm-number">
                <span class="pm-number-label"><?= e($m['label']) ?></span>
                <div class="pm-number-row">
                    <code class="pm-number-val" id="<?= e($prefix . '-' . $m['singkat']) ?>"><?= e(MetodePembayaran::format($m['nomor'])) ?></code>
                    <button type="button" class="pm-copy" data-pm-copy="<?= e($m['nomor']) ?>" data-pm-name="<?= e($m['nama']) ?>" aria-label="Salin <?= e(strtolower($m['label'])) ?> <?= e($m['nama']) ?>">
                        <i class="bi bi-clipboard"></i><span>Salin</span>
                    </button>
                </div>
                <div class="pm-owner"><span>Atas nama</span><b><?= e(MetodePembayaran::ATAS_NAMA) ?></b></div>
            </div>
        <?php else: ?>
            <div class="pm-qris">
            <?php if ($qris !== null): ?>
                <button type="button" class="pm-qris-thumb" data-pm-zoom="<?= e($qris) ?>" data-pm-caption="QRIS · <?= e(MetodePembayaran::ATAS_NAMA) ?>" aria-label="Perbesar gambar QRIS">
                    <img src="<?= e($qris) ?>" alt="Kode QRIS <?= e(MetodePembayaran::ATAS_NAMA) ?>" width="1136" height="1600" loading="lazy" decoding="async">
                    <span class="pm-qris-hint"><i class="bi bi-arrows-fullscreen"></i> Ketuk untuk memperbesar</span>
                </button>
            <?php else: ?>
                <div class="pm-qris-missing" role="status">
                    <i class="bi bi-image"></i>
                    <b>Gambar QRIS belum dipasang</b>
                    <span>Petugas perlu meletakkan berkas <code>QRIS.webp</code> atau <code>QRIS.jpeg</code> asli di <code>public/assets/payment/</code>. Sementara itu, gunakan metode lain.</span>
                </div>
            <?php endif; ?>
                <dl class="pm-meta">
                    <div><dt>Atas nama</dt><dd><?= e(MetodePembayaran::ATAS_NAMA) ?></dd></div>
                    <div><dt>NMID</dt><dd><?= e($m['nmid']) ?></dd></div>
                    <div><dt>Kategori</dt><dd><?= e($m['kategori']) ?></dd></div>
                </dl>
            </div>
        <?php endif; ?>

            <p class="pm-note"><i class="bi bi-info-circle"></i> Transfer sesuai total tagihan, simpan bukti, lalu unggah. Status baru <b>Terverifikasi</b> setelah petugas memeriksa pembayaranmu.</p>
        </section>
    <?php endforeach; ?>
    </div>
</div>
