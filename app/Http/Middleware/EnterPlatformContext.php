<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\Tenancy\FarmContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Grants cross-farm (platform) data access for authenticated platform admins in /admin.
 */
final class EnterPlatformContext
{
    public function __construct(private readonly FarmContext $context) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->is_platform_admin, 403);

        $this->context->enterPlatformMode();

        return $next($request);
    }
}
