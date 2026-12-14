<?php $this->layout('admin', 'Pengajuan Pelanggan', 'Proses permintaan ubah jadwal dan check-out dari pelanggan.', 'bi-arrow-left-right', url('admin/pengajuan') . ''); ?>
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div><h3><?= (int) $statistik['Menunggu'] ?></h3><p>Menunggu diproses</p></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div><h3><?= (int) $statistik['Disetujui'] ?></h3><p>Disetujui</p></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                <div><h3><?= (int) $statistik['Ditolak'] ?></h3><p>Ditolak</p></div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Pengajuan</h5>
                <small class="text-secondary">Menampilkan <?= count($daftar) ?> pengajuan.</small>
            </div>

            <form method="GET" action="<?= url('admin/pengajuan') ?>" class="d-flex gap-2">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="" <?= $filterStatus === '' ? 'selected' : '' ?>>Semua Status</option>
                    <?php foreach ($statusPengajuan as $st): ?>
                        <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Reservasi</th>
                        <th>Pelanggan</th>
                        <th>Pengajuan</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftar)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox text-secondary" style="font-size:38px;"></i>
                            <p class="text-secondary mt-2 mb-0">Tidak ada pengajuan pada filter ini.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar as $pg): ?>
                        <tr>
                            <td>
                                <a href="<?= url('admin/reservasi') ?>?detail=<?= (int) $pg['id_reservasi'] ?>" class="badge text-bg-light text-decoration-none">#<?= (int) $pg['id_reservasi'] ?></a>
                                <div class="small text-secondary mt-1"><?= e($pg['nama_tipe'] ?: '-') ?></div>
                                <div class="small text-secondary"><?= e($pg['status_reservasi']) ?></div>
                            </td>
                            <td><?= e($pg['nama_pelanggan'] ?: '-') ?></td>
                            <td>
                                <?php if ($pg['jenis'] === 'ubah_jadwal'): ?>
                                    <strong><i class="bi bi-calendar2-range me-1"></i>Ubah jadwal</strong>
                                    <div class="small text-secondary">
                                        <?= e(tanggalIndonesia($pg['tanggal_checkin'])) ?> - <?= e(tanggalIndonesia($pg['tanggal_checkout'])) ?><br>
                                        menjadi <strong><?= e(tanggalIndonesia($pg['checkin_baru'])) ?> - <?= e(tanggalIndonesia($pg['checkout_baru'])) ?></strong>
                                    </div>
                                <?php else: ?>
                                    <strong><i class="bi bi-box-arrow-right me-1"></i>Check-out</strong>
                                    <div class="small text-secondary">Jadwal keluar <?= e(tanggalIndonesia($pg['tanggal_checkout'])) ?></div>
                                <?php endif; ?>
                                <div class="small text-secondary"><?= e(tanggalIndonesia($pg['tanggal_pengajuan'])) ?></div>
                            </td>
                            <td>
                                <?php if (!empty($pg['catatan'])): ?><div class="small"><?= e($pg['catatan']) ?></div><?php endif; ?>
                                <?php if (!empty($pg['catatan_staf'])): ?><div class="small text-secondary">Staf: <?= e($pg['catatan_staf']) ?></div><?php endif; ?>
                                <?php if (empty($pg['catatan']) && empty($pg['catatan_staf'])): ?>-<?php endif; ?>
                            </td>
                            <td><span class="status <?= kelasStatusPengajuan($pg['status']) ?>"><?= e($pg['status']) ?></span></td>
                            <td>
                                <?php if ($pg['status'] === 'Menunggu'): ?>
                                    <div class="d-flex flex-column gap-2">
                                        <form method="POST" action="<?= url('admin/pengajuan') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Setujui pengajuan?" data-hk-message="Data reservasi akan diperbarui dan pelanggan akan diberi tahu." data-hk-confirm-text="Ya, Setujui">
                                            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                            <input type="hidden" name="id_pengajuan" value="<?= (int) $pg['id_pengajuan'] ?>">
                                            <input type="hidden" name="aksi" value="setujui">
                                            <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-check-lg me-1"></i> Setujui</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#modalTolak"
                                                data-id="<?= (int) $pg['id_pengajuan'] ?>">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span class="text-secondary small">Sudah diproses</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="alert alert-info small mt-3 mb-0">
            Saat check-out disetujui, sistem membuat biaya layanan dan denda keterlambatan (bila ada).
            Check-out baru selesai setelah semua biaya tambahan lunas dan diverifikasi di menu Biaya Tambahan.
        </div>
    </div>

    <!-- MODAL TOLAK -->
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="<?= url('admin/pengajuan') ?>" data-hk-loading>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tolak Pengajuan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <input type="hidden" name="aksi" value="tolak">
                        <input type="hidden" name="id_pengajuan" id="tolakIdPengajuan">
                        <label for="tolakCatatan" class="form-label">Alasan penolakan</label>
                        <textarea class="form-control" id="tolakCatatan" name="catatan_staf" rows="3" maxlength="300" required placeholder="Alasan ini akan dilihat pelanggan."></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i> Tolak Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<?php $this->layoutEnd(<<<'JS'
<script>
document.getElementById('modalTolak').addEventListener('show.bs.modal', function (event) {
    document.getElementById('tolakIdPengajuan').value = event.relatedTarget.getAttribute('data-id');
});
</script>
JS); ?>
