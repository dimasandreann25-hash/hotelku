<?php
/**
 * Front controller Hotelku: seluruh request dinamis masuk lewat berkas ini.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

// Server bawaan PHP (php -S): biarkan berkas statis yang ada dilayani langsung.
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && is_file(__DIR__ . $path)) {
        return false;
    }
}

Session::start();

$router = new Router();
require BASE_PATH . '/config/routes.php';

try {
    $router->dispatch(Request::capture());
} catch (Throwable $e) {
    error_log('[Hotelku] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $debug = (require BASE_PATH . '/config/app.php')['debug'];
    View::error(500, $debug ? $e->getMessage() : 'Silakan coba lagi beberapa saat lagi.');
}
