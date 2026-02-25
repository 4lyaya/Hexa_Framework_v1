<?php

declare(strict_types=1);

namespace Hexa\App\Infrastructure\Persistence\Eloquent\Models;

use Hexa\Core\Model;
use Hexa\App\Traits\HasTimestamps;
use Hexa\App\Traits\HasSoftDeletes;

/**
 * UserModel — anemic infrastructure model for DB representation.
 *
 * This is intentionally thin — NO business logic here.
 * Business logic belongs in app/Domain/Entities/UserEntity.php.
 *
 * This model is used only by UserRepository for raw DB persistence.
 * Domain code should never reference this class directly.
 */
final class UserModel extends Model
{
    use HasTimestamps;
    use HasSoftDeletes;

    protected string $table    = 'users';
    protected array  $fillable = ['name', 'email', 'password', 'status'];
}
