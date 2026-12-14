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

final class LoginController extends BaseAuthController
{
    /** Halaman lama: auth/login.php */
    public function index(): void
    {
        extract($this->boot());

// Redirect jika sudah login
$roleSession = $_SESSION['role'] ?? '';

$routes = [
    'admin' => url('admin/dashboard') . '',
    'resepsionis' => url('resepsionis/dashboard') . '',
    'karyawan' => url('karyawan/dashboard') . '',
    'customer' => url('customer/dashboard') . ''
];

if (
    isset($routes[$roleSession]) &&
    ($roleSession !== 'customer' || !empty($_SESSION['id_pelanggan']))
) {
    $this->redirect('' . $routes[$roleSession]);
}

if ($roleSession !== '') {
    $_SESSION = [];
    session_regenerate_id(true);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!hk_csrf_valid($_POST['_csrf'] ?? '')) {
        $error = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } elseif ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';

    } else {

        try {
            $user = false;
            $role = '';

            // CEK PELANGGAN
            $user = (new \App\Models\Pelanggan())->cariUntukLogin($email) ?: false;

            if ($user) {
                $role = 'customer';

            } else {

                // CEK KARYAWAN
                $user = (new \App\Models\Karyawan())->cariUntukLogin($email) ?: false;

                if ($user) {

                    $jabatan = strtolower(
                        trim($user['jabatan'] ?? '')
                    );

                    $jabatanAdmin = [
                        'general manager',
                        'assistant general manager',
                        'asisten general manager',
                        'admin',
                        'administrator'
                    ];

                    if (in_array($jabatan, $jabatanAdmin, true)) {
                        $role = 'admin';

                    } elseif (in_array(
                        $jabatan,
                        ['front office', 'resepsionis', 'receptionist'],
                        true
                    )) {
                        $role = 'resepsionis';

                    } else {
                        $role = 'karyawan';
                    }
                }
            }

            // VERIFIKASI PASSWORD
            if (
                $user &&
                !empty($user['password']) &&
                password_verify($password, $user['password'])
            ) {

                session_regenerate_id(true);

                $_SESSION['id_user'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $role;

                if (isset($user['jabatan'])) {
                    $_SESSION['jabatan'] = $user['jabatan'];
                    $_SESSION['level'] = \App\Core\Akses::level();
                    $_SESSION['id_karyawan'] = $user['id'];
                }

                if ($role === 'customer') {
                    $_SESSION['id_pelanggan'] = $user['id'];
                    $_SESSION['nama_pelanggan'] = $user['nama'];
                }

                $this->redirect('' . $routes[$role]);

            } else {
                $error = 'Email atau password salah.';
            }

        } catch (PDOException $e) {

            error_log('Login error: ' . $e->getMessage());
            $error = 'Terjadi kesalahan server. Silakan coba lagi.';
        }
    }
}

        $this->view('auth/login', get_defined_vars());
    }
}
