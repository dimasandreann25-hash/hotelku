<?php $this->layout('resepsionis', ['judul' => 'Profil Saya', 'aktif' => 'profil', 'crumb' => 'Profil Saya']); ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Profil Saya</h1>
        <p>Lihat data akun Anda dan perbarui foto profil yang tampil di panel resepsionis.</p>
    </div>
</section>

<?= rsTampilFlash($flash) ?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;align-items:start">
    <section class="rs-panel">
        <div class="rs-panel-head">
            <div>
                <h2 class="rs-panel-title">Data Akun</h2>
                <p class="rs-panel-desc">Perubahan data akun dilakukan oleh administrator.</p>
            </div>
        </div>
        <div style="padding:0 24px 26px;text-align:center">
            <span class="rs-avatar" style="width:104px;height:104px;font-size:2.4rem;margin:0 auto 14px">
                <?php if ($fotoPath !== ''): ?>
                    <img src="<?= url('foto-profil') ?>?v=<?= (int) hk_foto_versi($fotoPath) ?>" alt="Foto profil">
                <?php else: ?>
                    <?= e(strtoupper(substr($staf['nama'], 0, 1))) ?>
                <?php endif; ?>
            </span>
            <h3 style="margin:0 0 4px"><?= e($staf['nama']) ?></h3>
            <p style="margin:0 0 16px;opacity:.75"><?= e($staf['jabatan'] ?: 'Resepsionis') ?></p>
            <div style="text-align:left;display:grid;gap:8px;font-size:.92rem">
                <div><?= ikon('idcard') ?> <?= e($staf['email']) ?></div>
                <div><?= ikon('bell') ?> <?= e($staf['no_telepon'] ?: '-') ?></div>
                <div><?= ikon('calendar') ?> Bergabung <?= e(tgl($staf['tanggal_masuk'])) ?></div>
            </div>
        </div>
    </section>

    <section class="rs-panel">
        <div class="rs-panel-head">
            <div>
                <h2 class="rs-panel-title">Foto Profil</h2>
                <p class="rs-panel-desc">JPG, PNG, atau WEBP, maksimal 2 MB. Foto dipotong persegi otomatis.</p>
            </div>
        </div>
        <div style="padding:0 24px 26px">
            <form method="POST" action="<?= url('resepsionis/profil') ?>" enctype="multipart/form-data" data-hk-loading data-hk-loading-text="Mengunggah foto…">
                <input type="hidden" name="aksi_profil" value="foto_unggah">
                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                <label class="rs-label" for="foto">Pilih foto</label>
                <input class="rs-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required>
                <button type="submit" class="rs-btn rs-btn-primary" style="width:100%;margin-top:16px;min-height:48px"><?= ikon('plus') ?>Unggah Foto</button>
            </form>

            <?php if ($fotoPath !== ''): ?>
                <form
                    method="POST"
                    action="<?= url('resepsionis/profil') ?>"
                    style="margin-top:12px"
                    data-hk-delete
                    data-hk-entity="Foto profil"
                    data-hk-name="<?= e($staf['nama']) ?>"
                    data-hk-details="<?= e(json_encode([['Pemilik', $staf['nama']], ['Jabatan', $staf['jabatan'] ?: 'Resepsionis']], JSON_UNESCAPED_UNICODE)) ?>"
                    data-hk-impact="Foto dihapus dari server dan tidak dapat dikembalikan. Avatar akan kembali memakai inisial."
                >
                    <input type="hidden" name="aksi_profil" value="foto_hapus">
                    <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>">
                    <button type="submit" class="rs-btn rs-btn-sm rs-btn-danger" style="width:100%;min-height:44px"><?= ikon('trash') ?>Hapus Foto</button>
                </form>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php $this->layoutEnd(); ?>
