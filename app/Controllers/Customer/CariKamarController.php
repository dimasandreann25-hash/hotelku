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

final class CariKamarController extends BaseCustomerController
{
    /** Halaman lama: customer/cari_kamar.php */
    public function index(): void
    {
        extract($this->boot());
        require_once BASE_PATH . '/app/Helpers/pages/customer_cari_kamar.php';

$id_pelanggan = $_SESSION['id_pelanggan'];



$besok = new DateTimeImmutable('tomorrow');
$checkinRaw = $_GET['checkin'] ?? null;
$checkoutRaw = $_GET['checkout'] ?? null;
$tamuRaw = $_GET['tamu'] ?? '1';
$tipeRaw = $_GET['tipe'] ?? '';

$parameterTanggalValid =
    (!isset($_GET['checkin']) || is_string($checkinRaw)) &&
    (!isset($_GET['checkout']) || is_string($checkoutRaw));
$parameterTamuValid = is_string($tamuRaw) || is_int($tamuRaw);
$parameterTipeValid = is_string($tipeRaw) || is_int($tipeRaw);

$checkin = is_string($checkinRaw) && trim($checkinRaw) !== ''
    ? trim($checkinRaw)
    : $besok->format('Y-m-d');
$checkout = is_string($checkoutRaw) && trim($checkoutRaw) !== ''
    ? trim($checkoutRaw)
    : $besok->modify('+1 day')->format('Y-m-d');

$tamuParsed = $parameterTamuValid
    ? filter_var((string)$tamuRaw, FILTER_VALIDATE_INT)
    : false;
$tamuValid = $tamuParsed !== false && $tamuParsed >= 1 && $tamuParsed <= 8;
$tamu = $tamuValid ? $tamuParsed : 1;

$tipeText = $parameterTipeValid ? trim((string)$tipeRaw) : '';
$tipeValid = $tipeText === '' || (ctype_digit($tipeText) && (int)$tipeText > 0);
$tipe_filter = $tipeValid && $tipeText !== '' ? (string)(int)$tipeText : '';

$hasil_kamar = [];
$error = '';
$dicari = isset($_GET['cari']);

if ($dicari) {
    $tanggalCheckin = tanggalYmdValid($checkin);
    $tanggalCheckout = tanggalYmdValid($checkout);

    if (!$parameterTanggalValid || !$tanggalCheckin || !$tanggalCheckout) {
        $error = 'Pilih tanggal check-in dan check-out yang valid.';
    } elseif (!$tamuValid) {
        $error = 'Jumlah tamu harus antara 1 sampai 8 orang.';
    } elseif (!$tipeValid) {
        $error = 'Tipe kamar yang dipilih tidak valid.';
    } elseif ($tanggalCheckin < new DateTimeImmutable('today')) {
        $error = 'Tanggal check-in tidak boleh di masa lalu.';
    } elseif ($tanggalCheckout <= $tanggalCheckin) {
        $error = 'Tanggal check-out harus setelah tanggal check-in.';
    } else {
        try {
            $sql = "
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
                WHERE LOWER(COALESCE(k.status_kamar, '')) = 'tersedia'
                  AND tk.kapasitas >= :tamu
                  AND NOT EXISTS (
                    SELECT 1
                    FROM detail_reservasi dr
                    JOIN reservasi r
                      ON r.id_reservasi = dr.id_reservasi
                    WHERE dr.id_kamar = k.id_kamar
                      AND LOWER(TRIM(COALESCE(r.status_reservasi, ''))) IN (
                        'menunggu konfirmasi',
                        'dikonfirmasi',
                        'check-in'
                      )
                      AND r.tanggal_checkin < :checkout
                      AND r.tanggal_checkout > :checkin
                  )
            ";

            $params = [
                'tamu' => $tamu,
                'checkout' => $checkout,
                'checkin' => $checkin
            ];

            if ($tipe_filter !== '') {
                $sql .= " AND tk.id_tipe_kamar = :tipe ";
                $params['tipe'] = (int)$tipe_filter;
            }

            $sql .= "
                GROUP BY
                    tk.id_tipe_kamar,
                    tk.nama_tipe,
                    tk.kapasitas,
                    tk.harga_permalam,
                    tk.deskripsi
                HAVING COUNT(k.id_kamar) > 0
                ORDER BY tk.harga_permalam ASC
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $hasil_kamar = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log('Pencarian kamar Hotelku: ' . $ex->getMessage());
            $error = 'Kamar belum dapat ditampilkan. Periksa struktur tabel kamar dan detail reservasi.';
        }
    }
}

$jumlah_malam = 1;
$tanggalCheckin = tanggalYmdValid($checkin);
$tanggalCheckout = tanggalYmdValid($checkout);
if ($tanggalCheckin && $tanggalCheckout && $tanggalCheckout > $tanggalCheckin) {
    $jumlah_malam = (int)$tanggalCheckin->diff($tanggalCheckout)->days;
}

$nama_pelanggan = $_SESSION['nama_pelanggan'] ?? $_SESSION['nama'] ?? 'Pelanggan';

$foto_url = '';
try {
    $stmt = $pdo->prepare('SELECT foto_profil FROM pelanggan WHERE id_pelanggan = :id');
    $stmt->execute(['id' => $id_pelanggan]);
    $foto = trim((string)$stmt->fetchColumn());
    if ($foto !== '' && is_file(PUBLIC_PATH . '/' . ltrim($foto, '/'))) {
        $foto_url = '../' . ltrim($foto, '/');
    }
} catch (PDOException $ex) {
}

// ========================================
// DATA TAMBAHAN UNTUK TAMPILAN BARU
// ========================================
$hk_ctx = hk_context($pdo, (int) $id_pelanggan);
$favorit_ids = hk_favorit_ids($pdo, (int) $id_pelanggan);
$token_fav = hk_csrf();

// Daftar tipe untuk filter
$daftar_tipe = [];
try {
    $daftar_tipe = $pdo->query('SELECT id_tipe_kamar, nama_tipe FROM tipe_kamar ORDER BY id_tipe_kamar')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Daftar tipe kamar: ' . $ex->getMessage());
}

$katalog = [];
if (!$dicari) {
    try {
        $katalog = $pdo->query(
            'SELECT id_tipe_kamar, nama_tipe, kapasitas, harga_permalam, deskripsi
             FROM tipe_kamar ORDER BY harga_permalam ASC'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        error_log('Katalog kamar: ' . $ex->getMessage());
    }
}

        $this->view('customer/cari_kamar', get_defined_vars());
    }
}
