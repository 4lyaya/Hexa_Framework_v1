<?php

declare(strict_types=1);

namespace Hexa\App\Repositories;

use Hexa\App\Contracts\Repository\UserRepositoryInterface;
use Hexa\App\Domain\Entities\UserEntity;
use Hexa\App\Enums\UserStatus;
use Hexa\App\Exceptions\Infrastructure\RepositoryException;
use Hexa\App\ValueObjects\Email;
use Hexa\Core\Repository;
use PDO;

/**
 * UserRepository — concrete PDO implementation of UserRepositoryInterface.
 *
 * Responsibilities:
 *   - Map DB rows (stdClass) → UserEntity
 *   - Map UserEntity → SQL INSERT/UPDATE
 *
 * Bound in bootstrap/bindings.php:
 *   $container->bind(UserRepositoryInterface::class, UserRepository::class);
 */
final class UserRepository extends Repository implements UserRepositoryInterface
{
    protected function table(): string { return 'users'; }

    // -----------------------------------------------------------------------
    // RepositoryInterface
    // -----------------------------------------------------------------------

    public function findById(int|string $id): ?UserEntity
    {
        $row = parent::findById($id);
        return $row ? $this->hydrate($row) : null;
    }

    public function all(): array
    {
        return array_map([$this, 'hydrate'], parent::all());
    }

    public function save(object $entity): void
    {
        assert($entity instanceof UserEntity);

        try {
            $data = $entity->toArray();

            if ($entity->id === null) {
                // INSERT
                $stmt = $this->raw(
                    "INSERT INTO {$this->table()} (name, email, status, created_at)
                     VALUES (:name, :email, :status, :created_at)",
                    [
                        'name'       => $data['name'],
                        'email'      => $data['email'],
                        'status'     => $data['status'],
                        'created_at' => $data['created_at'],
                    ]
                );
            } else {
                // UPDATE
                $this->raw(
                    "UPDATE {$this->table()} SET name=:name, email=:email, status=:status
                     WHERE id=:id",
                    [
                        'name'   => $data['name'],
                        'email'  => $data['email'],
                        'status' => $data['status'],
                        'id'     => $entity->id,
                    ]
                );
            }
        } catch (\PDOException $e) {
            throw RepositoryException::saveFailed('UserEntity', $e);
        }
    }

    public function delete(int|string $id): void
    {
        try {
            $this->raw("DELETE FROM {$this->table()} WHERE id = :id", ['id' => $id]);
        } catch (\PDOException $e) {
            throw RepositoryException::deleteFailed('UserEntity', $id, $e);
        }
    }

    // -----------------------------------------------------------------------
    // UserRepositoryInterface extras
    // -----------------------------------------------------------------------

    public function findByEmail(string $email): ?UserEntity
    {
        $row = $this->raw(
            "SELECT * FROM {$this->table()} WHERE email = :email LIMIT 1",
            ['email' => strtolower(trim($email))]
        )->fetch(PDO::FETCH_OBJ);

        return $row ? $this->hydrate($row) : null;
    }

    public function findActive(): array
    {
        $rows = $this->raw(
            "SELECT * FROM {$this->table()} WHERE status = :status",
            ['status' => UserStatus::Active->value]
        )->fetchAll(PDO::FETCH_OBJ);

        return array_map([$this, 'hydrate'], $rows);
    }

    // -----------------------------------------------------------------------
    // Hydration
    // -----------------------------------------------------------------------

    private function hydrate(object $row): UserEntity
    {
        return new UserEntity(
            id:        (int) $row->id,
            name:      $row->name,
            email:     new Email($row->email),
            status:    UserStatus::from($row->status),
            createdAt: new \DateTimeImmutable($row->created_at),
        );
    }
}
