<?php $this->layout('resepsionis', ['judul' => 'Perubahan Jadwal', 'aktif' => 'pengajuan', 'crumb' => 'Perubahan Jadwal']); ?>
<?php $kelas = ['Menunggu' => 'st-wait', 'Disetujui' => 'st-ok', 'Ditolak' => 'st-bad', 'Dibatalkan' => 'st-other']; ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Pengajuan Perubahan Jadwal</h1>
        <p>Setujui atau tolak permintaan tamu untuk mengganti tanggal menginap. Ketersediaan kamar dicek otomatis saat Anda menyetujui.</p>
    </div>
</section>
<?= rsTampilFlash($flash) ?>
<section class="rs-stats" aria-label="Ringkasan pengajuan">
    <?php foreach (['Menunggu' => 'calendar', 'Disetujui' => 'check', 'Ditolak' => 'x'] as $nama => $ik): ?>
    <article class="rs-stat<?= $nama === 'Disetujui' ? ' is-ok' : '' ?> rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon($ik) ?></span><span class="rs-stat-label"><?= e($nama) ?></span></div><strong><?= (int) $hitung[$nama] ?></strong></article>
    <?php endforeach; ?>
</section>
<section class="rs-panel">
    <div class="rs-panel-head"><div><h2 class="rs-panel-title">Daftar Pengajuan</h2><p class="rs-panel-desc">Pengajuan check-out diproses lewat menu Reservasi.</p></div></div>
    <form class="rs-filters" method="GET" action="<?= url('resepsionis/pengajuan') ?>">
        <div class="rs-field"><label class="rs-label" for="st">Status</label>
            <select class="rs-control" id="st" name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                <?php foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $o): ?><option value="<?= e($o) ?>"<?= $status === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
            </select></div>
    </form>
    <?php if ($pesanError !== ''): ?><div class="rs-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div>
    <?php elseif (empty($daftar)): ?><div class="rs-empty"><span class="medal"><?= ikon('calendar') ?></span><h3>Tidak ada pengajuan</h3><p>Belum ada pengajuan perubahan jadwal dengan filter ini.</p></div>
    <?php else: ?>
    <div class="rs-table-wrap"><table class="rs-table"><thead><tr><th>Reservasi</th><th>Tamu</th><th>Jadwal lama</th><th>Jadwal baru</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($daftar as $d): $menunggu = $d['status'] === 'Menunggu'; ?>
        <tr>
            <td><span class="rs-code">RES-<?= (int) $d['id_reservasi'] ?></span><br><small><?= e($d['nama_tipe'] ?? '') ?></small></td>
            <td><strong><?= e($d['nama_pelanggan'] ?? '—') ?></strong><?php if (!empty($d['catatan'])): ?><br><small><?= e($d['catatan']) ?></small><?php endif; ?></td>
            <td><?= e(tgl($d['tanggal_checkin'])) ?> – <?= e(tgl($d['tanggal_checkout'])) ?></td>
            <td><strong><?= e(tgl($d['checkin_baru'])) ?> – <?= e(tgl($d['checkout_baru'])) ?></strong></td>
            <td><span class="rs-status <?= e($kelas[$d['status']] ?? 'st-other') ?>"><?= e($d['status']) ?></span><?php if (!empty($d['catatan_staf'])): ?><br><small><?= e($d['catatan_staf']) ?></small><?php endif; ?></td>
            <td><?php if ($menunggu): ?>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <form method="POST" action="<?= url('resepsionis/pengajuan') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Setujui perubahan jadwal?" data-hk-message="Jadwal reservasi akan diganti dan pelanggan diberi tahu." data-hk-confirm-text="Ya, Setujui">
                        <input type="hidden" name="_csrf" value="<?= e(rsToken()) ?>"><input type="hidden" name="id_pengajuan" value="<?= (int) $d['id_pengajuan'] ?>">
                        <button class="rs-btn rs-btn-ok rs-btn-sm" type="submit" name="setujui" value="1"><?= ikon('check') ?>Setujui</button>
                    </form>
                    <button class="rs-btn rs-btn-danger rs-btn-sm" type="button" data-tolak-pg="<?= (int) $d['id_pengajuan'] ?>" data-tolak-nama="RES-<?= (int) $d['id_reservasi'] ?>"><?= ikon('x') ?>Tolak</button>
                </div>
            <?php else: ?><small>Selesai diproses</small><?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>

<div class="rs-modal-ov" id="modalTolakPg" role="dialog" aria-modal="true" aria-labelledby="tpJudul">
    <div class="rs-modal">
        <div class="rs-modal-head"><small>Tolak pengajuan</small><h3 id="tpJudul">Tolak <span id="tpKode"></span></h3><p>Alasan dikirim ke pelanggan.</p>
            <button type="button" class="rs-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button></div>
        <form method="POST" action="<?= url('resepsionis/pengajuan') ?>">
            <input type="hidden" name="_csrf" value="<?= e(rsToken()) ?>"><input type="hidden" name="id_pengajuan" id="tpId" value="">
            <div class="rs-modal-body"><div class="rs-field"><label class="rs-label" for="tpAlasan">Alasan penolakan</label>
                <textarea class="rs-control" id="tpAlasan" name="catatan_staf" rows="4" maxlength="300" required placeholder="Contoh: kamar penuh pada tanggal tersebut"></textarea></div></div>
            <div class="rs-modal-foot"><button type="button" class="rs-btn" data-tutup>Batal</button><button type="submit" name="tolak" value="1" class="rs-btn rs-btn-danger"><?= ikon('x') ?>Tolak pengajuan</button></div>
        </form>
    </div>
</div>
<script>
(function () {
    var m = document.getElementById('modalTolakPg');
    function tutup() { m.classList.remove('open'); document.body.style.overflow = ''; }
    document.querySelectorAll('[data-tolak-pg]').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('tpId').value = b.getAttribute('data-tolak-pg');
            document.getElementById('tpKode').textContent = b.getAttribute('data-tolak-nama');
            m.classList.add('open'); document.body.style.overflow = 'hidden'; document.getElementById('tpAlasan').focus();
        });
    });
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-tutup]')) { tutup(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { tutup(); } });
})();
</script>
<?php $this->layoutEnd(['halaman' => 'pengajuan']); ?>
