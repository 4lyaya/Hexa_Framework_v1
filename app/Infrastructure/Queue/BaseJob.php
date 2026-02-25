<?php

declare(strict_types=1);

namespace Hexa\App\Infrastructure\Queue;

use Ramsey\Uuid\Uuid;

/**
 * BaseJob — foundation for background job classes.
 *
 * Hexa does not include a full queue driver — this class provides
 * a consistent interface so jobs can be dispatched via a real queue
 * (Redis, database, SQS) when you add a driver.
 *
 * For immediate/synchronous processing, call ->handle() directly.
 *
 * Usage:
 *   class ProcessInvoiceJob extends BaseJob { ... }
 *   ProcessInvoiceJob::dispatch($invoiceId);
 */
abstract class BaseJob
{
    public readonly string $jobId;
    public readonly \DateTimeImmutable $createdAt;
    public int $attempts = 0;
    public int $maxAttempts = 3;

    public function __construct()
    {
        $this->jobId     = Uuid::uuid4()->toString();
        $this->createdAt = new \DateTimeImmutable();
    }

    /** Implement the actual job logic here. */
    abstract public function handle(): void;

    /** Dispatch this job (runs synchronously by default). */
    public static function dispatch(mixed ...$args): void
    {
        $job = new static(...$args);
        $job->handle();
    }

    /** Called when all attempts are exhausted. Override to handle failures. */
    public function failed(\Throwable $e): void
    {
        error_log("[Job] {$this->jobId} failed after {$this->attempts} attempts: {$e->getMessage()}");
    }
}
