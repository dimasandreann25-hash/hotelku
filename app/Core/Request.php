<?php
namespace App\Core;

/** Representasi request HTTP yang masuk. */
final class Request
{
    public string $method;
    public string $path;

    public function __construct(string $method, string $path)
    {
        $this->method = strtoupper($method);
        $this->path = $path;
    }

    /** Bangun dari variabel server, memotong subfolder aplikasi (mis. /hotel_reservasi/public). */
    public static function capture(): self
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = Url::basePath();
        if ($base !== '' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }
        // Lewati index.php eksplisit bila ada.
        if (strpos($uri, '/index.php') === 0) {
            $uri = substr($uri, strlen('/index.php'));
        }
        $uri = '/' . trim(rawurldecode($uri), '/');
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', $uri);
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }
}
