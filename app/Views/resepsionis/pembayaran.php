<?php $this->layout('resepsionis', ['judul' => 'Verifikasi Pembayaran', 'aktif' => 'pembayaran', 'crumb' => 'Verifikasi Pembayaran']); ?>
<?php
$kelasStatus = ['Menunggu Verifikasi' => 'st-wait', 'Terverifikasi' => 'st-ok', 'Ditolak' => 'st-bad'];
$urlHal = static function (int $n) use ($status, $q): string {
    return url('resepsionis/pembayaran') . '?' . http_build_query(['status' => $status, 'q' => $q, 'halaman' => $n]);
};
?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Verifikasi Pembayaran</h1>
        <p>Periksa bukti transfer BCA, BRI, DANA, atau QRIS. Pembayaran baru dianggap sah setelah Anda memverifikasinya di sini.</p>
    </div>
</section>

<?= rsTampilFlash($flash) ?>

<section class="rs-stats" aria-label="Ringkasan pembayaran">
    <?php foreach (['Menunggu Verifikasi' => 'wallet', 'Terverifikasi' => 'check', 'Ditolak' => 'x'] as $nama => $ik): ?>
    <article class="rs-stat<?= $nama === 'Terverifikasi' ? ' is-ok' : '' ?> rs-reveal">
        <div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon($ik) ?></span><span class="rs-stat-label"><?= e($nama) ?></span></div>
        <strong><?= number_format((int) ($hitung[$nama] ?? 0), 0, ',', '.') ?></strong>
    </article>
    <?php endforeach; ?>
</section>

<section class="rs-panel" aria-labelledby="payTitle">
    <div class="rs-panel-head"><div><h2 class="rs-panel-title" id="payTitle">Daftar Pembayaran</h2><p class="rs-panel-desc">Yang menunggu verifikasi ditampilkan paling atas.</p></div></div>
    <form class="rs-filters" method="GET" action="<?= url('resepsionis/pembayaran') ?>">
        <div class="rs-field"><label class="rs-label" for="q">Cari</label><span class="rs-input-wrap"><?= ikon('search') ?><input class="rs-control" id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Nama tamu, nomor reservasi, atau metode"></span></div>
        <div class="rs-field"><label class="rs-label" for="st">Status</label>
            <select class="rs-control" id="st" name="status">
                <option value="">Semua status</option>
                <?php foreach (['Menunggu Verifikasi', 'Terverifikasi', 'Ditolak'] as $opt): ?>
                    <option value="<?= e($opt) ?>"<?= $status === $opt ? ' selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select></div>
        <button class="rs-btn rs-btn-primary" type="submit"><?= ikon('search') ?>Terapkan</button>
        <a class="rs-btn" href="<?= url('resepsionis/pembayaran') ?>">Reset</a>
    </form>

    <?php if ($pesanError !== ''): ?><div class="rs-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && empty($baris)): ?>
        <div class="rs-empty"><span class="medal"><?= ikon('wallet') ?></span><h3>Tidak ada pembayaran</h3><p>Belum ada pembayaran dengan filter ini.</p></div>
    <?php elseif ($pesanError === ''): ?>
        <div class="rs-table-wrap"><table class="rs-table"><thead><tr><th>Reservasi</th><th>Tamu</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Bukti</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($baris as $b): ?>
            <?php
            $menunggu = $b['status_pembayaran'] === 'Menunggu Verifikasi';
            $cocok = round((float) $b['total_bayar'], 2) === round((float) ($b['total_tagihan'] ?? 0), 2);
            ?>
            <tr>
                <td><span class="rs-code">RES-<?= (int) $b['id_reservasi'] ?></span><br><small>TRX-<?= (int) $b['id_transaksi'] ?></small></td>
                <td><span class="rs-guest"><strong><?= e($b['nama_pelanggan']) ?></strong><small><?= e(tgl($b['waktu_pembayaran'] ?? '')) ?></small></span></td>
                <td><?= e($b['metode_pembayaran'] ?: '—') ?></td>
                <td><strong><?= e(rupiah($b['total_bayar'])) ?></strong>
                    <?php if (!$cocok): ?><br><small style="color:#b4261e">Tagihan: <?= e(rupiah($b['total_tagihan'] ?? 0)) ?> — tidak cocok</small><?php endif; ?></td>
                <td><span class="rs-status <?= e($kelasStatus[$b['status_pembayaran']] ?? '') ?>"><?= e($b['status_pembayaran']) ?></span>
                    <?php if ($b['status_pembayaran'] === 'Ditolak' && !empty($b['catatan_verifikasi'])): ?><br><small><?= e($b['catatan_verifikasi']) ?></small><?php endif; ?></td>
                <td><?php if (!empty($b['bukti_pembayaran'])): ?><a class="rs-btn rs-btn-sm" href="<?= e(asset($b['bukti_pembayaran'])) ?>" target="_blank" rel="noopener"><?= ikon('eye') ?>Lihat bukti</a><?php else: ?><small>—</small><?php endif; ?></td>
                <td>
                <?php if ($menunggu): ?>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <form method="POST" action="<?= url('resepsionis/pembayaran') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Verifikasi pembayaran?" data-hk-message="Pastikan dana sudah masuk dan nominal sesuai tagihan. Pelanggan akan diberi tahu." data-hk-confirm-text="Ya, Verifikasi">
                            <input type="hidden" name="_csrf" value="<?= e(rsToken()) ?>">
                            <input type="hidden" name="id_transaksi" value="<?= (int) $b['id_transaksi'] ?>">
                            <input type="hidden" name="kembali_status" value="<?= e($status) ?>">
                            <button class="rs-btn rs-btn-ok rs-btn-sm" type="submit" name="verifikasi" value="1"<?= $cocok && !empty($b['bukti_pembayaran']) ? '' : ' disabled title="Nominal/bukti tidak valid"' ?>><?= ikon('check') ?>Verifikasi</button>
                        </form>
                        <button class="rs-btn rs-btn-danger rs-btn-sm" type="button" data-tolak-bayar="<?= (int) $b['id_transaksi'] ?>" data-tolak-nama="RES-<?= (int) $b['id_reservasi'] ?>"><?= ikon('x') ?>Tolak</button>
                    </div>
                <?php else: ?><small>Selesai diproses</small><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <div class="rs-panel-foot"><span>Menampilkan <?= count($baris) ?> dari <?= number_format($total, 0, ',', '.') ?> pembayaran</span>
        <?php if ($totalHalaman > 1): ?>
            <nav class="rs-pager" aria-label="Halaman pembayaran">
                <a class="<?= $halaman <= 1 ? 'disabled' : '' ?>" href="<?= e($urlHal(max(1, $halaman - 1))) ?>" aria-label="Sebelumnya"><?= ikon('left') ?></a>
                <?php for ($n = max(1, $halaman - 2); $n <= min($totalHalaman, $halaman + 2); $n++): ?>
                    <a class="<?= $n === $halaman ? 'current' : '' ?>" href="<?= e($urlHal($n)) ?>"<?= $n === $halaman ? ' aria-current="page"' : '' ?>><?= $n ?></a>
                <?php endfor; ?>
                <a class="<?= $halaman >= $totalHalaman ? 'disabled' : '' ?>" href="<?= e($urlHal(min($totalHalaman, $halaman + 1))) ?>" aria-label="Berikutnya"><?= ikon('right') ?></a>
            </nav>
        <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Modal tolak pembayaran -->
