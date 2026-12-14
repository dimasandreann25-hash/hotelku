<?php
namespace App\Middleware;

use App\Core\Request;

/** Kontrak middleware: boleh mengalihkan/menghentikan request, atau membiarkannya lanjut. */
interface Middleware
{
    public function handle(Request $request): void;
}
