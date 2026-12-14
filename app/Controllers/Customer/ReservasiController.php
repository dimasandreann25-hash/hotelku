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

final class ReservasiController extends BaseCustomerController
{
    /** Halaman lama: customer/reservasi.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_reservasi.php';

// ==========================================
// 1. CEK LOGIN PELANGGAN
// ==========================================


$id_pelanggan = (int) $_SESSION['id_pelanggan'];

// ==========================================
// 2. FUNGSI BANTU
// ==========================================





// ==========================================
// 3. FILTER DAN PENCARIAN
// ==========================================

$kata_kunci = trim($_GET['q'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

$status_diizinkan = [
    '',
    'menunggu konfirmasi',
    'dikonfirmasi',
    'check-in',
    'selesai',
    'dibatalkan'
];

if (!in_array($filter_status, $status_diizinkan, true)) {
    $filter_status = '';
}

$reservasi = [];
$error = '';

$total_reservasi = 0;
$menunggu_konfirmasi = 0;
$dikonfirmasi = 0;
$reservasi_selesai = 0;

// ==========================================
// 4. AMBIL DATA RESERVASI PELANGGAN
// ==========================================

try {
    /*
     * Ringkasan statistik.
     * Filter statistik mencakup seluruh reservasi pelanggan,
     * bukan hanya hasil pencarian.
     */

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS total_reservasi,

            COUNT(*) FILTER (
                WHERE LOWER(TRIM(status_reservasi))
                    = 'menunggu konfirmasi'
            ) AS menunggu_konfirmasi,

            COUNT(*) FILTER (
                WHERE LOWER(TRIM(status_reservasi))
                    = 'dikonfirmasi'
            ) AS dikonfirmasi,

            COUNT(*) FILTER (
                WHERE LOWER(TRIM(status_reservasi))
                    = 'selesai'
            ) AS reservasi_selesai

        FROM reservasi
        WHERE id_pelanggan = :id_pelanggan
    ");

    $stmt->execute([
        'id_pelanggan' => $id_pelanggan
    ]);

    $statistik = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($statistik) {
        $total_reservasi = (int) $statistik['total_reservasi'];
        $menunggu_konfirmasi = (int) $statistik['menunggu_konfirmasi'];
        $dikonfirmasi = (int) $statistik['dikonfirmasi'];
        $reservasi_selesai = (int) $statistik['reservasi_selesai'];
    }

    /*
     * Ambil daftar reservasi.
     *
     * Subquery total kamar digunakan supaya satu reservasi
     * tetap muncul satu kali walaupun mempunyai beberapa
     * detail kamar.
     */

    $sql = "
        SELECT
            r.id_reservasi,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,

            COALESCE(
                NULLIF(
                    STRING_AGG(
                        DISTINCT tk.nama_tipe,
                        ', '
                    ),
                    ''
                ),
                'Tipe kamar tidak tersedia'
            ) AS nama_tipe,

            COALESCE(
                SUM(
                    dr.harga_permalam * dr.jumlah_malam
                ),
                0
            ) AS total_kamar,

            COALESCE(
                (
                    SELECT SUM(i.total_tagihan)
                    FROM invoice i
                    WHERE i.id_reservasi = r.id_reservasi
                ),
                SUM(
                    dr.harga_permalam * dr.jumlah_malam
                ),
                0
            ) AS total_tagihan

        FROM reservasi r

        LEFT JOIN detail_reservasi dr
            ON dr.id_reservasi = r.id_reservasi

        LEFT JOIN kamar k
            ON k.id_kamar = dr.id_kamar

        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = k.id_tipe_kamar

        WHERE r.id_pelanggan = :id_pelanggan
    ";

    $parameter = [
        'id_pelanggan' => $id_pelanggan
    ];

    if ($filter_status !== '') {
        $sql .= "
            AND LOWER(TRIM(r.status_reservasi)) = :status
        ";

        $parameter['status'] = $filter_status;
    }

