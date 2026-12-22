<?php

declare(strict_types=1);

namespace school_app\modules\users;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = new \PDO('mysql:host=127.0.0.1;dbname=osg_saas', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}