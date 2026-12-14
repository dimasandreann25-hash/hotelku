<?php
namespace App\Core;

/** Perlindungan CSRF berbasis token sesi (kompatibel dengan hk_csrf_* lama). */
final class Csrf
{
    public static function token(): string
    {
        Session::start();
        if (empty($_SESSION['hk_csrf']) || !is_string($_SESSION['hk_csrf'])) {
            $_SESSION['hk_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['hk_csrf'];
    }

    public static function valid($kiriman): bool
    {
        Session::start();
        return is_string($kiriman) && $kiriman !== ''
            && isset($_SESSION['hk_csrf']) && is_string($_SESSION['hk_csrf'])
            && hash_equals($_SESSION['hk_csrf'], $kiriman);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}
