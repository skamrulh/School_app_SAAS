<?php

declare(strict_types=1);

namespace school_app\modules\schools;

use PDO;

class School
{
    public static function all(): array
    {
        $pdo = self::pdo();
        $stmt = $pdo->query("SELECT * FROM schools ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("SELECT * FROM schools WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("INSERT INTO schools (name, address, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['address'] ?? null, $data['phone'] ?? null, $data['email'] ?? null]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("UPDATE schools SET name = ?, address = ?, phone = ?, email = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['address'] ?? null, $data['phone'] ?? null, $data['email'] ?? null, $id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("DELETE FROM schools WHERE id = ?");
        return $stmt->execute([$id]);
    }

    private static function pdo(): PDO
    {
        static $db = null;
        if ($db === null) {
            $config = require __DIR__ . '/../../config.php';
            $db = new PDO(
                "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}",
                $config['db']['user'],
                $config['db']['pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        }
        return $db;
    }
}