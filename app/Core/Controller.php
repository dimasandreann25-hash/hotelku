<?php
namespace App\Core;

/** Controller dasar: penghubung request, Model, dan View. */
abstract class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function view(string $view, array $data = []): void
    {
        // Data layout (menu, notifikasi, dll.) disiapkan Controller, bukan View.
        View::render($view, $data + $this->layoutData());
    }

    /** Data tambahan untuk layout area; di-override oleh Controller dasar tiap area. */
    protected function layoutData(): array
    {
        return [];
    }

    protected function redirect(string $path, int $status = 302): void
    {
        Response::redirect(preg_match('#^(https?://|/)#', $path) ? $path : Url::to($path), $status);
    }

    protected function json($data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    protected function isPost(): bool
    {
        return $this->request->isPost();
    }

    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        View::error($code, $message !== '' ? $message : 'Terjadi kesalahan.');
        exit;
    }
}
