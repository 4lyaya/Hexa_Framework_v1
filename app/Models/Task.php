<?php

declare(strict_types=1);

namespace Hexa\App\Models;

use Hexa\Core\Model;

/**
 * Task model — bundled example resource.
 *
 * Demonstrates the Model + migration + controller + view pattern.
 * Safe to remove along with its migration and TaskController when
 * starting a fresh project.
 *
 * Table   : tasks
 * Columns : id, title, status, created_at, updated_at
 */
class Task extends Model
{
    protected string $table = 'tasks';

    /** @var list<string> */
    protected array $fillable = ['title', 'status'];
}
