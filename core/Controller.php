<?php

declare(strict_types=1);

namespace school_app\core;

class Controller
{
    public function handle(string $request, string $route, array $config): void
    {
        // Placeholder handler — real handlers live in module controllers.
        // This allows the router to dispatch without implementing every controller class here.
        echo "Routing: $route -> $request";
    }
}