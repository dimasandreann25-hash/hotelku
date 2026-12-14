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

final class DashboardController extends BaseCustomerController
{
    /** Halaman lama: customer/dashboard.php */
    public function index(): void
    {
        extract($this->boot());

// ========================================
// SESSION
// ========================================

// ========================================
// KONEKSI DATABASE
// ========================================


if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars(
            (string) ($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}


// ========================================
// SESSION CUSTOMER
// ========================================


$id_pelanggan = $_SESSION['id_pelanggan'];
$nama_pelanggan = $_SESSION['nama_pelanggan'] ?? 'Customer';

// Ambil data pelanggan
$stmt = $pdo->prepare("
    SELECT
        id_pelanggan,
        nama_pelanggan,
        email,
        no_telepon,
        alamat,
        tanggal_daftar,
        foto_profil
    FROM pelanggan
    WHERE id_pelanggan = :id
");

$stmt->execute([
    'id' => $id_pelanggan
]);

$pelanggan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pelanggan) {
    session_unset();
    session_destroy();
    $this->redirect('auth/login');
}

$nama_pelanggan = $pelanggan['nama_pelanggan'];

// ========================================
// NOTIFIKASI PEMBAYARAN PELANGGAN
// ========================================

$notifikasi_pembayaran = [];
$total_notifikasi_belum_dibaca = 0;

try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM notifikasi
        WHERE id_pelanggan = :id_pelanggan
          AND status_dibaca = FALSE
    ");

    $stmt->execute([
        'id_pelanggan' => $id_pelanggan
    ]);
    $total_notifikasi_belum_dibaca = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT
            id_notifikasi,
            id_transaksi,
            judul,
            pesan,
            kategori,
            tanggal_notifikasi,
            tanggal_dibuat
        FROM notifikasi
        WHERE id_pelanggan = :id_pelanggan
          AND status_dibaca = FALSE
        ORDER BY
            COALESCE(tanggal_notifikasi, tanggal_dibuat) DESC,
            id_notifikasi DESC
        LIMIT 5
    ");

    $stmt->execute([
        'id_pelanggan' => $id_pelanggan
    ]);
    $notifikasi_pembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    error_log(
        'Notifikasi pembayaran gagal dimuat: ' . $ex->getMessage()
    );
}

// =====================================
// PENCARIAN KAMAR
// =====================================

$hasil_kamar = [];
$error_cari_kamar = '';

$tanggal_checkin = $_GET['checkin'] ?? '';
$tanggal_checkout = $_GET['checkout'] ?? '';

if (isset($_GET['cari_kamar'])) {

    if ($tanggal_checkin === '' || $tanggal_checkout === '') {

        $error_cari_kamar = 'Tanggal check-in dan check-out wajib diisi.';

    } elseif ($tanggal_checkin < date('Y-m-d')) {

        $error_cari_kamar = 'Tanggal check-in tidak boleh di masa lalu.';

    } elseif ($tanggal_checkout <= $tanggal_checkin) {

        $error_cari_kamar = 'Tanggal check-out harus setelah check-in.';

    } else {

        try {

            $stmt = $pdo->prepare("
                SELECT
                    tk.id_tipe_kamar,
                    tk.nama_tipe,
                    tk.kapasitas,
                    tk.harga_permalam,
                    tk.deskripsi,
                    COUNT(k.id_kamar) AS jumlah_kamar_tersedia

                FROM tipe_kamar tk

                JOIN kamar k
                    ON k.id_tipe_kamar = tk.id_tipe_kamar

                WHERE NOT EXISTS (
                    SELECT 1
                    FROM detail_reservasi dr

                    JOIN reservasi r
                        ON r.id_reservasi = dr.id_reservasi

                    WHERE dr.id_kamar = k.id_kamar

                      AND r.status_reservasi IN (
                          'Menunggu Konfirmasi',
                          'Dikonfirmasi',
                          'Check-in'
                      )

                      AND r.tanggal_checkin < :checkout
                      AND r.tanggal_checkout > :checkin
                )

                AND LOWER(COALESCE(k.status_kamar, '')) = 'tersedia'

                GROUP BY
                    tk.id_tipe_kamar,
                    tk.nama_tipe,
                    tk.kapasitas,
                    tk.harga_permalam,
                    tk.deskripsi

                HAVING COUNT(k.id_kamar) > 0

                ORDER BY tk.harga_permalam ASC
            ");

            $stmt->execute([
                'checkin' => $tanggal_checkin,
                'checkout' => $tanggal_checkout
            ]);

            $hasil_kamar = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            error_log('Pencarian kamar error: ' . $e->getMessage());

            $error_cari_kamar =
                'Pencarian kamar gagal. Periksa struktur tabel database.';
        }
    }
}
$pesan_profil = '';
$error_profil = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
isset($_POST['simpan_profil'])) {

$nama_baru = trim($_POST['nama_pelanggan'] ?? '');
$telepon_baru = trim($_POST['no_telepon'] ?? '');
$alamat_baru = trim($_POST['alamat'] ?? '');

if ($nama_baru === '' || $telepon_baru === '' || $alamat_baru === '') {
    $error_profil = 'Nama, nomor telepon, dan alamat wajib diisi.';
} else {
    try {
        $stmt = $pdo->prepare("
            UPDATE pelanggan
            SET nama_pelanggan = :nama,
                no_telepon = :telepon,
                alamat = :alamat
            WHERE id_pelanggan = :id
        ");

        $stmt->execute([
            'nama' => $nama_baru,
            'telepon' => $telepon_baru,
            'alamat' => $alamat_baru,
            'id' => $id_pelanggan
        ]);

        $_SESSION['nama_pelanggan'] = $nama_baru;

        $stmt = $pdo->prepare("
            SELECT
                id_pelanggan,
                nama_pelanggan,
                email,
                no_telepon,
                alamat,
                tanggal_daftar,
                foto_profil
            FROM pelanggan
            WHERE id_pelanggan = :id
        ");

        $stmt->execute(['id' => $id_pelanggan]);
        $pelanggan = $stmt->fetch();

        $nama_pelanggan = $pelanggan['nama_pelanggan'];
        $pesan_profil = 'Profil berhasil diperbarui!';

    } catch (PDOException $e) {
        error_log('Edit profil error: ' . $e->getMessage());
        $error_profil = 'Profil gagal diperbarui. Silakan coba lagi.';
    }
}

}


// Hitung total reservasi
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservasi
    WHERE id_pelanggan = :id
");
$stmt->execute(['id' => $id_pelanggan]);
$total_reservasi = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservasi
    WHERE id_pelanggan = :id
      AND LOWER(COALESCE(status_reservasi, '')) IN
          ('menunggu konfirmasi', 'dikonfirmasi', 'check-in')
");
$stmt->execute(['id' => $id_pelanggan]);
$reservasi_aktif = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM transaksi t
    JOIN reservasi r ON t.id_reservasi = r.id_reservasi
    WHERE r.id_pelanggan = :id
      AND LOWER(COALESCE(t.status_pembayaran, '')) = 'menunggu verifikasi'
");
$stmt->execute(['id' => $id_pelanggan]);
$menunggu_pembayaran = (int) $stmt->fetchColumn();


$stmt = $pdo->prepare("
    SELECT
        r.id_reservasi,
        r.tanggal_checkin,
        r.tanggal_checkout,
        r.status_reservasi,
        tk.nama_tipe,
        t.status_pembayaran
    FROM reservasi r
    LEFT JOIN tipe_kamar tk
        ON tk.id_tipe_kamar = r.id_tipe_kamar
    LEFT JOIN transaksi t
        ON t.id_reservasi = r.id_reservasi
    WHERE r.id_pelanggan = :id
    ORDER BY r.id_reservasi DESC
    LIMIT 5
");

$stmt->execute(['id' => $id_pelanggan]);
$daftar_reservasi = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// DATA PEMBAYARAN & TAGIHAN
// ========================================

$daftar_pembayaran = [];
$error_pembayaran = '';

try {
    $sql_pembayaran = "
        SELECT
            r.id_reservasi,
            r.tanggal_checkin,
            r.tanggal_checkout,
            r.lama_menginap,
            r.status_reservasi,

            tk.nama_tipe,

            t.id_transaksi,
            t.tanggal_reservasi AS tanggal_pembayaran,
            t.metode_pembayaran,
            t.total_bayar,
            t.status_pembayaran,

            i.id_invoice,
            i.tanggal_invoice,
            i.total_kamar,
            i.total_service,
            i.total_tagihan,

            COALESCE(
                di.rincian,
                '-'
            ) AS rincian_tagihan

        FROM reservasi r

        LEFT JOIN tipe_kamar tk
            ON tk.id_tipe_kamar = r.id_tipe_kamar

        LEFT JOIN transaksi t
            ON t.id_reservasi = r.id_reservasi

        LEFT JOIN invoice i
            ON i.id_reservasi = r.id_reservasi

        LEFT JOIN (
            SELECT
                id_invoice,
                STRING_AGG(
                    keterangan
                    || ' ('
                    || jumlah
                    || ' x Rp '
                    || TO_CHAR(
                        harga_satuan,
                        'FM999G999G999G990'
                    )
                    || ')',
                    ', '
                    ORDER BY id_detail_invoice
                ) AS rincian
            FROM detail_invoice
            GROUP BY id_invoice
        ) di
            ON di.id_invoice = i.id_invoice

        WHERE r.id_pelanggan = :id_pelanggan

        ORDER BY r.id_reservasi DESC
    ";

    $stmt_pembayaran = $pdo->prepare($sql_pembayaran);

    $stmt_pembayaran->execute([
        'id_pelanggan' => $id_pelanggan
    ]);

    $daftar_pembayaran = $stmt_pembayaran->fetchAll(
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log(
        'Data pembayaran Hotelku: ' . $e->getMessage()
    );

    $error_pembayaran =
        'Data pembayaran gagal dimuat. Silakan periksa struktur database.';
}

$total_pembayaran = 0;
try {
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(t.total_bayar), 0)
        FROM transaksi t
        JOIN reservasi r ON r.id_reservasi = t.id_reservasi
        WHERE r.id_pelanggan = :id
          AND LOWER(COALESCE(t.status_pembayaran, '')) IN ('terverifikasi', 'lunas')
    ");
    $stmt->execute(['id' => $id_pelanggan]);
    $total_pembayaran = (float) $stmt->fetchColumn();
} catch (PDOException $e) {
    error_log('Total pembayaran Hotelku: ' . $e->getMessage());
}

$foto_dashboard = trim((string)($pelanggan['foto_profil'] ?? ''));
$foto_dashboard_url = '';
if ($foto_dashboard !== '' && is_file(PUBLIC_PATH . '/' . ltrim($foto_dashboard, '/'))) {
    $foto_dashboard_url = '../' . ltrim($foto_dashboard, '/');
}
$nama_inisial = strtoupper(substr(trim($nama_pelanggan) ?: 'P', 0, 1));

// ========================================
// DATA TAMBAHAN UNTUK TAMPILAN BARU
// ========================================
$hk_ctx = [
    'nama'   => $nama_pelanggan,
    'foto'   => $foto_dashboard_url,
    'unread' => $total_notifikasi_belum_dibaca,
];
$bagian_nama = explode(' ', trim((string) $nama_pelanggan));
$nama_depan = $bagian_nama[0] !== '' ? $bagian_nama[0] : 'Tamu';

$katalog = [];
try {
    $katalog = $pdo->query(
        'SELECT id_tipe_kamar, nama_tipe, kapasitas, harga_permalam, deskripsi
         FROM tipe_kamar ORDER BY harga_permalam ASC'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Katalog beranda: ' . $ex->getMessage());
}
if (count($katalog) > 3) {
    $jml = count($katalog);
    $katalog = [$katalog[0], $katalog[intdiv($jml, 2)], $katalog[$jml - 1]];
}
$favorit_ids = hk_favorit_ids($pdo, (int) $id_pelanggan);

$menginap_berikutnya = null;
$info_hitung = '';
try {
    $hari_ini = new DateTimeImmutable('today');
    foreach ($daftar_reservasi as $rsv) {
        $st_rsv = strtolower(trim((string) ($rsv['status_reservasi'] ?? '')));
        if (!in_array($st_rsv, ['menunggu konfirmasi', 'dikonfirmasi', 'check-in'], true)) { continue; }
        if (empty($rsv['tanggal_checkin']) || empty($rsv['tanggal_checkout'])) { continue; }
        if (new DateTimeImmutable($rsv['tanggal_checkout']) < $hari_ini) { continue; }
        if ($menginap_berikutnya === null || $rsv['tanggal_checkin'] < $menginap_berikutnya['tanggal_checkin']) {
            $menginap_berikutnya = $rsv;
        }
    }
    if ($menginap_berikutnya !== null) {
        $ci = new DateTimeImmutable($menginap_berikutnya['tanggal_checkin']);
        $co = new DateTimeImmutable($menginap_berikutnya['tanggal_checkout']);
        $selisih = (int) $hari_ini->diff($ci)->format('%r%a');
        $info_hitung = $selisih > 0 ? $selisih . ' hari lagi' : ($selisih === 0 ? 'Check-in hari ini' : 'Sedang menginap');
        $malam_next = max(1, (int) $ci->diff($co)->days);
    }
} catch (Exception $ex) {
    $menginap_berikutnya = null;
}
$besok = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
$lusa = (new DateTimeImmutable('tomorrow'))->modify('+1 day')->format('Y-m-d');

        $this->view('customer/dashboard', get_defined_vars());
    }
}
