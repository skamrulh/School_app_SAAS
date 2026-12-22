<?php

declare(strict_types=1);

namespace school_app\core;

use PDO;

class Database
{
    private PDO $pdo;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config.php';

        try {
            $options = [
                'dbname'   => $config['db']['name'],
                'username' => $config['db']['user'],
                'password' => $config['db']['pass'],
                'host'     => $config['db']['host'],
                'charset'  => $config['db']['charset'],
                'strict_mode' => true,
            ];

            $dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}";

            $this->pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function close(): void
    {
        $this->pdo = null;
    }
}