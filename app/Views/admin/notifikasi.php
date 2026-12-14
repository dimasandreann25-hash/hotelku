<?php $this->layout('admin', 'Notifikasi', 'Tugas yang menunggu tindakan dan riwayat pemberitahuan ke pelanggan.', 'bi-bell-fill', url('admin/notifikasi') . ''); ?>
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 mb-1">Perlu tindakan <span class="badge text-bg-warning align-middle"><?= count($tugas) ?></span></h2>
            <p class="text-secondary small mb-3">Diambil langsung dari data transaksi, reservasi, pengajuan, dan biaya tambahan.</p>

            <?php if (!$tugas): ?>
                <div class="text-center text-secondary py-4">
                    <i class="bi bi-check2-circle fs-2 d-block mb-2"></i>
                    Semua beres, tidak ada yang menunggu tindakan.
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($tugas as $t): ?>
                        <a href="<?= e($t['href']) ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                            <i class="bi <?= e($t['ikon']) ?> fs-4"></i>
                            <span class="flex-grow-1">
                                <strong class="d-block"><?= e($t['judul']) ?></strong>
                                <span class="small text-secondary"><?= e($t['keterangan']) ?></span>
                            </span>
                            <i class="bi bi-chevron-right text-secondary"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-1">Riwayat notifikasi ke pelanggan</h2>
            <p class="text-secondary small mb-3">
                <?= (int) $ringkasan['total'] ?> notifikasi terkirim, <?= (int) $ringkasan['dibaca'] ?> sudah dibaca pelanggan.
                Menampilkan 100 terbaru.
            </p>

            <?php if (!$riwayat): ?>
                <div class="text-center text-secondary py-4">Belum ada notifikasi yang terkirim ke pelanggan.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pelanggan</th>
                                <th>Notifikasi</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $n): ?>
                                <tr>
                                    <td class="text-nowrap small"><?= e(date('d-m-Y H:i', strtotime($n['tanggal_notifikasi']))) ?></td>
                                    <td><?= e($n['nama_pelanggan'] ?: '-') ?></td>
                                    <td>
                                        <strong class="d-block"><?= e($n['judul']) ?></strong>
                                        <span class="small text-secondary"><?= e($n['pesan']) ?></span>
                                    </td>
                                    <td><span class="badge text-bg-light border"><?= e(ucfirst($n['kategori'])) ?></span></td>
                                    <td>
                                        <?php if (in_array($n['status_dibaca'], [true, 't', '1', 1], true)): ?>
                                            <span class="badge text-bg-success">Dibaca</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">Belum dibaca</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>


<?php $this->layoutEnd(); ?>
