<?php

declare(strict_types=1);

/**
 * config/domain.php — Domain layer configuration.
 *
 * Usage: config('domain.pagination.per_page')
 */
return [

    'pagination' => [
        'per_page' => (int) env('PAGINATION_PER_PAGE', 15),
    ],

    'user' => [
        'activation_required' => (bool) env('USER_ACTIVATION_REQUIRED', false),
        'default_role'        => env('USER_DEFAULT_ROLE', 'user'),
    ],

    'password' => [
        'min_length' => 8,
        'algorithm'  => PASSWORD_DEFAULT,
    ],

];
