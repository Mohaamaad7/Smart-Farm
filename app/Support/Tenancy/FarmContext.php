<?php

declare(strict_types=1);

namespace App\Support\Tenancy;

use App\Models\Farm;
use Closure;

/**
 * Holds the farm (tenant) of the current request / job / command.
 *
 * Fail-closed by design (ADR-0002): when no farm is set and the context is not
 * explicitly bypassed, farm-scoped queries return no rows and farm-scoped
 * models refuse to be created.
 *
 * Registered as a scoped singleton so it resets between requests and queued jobs.
 */
final class FarmContext
{
    private ?Farm $farm = null;

    private int $bypassDepth = 0;

    public function set(Farm $farm): void
    {
        $this->farm = $farm;
    }

    public function clear(): void
    {
        $this->farm = null;
    }

    public function get(): ?Farm
    {
        return $this->farm;
    }

    public function id(): ?int
    {
        return $this->farm?->getKey();
    }

    public function has(): bool
    {
        return $this->farm !== null;
    }

    public function isBypassed(): bool
    {
        return $this->bypassDepth > 0;
    }

    /**
     * Runs the callback inside the given farm, restoring the previous farm afterwards.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function runAs(Farm $farm, Closure $callback): mixed
    {
        $previous = $this->farm;
        $this->farm = $farm;

        try {
            return $callback();
        } finally {
            $this->farm = $previous;
        }
    }

    /**
     * Request-wide platform mode. Used only by the /admin panel middleware after
     * authentication of a platform admin; the scoped singleton resets it per request.
     */
    public function enterPlatformMode(): void
    {
        $this->bypassDepth++;
    }

    /**
     * Platform-level access across all farms (platform admin panel, system jobs).
     * Must be used explicitly and narrowly.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function bypass(Closure $callback): mixed
    {
        $this->bypassDepth++;

        try {
            return $callback();
        } finally {
            $this->bypassDepth--;
        }
    }
}
