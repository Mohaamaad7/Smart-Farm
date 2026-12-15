<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Tenancy\FarmContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Reset per request / queued job (ADR-0002).
        $this->app->scoped(FarmContext::class);
    }

    public function boot(): void
    {
        // Surface N+1 queries, silently discarded attributes and missing attributes during development.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Test-only fixture tables (e.g. generic tenancy isolation tests).
        if ($this->app->runningUnitTests()) {
            $this->loadMigrationsFrom(base_path('tests/Fixtures/migrations'));
        }
    }
}
