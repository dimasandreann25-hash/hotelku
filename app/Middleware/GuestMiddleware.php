<?php
namespace App\Middleware;

use App\Core\Request;
use App\Core\Session;

/** Untuk halaman tamu (login/registrasi): menyiapkan sesi saja; pengalihan pengguna yang sudah login ditangani AuthController. */
final class GuestMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        Session::start();
    }
}
