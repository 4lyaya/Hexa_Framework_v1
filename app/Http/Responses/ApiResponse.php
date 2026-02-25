<?php

declare(strict_types=1);

namespace Hexa\App\Http\Responses;

use Hexa\App\Enums\HttpStatus;

/**
 * ApiResponse — standardised JSON response envelope.
 *
 * All API responses share the same structure:
 *   { "status": "success|error", "message": "...", "data": {...}, "errors": null }
 *
 * Usage:
 *   return ApiResponse::success($resource->toArray(), 'User created.', HttpStatus::Created);
 *   return ApiResponse::error('Validation failed.', HttpStatus::UnprocessableEntity, $errors);
 */
final class ApiResponse
{
    private function __construct(
        private readonly array      $payload,
        private readonly HttpStatus $status,
    ) {}

    public static function success(
        mixed      $data    = null,
        string     $message = 'OK',
        HttpStatus $status  = HttpStatus::Ok,
    ): self {
        return new self([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
            'errors'  => null,
        ], $status);
    }

    public static function error(
        string     $message,
        HttpStatus $status = HttpStatus::BadRequest,
        mixed      $errors = null,
    ): self {
        return new self([
            'status'  => 'error',
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ], $status);
    }

    /** Send headers and output JSON. Call echo or return from controller. */
    public function send(): string
    {
        http_response_code($this->status->value);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($this->payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function toArray(): array    { return $this->payload; }
    public function getStatus(): int    { return $this->status->value; }
}
