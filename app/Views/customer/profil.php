<?php $this->layout('customer', 'Profil Saya', url('customer/profil') . '', $hk_ctx); ?>
<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('lobby', 1800)) ?>" alt="Lobi Hotelku" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-person-circle"></i> Ruang pribadimu di Hotelku</span>
        <h1>Profil <em>Saya</em></h1>
        <p>Kelola informasi akunmu agar setiap perjalanan bersama Hotelku terasa lebih mudah.</p>
    </div>
</section>

<div class="hk-container">
    <section class="hk-section" style="padding-top:0;margin-top:-48px;position:relative;z-index:5">
        <?= hk_flash_render($pesan, $jenis_pesan) ?>

        <div class="hk-profile-layout">
            <aside class="hk-profile-side">
                <section class="hk-profile-card hk-profile-identity">
                    <div class="hk-profile-cover"><span class="hk-eyebrow"><i class="bi bi-stars"></i> Hotelku Member</span></div>
                    <div class="hk-profile-avatar-wrap">
                        <?php if ($path_foto !== ''): ?>
                            <img src="<?= e($path_foto) ?>" alt="Foto profil <?= e($nama) ?>" class="hk-profile-avatar">
                        <?php else: ?>
                            <span class="hk-profile-avatar hk-profile-avatar-initial" aria-label="Inisial <?= e($nama) ?>"><?= e($inisial) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="hk-profile-identity-copy">
                        <h2><?= e($nama) ?></h2>
                        <p><?= e($pelanggan['email'] ?? '') ?></p>
                        <span class="hk-pill"><i class="bi bi-patch-check-fill"></i> Akun pelanggan</span>
                    </div>
                    <div class="hk-profile-divider"></div>
                    <h3><i class="bi bi-camera"></i> Foto profil</h3>
                    <p class="hk-profile-hint">Gunakan foto yang jelas agar profilmu mudah dikenali.</p>
                    <form action="<?= url('customer/profil/foto') ?>" method="post" enctype="multipart/form-data" class="hk-profile-upload" data-hk-loading data-hk-loading-text="Mengunggah foto…">
                        <input type="hidden" name="csrf_token" value="<?= e(hk_csrf()) ?>">
                        <label class="hk-field"><span>Foto baru</span><input type="file" name="foto_profil" class="form-control" accept=".jpg,.jpeg,.png,.webp" required></label>
                        <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        <button type="submit" class="hk-btn hk-btn-ocean"><i class="bi bi-upload"></i> Ganti foto</button>
                    </form>
                </section>
                <section class="hk-profile-card hk-profile-account">
                    <h3><i class="bi bi-person-vcard"></i> Informasi akun</h3>
                    <div class="hk-profile-info"><span>ID Pelanggan</span><strong><?= (int) $pelanggan['id_pelanggan'] ?></strong></div>
                    <div class="hk-profile-info"><span>Tanggal bergabung</span><strong><?= e($tanggal_daftar) ?></strong></div>
                </section>
            </aside>

            <div class="hk-profile-main">
                <section class="hk-profile-card">
                    <div class="hk-sec-head hk-profile-heading">
                        <div><span class="hk-kicker">Data akun</span><h2>Informasi pribadi</h2><p>Perbarui nama, nomor telepon, atau alamat yang terhubung dengan akunmu.</p></div>
                        <button type="button" id="tombolEdit" class="hk-btn hk-btn-line hk-btn-sm" onclick="aktifkanEdit()"><i class="bi bi-pencil-square"></i> Edit profil</button>
                    </div>
                    <form method="post" action="<?= url('customer/profil') ?>" class="hk-profile-form" data-hk-loading data-hk-loading-text="Menyimpan profil…">
                        <input type="hidden" name="csrf_token" value="<?= e(hk_csrf()) ?>">
                        <div class="hk-field"><label for="nama_pelanggan">Nama lengkap <span class="text-danger">*</span></label><input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" value="<?= e($pelanggan['nama_pelanggan'] ?? '') ?>" maxlength="150" autocomplete="name" required disabled><small>Nama yang digunakan pada akun Hotelku.</small></div>
                        <div class="hk-field"><label for="email">Alamat email</label><input type="email" id="email" class="form-control" value="<?= e($pelanggan['email'] ?? '') ?>" autocomplete="email" disabled><small>Email hanya ditampilkan sebagai informasi akun.</small></div>
                        <div class="hk-field"><label for="no_telepon">Nomor telepon</label><input type="tel" name="no_telepon" id="no_telepon" class="form-control" value="<?= e($pelanggan['no_telepon'] ?? '') ?>" maxlength="25" autocomplete="tel" disabled><small>Nomor ini membantu hotel menghubungimu terkait reservasi.</small></div>
                        <div class="hk-field"><label for="alamat">Alamat</label><textarea name="alamat" id="alamat" class="form-control" rows="4" autocomplete="street-address" disabled><?= e($pelanggan['alamat'] ?? '') ?></textarea></div>
                        <div id="tombolSimpan" class="hk-profile-actions" hidden><button type="submit" name="simpan_profil" value="1" class="hk-btn hk-btn-gold"><i class="bi bi-check2-circle"></i> Simpan perubahan</button><button type="button" class="hk-btn hk-btn-line" onclick="batalEdit()">Batal</button></div>
                    </form>
                </section>
                <div class="hk-note"><i class="bi bi-shield-check"></i><span><strong>Tips keamanan:</strong> Pastikan nomor telepon dan alamat sudah benar agar memudahkan proses reservasi.</span></div>
            </div>
        </div>
    </section>
