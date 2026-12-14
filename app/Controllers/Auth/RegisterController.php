<?php
namespace App\Controllers\Auth;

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

final class RegisterController extends BaseAuthController
{
    /** Halaman lama: auth/register.php */
    public function index(): void
    {
        extract($this->boot());

if (isset($_SESSION['role'])) {
    $this->redirect('');
}

$error = '';
$success = '';

$nama = '';
$email = '';
$no_telepon = '';
$alamat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $csrf = $_POST['csrf_token'] ?? '';

    if (!hk_csrf_valid($csrf)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } elseif (
        $nama === '' ||
        $email === '' ||
        $no_telepon === '' ||
        $alamat === '' ||
        $password === '' ||
        $konfirmasi === ''
    ) {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($email) > 254) {
        $error = 'Email terlalu panjang.';
    } elseif (!preg_match('/^[0-9+\s()-]{8,20}$/', $no_telepon)) {
        $error = 'Nomor telepon tidak valid.';
    } elseif (strlen($alamat) > 1000) {
        $error = 'Alamat maksimal 1000 karakter.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        try {
            if ((new \App\Models\Karyawan())->emailSudahTerdaftar($email)) {
                $error = 'Email sudah terdaftar. Gunakan email lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                (new \App\Models\Pelanggan())->daftar($nama, $email, $no_telepon, $alamat, $hash);

                $success = 'Pendaftaran berhasil! Silakan login.';
                $nama = '';
                $email = '';
                $no_telepon = '';
                $alamat = '';

            }

        } catch (PDOException $e) {
            error_log('Registrasi error: ' . $e->getMessage());
            $error = 'Registrasi gagal. Silakan periksa database Anda.';
        }
    }
}

        $this->view('auth/register', get_defined_vars());
    }
}
