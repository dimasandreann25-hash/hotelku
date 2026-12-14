<?php $this->layout('karyawan', ['judul' => 'Profil Saya', 'aktif' => 'profil', 'crumb' => 'Profil Saya']); ?>
<section class="ky-hero">
    <div class="ky-hero-copy">
        <span class="ky-eyebrow">Nusantara • Ruang Karyawan</span>
        <h1>Profil Saya</h1>
        <p>Atur data diri, foto, dan tampilan batik favoritmu. Pilihanmu tersimpan dan dipakai di seluruh halaman karyawan.</p>
    </div>
</section>

<?php if (!$profil['ditemukan']): ?>
    <div class="ky-alert warn flat" role="alert"><?= ikon('alert') ?><span>Akun karyawanmu belum dapat dicocokkan dengan data di database, sehingga profil belum bisa diubah. Hubungi administrator.</span></div>
<?php endif; ?>
<?= kyTampilFlash($flash, 'flat') ?>

<div class="ky-profile-grid">
    <aside class="ky-idcard" aria-label="Kartu profil">
        <div class="ky-avatar-xl ky-avatar <?= empty($profil['avatar']) ? 'emb-' . e($profil['avatar_emblem']) : '' ?>" id="idAvatar" <?= !empty($profil['avatar']) ? 'style="background-image:url(\'' . e($profil['avatar']) . '\')"' : '' ?>><?= empty($profil['avatar']) ? e(strtoupper(substr(trim($profil['nama_panggilan'] !== '' ? $profil['nama_panggilan'] : $namaKaryawan), 0, 1)) ?: 'K') : '' ?></div>
        <h2><?= e($namaKaryawan) ?></h2>
        <p class="role"><?= e($jabatan !== '' ? $jabatan : 'Karyawan') ?></p>
        <?php if ($profil['bio'] !== ''): ?><p class="bio">“<?= e($profil['bio']) ?>”</p><?php endif; ?>
        <dl>
            <div><dt>Nama panggilan</dt><dd><?= e($profil['nama_panggilan'] !== '' ? $profil['nama_panggilan'] : '—') ?></dd></div>
            <div><dt>Email</dt><dd><?= e($profil['email'] !== '' ? $profil['email'] : '—') ?></dd></div>
            <div><dt>Telepon</dt><dd><?= e($profil['no_telepon'] !== '' ? $profil['no_telepon'] : '—') ?></dd></div>
            <div><dt>Shift</dt><dd><?= e($profil['shift_kerja'] !== '' ? $profil['shift_kerja'] : '—') ?></dd></div>
            <div><dt>Bergabung</dt><dd><?= e(tgl($profil['tanggal_masuk'])) ?></dd></div>
            <div><dt>Masa kerja</dt><dd><?= e($masaKerja) ?></dd></div>
        </dl>
        <div class="ky-statline">
            <div><b><?= (int) $stat['kamar'] ?></b><small>Kamar</small></div>
            <div><b><?= (int) $stat['layanan'] ?></b><small>Layanan</small></div>
            <div><b><?= (int) $stat['periksa'] ?></b><small>Periksa</small></div>
        </div>
    </aside>

    <div>
        <!-- ============ DATA DIRI ============ -->
        <section class="ky-panel" id="data" aria-labelledby="jdData">
            <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="jdData">Data Diri</h2><p class="ky-panel-desc">Email dan jabatan hanya dapat diubah oleh administrator.</p></div></div>
            <form method="POST" action="<?= url('karyawan/profil') ?>" class="ky-tabs-pane" autocomplete="off" data-hk-loading data-hk-loading-text="Menyimpan data…">
                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>"><input type="hidden" name="aksi_karyawan" value="data"><input type="hidden" name="bagian" value="data">
                <div class="ky-form-grid">
                    <div class="ky-field"><label class="ky-label" for="pfNama">Nama lengkap</label><input class="ky-control" id="pfNama" name="nama" type="text" maxlength="100" value="<?= e($namaKaryawan) ?>" required></div>
                    <div class="ky-field"><label class="ky-label" for="pfPanggilan">Nama panggilan</label><input class="ky-control" id="pfPanggilan" name="nama_panggilan" type="text" maxlength="60" value="<?= e($profil['nama_panggilan']) ?>" placeholder="Disapa dengan nama ini"></div>
                    <div class="ky-field"><label class="ky-label" for="pfEmail">Email</label><input class="ky-control" id="pfEmail" type="email" value="<?= e($profil['email']) ?>" disabled></div>
                    <div class="ky-field"><label class="ky-label" for="pfJabatan">Jabatan</label><input class="ky-control" id="pfJabatan" type="text" value="<?= e($jabatan) ?>" disabled></div>
                    <div class="ky-field"><label class="ky-label" for="pfTelp">Nomor telepon</label><input class="ky-control" id="pfTelp" name="no_telepon" type="tel" maxlength="20" value="<?= e($profil['no_telepon']) ?>" placeholder="08xxxxxxxxxx"></div>
                    <div class="ky-field"><label class="ky-label" for="pfShift">Shift kerja</label>
                        <select class="ky-control" id="pfShift" name="shift_kerja"><option value="">Belum dipilih</option><?php foreach ($daftarShift as $sh): ?><option value="<?= e($sh) ?>" <?= $profil['shift_kerja'] === $sh ? 'selected' : '' ?>><?= e($sh) ?></option><?php endforeach; ?></select></div>
                    <div class="ky-field full"><label class="ky-label" for="pfBio">Motto atau bio singkat</label><textarea class="ky-control" id="pfBio" name="bio" maxlength="200" placeholder="Contoh: Melayani dengan senyum, bekerja dengan teliti."><?= e($profil['bio']) ?></textarea><span class="ky-hint">Maksimal 200 karakter. Tampil di kartu profilmu.</span></div>
                </div>
                <div><button type="submit" class="ky-btn ky-btn-primary" <?= $profil['ditemukan'] ? '' : 'disabled' ?>><?= ikon('check') ?>Simpan Data Diri</button></div>
            </form>
        </section>

        <!-- ============ TAMPILAN ============ -->
        <section class="ky-panel" id="tampilan" aria-labelledby="jdTampilan">
            <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="jdTampilan">Tampilan &amp; Batik</h2><p class="ky-panel-desc">Pilih warna jingga, motif batik, dan emblem favoritmu. Perubahan langsung terlihat sebagai pratinjau.</p></div></div>
            <form method="POST" action="<?= url('karyawan/profil') ?>" class="ky-tabs-pane" id="formTampilan" data-hk-loading data-hk-loading-text="Menyimpan tampilan…">
                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>"><input type="hidden" name="aksi_karyawan" value="tampilan"><input type="hidden" name="bagian" value="tampilan">
                <div class="ky-sect">
                    <h3>Warna aksen</h3>
                    <div class="ky-swatches">
                        <?php foreach ($daftarAksen as $kunci => $a): ?>
                            <label class="ky-swatch"><input type="radio" name="aksen" value="<?= e($kunci) ?>" <?= $profil['aksen'] === $kunci ? 'checked' : '' ?>><span><i style="background:<?= e($a[1]) ?>"></i><?= e($a[0]) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="ky-sect">
                    <h3>Motif batik</h3>
                    <p>Dipakai pada menu samping dan latar halaman.</p>
                    <div class="ky-motifs">
                        <?php foreach ($daftarMotif as $kunci => $label): ?>
                            <label class="ky-motif"><input type="radio" name="motif" value="<?= e($kunci) ?>" <?= $profil['motif'] === $kunci ? 'checked' : '' ?>><span><i style="background-image:url('<?= asset('assets/karyawan/m-') ?><?= e($kunci) ?>-prev.svg');background-size:<?= $kunci === 'truntum' ? '30px' : '40px' ?>"></i><?= e($label) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="ky-sect">
                    <h3>Emblem avatar</h3>
                    <p>Dipakai bila kamu tidak mengunggah foto.</p>
                    <div class="ky-emblems">
                        <?php foreach ($daftarEmblem as $kunci => $huruf): ?>
                            <label class="ky-emblem" title="<?= e($namaEmblem[$kunci]) ?>"><input type="radio" name="avatar_emblem" value="<?= e($kunci) ?>" <?= $profil['avatar_emblem'] === $kunci ? 'checked' : '' ?>><span class="ky-avatar emb-<?= e($kunci) ?>"><?= e(strtoupper(substr(trim($profil['nama_panggilan'] !== '' ? $profil['nama_panggilan'] : $namaKaryawan), 0, 1)) ?: $huruf) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="ky-sect">
                    <h3>Tema</h3>
                    <div class="ky-seg">
                        <label><input type="radio" name="tema" value="terang" <?= $profil['tema'] === 'terang' ? 'checked' : '' ?>><span><?= ikon('sun') ?>Terang</span></label>
                        <label><input type="radio" name="tema" value="gelap" <?= $profil['tema'] === 'gelap' ? 'checked' : '' ?>><span><?= ikon('moon') ?>Gelap</span></label>
                    </div>
                </div>
                <div><button type="submit" class="ky-btn ky-btn-primary" <?= $profil['ditemukan'] ? '' : 'disabled' ?>><?= ikon('palette') ?>Simpan Tampilan</button></div>
            </form>
        </section>

        <!-- ============ FOTO ============ -->
        <section class="ky-panel" id="foto" aria-labelledby="jdFoto">
            <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="jdFoto">Foto Profil</h2><p class="ky-panel-desc">JPG, PNG, atau WEBP, maksimal 2 MB. Foto dipotong persegi otomatis.</p></div></div>
            <div class="ky-tabs-pane">
                <form method="POST" action="<?= url('karyawan/profil') ?>" enctype="multipart/form-data" class="ky-upload" data-hk-loading data-hk-loading-text="Mengunggah foto…">
                    <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>"><input type="hidden" name="aksi_karyawan" value="avatar"><input type="hidden" name="bagian" value="foto">
                    <?= kyAvatarHtml($profil, '') ?>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" aria-label="Pilih foto profil" required>
                    <button type="submit" class="ky-btn ky-btn-primary" <?= $profil['ditemukan'] ? '' : 'disabled' ?>><?= ikon('camera') ?>Unggah Foto</button>
                </form>
                <?php if (!empty($profil['avatar'])): ?>
                    <form method="POST" action="<?= url('karyawan/profil') ?>" data-hk-delete data-hk-entity="Foto profil" data-hk-name="<?= e($profil['nama']) ?>" data-hk-details="<?= e(json_encode([['Pemilik', $profil['nama']], ['Jabatan', $profil['jabatan']]], JSON_UNESCAPED_UNICODE)) ?>" data-hk-impact="Foto dihapus dari server dan tidak dapat dikembalikan. Avatar kembali memakai emblem pilihanmu.">
                        <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>"><input type="hidden" name="aksi_karyawan" value="hapus_avatar"><input type="hidden" name="bagian" value="foto">
                        <button type="submit" class="ky-btn ky-btn-danger ky-btn-sm"><?= ikon('trash') ?>Hapus foto</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

        <!-- ============ KEAMANAN ============ -->
        <section class="ky-panel" id="keamanan" aria-labelledby="jdKeamanan">
            <div class="ky-panel-head"><div><h2 class="ky-panel-title" id="jdKeamanan">Keamanan Akun</h2><p class="ky-panel-desc">Gunakan password yang kuat dan jangan dibagikan kepada siapa pun.</p></div></div>
            <form method="POST" action="<?= url('karyawan/profil') ?>" class="ky-tabs-pane" autocomplete="off" data-hk-loading data-hk-loading-text="Menyimpan data…">
                <input type="hidden" name="token_aksi" value="<?= e($tokenAksi) ?>"><input type="hidden" name="aksi_karyawan" value="password"><input type="hidden" name="bagian" value="keamanan">
                <div class="ky-form-grid">
                    <div class="ky-field full"><label class="ky-label" for="pwLama">Password lama</label><input class="ky-control" id="pwLama" name="password_lama" type="password" autocomplete="current-password" required></div>
                    <div class="ky-field"><label class="ky-label" for="pwBaru">Password baru</label><input class="ky-control" id="pwBaru" name="password_baru" type="password" minlength="8" autocomplete="new-password" required><span class="ky-hint">Minimal 8 karakter, berisi huruf dan angka.</span></div>
                    <div class="ky-field"><label class="ky-label" for="pwUlang">Ulangi password baru</label><input class="ky-control" id="pwUlang" name="password_ulang" type="password" minlength="8" autocomplete="new-password" required></div>
                </div>
                <div><button type="submit" class="ky-btn ky-btn-primary" <?= $profil['ditemukan'] ? '' : 'disabled' ?>><?= ikon('shield') ?>Ganti Password</button></div>
            </form>
        </section>
    </div>
</div>

<?php $this->layoutEnd(['halaman' => 'profil']); ?>
