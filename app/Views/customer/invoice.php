<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Invoice <?= htmlspecialchars($nomorInvoice) ?> - Hotelku</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f5f6fa;
            color: #252a34;
            font-family: Arial, sans-serif;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .invoice-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .invoice-header {
            padding: 35px;
            background: #fff9e8;
            border-bottom: 1px solid #f0e7ce;
        }

        .hotel-logo {
            font-size: 27px;
            font-weight: 800;
            color: #b8860b;
            letter-spacing: 1px;
        }

        .invoice-body {
            padding: 35px;
        }

        .info-box {
            background: #f8f9fc;
            border-radius: 10px;
            padding: 18px;
            height: 100%;
        }

        .info-label {
            color: #737987;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .invoice-table th {
            background: #fff9e8;
            padding: 14px;
            font-size: 13px;
            white-space: nowrap;
        }

        .invoice-table td {
            padding: 15px 14px;
            vertical-align: middle;
        }

        .total-box {
            max-width: 370px;
            margin-left: auto;
            background: #fff9e8;
            border-radius: 12px;
            padding: 22px;
        }

        .grand-total {
            color: #a87900;
            font-size: 25px;
            font-weight: 800;
        }

        .invoice-footer {
            padding: 22px 35px;
            background: #fafafa;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 13px;
        }

        .btn-hotel {
            background: #d4a017;
            color: #fff;
            border: none;
        }

        .btn-hotel:hover {
            background: #b8860b;
            color: #fff;
        }

        @media print {
            body {
                background: #fff;
            }

            .invoice-wrapper {
                margin: 0 auto;
                max-width: 100%;
                padding: 0;
            }

            .invoice-card {
                box-shadow: none;
                border-radius: 0;
            }

            .no-print {
                display: none !important;
            }

            .invoice-header,
            .invoice-table th,
            .total-box,
            .invoice-footer {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        @media (max-width: 576px) {
            .invoice-header,
            .invoice-body {
                padding: 22px 18px;
            }

            .invoice-footer {
                padding: 20px 18px;
            }

            .grand-total {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="invoice-wrapper">

    <!-- TOMBOL AKSI -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">

        <a
            href="<?= url('customer/reservasi') ?>"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <div class="d-flex gap-2">
            <a
                href="<?= url('customer/invoice/unduh') ?>?id=<?= (int) $invoice['id_reservasi'] ?>"
                class="btn btn-outline-secondary"
            >
                <i class="bi bi-download"></i>
                Unduh PDF
            </a>

            <button
                type="button"
                class="btn btn-hotel"
                onclick="window.print()"
            >
                <i class="bi bi-printer"></i>
                Cetak Invoice
            </button>
        </div>

    </div>

    <div class="invoice-card">

        <!-- HEADER -->
        <div class="invoice-header">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div>
                    <div class="hotel-logo">
                        HOTELKU
                    </div>

                    <div class="text-muted mt-2">
                        Hotel &amp; Resort
                    </div>
                </div>

                <div class="text-sm-end">
                    <h3 class="fw-bold mb-2">
                        INVOICE
                    </h3>

                    <div class="fw-semibold">
                        <?= htmlspecialchars($nomorInvoice) ?>
                    </div>

                    <div class="text-muted small mt-1">
                        Tanggal:
                        <?= invoiceTanggal($invoice['tanggal_invoice']) ?>
                    </div>
                </div>

            </div>

        </div>

        <!-- ISI INVOICE -->
        <div class="invoice-body">

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="info-box">

                        <div class="info-label">
                            DITAGIHKAN KEPADA
                        </div>

                        <div class="info-value mb-2">
                            <?= htmlspecialchars($namaPelanggan) ?>
                        </div>

                        <div class="small text-muted">
                            <?= htmlspecialchars($invoice['email'] ?? '-') ?>
                        </div>

                        <div class="small text-muted mt-1">
                            <?= htmlspecialchars($invoice['no_telepon'] ?? '-') ?>
                        </div>

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">

                        <div class="info-label">
                            INFORMASI RESERVASI
                        </div>

                        <div class="mb-2">
                            Nomor reservasi:
                            <strong>
                                #<?= (int) $invoice['id_reservasi'] ?>
                            </strong>
                        </div>

                        <div class="mb-2">
                            Status reservasi:
                            <strong>
                                <?= htmlspecialchars($invoice['status_reservasi']) ?>
                            </strong>
                        </div>

                        <div>
                            Tipe kamar:
                            <strong>
                                <?= htmlspecialchars($invoice['nama_tipe']) ?>
                            </strong>
                        </div>

                    </div>
                </div>

            </div>

            <!-- PERIODE MENGINAP -->
            <h6 class="fw-bold mb-3">
                <i class="bi bi-calendar-check me-2"></i>
                Periode Menginap
            </h6>

            <div class="row g-3 mb-4">

                <div class="col-6">
                    <div class="info-box">

                        <div class="info-label">
                            CHECK-IN
                        </div>

                        <div class="info-value">
                            <?= invoiceTanggal($invoice['tanggal_checkin']) ?>
                        </div>

                    </div>
                </div>

                <div class="col-6">
                    <div class="info-box">

                        <div class="info-label">
                            CHECK-OUT
                        </div>

                        <div class="info-value">
                            <?= invoiceTanggal($invoice['tanggal_checkout']) ?>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RINCIAN TAGIHAN -->
            <h6 class="fw-bold mb-3">
                <i class="bi bi-receipt me-2"></i>
                Rincian Tagihan
            </h6>

            <div class="table-responsive mb-4">

                <table class="table invoice-table border">

                    <thead>
                        <tr>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($details): ?>

                            <?php foreach ($details as $detail): ?>

                                <tr>
                                    <td>
                                        <?= htmlspecialchars($detail['keterangan']) ?>
                                    </td>

                                    <td class="text-center">
                                        <?= (int) $detail['jumlah'] ?>
                                    </td>

                                    <td class="text-end">
                                        <?= invoiceRupiah($detail['harga_satuan']) ?>
                                    </td>

                                    <td class="text-end fw-semibold">
                                        <?= invoiceRupiah($detail['subtotal']) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada rincian tagihan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- TOTAL -->
            <div class="total-box">

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">
                        Total kamar
                    </span>

                    <strong>
                        <?= invoiceRupiah($invoice['total_kamar']) ?>
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">
                        Total layanan
                    </span>

                    <strong>
                        <?= invoiceRupiah($invoice['total_service']) ?>
                    </strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center gap-3">
                    <span class="fw-bold">
                        TOTAL TAGIHAN
                    </span>

                    <span class="grand-total">
                        <?= invoiceRupiah($invoice['total_tagihan']) ?>
                    </span>
                </div>

            </div>

            <div class="alert alert-light border mt-4 mb-0">

                <i class="bi bi-info-circle me-2"></i>

                Invoice ini merupakan rincian tagihan reservasi.
                Status pembayaran dapat diperiksa melalui menu
                <strong>Pembayaran &amp; Tagihan</strong>.

            </div>

        </div>

        <!-- FOOTER -->
        <div class="invoice-footer text-center">

            <div class="fw-semibold mb-1">
                Terima kasih telah memilih HOTELKU!
            </div>

            Simpan invoice ini sebagai bukti rincian tagihan reservasi Anda.

        </div>

    </div>

</div>

</body>
</html>