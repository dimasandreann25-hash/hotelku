<?php $this->layout('admin', 'Profil Saya', 'Ubah data profil akun administrator.', 'bi-person-circle', url('admin/profil') . ''); ?>
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="content-card text-center">
                <div class="admin-avatar mx-auto mb-3" style="width:84px;height:84px;font-size:2.4rem;overflow:hidden;">
                    <?php if ($fotoPath !== ''): ?>
                        <img src="<?= url('foto-profil') ?>?v=<?= (int) hk_foto_versi($fotoPath) ?>" alt="Foto profil" style="width:100%;height:100%;object-fit:cover;display:block;">
                    <?php else: ?>
                        <i class="bi bi-person-fill"></i>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-1"><?= e($admin['nama']) ?></h5>
                <p class="text-secondary mb-3"><?= e($admin['jabatan'] ?: 'Administrator') ?></p>

                <form method="POST" action="<?= url('admin/profil') ?>" enctype="multipart/form-data" class="text-start mb-2" data-hk-loading data-hk-loading-text="Mengunggah foto…">
                    <input type="hidden" name="aksi" value="foto_unggah">
                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                    <label for="foto" class="form-label small fw-semibold">Foto profil</label>
                    <input type="file" class="form-control form-control-sm mb-2" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required>
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-camera me-1"></i>Unggah Foto</button>
                    <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                </form>

                <?php if ($fotoPath !== ''): ?>
                    <form
                        method="POST"
                        action="<?= url('admin/profil') ?>"
                        class="mb-3"
                        data-hk-delete
                        data-hk-entity="Foto profil"
                        data-hk-name="<?= e($admin['nama']) ?>"
                        data-hk-details="<?= e(json_encode([['Pemilik', $admin['nama']], ['Jabatan', $admin['jabatan'] ?: 'Administrator']], JSON_UNESCAPED_UNICODE)) ?>"
                        data-hk-impact="Foto dihapus dari server dan tidak dapat dikembalikan. Avatar akan kembali memakai ikon bawaan."
                    >
                        <input type="hidden" name="aksi" value="foto_hapus">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash3 me-1"></i>Hapus Foto</button>
                    </form>
                <?php endif; ?>
                <hr>
                <div class="text-start small">
                    <div class="mb-2"><i class="bi bi-envelope me-2"></i><?= e($admin['email']) ?></div>
                    <div class="mb-2"><i class="bi bi-telephone me-2"></i><?= e($admin['no_telepon'] ?: '-') ?></div>
                    <div><i class="bi bi-calendar-check me-2"></i>Bergabung <?= e(tanggalIndonesia($admin['tanggal_masuk'])) ?></div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="content-card">
                <h5 class="fw-bold mb-1">Data Profil</h5>
                <p class="text-secondary small mb-4">
                    Jabatan dan tanggal masuk hanya dapat diubah melalui menu Data Karyawan.
                    Untuk mengganti password, buka menu <a href="<?= url('admin/pengaturan') ?>">Pengaturan</a>.
                </p>

                <form method="POST" action="<?= url('admin/profil') ?>" autocomplete="off" data-hk-loading>
                    <input type="hidden" name="aksi" value="ubah_profil">
                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" maxlength="100" required value="<?= e($admin['nama']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="100" required value="<?= e($admin['email']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="no_telepon" class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" class="form-control" id="no_telepon" name="no_telepon" maxlength="20" value="<?= e($admin['no_telepon']) ?>">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jabatan</label>
                            <input type="text" class="form-control" value="<?= e($admin['jabatan']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Masuk</label>
                            <input type="text" class="form-control" value="<?= e(tanggalIndonesia($admin['tanggal_masuk'])) ?>" disabled>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>


<?php $this->layoutEnd(); ?>
