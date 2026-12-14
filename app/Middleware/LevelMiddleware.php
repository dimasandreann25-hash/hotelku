<?php
namespace App\Middleware;

use App\Core\Akses;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;

/** Batasi halaman admin tertentu hanya untuk General Manager / Assistant General Manager. */
final class LevelMiddleware implements Middleware
{
    private string $level;

    public function __construct(string $level = 'gm')
    {
        $this->level = $level;
    }

    public function handle(Request $request): void
    {
        Session::start();
        if ($this->level === 'gm' && !Akses::adalahGm()) {
            http_response_code(403);
            View::error(403, 'Halaman ini hanya untuk General Manager. Akun Administrator tidak memiliki izin.');
            exit;
        }
    }
}
