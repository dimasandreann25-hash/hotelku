<?php
namespace App\Core;

/** Pembuat URL yang sadar subfolder (aman untuk XAMPP: http://localhost/hotel_reservasi/). */
final class Url
{
    private static ?string $base = null;

    /** Path dasar aplikasi tanpa slash akhir, mis. "/hotel_reservasi" atau "" bila di root. */
    public static function basePath(): string
    {
        if (self::$base === null) {
            $cfg = (string) (require BASE_PATH . '/config/app.php')['base_url'];
            if ($cfg !== '') {
                self::$base = rtrim((string) parse_url($cfg, PHP_URL_PATH), '/');
            } else {
                $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
                $dir = rtrim(dirname($script), '/');
                // Bila diakses lewat .htaccess root (…/hotel_reservasi/public/index.php) path publik tanpa /public.
                $req = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
                if (substr($dir, -7) === '/public' && strpos($req, $dir . '/') !== 0 && $req !== $dir) {
                    $dir = substr($dir, 0, -7);
                }
                self::$base = $dir === '/' ? '' : $dir;
            }
        }
        return self::$base;
    }

    /** URL halaman, mis. url('admin/kamar') => /hotel_reservasi/admin/kamar */
    public static function to(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return self::basePath() . '/' . $path;
    }

    /** URL berkas statis di folder public/. */
    public static function asset(string $path): string
    {
        return self::to($path);
    }
}