</div>

<style>
.hk-profile-layout{display:grid;grid-template-columns:minmax(260px,.78fr) minmax(0,1.5fr);gap:22px;align-items:start}
.hk-profile-side,.hk-profile-main{display:grid;gap:18px;min-width:0}
.hk-profile-card{background:var(--hk-white);border-radius:var(--hk-radius);padding:24px;box-shadow:var(--hk-shadow-sm)}
.hk-profile-identity{text-align:center;padding-top:0;overflow:hidden}
.hk-profile-cover{min-height:105px;margin:0 -24px;background:linear-gradient(135deg,var(--hk-ocean),var(--hk-ink));display:flex;align-items:center;justify-content:center}
.hk-profile-cover .hk-eyebrow{color:var(--hk-gold-2)}
.hk-profile-avatar-wrap{margin:-48px auto 12px;position:relative;width:100px;height:100px}
.hk-profile-avatar{width:100px;height:100px;border-radius:50%;object-fit:cover;border:5px solid #fff;box-shadow:var(--hk-shadow-sm);display:grid;place-items:center}
.hk-profile-avatar-initial{background:var(--hk-ocean-soft);color:var(--hk-ocean);font-size:2.3rem;font-weight:800}
.hk-profile-identity-copy h2{font-family:var(--hk-serif);font-size:1.35rem;margin:0 0 4px}
.hk-profile-identity-copy p,.hk-profile-hint{color:var(--hk-muted);font-size:.88rem;overflow-wrap:anywhere;margin:0 0 12px}
.hk-profile-identity .hk-pill{margin:auto}
.hk-profile-divider{border-top:1px dashed var(--hk-line);margin:22px 0}
.hk-profile-card h3{font-size:1rem;font-weight:700;margin:0 0 10px;display:flex;gap:8px;align-items:center}
.hk-profile-card h3 i{color:var(--hk-ocean)}
.hk-profile-upload{display:grid;gap:10px;text-align:left}
.hk-profile-upload small,.hk-profile-form .hk-field small{color:var(--hk-muted);font-size:.78rem}
.hk-profile-account h3{margin-bottom:14px}
.hk-profile-info{display:flex;justify-content:space-between;gap:14px;padding:11px 0;border-top:1px solid var(--hk-line);font-size:.88rem}
.hk-profile-info span{color:var(--hk-muted)}
.hk-profile-heading{align-items:center;margin-bottom:24px}
.hk-profile-heading h2{font-family:var(--hk-serif)}
.hk-profile-form{display:grid;gap:18px}
.hk-profile-form .hk-field .form-control:disabled{opacity:1;background:var(--hk-paper);color:var(--hk-ink-2)}
.hk-profile-actions{display:flex;gap:10px;flex-wrap:wrap;padding-top:4px}
.hk-profile-actions:not([hidden]){display:flex}
@media(max-width:800px){.hk-profile-layout{grid-template-columns:1fr}.hk-profile-side{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.hk-profile-side{grid-template-columns:1fr}.hk-profile-card{padding:20px}.hk-profile-cover{margin-left:-20px;margin-right:-20px}.hk-profile-heading{align-items:flex-start}}
</style>
<script>
(() => {
    const fields = ['nama_pelanggan', 'no_telepon', 'alamat'].map(id => document.getElementById(id));
    const editButton = document.getElementById('tombolEdit');
    const saveActions = document.getElementById('tombolSimpan');
    window.aktifkanEdit = function () {
        fields.forEach(field => { if (field) field.disabled = false; });
        if (editButton) editButton.hidden = true;
        if (saveActions) saveActions.hidden = false;
        document.getElementById('nama_pelanggan')?.focus();
    };
    window.batalEdit = function () { window.location.href = '<?= url('customer/profil') ?>'; };
})();
</script>

<?php $this->layoutEnd(); ?>
