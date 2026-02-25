<?php

declare(strict_types=1);

namespace Hexa\App\Models;

use Hexa\Core\Model;

/**
 * User model.
 *
 * Extends the base Model with authentication-specific helpers.
 * Password hashing lives here — never store plain-text passwords.
 *
 * Table   : users
 * Columns : id, name, email, password, created_at, updated_at
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Columns allowed for mass-assignment via create() / update().
     * 'password' is intentionally absent — always use createUser().
     *
     * @var list<string>
     */
    protected array $fillable = ['name', 'email'];

    // -----------------------------------------------------------------------
    // Auth helpers
    // -----------------------------------------------------------------------

    /**
     * Insert a new user row with a bcrypt-hashed password.
     *
     * @param  array{name: string, email: string, password: string} $data
     * @return string|false  Last insert ID, or false on failure
     */
    public function createUser(array $data): string|false
    {
        return $this->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
    }

    /**
     * Find a user row by their email address.
     * Returns null when no match is found.
     */
    public function findByEmail(string $email): mixed
    {
        return $this->where('email', '=', $email)->first();
    }

    /**
     * Verify a plain-text password against a stored bcrypt hash.
     */
    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }
}
