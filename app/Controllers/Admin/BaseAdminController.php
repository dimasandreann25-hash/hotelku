<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;


/** Controller dasar area Admin: memuat helper area dan menyiapkan variabel bersama. */
abstract class BaseAdminController extends Controller
{
    protected function boot(): array
    {
        require_once BASE_PATH . '/app/Helpers/shared_foto_profil.php';
        require_once BASE_PATH . '/app/Helpers/admin.php';
        require_once BASE_PATH . '/app/Helpers/admin_biaya_admin.php';
        if (!defined('HK_AKSES_FILTER')) {
            define('HK_AKSES_FILTER', true);
            \App\Core\Akses::pasangFilter();
        }
        return ['pdo' => Database::connection()];
    }
}
