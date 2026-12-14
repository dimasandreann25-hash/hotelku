<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Database;


/** Controller dasar area Customer: memuat helper area dan menyiapkan variabel bersama. */
abstract class BaseCustomerController extends Controller
{
    protected function boot(): array
    {
        require_once BASE_PATH . '/app/Helpers/shared_foto_profil.php';
        require_once BASE_PATH . '/app/Helpers/customer.php';
        return ['pdo' => Database::connection()];
    }
}
