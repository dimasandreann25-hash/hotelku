<?php $this->layout('customer', 'Detail Reservasi', url('customer/cari_kamar') . '', $hk_ctx); ?>
<?php
 hk_flash_show();
?>
<div class="hk-container hk-section booking-wrap">
    <a href="<?= url('customer/cari_kamar') ?>" class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left"></i> Kembali cari kamar
    </a>

    <div class="booking-card">
        <div class="text-success mb-2">
            <i class="bi bi-calendar2-check"></i> KONFIRMASI PEMESANAN
        </div>

        <h1 class="h3 mb-2">Detail Reservasi</h1>
        <p class="text-secondary">
            Halo, <?= e($nama) ?>. Periksa detail kamar sebelum mengonfirmasi.
        </p>

        <hr>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="booking-label">Tipe kamar</div>
                <div class="booking-value"><?= e($tipe['nama_tipe']) ?></div>
                <p class="text-secondary mt-2 mb-0"><?= e($tipe['deskripsi']) ?></p>
            </div>

            <div class="col-md-6">
                <div class="booking-label">Kapasitas kamar</div>
                <div class="booking-value">
                    <?= (int) $tipe['kapasitas'] ?> orang
                </div>
                <div class="booking-label mt-3">Jumlah tamu</div>
                <div class="booking-value"><?= $tamu ?> orang</div>
            </div>

            <div class="col-md-6">
                <div class="booking-label">Check-in</div>
                <div class="booking-value"><?= e($tanggalMasuk->format('d-m-Y')) ?></div>
            </div>

            <div class="col-md-6">
                <div class="booking-label">Check-out</div>
                <div class="booking-value"><?= e($tanggalKeluar->format('d-m-Y')) ?></div>
            </div>

            <div class="col-md-6">
                <div class="booking-label">Durasi menginap</div>
                <div class="booking-value"><?= $malam ?> malam</div>
            </div>

            <div class="col-md-6">
                <div class="booking-label">Harga per malam</div>
                <div class="booking-value"><?= e(rupiah($tipe['harga_permalam'])) ?></div>
            </div>
        </div>
    </div>

    <div class="booking-card">
        <h2 class="h5 mb-4">Ringkasan biaya</h2>

        <div class="d-flex justify-content-between gap-3 mb-3">
            <span><?= e($tipe['nama_tipe']) ?> × <?= $malam ?> malam</span>
            <strong><?= e(rupiah($total)) ?></strong>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center gap-3">
            <span class="fw-semibold">Total biaya kamar</span>
            <span class="booking-total"><?= e(rupiah($total)) ?></span>
        </div>

        <p class="small text-secondary mt-3 mb-0">
            Total di atas belum termasuk layanan tambahan. Reservasi belum tersimpan sampai kamu mengisi data tamu dan menekan tombol simpan.
        </p>
    </div>

    <?php if ($kamarTersedia > 0): ?>
        <form action="<?= url('customer/reservasi/proses') ?>" method="POST" data-hk-confirm data-hk-type="confirm" data-hk-title="Simpan reservasi?" data-hk-message="Kamar dipesan sesuai tanggal yang kamu pilih, lalu kamu diarahkan ke halaman pembayaran." data-hk-confirm-text="Ya, Simpan Reservasi">
            <input type="hidden" name="csrf_token" value="<?= e(hk_csrf()) ?>">
            <input type="hidden" name="tipe" value="<?= (int) $id_tipe ?>">
            <input type="hidden" name="checkin" value="<?= e($checkin) ?>">
            <input type="hidden" name="checkout" value="<?= e($checkout) ?>">
            <input type="hidden" name="tamu" value="<?= (int) $tamu ?>">

            <div class="booking-card">
                <h2 class="h5 mb-1">Data tamu</h2>
                <p class="text-secondary small mb-4">
                    Isi data tamu yang akan menginap. Data ini dipakai hotel saat proses check-in.
                </p>

                <?php if ($errorTamu !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?= e($errorTamu) ?>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_tamu" class="form-label">Nama lengkap tamu utama</label>
                        <input type="text" class="form-control" id="nama_tamu" name="nama_tamu"
                               maxlength="100" required
                               value="<?= e(nilaiTamu('nama_tamu', $oldTamu, $prefill)) ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="no_telepon" class="form-label">Nomor telepon</label>
                        <input type="tel" class="form-control" id="no_telepon" name="no_telepon"
                               maxlength="20" required placeholder="Contoh: 081234567890"
                               value="<?= e(nilaiTamu('no_telepon', $oldTamu, $prefill)) ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="jenis_identitas" class="form-label">Jenis identitas</label>
                        <select class="form-select" id="jenis_identitas" name="jenis_identitas" required>
                            <?php foreach (['KTP', 'Paspor', 'SIM'] as $jenisId): ?>
                                <option value="<?= e($jenisId) ?>" <?= $jenisIdentitasTerpilih === $jenisId ? 'selected' : '' ?>><?= e($jenisId) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label for="no_identitas" class="form-label">Nomor identitas</label>
                        <input type="text" class="form-control" id="no_identitas" name="no_identitas"
                               maxlength="20" required autocomplete="off"
                               value="<?= e(nilaiTamu('no_identitas', $oldTamu, [])) ?>">
                        <div class="form-text">KTP berisi 16 digit angka. Paspor dan SIM 6-20 huruf atau angka.</div>
                    </div>

                    <div class="col-12">
                        <label for="email_tamu" class="form-label">Email (opsional)</label>
                        <input type="email" class="form-control" id="email_tamu" name="email_tamu"
                               maxlength="100"
                               value="<?= e(nilaiTamu('email_tamu', $oldTamu, $prefill)) ?>">
                    </div>

                    <?php for ($i = 1; $i < $tamu; $i++): ?>
                        <div class="col-md-6">
                            <label for="tamu_tambahan_<?= $i ?>" class="form-label">Nama tamu ke-<?= $i + 1 ?> (opsional)</label>
                            <input type="text" class="form-control" id="tamu_tambahan_<?= $i ?>"
                                   name="tamu_tambahan[]" maxlength="100"
                                   value="<?= e(is_string($oldTambahan[$i - 1] ?? null) ? $oldTambahan[$i - 1] : '') ?>">
                        </div>
                    <?php endfor; ?>

                    <div class="col-12">
                        <label for="permintaan_khusus" class="form-label">Permintaan khusus (opsional)</label>
                        <textarea class="form-control" id="permintaan_khusus" name="permintaan_khusus"
                                  rows="2" maxlength="300"
                                  placeholder="Misalnya: lantai atas atau check-in lebih awal"><?= e(nilaiTamu('permintaan_khusus', $oldTamu, [])) ?></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100">
                <i class="bi bi-check-circle"></i> Simpan Reservasi dan Lanjut Bayar
            </button>
            <p class="small text-secondary text-center mt-2 mb-0">
                Setelah reservasi tersimpan, kamu langsung diarahkan ke halaman pembayaran.
            </p>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            Maaf, kamar untuk tipe ini tidak tersedia pada tanggal yang kamu pilih.
            <a href="<?= url('customer/cari_kamar') ?>" class="alert-link">Pilih tanggal lain.</a>
        </div>
    <?php endif; ?>
</div>

<?php $this->layoutEnd(); ?>
