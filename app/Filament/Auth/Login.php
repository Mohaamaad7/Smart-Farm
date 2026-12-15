<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use App\Support\Identity\LoginIdentifier;
use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

/**
 * Branded login. Authentication, throttling and MFA stay in Filament; this page only
 * changes presentation and accepts one identifier: email, username or mobile number
 * (resolved by LoginIdentifier). The "create account" line comes from the
 * AUTH_LOGIN_FORM_AFTER render hook (see ConfiguresRfmPanel).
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

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getLoginFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
        ]);
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label(__('brand.login.identifier'))
            ->placeholder(__('brand.login.identifier_placeholder'))
            ->prefixIcon('heroicon-o-user')
            ->required()
            ->maxLength(255)
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        $field = parent::getPasswordFormComponent();

        return $field instanceof TextInput
            ? $field->prefixIcon('heroicon-o-lock-closed')
            : $field;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        $identifier = LoginIdentifier::resolve((string) $data['login']);

        return [
            $identifier->column => $identifier->value,
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => __('filament-panels::auth/pages/login.messages.failed'),
        ]);
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->icon(app()->getLocale() === 'ar' ? 'heroicon-m-arrow-left' : 'heroicon-m-arrow-right')
            ->iconPosition(IconPosition::After)
            ->size('lg');
    }
}
