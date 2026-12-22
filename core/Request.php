<?php

declare(strict_types=1);

namespace school_app\core;

class Request
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    public static function post(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    public static function input(mixed $key, mixed $default = null): mixed
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return self::post($key, $default);
        }
        return self::get($key, $default);
    }

    public static function redirect(string $url, int $code = 302): void
    {
        header("Location: {$url}", true, $code);
        exit;
    }
}