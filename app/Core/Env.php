<?php
namespace App\Core;

/** Pembaca environment variable + berkas .env sederhana. */
final class Env
{
    private static bool $loaded = false;
    private static array $file = [];

    public static function get(string $key, $default = null)
    {
        self::load();
        $v = getenv($key);
        if ($v !== false && $v !== '') {
            return $v;
        }
        return self::$file[$key] ?? $default;
    }

    private static function load(): void
    {
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;
        $path = dirname(__DIR__, 2) . '/.env';
        if (!is_file($path)) {
            return;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$k, $v] = explode('=', $line, 2);
            self::$file[trim($k)] = trim($v, " \t\"'");
        }
    }
}
