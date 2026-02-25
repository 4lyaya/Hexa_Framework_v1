<?php

declare(strict_types=1);

namespace Hexa\Core;

use PDO;

abstract class Model
{
    protected static ?PDO $pdo = null;
    protected string $table    = '';
    protected array $fillable  = [];

    public function __construct()
    {
        if (!static::$pdo) {
            static::$pdo = Database::getInstance()->getConnection();
        }

        if (empty($this->table)) {
            // Auto-derive: TaskItem → task_items
            $short       = (new \ReflectionClass($this))->getShortName();
            $snake       = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $short));
            $this->table = $snake . 's';
        }
    }

    // -----------------------------------------------------------------------
    // Query Builder
    // -----------------------------------------------------------------------

    protected array $wheres  = [];
    protected ?int  $limitN  = null;
    protected ?int  $offsetN = null;
    protected string $orderByClause = '';

    public function where(string $column, string $operator, mixed $value): static
    {
        $clone = clone $this;
        $clone->wheres[] = compact('column', 'operator', 'value');
        return $clone;
    }

    public function limit(int $n): static
    {
        $clone = clone $this;
        $clone->limitN = $n;
        return $clone;
    }

    public function offset(int $n): static
    {
        $clone = clone $this;
        $clone->offsetN = $n;
        return $clone;
    }

    public function orderBy(string $column, string $dir = 'ASC'): static
    {
        $clone = clone $this;
        $clone->orderByClause = "ORDER BY {$column} " . strtoupper($dir);
        return $clone;
    }

    protected function buildWhere(): array
    {
        if (empty($this->wheres)) {
            return ['', []];
        }

        $clauses = [];
        $params  = [];

        foreach ($this->wheres as $i => $w) {
            $placeholder = "w_{$i}";
            $clauses[]   = "{$w['column']} {$w['operator']} :{$placeholder}";
            $params[$placeholder] = $w['value'];
        }

        return ['WHERE ' . implode(' AND ', $clauses), $params];
    }

    // -----------------------------------------------------------------------
    // CRUD
    // -----------------------------------------------------------------------

    /** Return all rows (with optional where/order/limit). */
    public function get(): array
    {
        [$where, $params] = $this->buildWhere();

        $sql  = "SELECT * FROM {$this->table} {$where} {$this->orderByClause}";
        $sql .= $this->limitN  !== null ? " LIMIT {$this->limitN}"   : '';
        $sql .= $this->offsetN !== null ? " OFFSET {$this->offsetN}" : '';

        $stmt = static::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /** Get all rows without filters. */
    public function all(): array
    {
        $stmt = static::$pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /** Find a row by primary key. */
    public function find(int $id): mixed
    {
        $stmt = static::$pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }

    /** Find or throw exception. */
    public function findOrFail(int $id): mixed
    {
        $result = $this->find($id);
        if (!$result) {
            throw new \RuntimeException("Record [{$id}] not found in [{$this->table}].");
        }
        return $result;
    }

    /** First matching row. */
    public function first(): mixed
    {
        $results = $this->limit(1)->get();
        return $results[0] ?? null;
    }

    /** Count rows. */
    public function count(): int
    {
        [$where, $params] = $this->buildWhere();
        $stmt = static::$pdo->prepare("SELECT COUNT(*) FROM {$this->table} {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Insert a new row; only $fillable columns accepted. */
    public function create(array $data): bool|string
    {
        $data = $this->filterFillable($data);

        $keys    = array_keys($data);
        $fields  = implode(', ', $keys);
        $holders = ':' . implode(', :', $keys);

        $stmt = static::$pdo->prepare("INSERT INTO {$this->table} ({$fields}) VALUES ({$holders})");
        $stmt->execute($data);
        return static::$pdo->lastInsertId();
    }

    /** Update a row by id. */
    public function update(int $id, array $data): bool
    {
        $data = $this->filterFillable($data);

        $sets = implode(', ', array_map(fn($k) => "{$k} = :{$k}", array_keys($data)));
        $data['id'] = $id;

        $stmt = static::$pdo->prepare("UPDATE {$this->table} SET {$sets} WHERE id = :id");
        return $stmt->execute($data);
    }

    /** Delete a row by id. */
    public function delete(int $id): bool
    {
        $stmt = static::$pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // -----------------------------------------------------------------------
    // Raw Query (escape hatch)
    // -----------------------------------------------------------------------

    public function raw(string $sql, array $params = []): \PDOStatement
    {
        $stmt = static::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data; // If fillable not set, allow all (dev convenience)
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function getTable(): string
    {
        return $this->table;
    }
}