    if ($kata_kunci !== '') {
        $sql .= "
            AND (
                CAST(r.id_reservasi AS TEXT) ILIKE :kata_kunci
                OR EXISTS (
                    SELECT 1
                    FROM detail_reservasi dr2
                    JOIN kamar k2
                        ON k2.id_kamar = dr2.id_kamar
                    JOIN tipe_kamar tk2
                        ON tk2.id_tipe_kamar = k2.id_tipe_kamar
                    WHERE dr2.id_reservasi = r.id_reservasi
                      AND tk2.nama_tipe ILIKE :kata_kunci
                )
            )
        ";

        $parameter['kata_kunci'] = '%' . $kata_kunci . '%';
    }

    $sql .= "
        GROUP BY
            r.id_reservasi,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi

        ORDER BY r.id_reservasi DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);

    $reservasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $exception) {
    error_log(
        'Halaman Reservasi Saya: ' . $exception->getMessage()
    );

    $error = 'Data reservasi belum dapat dimuat. Silakan periksa struktur tabel database.';
}

// ==========================================
// 5. INFORMASI PELANGGAN
// ==========================================

$nama_pelanggan = $_SESSION['nama_pelanggan']
    ?? $_SESSION['nama']
    ?? 'Pelanggan';

$nama_inisial = strtoupper(
    substr($nama_pelanggan, 0, 1)
);


$hk_ctx = hk_context($pdo, $id_pelanggan);
$filter_aktif = $filter_status;

// Pengajuan (ubah jadwal / check-out) — tabel dibuat lewat database/tambahan.sql
$pengajuanSiap = true;
$pengajuanPerReservasi = [];
try {
    $st = $pdo->prepare('SELECT id_pengajuan, id_reservasi, jenis, checkin_baru, checkout_baru, status, catatan_staf, tanggal_pengajuan FROM pengajuan_reservasi WHERE id_pelanggan = :p ORDER BY id_pengajuan DESC');
    $st->execute(['p' => $id_pelanggan]);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $pg) {
        $pengajuanPerReservasi[(int) $pg['id_reservasi']][] = $pg;
    }
} catch (PDOException $ex) {
    $pengajuanSiap = false;
    error_log('Pengajuan reservasi (tabel belum ada?): ' . $ex->getMessage());
}
$token_pengajuan = hk_csrf();

        $this->view('customer/reservasi', get_defined_vars());
    }

    /** Halaman lama: customer/proses_reservasi.php */
    public function proses(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_proses_reservasi.php';

// ========================================
// 1. VALIDASI LOGIN
// ========================================


$id_pelanggan = (int) $_SESSION['id_pelanggan'];

// ========================================
// 2. VALIDASI METODE REQUEST
// ========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->redirect('customer/cari_kamar');
}



if (!hk_csrf_valid($_POST['csrf_token'] ?? '')) {
    kembaliReservasi('Sesi formulir sudah kedaluwarsa atau tidak valid. Muat ulang halaman, lalu coba lagi.');
}

$tipe = filter_input(INPUT_POST, 'tipe', FILTER_VALIDATE_INT);
$tamu = filter_input(INPUT_POST, 'tamu', FILTER_VALIDATE_INT);

$checkin = trim($_POST['checkin'] ?? '');
$checkout = trim($_POST['checkout'] ?? '');

if (
    !$tipe ||
    !$tamu ||
    $tamu < 1 ||
    $checkin === '' ||
    $checkout === ''
) {
    kembaliReservasi('Data reservasi tidak lengkap. Silakan pilih kamar lagi.');
}

// ========================================
// 3. VALIDASI TANGGAL
// ========================================

$formatTanggal = function ($tanggal) {
    $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

    return $date && $date->format('Y-m-d') === $tanggal
        ? $date
        : false;
};

$tanggalCheckin = $formatTanggal($checkin);
$tanggalCheckout = $formatTanggal($checkout);
$hariIni = new DateTime('today');

if (
    !$tanggalCheckin ||
    !$tanggalCheckout ||
    $tanggalCheckin < $hariIni ||
    $tanggalCheckout <= $tanggalCheckin
) {
    kembaliReservasi('Tanggal menginap tidak valid. Silakan periksa kembali tanggal check-in dan check-out.');
}

$jumlah_malam = (int) $tanggalCheckin->diff($tanggalCheckout)->days;

// ========================================
// 3B. VALIDASI DATA TAMU (Mengisi Data Tamu)
// ========================================

