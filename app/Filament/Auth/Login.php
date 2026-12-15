<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\IconPosition;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Branded login: presentation only. Authentication, throttling and MFA stay in Filament.
 * The "create account" line is injected via the AUTH_LOGIN_FORM_AFTER render hook
 * (see ConfiguresRfmPanel), not by altering the form schema.
 */
class Login extends BaseLogin
{
    protected static string $layout = 'filament.auth.layout';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string|Htmlable|null
    {
        return filled($this->userUndertakingMultiFactorAuthentication)
            ? parent::getHeading()
            : __('brand.login.heading');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return filled($this->userUndertakingMultiFactorAuthentication)
            ? parent::getSubheading()
            : __('brand.login.subheading');
    }

    public function isUndertakingMultiFactorAuthentication(): bool
    {
        return filled($this->userUndertakingMultiFactorAuthentication);
    }

    protected function getEmailFormComponent(): Component
    {
        $field = parent::getEmailFormComponent();

        return $field instanceof TextInput
            ? $field->placeholder(__('brand.login.email_placeholder'))->prefixIcon('heroicon-o-envelope')
            : $field;
    }

    protected function getPasswordFormComponent(): Component
    {
        $field = parent::getPasswordFormComponent();

        return $field instanceof TextInput
            ? $field->prefixIcon('heroicon-o-lock-closed')
            : $field;
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->icon(app()->getLocale() === 'ar' ? 'heroicon-m-arrow-left' : 'heroicon-m-arrow-right')
            ->iconPosition(IconPosition::After)
            ->size('lg');
    }
}
