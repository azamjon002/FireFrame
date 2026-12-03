<?php
declare(strict_types=1);

namespace FireFrame\Http;

class Request
{
    public function __construct(private array $server = [], private array $query = [], private array $request = [])
    {
    }

    public static function capture(): static
    {
        return new static($_SERVER, $_GET, $_POST);
    }

    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function isMethod(string $method): bool
    {
        return $this->method() === strtoupper($method);
    }

    public function uri(): string
    {
        return $this->server['REQUEST_URI'] ?? '/';
    }


    public function path(): string
    {
        $uri = preg_replace('#/+#', '/', $this->uri());

        $path = parse_url($uri, PHP_URL_PATH);

        if (!is_string($path)) {
            return '/';
        }

        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->request[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->request);
    }

    public function header(string $name): ?string
    {
        $uppercaseName = strtoupper(str_replace('-', '_', $name));

        if (!str_starts_with($uppercaseName, 'HTTP_') && !in_array($uppercaseName, ['CONTENT_TYPE','CONTENT_LENGTH'])) {
            $name = "HTTP_{$uppercaseName}";
        }else {
            $name = $uppercaseName;
        }

        return $this->server[$name] ?? null;
    }
}