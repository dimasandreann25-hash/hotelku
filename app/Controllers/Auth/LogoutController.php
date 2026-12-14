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

final class LogoutController extends BaseAuthController
{
    /** Halaman lama: auth/logout.php */
    public function index(): void
    {
        extract($this->boot());

// Kosongkan semua data sesi
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Hancurkan sesi
session_destroy();

// Kembali ke halaman login
$this->redirect('auth/login');

    }
}
