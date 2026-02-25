<?php

declare(strict_types=1);

namespace Hexa\Core;

use PDO;
use PDOException;

class Database
{
    private static ?self $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $driver = $_ENV['DB_DRIVER'] ?? 'mysql';
        $host   = $_ENV['DB_HOST']   ?? '127.0.0.1';
        $port   = $_ENV['DB_PORT']   ?? '3306';
        $dbName = $_ENV['DB_NAME']   ?? 'hexa_db';
        $user   = $_ENV['DB_USER']   ?? 'root';
        $pass   = $_ENV['DB_PASS']   ?? '';

        try {
            // Step 1: Connect without DB to ensure it exists
            $temp = new PDO("{$driver}:host={$host};port={$port}", $user, $pass);
            $temp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $temp->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // Step 2: Connect to the actual database
            $this->pdo = new PDO("{$driver}:host={$host};port={$port};dbname={$dbName};charset=utf8mb4", $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (PDOException $e) {
            throw new \RuntimeException('Hexa DB Connection Error: ' . $e->getMessage());
        }
    }

    public static function getInstance(): static
    {
        if (!static::$instance) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