$ambilTeks = function ($kunci, $maks) {
    $nilai = $_POST[$kunci] ?? '';

    if (!is_string($nilai)) {
        return '';
    }

    $nilai = trim($nilai);

    return function_exists('mb_substr')
        ? mb_substr($nilai, 0, $maks)
        : substr($nilai, 0, $maks);
};

$namaTamu = $ambilTeks('nama_tamu', 100);
$jenisIdentitas = $ambilTeks('jenis_identitas', 20);
$noIdentitas = $ambilTeks('no_identitas', 20);
$noTeleponTamu = $ambilTeks('no_telepon', 20);
$emailTamu = $ambilTeks('email_tamu', 100);
$permintaanKhusus = $ambilTeks('permintaan_khusus', 300);

$tamuTambahan = [];
$tamuTambahanMentah = $_POST['tamu_tambahan'] ?? [];

if (is_array($tamuTambahanMentah)) {
    foreach ($tamuTambahanMentah as $namaLain) {
        if (is_string($namaLain) && trim($namaLain) !== '') {
            $tamuTambahan[] = trim($namaLain);
        }
    }
}

$polaNama = '/^[\p{L}][\p{L}\s.\'\-]{1,99}$/u';
$errorTamu = '';

if (!preg_match($polaNama, $namaTamu)) {
    $errorTamu = 'Nama tamu utama wajib diisi dengan huruf (minimal 2 karakter).';
} elseif (!in_array($jenisIdentitas, ['KTP', 'Paspor', 'SIM'], true)) {
    $errorTamu = 'Pilih jenis identitas yang valid.';
} elseif ($jenisIdentitas === 'KTP' && !preg_match('/^[0-9]{16}$/', $noIdentitas)) {
    $errorTamu = 'Nomor KTP harus 16 digit angka.';
} elseif ($jenisIdentitas !== 'KTP' && !preg_match('/^[A-Za-z0-9]{6,20}$/', $noIdentitas)) {
    $errorTamu = 'Nomor identitas harus 6-20 huruf atau angka.';
} elseif (!preg_match('/^\+?[0-9]{9,15}$/', preg_replace('/[\s-]/', '', $noTeleponTamu))) {
    $errorTamu = 'Nomor telepon tidak valid. Gunakan 9-15 digit angka.';
} elseif ($emailTamu !== '' && !filter_var($emailTamu, FILTER_VALIDATE_EMAIL)) {
    $errorTamu = 'Format email tidak valid.';
} elseif (count($tamuTambahan) > max(0, $tamu - 1)) {
    $errorTamu = 'Jumlah nama tamu melebihi jumlah tamu yang dipesan.';
} else {
    foreach ($tamuTambahan as $namaLain) {
        if (!preg_match($polaNama, $namaLain)) {
            $errorTamu = 'Nama tamu tambahan hanya boleh berisi huruf.';
            break;
        }
    }
}

if ($errorTamu !== '') {
    $_SESSION['error_tamu'] = $errorTamu;
    $_SESSION['old_tamu'] = [
        'nama_tamu' => $namaTamu,
        'jenis_identitas' => $jenisIdentitas,
        'no_identitas' => $noIdentitas,
        'no_telepon' => $noTeleponTamu,
        'email_tamu' => $emailTamu,
        'permintaan_khusus' => $permintaanKhusus,
        'tamu_tambahan' => $tamuTambahan,
    ];

    $this->redirect('customer/detail_reservasi?' . http_build_query([
        'tipe' => $tipe,
        'checkin' => $checkin,
        'checkout' => $checkout,
        'tamu' => $tamu,
    ]));
}

$noTeleponTamu = preg_replace('/[\s-]/', '', $noTeleponTamu);

// ========================================
// 4. PROSES RESERVASI
// ========================================

