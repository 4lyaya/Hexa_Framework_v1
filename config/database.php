<?php

/**
 * Database Configuration
 * Nilai-nilai di sini jadi fallback jika .env tidak ditemukan.
 * Sebaiknya selalu gunakan .env untuk konfigurasi database.
 */
return [
    'driver'   => $_ENV['DB_DRIVER'] ?? 'mysql',
    'host'     => $_ENV['DB_HOST']   ?? '127.0.0.1',
    'port'     => $_ENV['DB_PORT']   ?? '3306',
    'dbname'   => $_ENV['DB_NAME']   ?? 'hexa_db',
    'username' => $_ENV['DB_USER']   ?? 'root',
    'password' => $_ENV['DB_PASS']   ?? '',
    'charset'  => 'utf8mb4',
    'collation'=> 'utf8mb4_unicode_ci',
];
