<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * Query — CQRS read-side marker.
 *
 * Queries retrieve data without modifying state.
 * They describe what data is needed and the constraints.
 *
 * Naming convention: noun phrase — GetUserById, ListActiveOrders
 *
 * Usage:
 *   class GetUserByIdQuery extends Query
 *   {
 *       public function __construct(
 *           public readonly int $userId,
 *       ) {}
 *   }
 */
abstract class Query {}
