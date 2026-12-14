<?php
namespace App\Controllers\Admin;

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

final class PengaturanController extends BaseAdminController
{
    /** Halaman lama: admin/pengaturan.php */
    public function index(): void
    {
        extract($this->boot());

// =====================================
// KEAMANAN ADMIN
// =====================================

// =====================================
// FUNGSI BANTU
// =====================================


// =====================================
// CSRF TOKEN
// =====================================
$csrfToken = hk_csrf_token();

$pesan = '';
$jenisPesan = 'success';

// =====================================
// BUAT TABEL JIKA BELUM ADA
// =====================================
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pengaturan_hotel (
            id_pengaturan INTEGER PRIMARY KEY DEFAULT 1,
            nama_hotel VARCHAR(100) NOT NULL DEFAULT 'Hotelku',
            tagline VARCHAR(200) DEFAULT 'Hotel & Resort',
            alamat TEXT,
            telepon VARCHAR(20),
            email VARCHAR(100),
            jam_checkin TIME NOT NULL DEFAULT '14:00:00',
            jam_checkout TIME NOT NULL DEFAULT '12:00:00',
            pajak_persen NUMERIC(5,2) NOT NULL DEFAULT 0,
            biaya_service_persen NUMERIC(5,2) NOT NULL DEFAULT 0,
            diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT validasi_id_pengaturan
                CHECK (id_pengaturan = 1),
            CONSTRAINT validasi_pajak
                CHECK (pajak_persen BETWEEN 0 AND 100),
            CONSTRAINT validasi_service
                CHECK (biaya_service_persen BETWEEN 0 AND 100)
        )
    ");

    $pdo->exec("
        INSERT INTO pengaturan_hotel (
            id_pengaturan,
            nama_hotel,
            tagline,
            alamat,
            telepon,
            email,
            jam_checkin,
            jam_checkout,
            pajak_persen,
            biaya_service_persen
        )
        VALUES (
            1,
            'Hotelku',
            'Hotel & Resort',
            '',
            '',
            '',
            '14:00',
            '12:00',
            0,
            0
        )
        ON CONFLICT (id_pengaturan) DO NOTHING
    ");

} catch (PDOException $ex) {
    error_log('Pengaturan Hotelku: ' . $ex->getMessage());

    exit(
        'Tabel pengaturan gagal disiapkan. ' .
        'Periksa koneksi database dan hak akses PostgreSQL.'
    );
}

// =====================================
// PROSES SIMPAN PENGATURAN
// =====================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenDikirim = $_POST['csrf_token'] ?? '';

    if (
        !is_string($tokenDikirim) ||
        !hash_equals($csrfToken, $tokenDikirim)
    ) {
        $pesan = 'Permintaan tidak valid. Silakan muat ulang halaman.';
        $jenisPesan = 'danger';

    } else {

        $aksi = $_POST['aksi'] ?? '';

        // =================================
        // SIMPAN INFORMASI HOTEL
        // =================================
        if ($aksi === 'simpan_hotel') {

            $namaHotel = trim($_POST['nama_hotel'] ?? '');
            $tagline = trim($_POST['tagline'] ?? '');
            $alamat = trim($_POST['alamat'] ?? '');
            $telepon = trim($_POST['telepon'] ?? '');
            $email = trim($_POST['email'] ?? '');

            $jamCheckin = trim($_POST['jam_checkin'] ?? '');
            $jamCheckout = trim($_POST['jam_checkout'] ?? '');

            $pajak = $_POST['pajak_persen'] ?? '';
            $service = $_POST['biaya_service_persen'] ?? '';

            if ($namaHotel === '') {
                $pesan = 'Nama hotel wajib diisi.';
                $jenisPesan = 'danger';

            } elseif (strlen($namaHotel) > 100) {
                $pesan = 'Nama hotel maksimal 100 karakter.';
                $jenisPesan = 'danger';

            } elseif (strlen($tagline) > 200) {
                $pesan = 'Tagline maksimal 200 karakter.';
                $jenisPesan = 'danger';

            } elseif (
                $email !== '' &&
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $pesan = 'Format email hotel tidak valid.';
                $jenisPesan = 'danger';

            } elseif (strlen($telepon) > 20) {
                $pesan = 'Nomor telepon maksimal 20 karakter.';
                $jenisPesan = 'danger';

            } elseif (
                !preg_match('/^\d{2}:\d{2}$/', $jamCheckin) ||
                !preg_match('/^\d{2}:\d{2}$/', $jamCheckout) ||
                (int) substr($jamCheckin, 0, 2) > 23 ||
                (int) substr($jamCheckin, 3, 2) > 59 ||
                (int) substr($jamCheckout, 0, 2) > 23 ||
                (int) substr($jamCheckout, 3, 2) > 59
            ) {
                $pesan = 'Format jam check-in atau check-out tidak valid.';
                $jenisPesan = 'danger';

            } elseif (
                !is_numeric($pajak) ||
                !is_numeric($service) ||
                (float) $pajak < 0 ||
                (float) $pajak > 100 ||
                (float) $service < 0 ||
                (float) $service > 100
            ) {
                $pesan = 'Pajak dan biaya layanan harus antara 0–100%.';
                $jenisPesan = 'danger';

            } else {

                try {
                    $sql = "
                        UPDATE pengaturan_hotel
                        SET
                            nama_hotel = :nama,
                            tagline = :tagline,
                            alamat = :alamat,
                            telepon = :telepon,
                            email = :email,
                            jam_checkin = :checkin,
                            jam_checkout = :checkout,
                            pajak_persen = :pajak,
                            biaya_service_persen = :service,
                            diperbarui_pada = CURRENT_TIMESTAMP
                        WHERE id_pengaturan = 1
                    ";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        ':nama' => $namaHotel,
                        ':tagline' => $tagline,
                        ':alamat' => $alamat,
                        ':telepon' => $telepon,
                        ':email' => $email,
                        ':checkin' => $jamCheckin,
                        ':checkout' => $jamCheckout,
                        ':pajak' => $pajak,
                        ':service' => $service
                    ]);

                    hk_pesan_key_set('simpan');
                    $this->redirect('admin/pengaturan');

                } catch (PDOException $ex) {
                    error_log(
                        'Simpan pengaturan Hotelku: ' .
                        $ex->getMessage()
                    );

                    $pesan = 'Pengaturan gagal disimpan.';
                    $jenisPesan = 'danger';
                }
            }
        }

