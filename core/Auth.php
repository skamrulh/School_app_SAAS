<?php

declare(strict_types=1);

namespace school_app\core;

class Auth
{
    public static function login(string $email, string $password): ?array
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return null;
    }

    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return null;
        }
        $data = $_SESSION;
        return $data ?: null;
    }

    public static function setUser(array $user): void
    {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user']      = $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function hasRole(string $role): bool
    {
        $user = self::user();
        return $user !== null && $user['user_role'] === $role;
    }

    public static function requireRole(string $role): void
    {
        if (!self::hasRole($role)) {
            throw new \RuntimeException("Access denied: requires {$role}");
        }
    }

    private static function pdo(): \PDO
    {
        static $db = null;
        if ($db === null) {
            require __DIR__ . '/../config.php';
            $config = require __DIR__ . '/../config.php';
            $db = new \PDO(
                "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}",
                $config['db']['user'],
                $config['db']['pass']
            );
        }
        return $db;
    }
}