<?php
namespace App\Core;

/**
 * Mesin tampilan. View berada di app/Views dan dapat memilih layout dengan
 * $this->layout('admin', [...]). Tampilan tidak boleh mengakses database.
 */
final class View
{
    private array $data = [];
    private ?string $layoutName = null;
    private array $layoutArgs = [];
    private array $layoutEndArgs = [];
    private array $sections = [];

    public static function render(string $view, array $data = []): void
    {
        $v = new self();
        $v->data = $data;
        echo $v->capture($view, $data);
    }

    public static function error(int $code, string $message): void
    {
        $file = BASE_PATH . '/app/Views/errors/' . $code . '.php';
        if (!is_file($file)) {
            $file = BASE_PATH . '/app/Views/errors/500.php';
        }
        $pesan = $message;
        include $file;
    }

    /** Pilih layout (app/Views/layouts/<nama>.php); argumen dibaca layout sebagai $layoutArgs. */
    public function layout(string $name, ...$args): void
    {
        $this->layoutName = $name;
        $this->layoutArgs = $args;
    }

    /** Argumen penutup layout (mis. skrip tambahan), dibaca layout sebagai $layoutEndArgs. */
    public function layoutEnd(...$args): void
    {
        $this->layoutEndArgs = $args;
    }

    /** Simpan potongan konten (mis. skrip tambahan) untuk dicetak layout. */
    public function section(string $name, string $content): void
    {
        $this->sections[$name] = $content;
    }

    public function sectionContent(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }

    /** Sertakan partial: $this->partial('partials/sidebar', [...]). */
    public function partial(string $name, array $vars = []): void
    {
        extract($this->data);
        extract($vars);
        include BASE_PATH . '/app/Views/' . $name . '.php';
    }

    private function capture(string $view, array $data): string
    {
        $file = BASE_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View tidak ditemukan: ' . $view);
        }
        extract($data);
        ob_start();
        include $file;
        $content = ob_get_clean();

        if ($this->layoutName === null) {
            return $content;
        }
        $layoutArgs = $this->layoutArgs;
        $layoutEndArgs = $this->layoutEndArgs;
        ob_start();
        include BASE_PATH . '/app/Views/layouts/' . $this->layoutName . '.php';
        return ob_get_clean();
    }
}