try {
    $pdo->beginTransaction();

    $stmtTipe = $pdo->prepare("
        SELECT
            id_tipe_kamar,
            nama_tipe,
            kapasitas,
            harga_permalam
        FROM tipe_kamar
        WHERE id_tipe_kamar = :tipe
        FOR SHARE
    ");

    $stmtTipe->execute([
        ':tipe' => $tipe
    ]);

    $dataTipe = $stmtTipe->fetch();

    if (!$dataTipe) {
        throw new RuntimeException(
            'Tipe kamar tidak ditemukan. Silakan pilih kamar kembali.'
        );
    }

    if ($tamu > (int) $dataTipe['kapasitas']) {
        throw new RuntimeException(
            'Jumlah tamu melebihi kapasitas tipe kamar yang dipilih.'
        );
    }

    $harga_permalam = (float) $dataTipe['harga_permalam'];

    $sqlKamar = "
        SELECT k.id_kamar
        FROM kamar k
        WHERE k.id_tipe_kamar = :tipe
          AND LOWER(k.status_kamar) = 'tersedia'
          AND NOT EXISTS (
              SELECT 1
              FROM detail_reservasi dr
              JOIN reservasi r
                ON r.id_reservasi = dr.id_reservasi
              WHERE dr.id_kamar = k.id_kamar
                AND LOWER(r.status_reservasi) IN (
                    'menunggu konfirmasi',
                    'dikonfirmasi',
                    'check-in'
                )
                AND r.tanggal_checkin < CAST(:checkout AS DATE)
                AND r.tanggal_checkout > CAST(:checkin AS DATE)
          )
        ORDER BY k.id_kamar
        LIMIT 1
        FOR UPDATE OF k
    ";

    $stmtKamar = $pdo->prepare($sqlKamar);

    $stmtKamar->execute([
        ':tipe' => $tipe,
        ':checkout' => $checkout,
        ':checkin' => $checkin
    ]);

    $dataKamar = $stmtKamar->fetch();

    if (!$dataKamar) {
        throw new RuntimeException(
            'Maaf, kamar untuk tipe dan tanggal tersebut sudah tidak tersedia. Silakan pilih tanggal lain.'
        );
    }

    $id_kamar = (int) $dataKamar['id_kamar'];

    // Hitung total biaya kamar.
    $total_kamar = $harga_permalam * $jumlah_malam;

    // ========================================
    // 1. SIMPAN RESERVASI UTAMA
    // ========================================

    $stmtReservasi = $pdo->prepare("
        INSERT INTO reservasi (
            id_pelanggan,
            tanggal_checkin,
            tanggal_checkout,
            lama_menginap,
            status_reservasi,
            id_tipe_kamar
        )
        VALUES (
            :pelanggan,
            :checkin,
            :checkout,
            :malam,
            'Menunggu Konfirmasi',
            :tipe
        )
        RETURNING id_reservasi
    ");

    $stmtReservasi->execute([
        ':pelanggan' => $id_pelanggan,
        ':checkin' => $checkin,
        ':checkout' => $checkout,
        ':malam' => $jumlah_malam,
        ':tipe' => $tipe
    ]);

    $id_reservasi = (int) $stmtReservasi->fetchColumn();

    // ========================================
    // NOTIFIKASI OTOMATIS RESERVASI
    // ========================================

    $stmtNotifikasi = $pdo->prepare("
        INSERT INTO notifikasi (
            id_pelanggan,
            judul,
            pesan,
            kategori,
            status_dibaca,
            id_transaksi
        )
        VALUES (
            :id_pelanggan,
            :judul,
            :pesan,
            :kategori,
            FALSE,
            NULL
        )
    ");

    $stmtNotifikasi->execute([
        ':id_pelanggan' => $id_pelanggan,
        ':judul' => 'Reservasi Berhasil Dibuat',
        ':pesan' => 'Reservasi kamu berhasil dibuat dengan nomor #' . $id_reservasi .
                    '. Silakan selesaikan pembayaran, lalu tunggu konfirmasi dari pihak Hotelku.',
        ':kategori' => 'reservasi'
    ]);

    // ========================================
    // 2. SIMPAN DETAIL KAMAR
    // ========================================

    $stmtDetail = $pdo->prepare("
        INSERT INTO detail_reservasi (
            id_reservasi,
            id_kamar,
            harga_permalam,
            jumlah_malam
        )
        VALUES (
            :reservasi,
            :kamar,
            :harga,
            :malam
        )
    ");

    $stmtDetail->execute([
        ':reservasi' => $id_reservasi,
        ':kamar' => $id_kamar,
        ':harga' => $harga_permalam,
        ':malam' => $jumlah_malam
    ]);


    // ========================================
    // 2B. SIMPAN DATA TAMU
    // ========================================

    $stmtTamu = $pdo->prepare("
        INSERT INTO tamu_reservasi (
            id_reservasi,
            nama_tamu,
            jenis_identitas,
            no_identitas,
            no_telepon,
            email,
            permintaan_khusus,
            tamu_utama
        )
        VALUES (
            :reservasi,
            :nama,
            :jenis,
            :nomor,
            :telepon,
            :email,
            :permintaan,
            :utama
        )
    ");

    $stmtTamu->bindValue(':reservasi', $id_reservasi, PDO::PARAM_INT);
    $stmtTamu->bindValue(':nama', $namaTamu);
    $stmtTamu->bindValue(':jenis', $jenisIdentitas);
    $stmtTamu->bindValue(':nomor', $noIdentitas);
    $stmtTamu->bindValue(':telepon', $noTeleponTamu);
    $stmtTamu->bindValue(':email', $emailTamu !== '' ? $emailTamu : null);
    $stmtTamu->bindValue(':permintaan', $permintaanKhusus !== '' ? $permintaanKhusus : null);
    $stmtTamu->bindValue(':utama', true, PDO::PARAM_BOOL);
    $stmtTamu->execute();

    $stmtTamuLain = $pdo->prepare("
        INSERT INTO tamu_reservasi (id_reservasi, nama_tamu, tamu_utama)
        VALUES (:reservasi, :nama, :utama)
    ");

    foreach ($tamuTambahan as $namaLain) {
        $stmtTamuLain->bindValue(':reservasi', $id_reservasi, PDO::PARAM_INT);
        $stmtTamuLain->bindValue(':nama', $namaLain);
        $stmtTamuLain->bindValue(':utama', false, PDO::PARAM_BOOL);
        $stmtTamuLain->execute();
    }

    // ========================================
    // 3. BUAT INVOICE OTOMATIS
    // ========================================

    $total_kamar = $harga_permalam * $jumlah_malam;
    $total_service = 0;
    $total_tagihan = $total_kamar + $total_service;

    $stmtInvoice = $pdo->prepare("
        INSERT INTO invoice (
            id_reservasi,
            tanggal_invoice,
            total_kamar,
            total_service,
            total_tagihan
        )
        VALUES (
            :reservasi,
            CURRENT_DATE,
            :total_kamar,
            :total_service,
            :total_tagihan
        )
        RETURNING id_invoice
    ");

    $stmtInvoice->execute([
        ':reservasi' => $id_reservasi,
        ':total_kamar' => $total_kamar,
        ':total_service' => $total_service,
        ':total_tagihan' => $total_tagihan
    ]);

    $id_invoice = (int) $stmtInvoice->fetchColumn();


    // ========================================
    // 4. SIMPAN RINCIAN KAMAR KE DETAIL INVOICE
    // ========================================

    $stmtDetailInvoice = $pdo->prepare("
        INSERT INTO detail_invoice (
            id_invoice,
            keterangan,
            jumlah,
            harga_satuan,
            subtotal
        )
        VALUES (
            :invoice,
            :keterangan,
            :jumlah,
            :harga,
            :subtotal
        )
    ");

    $stmtDetailInvoice->execute([
        ':invoice' => $id_invoice,
        ':keterangan' => 'Kamar ' . $dataTipe['nama_tipe']
            . ' (' . $jumlah_malam . ' malam)',
        ':jumlah' => $jumlah_malam,
        ':harga' => $harga_permalam,
        ':subtotal' => $total_kamar
    ]);


    // ========================================
    // 5. SIMPAN SEMUA PERUBAHAN
    // ========================================

    $pdo->commit();

    $this->redirect('customer/bayar?id=' .
        urlencode((string) $id_reservasi) .
        '&dari=reservasi'
    );

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Proses reservasi gagal: ' . $e->getMessage());

    if ($e instanceof RuntimeException) {
        kembaliReservasi($e->getMessage());
    }

    kembaliReservasi('Reservasi belum berhasil disimpan karena terjadi kesalahan sistem. Silakan coba lagi.');
}

    }
}
