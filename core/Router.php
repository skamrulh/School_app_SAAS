<?php

declare(strict_types=1);

namespace school_app\core;

class Router
{
    /** @var array<string, array<string>> */
    private array $routes = [];

    public function addRoute(string $method, string $pattern): void
    {
        $this->routes[$method][] = $pattern;
    }

    public function match(string $route): ?string
    {
        foreach ($this->routes as $method => $patterns) {
            foreach ($patterns as $pattern) {
                if (str_starts_with($route, $pattern)) {
                    return $method;
                }
            }
        }
        return null;
    }
}