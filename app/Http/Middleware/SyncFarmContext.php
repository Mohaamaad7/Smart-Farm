<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Farm;
use App\Support\Tenancy\FarmContext;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bridges Filament's current tenant into the application-wide FarmContext and
 * the spatie permission team, so domain code never depends on Filament.
 */
final class SyncFarmContext
{
    public function __construct(private readonly FarmContext $context) {}

    public function handle(Request $request, Closure $next): Response
    {
        $farm = Filament::getTenant();

        if ($farm instanceof Farm) {
            $this->context->set($farm);
            setPermissionsTeamId($farm->getKey());
        }

        return $next($request);
    }
}
