<?php

declare(strict_types=1);

namespace Hexa\Core;

use PDO;

/**
 * Repository — abstract base for concrete repository implementations.
 *
 * Repositories encapsulate all database access for a domain entity.
 * They implement a Contract (interface) defined in app/Contracts/Repository/,
 * keeping the domain layer free of persistence concerns.
 *
 * The Domain layer only knows about the interface.
 * The Infrastructure layer provides the concrete implementation.
 */
abstract class Repository
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    /** The primary table for this repository. */
    abstract protected function table(): string;

    // -----------------------------------------------------------------------
    // Common persistence helpers (override as needed)
    // -----------------------------------------------------------------------

    public function findById(int|string $id): mixed
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table()} WHERE id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }

    public function all(): array
    {
        return $this->pdo
            ->query("SELECT * FROM {$this->table()}")
            ->fetchAll(PDO::FETCH_OBJ);
    }

    /** Execute a raw prepared statement and return the PDOStatement. */
    protected function raw(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
