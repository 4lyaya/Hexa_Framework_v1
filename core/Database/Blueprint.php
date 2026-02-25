<?php

declare(strict_types=1);

namespace Hexa\Core\Database;

class Blueprint
{
    protected array $columns = [];

    public function id(): static
    {
        $this->columns[] = 'id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
        return $this;
    }

    public function string(string $name, int $length = 255): static
    {
        $this->columns[] = "`{$name}` VARCHAR({$length}) NOT NULL";
        return $this;
    }

    public function text(string $name): static
    {
        $this->columns[] = "`{$name}` TEXT NOT NULL";
        return $this;
    }

    public function integer(string $name, bool $unsigned = false): static
    {
        $unsigned = $unsigned ? ' UNSIGNED' : '';
        $this->columns[] = "`{$name}` INT{$unsigned} NOT NULL DEFAULT 0";
        return $this;
    }

    public function boolean(string $name, bool $default = false): static
    {
        $this->columns[] = "`{$name}` TINYINT(1) NOT NULL DEFAULT " . ($default ? '1' : '0');
        return $this;
    }

    public function nullable(): static
    {
        // Modify last column to be nullable
        $last = array_pop($this->columns);
        $this->columns[] = str_replace('NOT NULL', 'NULL', $last);
        return $this;
    }

    public function default(mixed $value): static
    {
        $last = array_pop($this->columns);
        $quoted = is_string($value) ? "'{$value}'" : $value;
        $this->columns[] = "{$last} DEFAULT {$quoted}";
        return $this;
    }

    public function enum(string $name, array $values): static
    {
        $list = implode("','", $values);
        $this->columns[] = "`{$name}` ENUM('{$list}') NOT NULL";
        return $this;
    }

    public function timestamps(): static
    {
        $this->columns[] = '`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP';
        $this->columns[] = '`updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP';
        return $this;
    }

    public function softDeletes(): static
    {
        $this->columns[] = '`deleted_at` TIMESTAMP NULL DEFAULT NULL';
        return $this;
    }

    public function foreign(string $column, string $references, string $on): static
    {
        $this->columns[] = "FOREIGN KEY (`{$column}`) REFERENCES `{$on}`(`{$references}`) ON DELETE CASCADE";
        return $this;
    }

    public function build(): string
    {
        return implode(",\n    ", $this->columns);
    }
}
