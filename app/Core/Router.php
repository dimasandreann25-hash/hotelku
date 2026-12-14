<?php
namespace App\Core;

/**
 * Router sederhana: pencocokan method + path, parameter {nama}, dan middleware per rute.
 * Rute didaftarkan di config/routes.php.
 */
final class Router
{
    /** @var array<int,array{method:string,pattern:string,regex:string,handler:array,middleware:array}> */
    private array $routes = [];

    public function add(string $method, string $path, array $handler, array $middleware = []): void
    {
        $path = '/' . trim($path, '/');
        $regex = '#^' . preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path) . '$#';
        $this->routes[] = [
            'method' => strtoupper($method), 'pattern' => $path, 'regex' => $regex,
            'handler' => $handler, 'middleware' => $middleware,
        ];
    }

    public function get(string $p, array $h, array $m = []): void  { $this->add('GET', $p, $h, $m); }
    public function post(string $p, array $h, array $m = []): void { $this->add('POST', $p, $h, $m); }
    /** Daftarkan GET dan POST untuk halaman yang memproses form pada URL yang sama. */
    public function page(string $p, array $h, array $m = []): void
    {
        $this->add('GET', $p, $h, $m);
        $this->add('POST', $p, $h, $m);
    }

    public function dispatch(Request $request): void
    {
        // Kompatibilitas URL lama: /admin/kamar.php -> /admin/kamar (301, query string dipertahankan).
        if (substr($request->path, -4) === '.php' && $request->path !== '/index.php') {
            $clean = substr($request->path, 0, -4);
            $qs = $_SERVER['QUERY_STRING'] ?? '';
            Response::redirect(Url::to($clean) . ($qs !== '' ? '?' . $qs : ''), 301);
        }

        $pathMatched = false;
        foreach ($this->routes as $r) {
            if (!preg_match($r['regex'], $request->path, $m)) {
                continue;
            }
            $pathMatched = true;
            if ($r['method'] !== $request->method) {
                continue;
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            foreach ($r['middleware'] as $mw) {
                $this->resolveMiddleware($mw)->handle($request);
            }
            [$class, $action] = $r['handler'];
            $controller = new $class($request);
            $controller->$action(...array_values($params));
            return;
        }

        if ($pathMatched) {
            http_response_code(405);
            header('Allow: GET, POST');
            View::error(405, 'Metode tidak diizinkan.');
            return;
        }
        http_response_code(404);
        View::error(404, 'Halaman tidak ditemukan.');
    }

    /** @param string|object $mw "NamaKelas" atau "NamaKelas:arg1,arg2" */
    private function resolveMiddleware($mw)
    {
        if (is_object($mw)) {
            return $mw;
        }
        [$name, $args] = array_pad(explode(':', $mw, 2), 2, '');
        $class = strpos($name, '\\') === false ? 'App\\Middleware\\' . $name : $name;
        return new $class(...($args === '' ? [] : explode(',', $args)));
    }
}
