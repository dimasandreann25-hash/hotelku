<?php $this->layout('customer', 'Bayar Reservasi', url('customer/pembayaran') . '', $hk_ctx); ?>
<?php
 hk_flash_show();
?>
<div class="hk-container hk-section pay-page">

            <div class="mb-4">
                <a
                    href="<?= url('customer/pembayaran') ?>"
                    class="btn btn-outline-secondary btn-sm"
                >
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Pembayaran
                </a>
            </div>

            <section class="pay-card">

                <span class="pay-muted">
                    <i class="bi bi-shield-check"></i>
                    PEMBAYARAN HOTELKU
                </span>

                <h1 class="pay-title mt-2">
                    Selesaikan Pembayaran
                </h1>

                <p class="pay-muted mb-4">
                    Periksa rincian reservasi dan pilih metode pembayaran.
                </p>

                <?php if (($_GET['dari'] ?? '') === 'reservasi'): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        Reservasi RES-<?= (int) $reservasi['id_reservasi'] ?> dan data tamu berhasil disimpan.
                        Selesaikan pembayaran di bawah ini. Kalau belum siap, kamu bisa membayar nanti lewat
                        <a href="<?= url('customer/pembayaran') ?>" class="alert-link">halaman Pembayaran</a>.
                    </div>
                <?php endif; ?>

                <div class="row g-3">

                    <div class="col-md-7">

                        <div class="border rounded-3 p-3 h-100">

                            <div class="pay-muted mb-1">
                                NOMOR RESERVASI
                            </div>

                            <h5 class="fw-bold">
                                RES-<?= (int) $reservasi['id_reservasi'] ?>
                            </h5>

                            <hr>

                            <div class="pay-muted">
                                Tipe Kamar
                            </div>

                            <div class="fw-bold mb-3">
                                <?= bayarEscape($reservasi['nama_tipe']) ?>
                            </div>

                            <div class="row g-3">

                                <div class="col-6">
                                    <div class="pay-muted">Check-in</div>
                                    <strong>
                                        <?= date('d-m-Y', strtotime($reservasi['tanggal_checkin'])) ?>
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <div class="pay-muted">Check-out</div>
                                    <strong>
                                        <?= date('d-m-Y', strtotime($reservasi['tanggal_checkout'])) ?>
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <div class="pay-muted">Lama Menginap</div>
                                    <strong>
                                        <?= (int) $reservasi['lama_menginap'] ?> malam
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <div class="pay-muted">Nomor Invoice</div>
                                    <strong>
                                        INV-<?= (int) $reservasi['id_invoice'] ?>
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-5">

                        <div class="pay-total h-100">

                            <span class="pay-muted">
                                TOTAL TAGIHAN
                            </span>

                            <strong>
                                <?= bayarRupiah($reservasi['total_tagihan']) ?>
                            </strong>

                            <hr>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Biaya kamar</span>
                                <span>
                                    <?= bayarRupiah($reservasi['total_kamar']) ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>Biaya layanan</span>
                                <span>
                                    <?= bayarRupiah($reservasi['total_service']) ?>
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <form
                action="<?= url('customer/pembayaran/proses') ?>"
                method="POST"
                enctype="multipart/form-data"
                id="paymentForm"
            >

                <input type="hidden" name="csrf_token" value="<?= e(hk_csrf()) ?>">

                <input
                    type="hidden"
                    name="id_reservasi"
                    value="<?= (int) $reservasi['id_reservasi'] ?>"
                >

                <section class="pay-card">

                    <h4 class="pay-title mb-2">
                        Pilih Metode Pembayaran
                    </h4>

                    <p class="pay-muted mb-4">
                        Pilih salah satu metode, lalu transfer sesuai total tagihan.
                    </p>

                    <?php $this->partial('partials/metode_pembayaran', ['mode' => 'pilih', 'prefix' => 'bayar']); ?>

                    <div class="pay-demo mt-3">
                        <i class="bi bi-shield-check me-1"></i>
                        <strong>Pembayaran manual:</strong>
                        transfer sesuai total tagihan, lalu unggah bukti. Pembayaran dinyatakan berhasil
                        hanya setelah petugas hotel memverifikasinya.
                    </div>

                </section>

                <section class="pay-card">

                    <h4 class="pay-title mb-2">
                        Unggah Bukti Pembayaran
                    </h4>

                    <p class="pay-muted mb-4">
                        Unggah tangkapan layar atau foto bukti transfer yang jelas dan terbaca.
                    </p>

                    <label for="bukti_pembayaran" class="form-label fw-semibold">
                        File Bukti Pembayaran
                    </label>

                    <input
                        class="form-control"
                        type="file"
                        id="bukti_pembayaran"
                        name="bukti_pembayaran"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <div class="form-text">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </div>

                    <div class="mt-4 d-flex flex-wrap gap-2">

                        <button
                            type="submit"
                            class="pay-btn"
                            id="submitPayment"
                        >
                            <i class="bi bi-cloud-arrow-up me-1"></i>
                            Kirim Bukti Pembayaran
                        </button>

                        <a
                            href="<?= url('customer/pembayaran') ?>"
                            class="btn btn-outline-secondary"
                        >
                            Batal
                        </a>

                    </div>

                </section>

            </form>

        </div>

<script>
(() => {
    const form = document.getElementById('paymentForm');
    const submitButton = document.getElementById('submitPayment');

    form?.addEventListener('submit', event => {
        event.preventDefault();

        const selected = document.querySelector(
            'input[name="metode_pembayaran"]:checked'
        );

        if (!selected) {
            HKModal.warning('Pilih metode pembayaran terlebih dahulu.', 'Data belum lengkap');
            return;
        }

        const file = document.getElementById('bukti_pembayaran').files[0];

        if (!file) {
            HKModal.warning('Pilih file bukti pembayaran terlebih dahulu.', 'Data belum lengkap');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
            HKModal.warning('Pilih gambar JPG, PNG, atau WEBP maksimal 2 MB.', 'Foto tidak sesuai');
            return;
        }

        HKModal.confirm({
            type: 'confirm',
            title: 'Kirim bukti pembayaran?',
            message: 'Bukti dikirim ke admin untuk diverifikasi. Pastikan metode dan bukti pembayaran sudah benar.',
            confirmText: 'Ya, Kirim'
        }).then(ok => {
            if (ok) {
                HKModal.submit(form);
            }
        });
    });
})();
</script>

<?php $this->layoutEnd(); ?>
