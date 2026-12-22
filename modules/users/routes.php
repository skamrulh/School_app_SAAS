<?php

declare(strict_types=1);

// Route registration for the users module
// Called from index.php via $router->addRoute()

$routes = [
    '/users/login'    => ['UsersController', 'login'],
    '/users/logout'   => ['UsersController', 'logout'],
    '/users/dashboard'=> ['UsersController', 'dashboard'],
];