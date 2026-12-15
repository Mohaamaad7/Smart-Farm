<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;

class ResetPassword extends BaseResetPassword
{
    protected static string $layout = 'filament.auth.layout';

    public function hasLogo(): bool
    {
        return false;
    }
}
