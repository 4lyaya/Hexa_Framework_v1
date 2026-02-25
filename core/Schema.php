<?php

declare(strict_types=1);

namespace Hexa\Core;

use Hexa\Core\Database\Blueprint;

class Schema
{
    public static function create(string $table, callable $callback): void
    {
        $blueprint = new Blueprint();
        $callback($blueprint);

        $sql = "CREATE TABLE IF NOT EXISTS `{$table}` (\n    " . $blueprint->build() . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        try {
            Database::getInstance()->getConnection()->exec($sql);
            echo "  ✓ Created table: {$table}\n";
        } catch (\PDOException $e) {
            throw new \RuntimeException("Migration Error on [{$table}]: " . $e->getMessage());
        }
    }

    public static function dropIfExists(string $table): void
    {
        Database::getInstance()->getConnection()->exec("DROP TABLE IF EXISTS `{$table}`");
        echo "  ✓ Dropped table: {$table}\n";
    }

    public static function hasTable(string $table): bool
    {
        $result = Database::getInstance()->getConnection()
            ->query("SHOW TABLES LIKE '{$table}'")->fetchAll();
        return !empty($result);
    }
}
