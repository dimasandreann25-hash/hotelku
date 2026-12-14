<?php $this->layout('admin', 'Biaya Tambahan', 'Kelola biaya di luar tagihan reservasi dan verifikasi pembayarannya.', 'bi-receipt', url('admin/biaya_tambahan') . ''); ?>
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-exclamation-circle"></i></div>
                <div><h3><?= (int) $statistik['Belum Dibayar']['jumlah'] ?></h3><p>Belum dibayar (<?= e(rupiah($statistik['Belum Dibayar']['total'])) ?>)</p></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div><h3><?= (int) $statistik['Menunggu Verifikasi']['jumlah'] ?></h3><p>Menunggu verifikasi</p></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div><h3><?= (int) $statistik['Lunas']['jumlah'] ?></h3><p>Lunas (<?= e(rupiah($statistik['Lunas']['total'])) ?>)</p></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                <div><h3><?= (int) $statistik['Ditolak']['jumlah'] ?></h3><p>Ditolak</p></div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Biaya Tambahan</h5>
                <small class="text-secondary">Menampilkan <?= count($daftar) ?> biaya (maksimal 100 terbaru).</small>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <form method="GET" action="<?= url('admin/biaya_tambahan') ?>">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <?php foreach ($statusBiaya as $st): ?>
                            <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <button type="button" class="btn btn-yellow" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Biaya
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Reservasi</th>
                        <th>Biaya</th>
                        <th>Jumlah</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftar)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-receipt text-secondary" style="font-size:38px;"></i>
                            <p class="text-secondary mt-2 mb-0">Belum ada biaya tambahan.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar as $b): ?>
                        <?php $namaBukti = namaBuktiValid($b['bukti_pembayaran']); ?>
                        <tr>
                            <td>
                                <a href="<?= url('admin/reservasi') ?>?detail=<?= (int) $b['id_reservasi'] ?>" class="badge text-bg-light text-decoration-none">#<?= (int) $b['id_reservasi'] ?></a>
                                <div class="small text-secondary mt-1"><?= e($b['nama_pelanggan'] ?: '-') ?></div>
                            </td>
                            <td>
                                <strong><?= e($b['jenis']) ?></strong>
                                <div class="small text-secondary"><?= e($b['keterangan'] ?: '-') ?></div>
                                <div class="small text-secondary">Dibuat <?= e($b['dibuat_oleh']) ?>, <?= e(tanggalIndonesia($b['tanggal_dibuat'])) ?></div>
                            </td>
                            <td><strong><?= e(rupiah($b['jumlah'])) ?></strong></td>
                            <td>
                                <?= e($b['metode_pembayaran'] ?: '-') ?>
                                <?php if ($namaBukti !== null): ?>
                                    <div><a href="<?= asset('uploads/bukti_biaya_tambahan/') ?><?= rawurlencode($namaBukti) ?>" target="_blank" rel="noopener noreferrer" class="small"><i class="bi bi-image me-1"></i>Lihat bukti</a></div>
                                <?php endif; ?>
                                <?php if (!empty($b['catatan_verifikasi'])): ?>
                                    <div class="small text-danger">Ditolak: <?= e($b['catatan_verifikasi']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="status <?= kelasStatusBiaya($b['status']) ?>"><?= e($b['status']) ?></span></td>
                            <td>
                                <div class="d-flex flex-column gap-2">
                                    <?php if ($b['status'] === 'Menunggu Verifikasi'): ?>
                                        <form method="POST" action="<?= url('admin/biaya_tambahan') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Verifikasi pembayaran?" data-hk-message="Pastikan pembayaran biaya tambahan ini sudah diterima sebelum memverifikasi." data-hk-confirm-text="Ya, Verifikasi">
                                            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                            <input type="hidden" name="id_biaya" value="<?= (int) $b['id_biaya'] ?>">
                                            <input type="hidden" name="aksi" value="verifikasi">
                                            <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-check-lg me-1"></i> Verifikasi</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalTolak" data-id="<?= (int) $b['id_biaya'] ?>">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    <?php elseif ($b['status'] !== 'Lunas'): ?>
                                        <form method="POST" action="<?= url('admin/biaya_tambahan') ?>" data-hk-confirm data-hk-type="confirm" data-hk-title="Terima pembayaran tunai?" data-hk-message="Biaya ini akan ditandai lunas karena dibayar tunai dan pelanggan akan diberi tahu." data-hk-confirm-text="Ya, Tandai Lunas">
                                            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                            <input type="hidden" name="id_biaya" value="<?= (int) $b['id_biaya'] ?>">
                                            <input type="hidden" name="aksi" value="tunai">
                                            <button type="submit" class="btn btn-sm btn-outline-success w-100"><i class="bi bi-cash-coin me-1"></i> Terima tunai</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($b['status'] === 'Belum Dibayar'): ?>
                                        <form method="POST" action="<?= url('admin/biaya_tambahan') ?>" data-hk-delete data-hk-entity="Biaya tambahan" data-hk-name="<?= e($b['jenis'] ?? '') ?>" data-hk-details="<?= e(json_encode([['Reservasi', '#' . ($b['id_reservasi'] ?? '-')], ['Jumlah', 'Rp ' . number_format((float) ($b['jumlah'] ?? 0), 0, ',', '.')]], JSON_UNESCAPED_UNICODE)) ?>" data-hk-impact="Hanya biaya yang belum dibayar yang dapat dihapus. Pelanggan tidak lagi melihat tagihan ini.">
                                            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                            <input type="hidden" name="id_biaya" value="<?= (int) $b['id_biaya'] ?>">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-trash me-1"></i> Hapus</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($b['status'] === 'Lunas'): ?>
                                        <span class="text-secondary small">Selesai</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH BIAYA -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="<?= url('admin/biaya_tambahan') ?>" data-hk-loading>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Biaya Tambahan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <input type="hidden" name="aksi" value="tambah">

                        <label for="tbReservasi" class="form-label">Nomor reservasi</label>
                        <input type="number" class="form-control mb-3" id="tbReservasi" name="id_reservasi" min="1" required placeholder="Contoh: 12">

                        <label for="tbJenis" class="form-label">Jenis biaya</label>
                        <select class="form-select mb-3" id="tbJenis" name="jenis" required>
                            <?php foreach ($jenisBiaya as $jb): ?>
                                <option value="<?= e($jb) ?>"><?= e($jb) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label for="tbJumlah" class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control mb-3" id="tbJumlah" name="jumlah" min="1" max="100000000" step="1" required>

                        <label for="tbKeterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="tbKeterangan" name="keterangan" rows="2" maxlength="300" placeholder="Contoh: handuk rusak"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-yellow"><i class="bi bi-save me-1"></i> Simpan Biaya</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL TOLAK PEMBAYARAN -->
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="<?= url('admin/biaya_tambahan') ?>" data-hk-loading>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tolak Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <input type="hidden" name="aksi" value="tolak">
                        <input type="hidden" name="id_biaya" id="tolakIdBiaya">
                        <label for="tolakCatatan" class="form-label">Alasan penolakan</label>
                        <textarea class="form-control" id="tolakCatatan" name="catatan_verifikasi" rows="3" maxlength="300" required placeholder="Contoh: nominal transfer tidak sesuai"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i> Tolak Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<?php $this->layoutEnd(<<<'JS'
<script>
document.getElementById('modalTolak').addEventListener('show.bs.modal', function (event) {
    document.getElementById('tolakIdBiaya').value = event.relatedTarget.getAttribute('data-id');
});
</script>
JS); ?>
