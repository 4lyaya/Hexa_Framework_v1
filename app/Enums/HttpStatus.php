<?php

declare(strict_types=1);

namespace Hexa\App\Enums;

/** Common HTTP status codes as a typed enum — no more magic integers. */
enum HttpStatus: int
{
    case Ok                  = 200;
    case Created             = 201;
    case NoContent           = 204;
    case BadRequest          = 400;
    case Unauthorized        = 401;
    case Forbidden           = 403;
    case NotFound            = 404;
    case UnprocessableEntity = 422;
    case TooManyRequests     = 429;
    case InternalServerError = 500;

    public function message(): string
    {
        return match($this) {
            self::Ok                  => 'OK',
            self::Created             => 'Created',
            self::NoContent           => 'No Content',
            self::BadRequest          => 'Bad Request',
            self::Unauthorized        => 'Unauthorized',
            self::Forbidden           => 'Forbidden',
            self::NotFound            => 'Not Found',
            self::UnprocessableEntity => 'Unprocessable Entity',
            self::TooManyRequests     => 'Too Many Requests',
            self::InternalServerError => 'Internal Server Error',
        };
    }

    public function isSuccess(): bool { return $this->value < 400; }
    public function isError(): bool   { return $this->value >= 400; }
}
