<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    protected static string $layout = 'filament.auth.layout';

    public function hasLogo(): bool
    {
        return false;
    }
}
