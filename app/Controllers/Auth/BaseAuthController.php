<?php
namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Core\Database;


/** Controller dasar area Auth: memuat helper area dan menyiapkan variabel bersama. */
abstract class BaseAuthController extends Controller
{
    protected function boot(): array
    {
        return ['pdo' => Database::connection()];
    }
}