        // =================================
        // GANTI PASSWORD ADMIN
        // =================================
        elseif ($aksi === 'ganti_password') {

            $passwordLama = $_POST['password_lama'] ?? '';
            $passwordBaru = $_POST['password_baru'] ?? '';
            $konfirmasi = $_POST['konfirmasi_password'] ?? '';

            $emailAdmin = $_SESSION['email'] ?? '';

            if (
                !is_string($passwordLama) ||
                !is_string($passwordBaru) ||
                !is_string($konfirmasi)
            ) {
                $pesan = 'Data password tidak valid.';
                $jenisPesan = 'danger';

            } elseif ($emailAdmin === '') {
                $pesan = 'Email akun admin tidak ditemukan di sesi login.';
                $jenisPesan = 'danger';

            } elseif (
                $passwordLama === '' ||
                $passwordBaru === '' ||
                $konfirmasi === ''
            ) {
                $pesan = 'Semua kolom password wajib diisi.';
                $jenisPesan = 'danger';

            } elseif (strlen($passwordBaru) < 8) {
                $pesan = 'Password baru minimal 8 karakter.';
                $jenisPesan = 'danger';

            } elseif ($passwordBaru !== $konfirmasi) {
                $pesan = 'Konfirmasi password baru tidak cocok.';
                $jenisPesan = 'danger';

            } elseif ($passwordLama === $passwordBaru) {
                $pesan = 'Password baru harus berbeda dari password lama.';
                $jenisPesan = 'danger';

            } else {

                try {
                    $stmt = $pdo->prepare("
                        SELECT id_karyawan, password
                        FROM karyawan
                        WHERE LOWER(email) = LOWER(:email)
                        AND LOWER(jabatan) IN (
                            'general manager',
                            'assistant general manager'
                        )
                        LIMIT 1
                    ");

                    $stmt->execute([
                        ':email' => $emailAdmin
                    ]);

                    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (
                        !$admin ||
                        !password_verify(
                            $passwordLama,
                            $admin['password']
                        )
                    ) {
                        $pesan = 'Password lama salah atau akun admin tidak ditemukan.';
                        $jenisPesan = 'danger';

                    } else {

                        $hashBaru = password_hash(
                            $passwordBaru,
                            PASSWORD_DEFAULT
                        );

                        $stmt = $pdo->prepare("
                            UPDATE karyawan
                            SET password = :password
                            WHERE id_karyawan = :id
                        ");

                        $stmt->execute([
                            ':password' => $hashBaru,
                            ':id' => $admin['id_karyawan']
                        ]);

                        hk_pesan_key_set('password');
                        $this->redirect('admin/pengaturan');
                    }

                } catch (PDOException $ex) {
                    error_log(
                        'Ganti password Hotelku: ' .
                        $ex->getMessage()
                    );

                    $pesan = 'Password gagal diperbarui.';
                    $jenisPesan = 'danger';
                }
            }

        } else {
            $pesan = 'Aksi pengaturan tidak dikenali.';
            $jenisPesan = 'danger';
        }
    }
}

// =====================================
// NOTIFIKASI SETELAH REDIRECT
// =====================================
$hkKunci = hk_pesan_key_take();

if ($hkKunci !== null) {

    if ($hkKunci === 'simpan') {
        $pesan = 'Pengaturan hotel berhasil disimpan.';
        $jenisPesan = 'success';

    } elseif ($hkKunci === 'password') {
        $pesan = 'Password admin berhasil diperbarui.';
        $jenisPesan = 'success';
    }
}

// =====================================
// AMBIL PENGATURAN HOTEL
// =====================================
$stmt = $pdo->query("
    SELECT *
    FROM pengaturan_hotel
    WHERE id_pengaturan = 1
    LIMIT 1
");

$pengaturan = $stmt->fetch(PDO::FETCH_ASSOC);

$namaAdmin = $_SESSION['nama'] ?? $_SESSION['nama_karyawan'] ?? 'Administrator';
$tanggalHariIni = date('d F Y');

        $this->view('admin/pengaturan', get_defined_vars());
    }
}
