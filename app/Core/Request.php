<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        private readonly string $method,
        private readonly string $path,
        private readonly array $query,
        private readonly array $headers,
        private readonly array $post,
        private readonly string $body
    ) {}

    public static function fromGlobals(): self
    {
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            is_string($uriPath) ? $uriPath : '/', $_GET, $_POST,
            is_array($headers) ? $headers : [], 
            file_get_contents('php://input') ?: ''
        );
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return '/' . trim($this->path, '/');
    }

    public function query(?string $key = null, mixed $default = null): mixed 
    {
        return $key === null ? $this->query : ($this->query[$key] ?? $default);
    }

    public function post(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? $this->post : ($this->post[$key] ?? $default);
    }

    public function header(string $name, mixed $default = null): mixed
    {
        foreach($this->headers as $key => $value) {
            if (strcasecmp((string) $key, $name) === 0) return $value;
        }
        if (strcasecmp($name, 'Content-Type') === 0 && isset($_SERVER['CONTENT_TYPE'])) return $_SERVER['CONTENT_TYPE'];
        if(strcasecmp($name, 'Content-Length') === 0 && isset($_SERVER['CONTENT_LENGTH'])) return $_SERVER['CONTENT_LENGTH'];
        $serverKey = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$serverKey] ?? $default;
    }

    public function json(): array
    {
        $decoded = json_decode($this->body, true);
        return is_array($decoded) ? $decoded : [];
    }
}