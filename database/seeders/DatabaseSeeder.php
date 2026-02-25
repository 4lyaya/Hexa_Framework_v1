<?php

declare(strict_types=1);

namespace Hexa\Database\Seeders;

/**
 * DatabaseSeeder — master seeder entry point.
 *
 * Register all seeders in the run() method, in the order they
 * should execute. Order matters when tables have foreign key
 * relationships (e.g. seed users before posts).
 *
 * Usage:
 *   php verse db:seed
 *   php verse migrate:fresh --seed
 *
 * Adding a seeder:
 *   1. php verse make:model Post -s  (generates PostSeeder)
 *   2. Add PostSeeder::class below
 */
final class DatabaseSeeder
{
    /**
     * Ordered list of seeder classes to execute.
     *
     * @return list<class-string>
     */
    public function run(): array
    {
        return [
            // UserSeeder::class,
            // PostSeeder::class,
        ];
    }
}
