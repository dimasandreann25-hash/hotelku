<?php
namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\View;

/** Menolak POST tanpa token CSRF yang sah (untuk rute yang tidak memeriksa token sendiri). */
final class CsrfMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        if (!$request->isPost()) {
            return;
        }
        if (!Csrf::valid($_POST['_csrf'] ?? '')) {
            http_response_code(419);
            View::error(419, 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.');
            exit;
        }
    }
}
