<?php

declare(strict_types=1);

namespace school_app\modules\users;

use school_app\core\Auth;

class UsersController
{
    public function login()
    {
        // If form submitted via POST, attempt login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = Auth::login($email, $password);
            if ($user) {
                Auth::setUser($user);
                header('Location: /');
                exit;
            }
            echo "Invalid credentials";
            exit;
        }

        // Render login form on GET
        require __DIR__ . '/views/login.php';
    }

    public function logout()
    {
        Auth::logout();
        echo "Logged out";
    }

    public function dashboard()
    {
        $user = Auth::user();
        if (!$user) {
            header('Location: /users/login');
            exit;
        }
        echo "Welcome, " . htmlspecialchars($user['user_name'] ?? '') . " (Role: " . htmlspecialchars($user['user_role'] ?? '') . ")";
    }
}