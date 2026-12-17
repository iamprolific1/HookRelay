<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{

    public function __construct(
        private readonly string $template,
    ) {}

    public function render(string $name, array $data = [], ?string $layout = 'layouts/app'): string {
        $content = $this->capture($name, $data);
        if ($layout === null) return $content;
        return $this->capture($layout, $data + ['content' => $content]);
    }

    public function partial(string $name, array $data = []): string {
        return $this->capture($name, $data);
    }

    public static function escape(string $value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    

    private function capture(string $name, array $data): string
    {
        // !admin/dashboard
        if (!preg_match('~^[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*$~', $name)) throw new RuntimeException('Invalid view name: ' . $name);
        $path = $this->template . '/' . $name . '.php';
        if (!is_file($path)) throw new RuntimeException('View file not found: ' . $path);
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $path;
            return (string)ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}