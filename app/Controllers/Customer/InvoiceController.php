<?php
namespace App\Controllers\Customer;

use App\Core\Database;
use PDO;
use PDOException;
use Exception;
use Throwable;
use DateTime;
use DateTimeImmutable;
use DateInterval;
use InvalidArgumentException;
use RuntimeException;
use App\Services\HkPdf;

final class InvoiceController extends BaseCustomerController
{
    /** Halaman lama: customer/invoice.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_invoice.php';

// ========================================
// 1. VALIDASI LOGIN
// ========================================


$idPelanggan = (int) $_SESSION['id_pelanggan'];
$idReservasi = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idReservasi || $idReservasi < 1) {
    http_response_code(400);
    exit('ID reservasi tidak valid.');
}

// ========================================
// 2. AMBIL DATA INVOICE
// ========================================

$sql = "
    SELECT
        i.id_invoice,
        i.id_reservasi,
        i.tanggal_invoice,
        i.total_kamar,
        i.total_service,
        i.total_tagihan,

        r.tanggal_checkin,
        r.tanggal_checkout,
        r.lama_menginap,
        r.status_reservasi,

        p.nama_pelanggan,
        p.email,
        p.no_telepon,

        tk.nama_tipe

    FROM invoice i

    JOIN reservasi r
        ON r.id_reservasi = i.id_reservasi

    JOIN pelanggan p
        ON p.id_pelanggan = r.id_pelanggan

    JOIN tipe_kamar tk
        ON tk.id_tipe_kamar = r.id_tipe_kamar

    WHERE i.id_reservasi = :id_reservasi
      AND r.id_pelanggan = :id_pelanggan

    LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_reservasi' => $idReservasi,
    ':id_pelanggan' => $idPelanggan
]);

$invoice = $stmt->fetch();

if (!$invoice) {
    http_response_code(404);
    exit('Invoice tidak ditemukan atau kamu tidak memiliki akses.');
}

// ========================================
// 3. AMBIL RINCIAN INVOICE
// ========================================

$stmtDetail = $pdo->prepare("
    SELECT
        keterangan,
        jumlah,
        harga_satuan,
        subtotal
    FROM detail_invoice
    WHERE id_invoice = :id_invoice
    ORDER BY id_detail_invoice ASC
");

$stmtDetail->execute([
    ':id_invoice' => $invoice['id_invoice']
]);

$details = $stmtDetail->fetchAll();

// ========================================
// 4. HELPER
// ========================================





$namaPelanggan = $invoice['nama_pelanggan'] ?: 'Pelanggan';
$nomorInvoice = 'INV-' .
    date('Ymd', strtotime($invoice['tanggal_invoice'])) .
    '-' .
    str_pad(
        (string) $invoice['id_invoice'],
        4,
        '0',
        STR_PAD_LEFT
    );

        $this->view('customer/invoice', get_defined_vars());
    }

    /** Halaman lama: customer/invoice_unduh.php */
    public function unduh(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_invoice_unduh.php';

/**
 * Mengunduh invoice sebagai file PDF.
 * Use case: Mengunduh Invoice (Pelanggan).
 * Data sama dengan invoice.php dan hanya bisa dibuka oleh pemilik reservasi.
 */


// ========================================
// 1. VALIDASI LOGIN DAN PARAMETER
// ========================================


$idPelanggan = (int) $_SESSION['id_pelanggan'];
$idReservasi = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idReservasi || $idReservasi < 1) {
    http_response_code(400);
    exit('ID reservasi tidak valid.');
}

// ========================================
// 2. AMBIL DATA INVOICE MILIK PELANGGAN
// ========================================

try {
    $stmt = $pdo->prepare("
        SELECT
            i.id_invoice,
            i.id_reservasi,
            i.tanggal_invoice,
            i.total_kamar,
            i.total_service,
            i.total_tagihan,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,
            p.nama_pelanggan,
            p.email,
            p.no_telepon,
            tk.nama_tipe
        FROM invoice i
        JOIN reservasi r
            ON r.id_reservasi = i.id_reservasi
        JOIN pelanggan p
            ON p.id_pelanggan = r.id_pelanggan
        JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar
        WHERE i.id_reservasi = :id_reservasi
          AND r.id_pelanggan = :id_pelanggan
        LIMIT 1
    ");

    $stmt->execute([
        ':id_reservasi' => $idReservasi,
        ':id_pelanggan' => $idPelanggan,
    ]);

    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        http_response_code(404);
        exit('Invoice tidak ditemukan atau kamu tidak memiliki akses.');
    }

    $stmt = $pdo->prepare("
        SELECT keterangan, jumlah, harga_satuan, subtotal
        FROM detail_invoice
        WHERE id_invoice = :id_invoice
        ORDER BY id_detail_invoice ASC
    ");
    $stmt->execute([':id_invoice' => $invoice['id_invoice']]);
    $rincian = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT status_pembayaran, metode_pembayaran
        FROM transaksi
        WHERE id_reservasi = :id_reservasi
        ORDER BY id_transaksi DESC
        LIMIT 1
    ");
    $stmt->execute([':id_reservasi' => $idReservasi]);
    $transaksi = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Unduh invoice gagal: ' . $ex->getMessage());
    http_response_code(500);
    exit('Invoice belum dapat dibuat. Coba lagi beberapa saat.');
}

$namaTamu = '';
try {
    $stmt = $pdo->prepare("
        SELECT nama_tamu
        FROM tamu_reservasi
        WHERE id_reservasi = :id_reservasi AND tamu_utama = TRUE
        ORDER BY id_tamu ASC
        LIMIT 1
    ");
    $stmt->execute([':id_reservasi' => $idReservasi]);
    $namaTamu = (string) $stmt->fetchColumn();
} catch (PDOException $ex) {
    error_log('Unduh invoice (tamu): ' . $ex->getMessage());
}

// ========================================
// 3. HELPER FORMAT
// ========================================





$nomorInvoice = 'INV-'
    . date('Ymd', strtotime($invoice['tanggal_invoice']))
    . '-'
    . str_pad((string) $invoice['id_invoice'], 4, '0', STR_PAD_LEFT);

$statusBayar = trim((string) ($transaksi['status_pembayaran'] ?? ''));
if ($statusBayar === '') {
    $statusBayar = 'Belum Bayar';
}

// ========================================
// 4. SUSUN PDF
// ========================================

$pdf = new HkPdf();
$kiri = 50;
$kanan = HkPdf::LEBAR - 50;

// Kop
$pdf->warnaIsi(15, 34, 49);
$pdf->kotak(0, 0, HkPdf::LEBAR, 92);
$pdf->warnaIsi(255, 255, 255);
$pdf->teks($kiri, 46, 'HOTELKU', 24, 2);
$pdf->teks($kiri, 64, 'Sunsea Paradise', 10, 1);
$pdf->teksKanan($kanan, 46, 'INVOICE', 20);
$pdf->teksKanan($kanan, 64, $nomorInvoice, 10);
$pdf->warnaIsi(0, 0, 0);

// Informasi pelanggan dan reservasi
$y = 130;
$pdf->warnaIsi(100, 116, 139);
$pdf->teks($kiri, $y, 'Ditagihkan kepada', 9, 1);
$pdf->teks(330, $y, 'Detail reservasi', 9, 1);
$pdf->warnaIsi(23, 43, 58);

$namaPelanggan = $invoice['nama_pelanggan'] ?: 'Pelanggan';
$pdf->teks($kiri, $y + 16, $namaPelanggan, 12, 2);
$pdf->teks($kiri, $y + 32, (string) ($invoice['email'] ?? '-'), 10, 1);
$pdf->teks($kiri, $y + 46, (string) ($invoice['no_telepon'] ?? '-'), 10, 1);
if ($namaTamu !== '') {
    $pdf->teks($kiri, $y + 60, 'Tamu utama: ' . $namaTamu, 10, 1);
}

$pdf->teks(330, $y + 16, 'Reservasi: RES-' . (int) $invoice['id_reservasi'], 10, 1);
$pdf->teks(330, $y + 32, 'Tipe kamar: ' . $invoice['nama_tipe'], 10, 1);
$pdf->teks(330, $y + 46, 'Check-in: ' . pdfTanggal($invoice['tanggal_checkin']), 10, 1);
$pdf->teks(330, $y + 60, 'Check-out: ' . pdfTanggal($invoice['tanggal_checkout']), 10, 1);
$pdf->teks(330, $y + 74, 'Tanggal invoice: ' . pdfTanggal($invoice['tanggal_invoice']), 10, 1);

// Tabel rincian
$y = 235;
$kolomJumlah = 288;
$kolomHarga = 420;

$pdf->warnaIsi(232, 238, 243);
$pdf->kotak($kiri, $y - 14, $kanan - $kiri, 24);
$pdf->warnaIsi(23, 43, 58);
$pdf->teks($kiri + 8, $y + 2, 'Keterangan', 10, 2);
$pdf->teks($kolomJumlah, $y + 2, 'Jumlah', 10, 2);
$pdf->teksKanan($kolomHarga, $y + 2, 'Harga satuan', 10, true);
$pdf->teksKanan($kanan - 8, $y + 2, 'Subtotal', 10, true);

$y += 28;
$pdf->warnaGaris(210, 218, 226);
$pdf->warnaIsi(23, 43, 58);

if (empty($rincian)) {
    $pdf->teks($kiri + 8, $y, 'Belum ada rincian invoice.', 10, 1);
    $y += 22;
}

foreach ($rincian as $baris) {
    $barisKet = HkPdf::bungkus((string) $baris['keterangan'], 10, 215);
    $tinggi = max(22, count($barisKet) * 14 + 8);

    if ($y + $tinggi > 740) {
        $pdf->halamanBaru();
        $y = 70;
        $pdf->warnaGaris(210, 218, 226);
        $pdf->warnaIsi(23, 43, 58);
    }

    foreach ($barisKet as $urutan => $teksBaris) {
        $pdf->teks($kiri + 8, $y + ($urutan * 14), $teksBaris, 10, 1);
    }

    $pdf->teks($kolomJumlah + 8, $y, (string) (int) $baris['jumlah'], 10, 1);
    $pdf->teksKanan($kolomHarga, $y, pdfRupiah($baris['harga_satuan']), 10);
    $pdf->teksKanan($kanan - 8, $y, pdfRupiah($baris['subtotal']), 10);

    $y += $tinggi;
    $pdf->garis($kiri, $y - 14, $kanan, $y - 14, 0.5);
}

// Total
if ($y > 650) {
    $pdf->halamanBaru();
    $y = 70;
}

$y += 14;
$xLabel = 330;

$pdf->warnaIsi(23, 43, 58);
$pdf->teks($xLabel, $y, 'Biaya kamar', 10, 1);
$pdf->teksKanan($kanan - 8, $y, pdfRupiah($invoice['total_kamar']), 10);

$y += 18;
$pdf->teks($xLabel, $y, 'Biaya layanan', 10, 1);
$pdf->teksKanan($kanan - 8, $y, pdfRupiah($invoice['total_service']), 10);

$y += 12;
$pdf->warnaGaris(23, 43, 58);
$pdf->garis($xLabel, $y, $kanan, $y, 0.8);

$y += 22;
$pdf->teks($xLabel, $y, 'Total tagihan', 12, 2);
$pdf->warnaIsi(23, 107, 82);
$pdf->teksKanan($kanan - 8, $y, pdfRupiah($invoice['total_tagihan']), 12, true);

$y += 30;
$pdf->warnaIsi(23, 43, 58);
$pdf->teks($xLabel, $y, 'Status pembayaran: ' . $statusBayar, 10, 2);

if (!empty($transaksi['metode_pembayaran'])) {
    $y += 16;
    $pdf->teks($xLabel, $y, 'Metode: ' . $transaksi['metode_pembayaran'], 10, 1);
}

// Penutup
$pdf->warnaGaris(210, 218, 226);
$pdf->garis($kiri, 780, $kanan, 780, 0.5);
$pdf->warnaIsi(100, 116, 139);
$pdf->teks($kiri, 796, 'Terima kasih telah memilih HOTELKU. Stay better, feel happier.', 9, 1);
$pdf->teks($kiri, 810, 'Dokumen ini dibuat otomatis oleh sistem pada ' . date('d-m-Y H:i') . '.', 8, 1);

$konten = $pdf->hasilkan();

// ========================================
// 5. KIRIM SEBAGAI UNDUHAN
// ========================================

while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $nomorInvoice . '.pdf"');
header('Content-Length: ' . strlen($konten));
header('Cache-Control: private, max-age=0, must-revalidate');
header('X-Content-Type-Options: nosniff');

echo $konten;
exit;

    }
}
