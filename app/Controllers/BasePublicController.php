<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

/** Controller dasar halaman publik. */
abstract class BasePublicController extends Controller
{
    protected function boot(): array
    {
        require_once BASE_PATH . '/app/Helpers/shared_foto_profil.php';
        return ['pdo' => Database::connection()];
    }
}
