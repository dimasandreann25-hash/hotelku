<?php
/**
 * Bootstrap aplikasi: konstanta path, autoloader PSR-4 sederhana (namespace App\), helper global.
 */
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('KARYAWAN_STORAGE', BASE_PATH . '/storage/karyawan');

spl_autoload_register(function (string $class): void {
    if (strpos($class, 'App\\') !== 0) {
        return;
    }
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/Helpers/functions.php';
require BASE_PATH . '/app/Helpers/flash.php';

$appConfig = require BASE_PATH . '/config/app.php';
date_default_timezone_set($appConfig['timezone']);
error_reporting(E_ALL);
ini_set('display_errors', $appConfig['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set(
    'error_log',
    App\Core\Env::get('APP_ERROR_LOG', BASE_PATH . '/storage/logs/php-error.log')
);
