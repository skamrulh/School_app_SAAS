<?php

declare(strict_types=1);

namespace school_app\core;

class Response
{
    public static function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function html(string $template, array $context = []): void
    {
        extract($context);
        require __DIR__ . '/../modules' . DIRECTORY_SEPARATOR . $template . '.php';
    }
}