<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use Filament\Auth\Pages\Register as BaseRegister;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Branded self-service sign-up (presentation only).
 */
class Register extends BaseRegister
{
    protected static string $layout = 'filament.auth.layout';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string|Htmlable|null
    {
        return __('brand.register.heading');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('brand.register.subheading');
    }
}