<div class="rs-modal-ov" id="modalTolakBayar" role="dialog" aria-modal="true" aria-labelledby="tbJudul">
    <div class="rs-modal">
        <div class="rs-modal-head"><small>Tolak pembayaran</small><h3 id="tbJudul">Tolak <span id="tbKode"></span></h3><p>Alasan akan dikirim ke pelanggan agar bisa mengunggah ulang bukti.</p>
            <button type="button" class="rs-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button></div>
        <form method="POST" action="<?= url('resepsionis/pembayaran') ?>">
            <input type="hidden" name="_csrf" value="<?= e(rsToken()) ?>">
            <input type="hidden" name="id_transaksi" id="tbId" value="">
            <input type="hidden" name="kembali_status" value="<?= e($status) ?>">
            <div class="rs-modal-body">
                <div class="rs-field"><label class="rs-label" for="tbAlasan">Alasan penolakan</label>
                    <textarea class="rs-control" id="tbAlasan" name="catatan_verifikasi" rows="4" maxlength="300" required placeholder="Contoh: nominal tidak sesuai / bukti tidak terbaca"></textarea></div>
            </div>
            <div class="rs-modal-foot"><button type="button" class="rs-btn" data-tutup>Batal</button>
                <button type="submit" name="tolak" value="1" class="rs-btn rs-btn-danger"><?= ikon('x') ?>Tolak pembayaran</button></div>
        </form>
    </div>
</div>
<script>
(function () {
    var m = document.getElementById('modalTolakBayar');
    function tutup() { m.classList.remove('open'); document.body.style.overflow = ''; }
    document.querySelectorAll('[data-tolak-bayar]').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('tbId').value = b.getAttribute('data-tolak-bayar');
            document.getElementById('tbKode').textContent = b.getAttribute('data-tolak-nama');
            m.classList.add('open'); document.body.style.overflow = 'hidden';
            document.getElementById('tbAlasan').focus();
        });
    });
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-tutup]')) { tutup(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { tutup(); } });
})();
</script>
<?php $this->layoutEnd(['halaman' => 'pembayaran']); ?>
