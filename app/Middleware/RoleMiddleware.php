<?php
namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Url;

/** Hanya peran tertentu yang boleh masuk; selain itu dialihkan ke halaman login. */
final class RoleMiddleware implements Middleware
{
    private array $roles;

    public function __construct(string ...$roles)
    {
        $this->roles = $roles;
    }

    public function handle(Request $request): void
    {
        Session::start();
        $role = Session::role();
        $ok = in_array($role, $this->roles, true);
        // Pelanggan wajib punya id_pelanggan di sesi.
        if ($ok && $role === 'customer' && empty($_SESSION['id_pelanggan'])) {
            $ok = false;
        }
        if (!$ok) {
            Response::redirect(Url::to('auth/login'));
        }
    }
}
