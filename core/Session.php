<?php

declare(strict_types=1);

namespace Hexa\Core;

class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function destroy(): void
    {
        session_destroy();
    }

    // -----------------------------------------------------------------------
    // Flash Messages — survive exactly one redirect
    // -----------------------------------------------------------------------

    public function setFlash(string $key, mixed $message): void
    {
        $_SESSION['_flash'][$key] = ['value' => $message, 'remove' => false];
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_flash'][$key]['value'] ?? $default;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    /** Called at end of request to age flash messages. */
    public function ageFlash(): void
    {
        $flash = $_SESSION['_flash'] ?? [];
        foreach ($flash as $key => &$item) {
            if ($item['remove']) {
                unset($flash[$key]);
            } else {
                $item['remove'] = true;
            }
        }
        $_SESSION['_flash'] = $flash;
    }

    public function __destruct()
    {
        $this->ageFlash();
    }
}
